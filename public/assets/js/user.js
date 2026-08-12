import { initializeApp } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-app.js";
    import { getDatabase, ref, onValue, push, set } from "https://www.gstatic.com/firebasejs/12.0.0/firebase-database.js";

    const firebaseConfig = window.FIREBASE_CONFIG;

    const app = initializeApp(firebaseConfig);
    const db = getDatabase(app);

    // Elemen DOM
    const cardContainer = document.getElementById("cardContainer");
    const perumahanFilter = document.getElementById("perumahanFilter");
    const roleFilter = document.getElementById("roleFilter");
    const searchInput = document.getElementById("searchInput");

    const addUserModal = document.getElementById("addUserModal");
    const openAddUserModal = document.getElementById("openAddUserModal");
    const closeModal = document.getElementById("closeModal");
    const cancelBtn = document.getElementById("cancelBtn");
    const saveUserBtn = document.getElementById("saveUserBtn");

    const perumahanSelect = document.getElementById("perumahanSelect");
    const userNameInput = document.getElementById("userName");
    const houseNumberInput = document.getElementById("houseNumber");
    const passwordInput = document.getElementById("password");
    const roleSelect = document.getElementById("roleSelect");
    const customRoleInput = document.getElementById("customRoleInput");

    let allUsers = [];
    let filteredUsers = [];
    let currentPage = 1;
    const usersPerPage = 9;

    // Ambil daftar perumahan dari /daftar_perumahan untuk dropdown
    const daftarPerumahanRef = ref(db, "daftar_perumahan");
    onValue(daftarPerumahanRef, (snapshot) => {
      const data = snapshot.val();
      perumahanSelect.innerHTML = '<option value="">--- Pilih Perumahan ---</option>';
      if (data) {
        Object.entries(data).forEach(([key, name]) => {
          const option = document.createElement("option");
          option.value = key;
          option.textContent = name;
          perumahanSelect.appendChild(option);
        });
      }
    });

    // Ambil data pengguna dari /perumahan
    const perumahanRef = ref(db, "perumahan");
    onValue(perumahanRef, (snapshot) => {
      const data = snapshot.val();
      allUsers = [];
      const perumahanNames = new Set();

      if (data) {
        Object.entries(data).forEach(([perumahanKey, perumahanData]) => {
          const users = perumahanData.users || {};
          const perumahanName = perumahanData.info?.nama || perumahanKey;

          Object.entries(users).forEach(([userId, userInfo]) => {
            allUsers.push({
              ...userInfo,
              perumahanKey,
              perumahanName
            });
            perumahanNames.add(perumahanName);
          });
        });
      }

      populatePerumahanOptions(Array.from(perumahanNames));
      applyFilters();
    });

    function populatePerumahanOptions(names) {
      perumahanFilter.innerHTML = `<option value="">Semua Perumahan</option>`;
      names.forEach(name => {
        const option = document.createElement("option");
        option.value = name;
        option.textContent = name;
        perumahanFilter.appendChild(option);
      });
    }

    // Render Kartu
    function renderCards(users) {
      cardContainer.innerHTML = "";
      if (users.length === 0) {
        cardContainer.innerHTML = `
          <div style="grid-column: 1 / -1; text-align: center; color: #888; padding: 20px;">
            <i class="fas fa-user-slash" style="font-size: 48px; margin-bottom: 12px; opacity: 0.5;"></i>
            <p>Tidak ada data pengguna.</p>
          </div>`;
        return;
      }

      users.forEach((user, index) => {
        const card = document.createElement("div");
        card.className = "user-card";

        if ((user.role || '').toUpperCase() === 'ADMIN') {
          card.classList.add('admin-card');
        } else if ((user.role || '').toUpperCase() === 'USER') {
          card.classList.add('user-card-role');
        }

        card.innerHTML = `
          <div style="font-weight: bold; font-size: 1.1rem; margin-bottom: 6px;">
            ${index + 1}. ${user.name || '-'}
          </div>
          <div style="margin-bottom: 4px;">
            <i class="fas fa-home"></i>
            <span>No. Rumah: <strong>${user.houseNumber || '-'}</strong></span>
          </div>
          <div style="margin-bottom: 4px;">
            <i class="fas fa-phone"></i>
            <span>No. HP: <strong>${user.phoneNumber || '-'}</strong></span>
          </div>
          <div style="margin-bottom: 4px;">
            <i class="fas fa-lock"></i>
            <span>Password: <strong>${user.password || '-'}</strong></span>
          </div>
          <div style="margin-bottom: 4px;">
            <i class="fas fa-user-tag"></i>
            <span class="role-badge ${user.role?.toLowerCase() || 'unknown'}">
              ${user.role === 'admin' ? 'ADMIN / SATPAM' : 'USER'}
            </span>
          </div>
          <div>
            <i class="fas fa-building"></i>
            <span>${user.perumahanName || '-'}</span>
          </div>
        `;

        cardContainer.appendChild(card);
      });
    }

    // Filter Data
    function applyFilters() {
      const role = (roleFilter.value || "").trim().toLowerCase();
      const perumahan = (perumahanFilter.value || "").trim().toLowerCase();
      const keyword = (searchInput.value || "").trim().toLowerCase();

      filteredUsers = allUsers.filter(user => {
        const userRole = (user.role || "").toLowerCase();
        const userPerumahan = (user.perumahanName || "").toLowerCase();
        const userName = (user.name || "").toLowerCase();
        const userHouseNumber = (user.houseNumber || "").toString().toLowerCase();

        return (
          (!role || userRole === role) &&
          (!perumahan || userPerumahan === perumahan) &&
          (keyword === "" || userName.includes(keyword) || userHouseNumber.includes(keyword))
        );
      });

      currentPage = 1;
      updatePagination();
    }

    function updatePagination() {
      const startIndex = (currentPage - 1) * usersPerPage;
      const endIndex = Math.min(startIndex + usersPerPage, filteredUsers.length);
      const paginatedUsers = filteredUsers.slice(startIndex, endIndex);

      renderCards(paginatedUsers);

      const paginationInfo = document.getElementById("paginationInfo");
      paginationInfo.textContent = `Menampilkan ${filteredUsers.length === 0 ? 0 : startIndex + 1} - ${endIndex} dari ${filteredUsers.length} data`;

      document.getElementById("prevPage").disabled = currentPage === 1;
      document.getElementById("nextPage").disabled = endIndex >= filteredUsers.length;
    }

    // Modal Logic
    openAddUserModal.addEventListener("click", () => {
      addUserModal.style.display = "flex";
    });

    [closeModal, cancelBtn].forEach(btn => {
      btn.addEventListener("click", () => {
        addUserModal.style.display = "none";
        resetForm();
      });
    });

    window.addEventListener("click", (e) => {
      if (e.target === addUserModal) {
        addUserModal.style.display = "none";
        resetForm();
      }
    });

    roleSelect.addEventListener("change", () => {
      if (roleSelect.value === "custom") {
        customRoleInput.style.display = "block";
      } else {
        customRoleInput.style.display = "none";
      }
    });

    function resetForm() {
      perumahanSelect.value = "";
      userNameInput.value = "";
      houseNumberInput.value = "";
      passwordInput.value = "";
      roleSelect.value = "user";
      customRoleInput.style.display = "none";
      customRoleInput.value = "";
    }

    // Simpan User ke Firebase
    saveUserBtn.addEventListener("click", async () => {
      const perumahanKey = perumahanSelect.value;
      const name = userNameInput.value.trim();
      const houseNumber = houseNumberInput.value.trim();
      const password = passwordInput.value.trim();
      const roleOption = roleSelect.value;
      const customRole = customRoleInput.value.trim();

      if (!perumahanKey || !name || !houseNumber || !password) {
        alert("Semua field wajib diisi!");
        return;
      }

      const role = roleOption === "custom" ? customRole || "custom" : roleOption;

      try {
        const newUserRef = push(ref(db, `perumahan/${perumahanKey}/users`));
        await set(newUserRef, {
          coverImage: "",
          houseNumber,
          name,
          note: "",
          password,
          phoneNumber: "",
          profileImage: "",
          role: role.toLowerCase()
        });

        alert("User berhasil ditambahkan!");
        addUserModal.style.display = "none";
        resetForm();

        // Refresh data
        const snapshot = await onValue(perumahanRef, () => {}); // Re-fetch
      } catch (error) {
        console.error("Error adding user: ", error);
        alert("Gagal menambahkan user.");
      }
    });

    // Event Listeners
    roleFilter.addEventListener("change", applyFilters);
    perumahanFilter.addEventListener("change", applyFilters);
    searchInput.addEventListener("input", applyFilters);

    document.getElementById("prevPage").addEventListener("click", () => {
      if (currentPage > 1) {
        currentPage--;
        updatePagination();
      }
    });

    document.getElementById("nextPage").addEventListener("click", () => {
      if (currentPage * usersPerPage < filteredUsers.length) {
        currentPage++;
        updatePagination();
      }
    });
