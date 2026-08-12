import { initializeApp } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-app.js";
  import { getDatabase, ref, onValue, get } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-database.js";
  import { child } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-database.js";
  
  // 1. Ambil ID perumahan dari URL
  const urlParams = new URLSearchParams(window.location.search);
  const perumahanId = urlParams.get('perumahan');
  
  if (!perumahanId) {
    document.getElementById('loadingOverlay').style.display = 'none';
    document.body.innerHTML = `
      <div style="text-align: center; padding: 50px;">
        <h1>Error</h1>
        <p>Perumahan ID tidak ditemukan. Pastikan Anda mengakses halaman ini melalui dashboard perumahan.</p>
        <a href="/stats" class="back-button">Kembali ke Rekap Grafik Perumahan</a>
      </div>
    `;
    throw new Error('Perumahan ID not specified');
  }

  const firebaseConfig = window.FIREBASE_CONFIG;
  
  const app = initializeApp(firebaseConfig);
  const db = getDatabase(app);

  const daftarPerumahanRef = ref(db, `daftar_perumahan/${perumahanId}`);

get(daftarPerumahanRef)
  .then(snapshot => {
    const perumahanName = snapshot.val() || `ID: ${perumahanId}`;
    const h1 = document.querySelector('h1');
    h1.innerHTML += `
  <span style="color: #888; font-size:1rem; display:block; margin-bottom:-15px; margin-top:18px;">PERUMAHAN:</span>
  <strong style="color: #2c2c2c; text-transform: uppercase; font-size: 1rem; font-weight: 500;">
    ${perumahanName}
  </strong>
`;

  })
  .catch(error => {
    console.error("Gagal mengambil nama perumahan:", error);
  });
  
  // 2. Ubah referensi monitor ke struktur per perumahan
  const monitorRef = ref(db, `perumahan/${perumahanId}/monitor`);
  
  let barChart, pieChart, lineChart;
  
  function createInitialData() {
    return {
      darurat: 0,
      penting: 0,
      biasa: 0,
      statusSelesai: 0,
      statusProses: 0,
      usersData: {}
    };
  }
  
  async function getMonitorData() {
    // Fungsi helper untuk mengambil data monitor secara konsisten
    const snapshot = await get(monitorRef);
    return snapshot.val();
  }
  
  function updateCharts(data) {
    // Bar Chart
    const barData = {
      labels: ['Darurat', 'Penting', 'Biasa'],
      datasets: [{
        label: 'Jumlah Peringatan',
        data: [data.darurat, data.penting, data.biasa],
        backgroundColor: ['#F44336', '#FFC107', '#4CAF50'],
        borderRadius: 5
      }]
    };
    
    if (barChart) barChart.destroy();
    barChart = new Chart(document.getElementById('barChart'), {
      type: 'bar',
      data: barData,
      options: {
        responsive: true,
        aspectRatio: window.innerWidth < 600 ? 1.2 : 2,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } },
        onClick: async (evt, elements) => {
          if (elements.length > 0) {
            const index = elements[0].index;
            const selectedPriority = barData.labels[index].toLowerCase();
            
            // 3. Gunakan fungsi helper untuk mengambil data monitor
            const raw = await getMonitorData();
            const filtered = {};
            
            if (raw) {
              Object.values(raw).forEach(item => {
                const prio = (item.priority || "").toLowerCase();
                const name = item.name || "Unknown";
                if (prio === selectedPriority) {
                  if (!filtered[name]) filtered[name] = 0;
                  filtered[name]++;
                }
              });
            }
            
            const priorityColors = {
              darurat: '#F44336',
              penting: '#DCB713',
              biasa: 'green'
            };
            
            const sortedEntries = Object.entries(filtered).sort((a, b) => b[1] - a[1]);
            let html = `<p style="text-transform: capitalize;">
              <strong>Seberapa sering orang-orang ini menekan panic button dengan prioritas ${selectedPriority}</strong>
            </p>`;
            
            html += `<table style="width: 100%; border-collapse: collapse; text-align: left;">
              <thead>
                <tr style="background: #eee;">
                  <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Nama</th>
                  <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Jumlah</th>
                </tr>
              </thead>
              <tbody>`;
              
            for (const [name, count] of sortedEntries) {
              html += `<tr>
                <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${name}</td>
                <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${count}</td>
              </tr>`;
            }
            html += `</tbody></table>`;
            
            const formattedTitle = `
              <span style="
                background-color: ${priorityColors[selectedPriority]};
                color: white;
                padding: 4px 12px;
                border-radius: 12px;
                font-weight: 600;
                font-size: 1.1rem;
                display: inline-block;
              ">
                ${selectedPriority.charAt(0).toUpperCase() + selectedPriority.slice(1)}
              </span>
            `;
            
            openModal(`Prioritas: ${formattedTitle}`, html);
          }
        }
      }
    });
    
    // Pie Chart
    const total = data.statusSelesai + data.statusProses || 1;
    const selesaiPercent = ((data.statusSelesai / total) * 100).toFixed(1);
    const prosesPercent = ((data.statusProses / total) * 100).toFixed(1);
    
    const pieData = {
      labels: [`Proses ${prosesPercent}%`, `Selesai ${selesaiPercent}%`],
      datasets: [{
        data: [data.statusProses, data.statusSelesai],
        backgroundColor: ['#FA1AE7', '#1AE7FA'],
        hoverOffset: 20
      }]
    };
    
    if (pieChart) pieChart.destroy();
    pieChart = new Chart(document.getElementById('pieChart'), {
      type: 'pie',
      data: pieData,
      options: {
        responsive: true,
        aspectRatio: window.innerWidth < 600 ? 1 : 1.6,
        onClick: async (evt, elements) => {
          if (elements.length > 0) {
            const index = elements[0].index;
            const selectedStatus = pieData.labels[index].toLowerCase().includes('selesai') ? 'selesai' : 'proses';
            
            // 3. Gunakan fungsi helper untuk mengambil data monitor
            const raw = await getMonitorData();
            const filtered = {};
            
            if (raw) {
              Object.values(raw).forEach(item => {
                const status = (item.status || "").toLowerCase();
                const name = item.name || "Unknown";
                if (status === selectedStatus) {
                  if (!filtered[name]) filtered[name] = 0;
                  filtered[name]++;
                }
              });
            }
            
            let sub = `Berikut Orang-orang dengan Status Laporan : <strong>Selesai</strong>`;
            if (selectedStatus === 'proses') {
              sub = `Berikut Orang-orang dengan Status Laporan : <strong>Proses</strong>`;
            }
            
            const sortedEntries = Object.entries(filtered).sort((a, b) => b[1] - a[1]);
            let html = `<p>${sub}</p>`;
            
            html += `<table style="width: 100%; border-collapse: collapse; text-align: left;">
              <thead>
                <tr style="background: #eee;">
                  <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Nama</th>
                  <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Jumlah</th>
                </tr>
              </thead>
              <tbody>`;
              
            for (const [name, count] of sortedEntries) {
              html += `<tr>
                <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${name}</td>
                <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${count}</td>
              </tr>`;
            }
            html += `</tbody></table>`;
            
            const statusColors = {
              selesai: '#1078BD',
              proses: '#FA1AE7'
            };
            
            const modalTitle = `
              <span style="
                background-color: ${statusColors[selectedStatus.toLowerCase()] || '#888'};
                color: white;
                padding: 4px 12px;
                border-radius: 12px;
                font-weight: 600;
                font-size: 1.1rem;
                display: inline-block;
              ">
                ${selectedStatus.charAt(0).toUpperCase() + selectedStatus.slice(1)}
              </span>
            `;
            
            openModal(`Status: ${modalTitle}`, html);
          }
        }
      }
    });
    
    // Tombol Lihat Perbandingan
    document.getElementById('lihatPerbandinganBtn').addEventListener('click', async () => {
      // 3. Gunakan fungsi helper untuk mengambil data monitor
      const raw = await getMonitorData();
      const userStats = {};
      
      if (raw) {
        Object.values(raw).forEach(item => {
          const name = item.name || "Unknown";
          const status = (item.status || "").toLowerCase();
          if (!userStats[name]) userStats[name] = { selesai: 0, proses: 0 };
          if (status === "selesai") userStats[name].selesai++;
          else if (status === "proses") userStats[name].proses++;
        });
      }
      
      const sortedEntries = Object.entries(userStats).sort((a, b) => {
        const totalA = a[1].selesai + a[1].proses;
        const totalB = b[1].selesai + b[1].proses;
        return totalB - totalA;
      });
      
      let html = `
        <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
          <thead>
            <tr style="background: #eee;">
              <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">No</th>
              <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Nama</th>
              <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Status Selesai</th>
              <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Status Proses</th>
              <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">%</th>
            </tr>
          </thead>
          <tbody>`;
          
      let i = 1;
      for (const [name, stat] of sortedEntries) {
        const total = stat.selesai + stat.proses;
        const percentage = total > 0 ? ((stat.selesai / total) * 100).toFixed(1) : "0.0";
        html += `<tr>
          <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${i++}</td>
          <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${name}</td>
          <td style="padding: 8px; border: 1px solid #ccc; text-align: center; background-color: #d4f7dc;">${stat.selesai}</td>
          <td style="padding: 8px; border: 1px solid #ccc; text-align: center; background-color: #f7d4d4;">${stat.proses}</td>
          <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${percentage}%</td>
        </tr>`;
      }
      html += `</tbody></table>`;
      
      openModal("Perbandingan Status Peringatan", html);
    });
    
    // Horizontal Bar Chart
    const ranking = Object.entries(data.usersData).map(([name, userData]) => ({
      name, total: userData.timestamps.length
    })).sort((a, b) => b.total - a.total);
    
    const labels = ranking.map(item => item.name);
    const totals = ranking.map(item => item.total);
    
    const rankingData = {
      labels,
      datasets: [{
        label: 'Jumlah Tekan Tombol',
        data: totals,
        backgroundColor: '#673AB7',
        borderRadius: 5
      }]
    };
    
    if (lineChart) lineChart.destroy();
    lineChart = new Chart(document.getElementById('rankingChart'), {
      type: 'bar',
      data: rankingData,
      options: {
        indexAxis: 'y',
        responsive: true,
        aspectRatio: window.innerWidth < 600 ? 1.5 : 2.2,
        plugins: { legend: { display: false } },
        onClick: async (evt, elements) => {
          if (elements.length > 0) {
            const index = elements[0].index;
            const userName = labels[index];
            
            // 3. Gunakan fungsi helper untuk mengambil data monitor
            const raw = await getMonitorData();
            
            // Hitung prioritas untuk userName
            const counts = { darurat: 0, penting: 0, biasa: 0 };
            if (raw) {
              Object.values(raw).forEach(item => {
                if ((item.name || '').toLowerCase() === userName.toLowerCase()) {
                  const prio = (item.priority || '').toLowerCase();
                  if (prio === 'darurat') counts.darurat++;
                  else if (prio === 'penting') counts.penting++;
                  else counts.biasa++;
                }
              });
            }
            
            // Buat tabel HTML
            const rowStyle = (color) => `style="background-color: ${color}; padding: 8px; border: 1px solid #ccc;"`;
            const html = `
              <table style="border-collapse: collapse; width: 100%; text-align: left;">
                <thead>
                  <tr>
                    <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Status</th>
                    <th style="padding: 8px; border: 1px solid #ccc; text-align: center;">Jumlah</th>
                  </tr>
                </thead>
                <tbody>
                  <tr ${rowStyle('rgba(244, 67, 54, 0.15)')}>
                    <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">Darurat</td>
                    <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${counts.darurat}</td>
                  </tr>
                  <tr ${rowStyle('rgba(255, 193, 7, 0.15)')}>
                    <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">Penting</td>
                    <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${counts.penting}</td>
                  </tr>
                  <tr ${rowStyle('rgba(76, 175, 80, 0.15)')}>
                    <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">Biasa</td>
                    <td style="padding: 8px; border: 1px solid #ccc; text-align: center;">${counts.biasa}</td>
                  </tr>
                </tbody>
              </table>
            `;
            
            openModal(`Detail Pengguna: ${userName} - ${counts.darurat + counts.penting + counts.biasa}`, html);
          }
        },
        scales: {
          x: {
            beginAtZero: true,
            title: { display: true, text: 'Jumlah Tekan Tombol' },
            ticks: { precision: 0 }
          },
          y: {
            title: { display: true, text: 'Nama Pengguna' }
          }
        }
      }
    });
  }
  
  // 4. Gunakan referensi monitor yang sudah diubah
  onValue(monitorRef, (snapshot) => {
    const raw = snapshot.val();
    const data = createInitialData();
    
    if (raw) {
      Object.values(raw).forEach(item => {
        if (!item) return;
        
        const prio = (item.priority || "").toLowerCase();
        if (prio === "darurat") data.darurat++;
        else if (prio === "penting") data.penting++;
        else data.biasa++;
        
        const status = (item.status || "").toLowerCase();
        if (status === "selesai") data.statusSelesai++;
        else data.statusProses++;
        
        const name = item.name || "Unknown";
        if (!data.usersData[name]) data.usersData[name] = { timestamps: [] };
        data.usersData[name].timestamps.push({ date: item.time?.split(" ")[0] || "???" });
      });
    }
    
    updateCharts(data);
    document.getElementById('loadingOverlay').style.display = 'none';
  });
