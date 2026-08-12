import { initializeApp } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-app.js";
    import { getDatabase, ref, onValue, set, update, remove } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-database.js";
    const firebaseConfig = window.FIREBASE_CONFIG;
      
    const app = initializeApp(firebaseConfig);
    const db = getDatabase(app);
    const daftarRef = ref(db, 'daftar_perumahan');
    const perumahanRef = ref(db, 'perumahan');
    const tableBody = document.getElementById('perumahanTableBody');
    const totalCount = document.getElementById('totalCount');
    const searchInput = document.getElementById('searchInput');
    const prevBtn = document.getElementById('prevBtn');
    const nextBtn = document.getElementById('nextBtn');
    const paginationInfo = document.getElementById('paginationInfo');
    let allData = [];
    let currentPage = 1;
    const itemsPerPage = 5;
    function toSlug(text) {
      return text.toLowerCase().replace(/\s+/g, '_');
    }

    const cardContainer = document.querySelector('.card-container');

function renderCards(data) {
  if (data.length === 0) {
    cardContainer.innerHTML = '<p>Tidak ada data ditemukan.</p>';
    return;
  }
  cardContainer.innerHTML = '';
  data.forEach(({ key, nama, info }) => {
    const card = document.createElement('div');
    card.className = 'perumahan-card';
    card.innerHTML = `
      <div class="card-title">${nama}</div>
      <div class="card-info"><strong>Kontak:</strong> ${info.kontak || '-'}</div>
      <div class="card-info"><strong>Lokasi:</strong> ${info.lokasi || '-'}</div>
      <div class="card-actions">
        <a href="/detail-grafik?perumahan=${key}" class="btn btn-detail">Lihat Grafik</a>
      </div>
    `;
    cardContainer.appendChild(card);
  });
}
    function renderTable(filteredData) {
  const totalItems = filteredData.length;
  totalCount.textContent = filteredData.length;
  const totalPages = Math.ceil(totalItems / itemsPerPage);
  currentPage = Math.max(1, Math.min(currentPage, totalPages));
  const startIdx = (currentPage - 1) * itemsPerPage;
  const endIdx = Math.min(startIdx + itemsPerPage, totalItems);
  tableBody.innerHTML = '';

  if (totalItems === 0) {
    tableBody.innerHTML = '<tr><td colspan="5">Tidak ada data ditemukan.</td></tr>';
  } else {
    for (let i = startIdx; i < endIdx; i++) {
      const { key, nama, info } = filteredData[i];
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${i + 1}</td>
        <td>${nama}</td>
        <td>${info.kontak || '-'}</td>
        <td>${info.lokasi || '-'}</td>
        <td>
          <a href="/detail-grafik?perumahan=${key}" class="btn btn-detail">Lihat Grafik</a>
        </td>
      `;
      tableBody.appendChild(row);
    }
  }

  paginationInfo.textContent = `Menampilkan ${startIdx + 1} - ${endIdx} dari ${totalItems} data`;
  prevBtn.disabled = currentPage === 1;
  nextBtn.disabled = currentPage === totalPages || totalPages === 0;

  if (window.innerWidth <= 768) {
  cardContainer.style.display = 'block';
  const paginatedData = filteredData.slice(startIdx, endIdx);
  renderCards(paginatedData);
} else {
  cardContainer.style.display = 'none';
}

}

    function filterData(query) {
      return allData.filter(({ nama, info }) => {
        const q = query.toLowerCase();
        return (
          nama.toLowerCase().includes(q) ||
          (info.kontak || '').toLowerCase().includes(q) ||
          (info.lokasi || '').toLowerCase().includes(q) ||
          (info.nama || '').toLowerCase().includes(q)
        );
      });
    }
    searchInput.addEventListener('input', () => {
      currentPage = 1;
      renderTable(filterData(searchInput.value));
    });
    prevBtn.addEventListener('click', () => {
      currentPage--;
      renderTable(filterData(searchInput.value));
    });
    nextBtn.addEventListener('click', () => {
      currentPage++;
      renderTable(filterData(searchInput.value));
    });
    window.addEventListener('resize', () => {
  renderTable(filterData(searchInput.value));
});

    let daftarPerumahan = {};
    let detailPerumahan = {};
    function mergeData() {
      allData = [];
      for (const key in daftarPerumahan) {
        allData.push({
          key,
          nama: daftarPerumahan[key],
          info: detailPerumahan[key]?.info || {}
        });
      }
      renderTable(filterData(searchInput.value));
    }
    onValue(daftarRef, snap => {
      daftarPerumahan = snap.val() || {};
      mergeData();
    });
    onValue(perumahanRef, snap => {
      detailPerumahan = snap.val() || {};
      mergeData();
    });
