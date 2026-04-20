// ==========================================
// PERPUSTAKAAN DIGITAL - MAIN JS
// ==========================================

document.addEventListener('DOMContentLoaded', function () {

  // -----------------------------------------
  // SIDEBAR TOGGLE (mobile)
  // -----------------------------------------
  const sidebar = document.getElementById('sidebar');
  const adminMain = document.getElementById('adminMain');
  const topbarMenuBtn = document.getElementById('topbarMenuBtn');
  const sidebarToggle = document.getElementById('sidebarToggle');

  function toggleSidebar() {
    if (sidebar) sidebar.classList.toggle('open');
  }

  if (topbarMenuBtn) topbarMenuBtn.addEventListener('click', toggleSidebar);
  if (sidebarToggle) sidebarToggle.addEventListener('click', toggleSidebar);

  // Close sidebar when clicking outside on mobile
  document.addEventListener('click', function (e) {
    if (sidebar && sidebar.classList.contains('open')) {
      if (!sidebar.contains(e.target) && !topbarMenuBtn?.contains(e.target)) {
        sidebar.classList.remove('open');
      }
    }
  });

  // -----------------------------------------
  // AUTO-DISMISS FLASH ALERTS
  // -----------------------------------------
  const flashAlert = document.getElementById('flashAlert');
  if (flashAlert) {
    setTimeout(() => {
      flashAlert.style.transition = 'opacity 0.5s ease';
      flashAlert.style.opacity = '0';
      setTimeout(() => flashAlert.remove(), 500);
    }, 4000);
  }

  // -----------------------------------------
  // CONFIRM DELETE MODAL
  // -----------------------------------------
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('click', function (e) {
      const msg = el.getAttribute('data-confirm') || 'Yakin ingin menghapus data ini?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // -----------------------------------------
  // TOLAK TRANSAKSI MODAL
  // -----------------------------------------
  const modalTolak = document.getElementById('modalTolak');
  document.querySelectorAll('[data-tolak-id]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const id = btn.getAttribute('data-tolak-id');
      if (modalTolak) {
        const form = modalTolak.querySelector('form');
        if (form) form.action = BASE_URL + 'admin/transaksi/tolak/' + id;
        modalTolak.classList.add('open');
      }
    });
  });

  // Modal close
  document.querySelectorAll('.modal-close, [data-modal-close]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.modal-backdrop').forEach(m => m.classList.remove('open'));
    });
  });

  // Close modal on backdrop click
  document.querySelectorAll('.modal-backdrop').forEach(function (modal) {
    modal.addEventListener('click', function (e) {
      if (e.target === modal) modal.classList.remove('open');
    });
  });

  // -----------------------------------------
  // SEARCH / FILTER AUTO SUBMIT
  // -----------------------------------------
  const autoSubmitForm = document.getElementById('filterForm');
  if (autoSubmitForm) {
    autoSubmitForm.querySelectorAll('select').forEach(function (sel) {
      sel.addEventListener('change', function () {
        autoSubmitForm.submit();
      });
    });
  }

  // -----------------------------------------
  // PREVIEW BUKU PINJAM
  // -----------------------------------------
  document.querySelectorAll('.btn-pinjam').forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      const buku_id = btn.getAttribute('data-buku-id');
      const judul   = btn.getAttribute('data-judul');
      const modal   = document.getElementById('modalPinjam');
      if (modal) {
        modal.querySelector('#pinjam_buku_id').value = buku_id;
        modal.querySelector('#pinjam_judul').textContent = judul;
        modal.classList.add('open');
      }
    });
  });

  // -----------------------------------------
  // STOK COUNTER ANIMATION
  // -----------------------------------------
  document.querySelectorAll('.stat-value').forEach(function (el) {
    const target = parseInt(el.textContent.replace(/[^0-9]/g, ''));
    if (!isNaN(target) && target > 0) {
      let current = 0;
      const step = Math.ceil(target / 30);
      const interval = setInterval(function () {
        current = Math.min(current + step, target);
        el.textContent = current.toLocaleString('id-ID');
        if (current >= target) clearInterval(interval);
      }, 30);
    }
  });

  // -----------------------------------------
  // TABLE ROW CLICK (optional highlight)
  // -----------------------------------------
  document.querySelectorAll('.table-clickable tbody tr').forEach(function (row) {
    row.style.cursor = 'pointer';
    row.addEventListener('click', function () {
      const link = row.querySelector('a[data-row-link]');
      if (link) window.location.href = link.href;
    });
  });

});

// BASE_URL helper (set in layout via inline script)
var BASE_URL = typeof BASE_URL !== 'undefined' ? BASE_URL : '/perpus-ci3/index.php/';
