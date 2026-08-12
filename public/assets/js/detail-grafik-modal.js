function closeModal() {
    document.getElementById('customModal').style.display = 'none';
  }

  function openModal(title, content) {
    document.getElementById('modalTitle').innerHTML = title;
    document.getElementById('modalContent').innerHTML = content;
    document.getElementById('customModal').style.display = 'flex';
  }

  window.addEventListener('click', function (e) {
    const modal = document.getElementById('customModal');
    const modalBox = modal.querySelector('.modal');
    if (e.target === modal && !modalBox.contains(e.target)) {
      closeModal();
    }
  });

  window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeModal();
    }
  });
