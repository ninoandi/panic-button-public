const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("sidebarOverlay");
    const mainContent = document.getElementById("mainContent");

    function toggleSidebar() {
      sidebar.classList.toggle("open");
      overlay.classList.toggle("show");
      if (window.innerWidth > 800) {
        mainContent.classList.toggle("sidebar-open");
      }
    }

    function closeSidebar() {
      sidebar.classList.remove("open");
      overlay.classList.remove("show");
      mainContent.classList.remove("sidebar-open");
    }

    window.addEventListener("resize", () => {
      if (window.innerWidth > 800 && sidebar.classList.contains("open")) {
        mainContent.classList.add("sidebar-open");
      } else {
        mainContent.classList.remove("sidebar-open");
      }
    });
