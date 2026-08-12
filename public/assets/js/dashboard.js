import { initializeApp } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-app.js";
  import { getDatabase, ref, onValue } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-database.js";

  const firebaseConfig = window.FIREBASE_CONFIG;

  const app = initializeApp(firebaseConfig);
  const db = getDatabase(app);
  const loadingOverlay = document.getElementById('loadingOverlay');
  const perumahanRef = ref(db, 'perumahan');

  let totalDataToLoad = 3;
  let dataLoadedCount = 0;

  function checkLoadingComplete() {
    dataLoadedCount++;
    if (dataLoadedCount >= totalDataToLoad) {
      setTimeout(() => {
        loadingOverlay.style.opacity = '0';
        setTimeout(() => {
          loadingOverlay.style.display = 'none';
        }, 400);
      }, 300);
    }
  }

  onValue(perumahanRef, (snapshot) => {
    const perumahanData = snapshot.val();
    const allMonitors = [];
    let totalUsers = 0;
    let latestMonitor = null;
    let latestKey = "";
    let latestPerumahan = null;
    let statusTerakhir = "N/A";

    for (const id in perumahanData) {
      const p = perumahanData[id];

      const monitor = p.monitor || {};
      for (const key in monitor) {
        const entry = monitor[key];
        allMonitors.push(entry);

        // Update monitor jika key lebih besar
        if (key > latestKey) {
          latestKey = key;
          latestMonitor = entry;
          latestPerumahan = p;
        }
      }

      const users = p.users || {};
      totalUsers += Object.keys(users).length;

      const priority = (p.buzzers?.main?.priority || 'off').toLowerCase();
      if (["biasa", "penting", "darurat"].includes(priority)) {
        statusTerakhir = priority;
      }
    }

    // Update kartu jumlah data monitor
    document.querySelector('.card:nth-child(1) .card-value').textContent = Object.keys(perumahanData).length;
    checkLoadingComplete();

    // Update kartu jumlah user
    document.querySelector('.card:nth-child(2) .card-value').textContent = totalUsers;
    checkLoadingComplete();

    // Status terakhir
    const statusText = document.getElementById('statusText');
    const statusCard = document.getElementById('statusCard');
    statusCard.className = 'card-status';
    statusCard.style.backgroundColor = '';
    statusCard.style.color = '';

    const mainState = (latestPerumahan?.buzzers?.main?.state || 'off').toLowerCase();
    const priority = (latestMonitor?.priority || 'off').toLowerCase();

    if (mainState === 'on') {
      statusText.textContent = 'ON';

      if (priority === 'darurat') {
        statusCard.classList.add('darurat');
        statusCard.style.color = '#fff';
      } else if (priority === 'penting') {
        statusCard.classList.add('penting');
        statusCard.style.color = '#000';
      } else if (priority === 'biasa') {
        statusCard.classList.add('biasa');
        statusCard.style.color = '#fff';
      } else {
        statusCard.style.backgroundColor = '#ccc';
        statusCard.style.color = '#000';
      }
    } else {
      statusText.textContent = 'OFF';
      statusCard.style.backgroundColor = '#f4f4f4';
      statusCard.style.color = '#000';
    }

    checkLoadingComplete();

    // Box Live Alert
    const liveAlertBox = document.getElementById("liveAlert");

    if (latestMonitor && latestPerumahan && mainState === 'on') {
      const {
        latitude,
        longitude,
        message = '-',
        houseNumber = 'Tidak Diketahui',
        time = '-',
        name = 'Tidak Diketahui'
      } = latestMonitor;

      const {
        info: {
          nama: perumahanNama = 'Tidak Diketahui',
          lokasi: perumahanLokasi = 'Tidak Diketahui'
        } = {}
      } = latestPerumahan;

      const lat = parseFloat(latitude);
      const lon = parseFloat(longitude);

      let borderColor = "green", priorityClass = "priority-biasa";
      if (priority === "darurat") {
        borderColor = "red";
        priorityClass = "priority-darurat";
      } else if (priority === "penting") {
        borderColor = "orange";
        priorityClass = "priority-penting";
      }

      const mapsLink = (!isNaN(lat) && !isNaN(lon))
      ? `<a href="https://www.google.com/maps?q=${lat},${lon}" target="_blank" rel="noopener noreferrer"
            class="location-link"
            style="
              position: relative; 
              padding-left: 1.5em; 
              display: inline-block; 
              text-decoration: none; 
              color: #0077cc; 
              font-weight: bold; 
              font-size: 16px;
            "
            onmouseover="this.style.color='#005999'; this.style.textDecoration='underline'; this.style.transition='all 0.3s ease';"
            onmouseout="this.style.color='#0077cc'; this.style.textDecoration='none';"
          >
            <span style="position: absolute; left: 0; top: 0; font-size: 1.1em;">📍</span> Buka Lokasi
        </a>`
      : `<span style="color: #999;">Tidak tersedia</span>`;
      
      const timeParts = time.split(' waktu ');
      let formattedTime = time;
      if (timeParts.length === 2) {
        const [dateStr, timeStr] = timeParts;
        const [year, month, day] = dateStr.split('-');
        formattedTime = `${day}-${month}-${year} pukul ${timeStr}`;
      }

      liveAlertBox.style.borderLeftColor = borderColor;
      liveAlertBox.innerHTML = `
        <div class="live-box-content">
          <h1>Nomor Rumah: <strong>${houseNumber}</strong> Terdaftar untuk: <strong>${name}</strong></h1>
          <hr style="margin-top:10px; margin-bottom:5px; border-color:#ccc;">
          <h5><strong>Perumahan:</strong> ${perumahanNama}</h5>
          <h5 style="margin-top:-3px;"><strong>Lokasi Perumahan:</strong> ${perumahanLokasi}</h5>
          <h6><strong>Waktu:</strong> ${formattedTime}</h6>
          <p style="font-size:18px;">Lokasi: ${mapsLink}</p>
          <p style="font-size:18px;">Prioritas: <span class="priority-box ${priorityClass}"style="font-size:18px;">${priority}</span></p>
          <p class="live-box-message" style="font-size:16px;"><strong>Pesan:</strong> ${message}</p>
        </div>`;

    } else {
      liveAlertBox.innerHTML = `<div class="live-empty">🚨 Peringatan Darurat Akan Tampil Disini</div>`;
      liveAlertBox.style.borderLeftColor = "#999";
    }
  });

  firebase.initializeApp(window.FIREBASE_CONFIG);
