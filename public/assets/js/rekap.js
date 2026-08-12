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
  const totalItems = data.length;
  const totalPages = Math.ceil(totalItems / itemsPerPage);
  currentPage = Math.max(1, Math.min(currentPage, totalPages));
  const startIdx = (currentPage - 1) * itemsPerPage;
  const endIdx = Math.min(startIdx + itemsPerPage, totalItems);
  const paginatedData = data.slice(startIdx, endIdx);

  if (paginatedData.length === 0) {
    cardContainer.innerHTML = '<p>Tidak ada data ditemukan.</p>';
    return;
  }

  cardContainer.innerHTML = '';
  paginatedData.forEach(({ key, nama, info }) => {
    const card = document.createElement('div');
    card.className = 'perumahan-card';
    card.innerHTML = `
      <div class="card-title">${nama}</div>
      <div class="card-info"><strong>Kontak:</strong> ${info.kontak || '-'}</div>
      <div class="card-info"><strong>Lokasi:</strong> ${info.lokasi || '-'}</div>
      <div class="card-actions">
        <button class="btn btn-edit" onclick="openEditModal('${key}', '${nama}', '${info.kontak}', '${info.lokasi}')">Edit</button>
        <button class="btn btn-delete" onclick="confirmDelete('${key}', '${nama}')">Hapus</button>
        <a href="/detail-perumahan?key=${key}" class="btn btn-detail">Lihat Detail</a>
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
        tableBody.innerHTML = '<tr><td colspan="6">Tidak ada data ditemukan.</td></tr>';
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
              <button class="btn btn-edit" onclick="openEditModal('${key}', '${nama}', '${info.kontak}', '${info.lokasi}')">Edit</button>
              <button class="btn btn-delete" onclick="confirmDelete('${key}', '${nama}')">Hapus</button>
            </td>
            <td>
              <a href="/detail-perumahan?key=${key}" class="btn btn-detail">Lihat Detail</a>
            </td>`;
          tableBody.appendChild(row);
        }
      }
      paginationInfo.textContent = `Menampilkan ${startIdx + 1} - ${endIdx} dari ${totalItems} data`;
      prevBtn.disabled = currentPage === 1;
      nextBtn.disabled = currentPage === totalPages || totalPages === 0;
      if (window.innerWidth <= 768) {
        cardContainer.style.display = 'block';
        renderCards(filteredData);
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
    window.openAddModal = () => {
  Swal.fire({
    title: 'Tambah Perumahan',
    html: `
      
      <div class="form-wrapper">
        <div class="form-group" style="margin-top: 13px;">
          <label for="nama">Nama Perumahan</label>
          <input id="nama" class="swal2-input" placeholder="Masukkan nama perumahan">
        </div>
        <div class="form-group">
          <label for="kontak">Kontak</label>
          <input id="kontak" class="swal2-input" placeholder="Masukkan nomor kontak">
        </div>
        <div class="form-group">
          <label for="lokasi">Lokasi</label>
          <input id="lokasi" class="swal2-input" placeholder="Masukkan lokasi">
        </div>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Simpan',
    cancelButtonText: 'Batal',
    customClass: {
      confirmButton: 'swal2-confirm swal2-styled',
      cancelButton: 'swal2-cancel swal2-styled'
    },
    focusConfirm: false,
    preConfirm: () => {
      const nama = document.getElementById('nama').value.trim();
      const kontak = document.getElementById('kontak').value.trim();
      const lokasi = document.getElementById('lokasi').value.trim();
      if (!nama || !kontak || !lokasi) {
        Swal.showValidationMessage('Semua field harus diisi');
        return false;
      }
      return { nama, kontak, lokasi };
    }
  }).then(res => {
    if (res.isConfirmed) {
      const { nama, kontak, lokasi } = res.value;
      const key = toSlug(nama);
      const updates = {};
      updates[`daftar_perumahan/${key}`] = nama;
      updates[`perumahan/${key}/info`] = { kontak, lokasi, nama };
      updates[`perumahan/${key}/buzzers`] = {
        main: { priority: 'off', state: 'off' },
        buzzer_utama: { priority: 'off', state: 'off' }
      };
      updates[`perumahan/${key}/monitor`] = {};
      updates[`perumahan/${key}/users`] = {};
      update(ref(db), updates).then(() => {
        Swal.fire('Sukses', 'Data berhasil ditambahkan', 'success');
      });
    }
  });
};

window.openEditModal = (key, nama, kontak, lokasi) => {
  Swal.fire({
    title: 'Edit Data Perumahan',
    html: `
      
      <div class="form-wrapper">
        <div class="form-group" style="margin-top: 13px;">
          <label for="nama">Nama Perumahan</label>
          <input id="nama" class="swal2-input" placeholder="Masukkan nama perumahan" value="${nama}">
        </div>
        <div class="form-group">
          <label for="kontak">Kontak</label>
          <input id="kontak" class="swal2-input" placeholder="Masukkan nomor kontak" value="${kontak}">
        </div>
        <div class="form-group">
          <label for="lokasi">Lokasi</label>
          <input id="lokasi" class="swal2-input" placeholder="Masukkan lokasi" value="${lokasi}">
        </div>
      </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Simpan',
    cancelButtonText: 'Batal',
    customClass: {
      confirmButton: 'swal2-confirm swal2-styled',
      cancelButton: 'swal2-cancel swal2-styled'
    },
    focusConfirm: false,
    preConfirm: () => {
      const namaBaru = document.getElementById('nama').value.trim();
      const kontakBaru = document.getElementById('kontak').value.trim();
      const lokasiBaru = document.getElementById('lokasi').value.trim();
      if (!namaBaru || !kontakBaru || !lokasiBaru) {
        Swal.showValidationMessage('Semua field harus diisi');
        return false;
      }
      return { namaBaru, kontakBaru, lokasiBaru };
    }
  }).then(res => {
    if (res.isConfirmed) {
      const { namaBaru, kontakBaru, lokasiBaru } = res.value;
      const updates = {};
      updates[`daftar_perumahan/${key}`] = namaBaru;
      updates[`perumahan/${key}/info`] = {
        kontak: kontakBaru,
        lokasi: lokasiBaru,
        nama: namaBaru
      };
      update(ref(db), updates).then(() => {
        Swal.fire('Berhasil', 'Data berhasil diubah', 'success');
      });
    }
  });
};

    window.confirmDelete = (key, nama) => {
      Swal.fire({
        title: `Hapus ${nama}?`,
        text: "Tindakan ini tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal'
      }).then(result => {
        if (result.isConfirmed) {
          const updates = {};
          updates[`daftar_perumahan/${key}`] = null;
          updates[`perumahan/${key}`] = null;
          update(ref(db), updates).then(() => {
            Swal.fire('Terhapus!', 'Data berhasil dihapus.', 'success');
          });
        }
      });
    };
