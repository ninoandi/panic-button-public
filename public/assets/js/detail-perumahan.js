import { initializeApp } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-app.js";
  import { getDatabase, ref, get, remove } from "https://www.gstatic.com/firebasejs/10.12.0/firebase-database.js";

  const firebaseConfig = window.FIREBASE_CONFIG;

  const app = initializeApp(firebaseConfig);
  const db = getDatabase(app);

  const params = new URLSearchParams(window.location.search);
  const key = params.get('key');

  const titleElement = document.getElementById('title');
  const tableBody = document.querySelector("#monitorTable tbody");
  const tableElement = document.getElementById('monitorTable');

  let allData = [];
  let currentPage = 1;
  const itemsPerPage = 10;

  // Tambah filter & search UI
  tableElement.insertAdjacentHTML("beforebegin", `
    <div id="filterControls" style="display:flex;gap:10px;margin:20px 0;flex-wrap:wrap;">
      <input type="text" id="search" placeholder="Cari data..." style="flex:1 1 100%;min-width:200px;padding:8px;border-radius:8px;border:1px solid #ccc;">
      <select id="statusFilter" style="flex:1 1 25%;min-width:200px;padding:8px;border-radius:8px;border:1px solid #ccc;">
        <option value="">Status: Semua</option>
        <option value="Proses">Proses</option>
        <option value="Selesai">Selesai</option>
      </select>
      <select id="priorityFilter" style="flex:1 1 25%;min-width:200px;padding:8px;border-radius:8px;border:1px solid #ccc;">
        <option value="">Prioritas: Semua</option>
        <option value="Biasa">Biasa</option>
        <option value="Penting">Penting</option>
        <option value="Darurat">Darurat</option>
      </select>
      <select id="sortOrder" style="flex:1 1 25%;min-width:200px;padding:8px;border-radius:8px;border:1px solid #ccc;">
        <option value="desc">Waktu: Terbaru</option>
        <option value="asc">Waktu: Terlama</option>
      </select>
    </div>
  `);

  const clearAllBtn = document.getElementById("clearAllBtn");
  clearAllBtn.addEventListener("click", async () => {
    Swal.fire({
      title: "Apakah kamu yakin?",
      text: "Semua data monitor akan dihapus permanen!",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#3085d6",
      confirmButtonText: "Ya, hapus semua",
      cancelButtonText: "Batal"
    }).then(async (result) => {
      if (result.isConfirmed) {
        const monitorRef = ref(db, `perumahan/${key}/monitor`);
        try {
          await remove(monitorRef);
          Swal.fire("Terhapus!", "Semua data monitor berhasil dihapus.", "success");
          tableBody.innerHTML = `
            <tr>
              <td colspan="7" style="text-align:center; padding:30px; color:#888;">
                Tidak ada data monitor ditemukan.
              </td>
            </tr>`;
            pagination.innerHTML = ""; // <--- fix pagination bug
        } catch (error) {
          Swal.fire("Gagal", "Terjadi kesalahan: " + error.message, "error");
          console.error(error);
        }
      }
    });
  });

  // Pagination
  tableElement.insertAdjacentHTML("afterend", `<div id="pagination" style="margin-top:20px;text-align:center;"></div>`);

  const searchInput = document.getElementById("search");
  const statusFilter = document.getElementById("statusFilter");
  const priorityFilter = document.getElementById("priorityFilter");
  const sortOrder = document.getElementById("sortOrder");
  const pagination = document.getElementById("pagination");

  const namaPerumahanRef = ref(db, `daftar_perumahan/${key}`);
  get(namaPerumahanRef).then(snapshot => {
    titleElement.textContent = snapshot.exists() ? `Detail Monitor: ${snapshot.val()}` : `Detail Monitor: ${key}`;
  });

  async function loadMonitorData() {
    const monitorRef = ref(db, `perumahan/${key}/monitor`);
    const snapshot = await get(monitorRef);
    if (!snapshot.exists()) {
      tableBody.innerHTML = '<tr><td colspan="7" style="text-align:center; padding:30px; color:#888;">Tidak ada data monitor ditemukan.</td></tr>';
      pagination.innerHTML = ""; // <--- fix pagination bug
      return;
    }
    allData = Object.values(snapshot.val()).map(item => ({
      name: item.name || '-',
      houseNumber: item.houseNumber || '-',
      message: item.message || '-',
      priority: item.priority || '-',
      status: item.status || '-',
      time: item.time || '-',
      timestamp: parseTimestamp(item.time || '-'),
      latitude: item.latitude || 0,
      longitude: item.longitude || 0
    }));
    renderTable();
  }

  function parseTimestamp(timeStr) {
    const match = timeStr.match(/^(\d{4}-\d{2}-\d{2}) waktu (\d{2}:\d{2})$/);
    return match ? new Date(`${match[1]}T${match[2]}:00`) : new Date(0);
  }

  function renderTable() {
    let filtered = [...allData];

    const searchVal = searchInput.value.toLowerCase();
    if (searchVal) {
      filtered = filtered.filter(item =>
        Object.values(item).some(v => String(v).toLowerCase().includes(searchVal))
      );
    }

    if (statusFilter.value) {
      filtered = filtered.filter(item => item.status === statusFilter.value);
    }

    if (priorityFilter.value) {
      filtered = filtered.filter(item => item.priority === priorityFilter.value);
    }

    filtered.sort((a, b) =>
      sortOrder.value === 'asc' ? a.timestamp - b.timestamp : b.timestamp - a.timestamp
    );

    const totalItems = filtered.length;
    const totalPages = Math.ceil(totalItems / itemsPerPage);
    currentPage = Math.min(currentPage, totalPages || 1);
    const startIdx = (currentPage - 1) * itemsPerPage;
    const endIdx = Math.min(startIdx + itemsPerPage, totalItems);
    const paginatedData = filtered.slice(startIdx, endIdx);

    tableBody.innerHTML = paginatedData.map(item => `
      <tr>
        <td data-label="Nama">${item.name}</td>
        <td data-label="No Rumah">${item.houseNumber}</td>
        <td data-label="Pesan">${item.message}</td>
        <td data-label="Prioritas">
          <span style="background:${getPriorityColor(item.priority)};color:${getTextColor(item.priority)};padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">
            ${item.priority}
          </span>
        </td>
        <td data-label="Status">
          <span style="background:${item.status === 'Selesai' ? '#4CAF50' : '#FFC107'};color:white;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">
            ${item.status}
          </span>
        </td>
        <td data-label="Waktu">${item.time}</td>
        <td data-label="Lokasi" style="font-size:15px;">${
          item.latitude && item.longitude
            ? `<a href="https://www.google.com/maps?q=${item.latitude},${item.longitude}" target="_blank">📍 Lihat Lokasi</a>`
            : '<span style="color:#aaa;">-</span>'
        }</td>
      </tr>
    `).join('');

    pagination.innerHTML = `
      <div id="paginationContainer" style="display: flex; align-items: center; justify-content: space-between;">
      <span id="currentpageinfo" style=" /* kamu bisa hapus display:block dan text-align: left; karena ini otomatis di flex */ ">
        Menampilkan ${totalItems === 0 ? 0 : startIdx + 1} - ${endIdx} dari ${totalItems} data
      </span>

      <div>
        <button id="prevBtn" ${currentPage === 1 ? 'disabled style="margin-right:7px; opacity:0.5;cursor:not-allowed;"' : ''}>← Sebelumnya</button>
        <button id="nextBtn" ${currentPage === totalPages || totalPages === 0 ? 'disabled style="opacity:0.5;cursor:not-allowed;"' : ''}>Berikutnya →</button>
      </div>
    </div>
    `;

    // Attach pagination listeners after rendering buttons
    document.getElementById('prevBtn')?.addEventListener('click', () => {
      if (currentPage > 1) {
        currentPage--;
        renderTable();
      }
    });

    document.getElementById('nextBtn')?.addEventListener('click', () => {
      if (currentPage < totalPages) {
        currentPage++;
        renderTable();
      }
    });
  }

  function getPriorityColor(priority) {
    return priority === 'Darurat' ? '#F44336' :
           priority === 'Penting' ? '#FFEB3B' :
           priority === 'Biasa' ? '#4CAF50' : '#9E9E9E';
  }

  function getTextColor(priority) {
    return priority === 'Penting' ? '#000' : '#fff';
  }

  [searchInput, statusFilter, priorityFilter, sortOrder].forEach(el => {
    el.addEventListener('input', () => {
      currentPage = 1;
      renderTable();
    });
  });

  loadMonitorData();
