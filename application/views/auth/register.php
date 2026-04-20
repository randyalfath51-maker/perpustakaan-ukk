<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($title) ? $title : 'Daftar Akun' ?></title>
<meta name="description" content="Daftar akun baru di Perpustakaan Digital">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="auth-page">
  <div class="auth-container" style="max-width:500px;">

    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
      <i class="fas fa-exclamation-circle"></i>
      <span><?= $this->session->flashdata('error') ?></span>
    </div>
    <?php endif; ?>

    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">
          <i class="fas fa-user-plus"></i>
        </div>
        <h1>Buat Akun Baru</h1>
        <p>Bergabung dengan Perpustakaan Digital kami</p>
      </div>

      <form action="<?= site_url('register/process') ?>" method="POST" id="registerForm">
        <div class="form-group">
          <label class="form-label">Alamat Email</label>
          <div class="input-icon-wrap">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" id="reg_email" class="form-control"
              placeholder="contoh@gmail.com" required autocomplete="email">
          </div>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Password</label>
            <div class="input-icon-wrap">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" name="password" id="reg_pass" class="form-control"
                placeholder="Min. 6 karakter" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password</label>
            <div class="input-icon-wrap">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" name="confirm_password" id="reg_confirm" class="form-control"
                placeholder="Ulangi password" required>
            </div>
          </div>
        </div>

        <div style="margin-bottom: 20px; padding: 14px; background: rgba(6,182,212,.08); border: 1px solid rgba(6,182,212,.2); border-radius: 8px; font-size: 13px; color: var(--text-secondary);">
          <i class="fas fa-info-circle" style="color: #67e8f9;"></i>
          Setelah mendaftar, Anda akan diminta mengisi data diri (nama, kelas, no. HP, alamat).
        </div>

        <button type="submit" class="btn btn-primary" id="registerBtn">
          <i class="fas fa-user-plus"></i>
          Daftar Sekarang
        </button>
      </form>

      <div class="auth-footer">
        Sudah punya akun?
        <a href="<?= site_url('login') ?>">Masuk di sini</a>
      </div>
    </div>
  </div>
</div>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<script>
document.getElementById('registerForm').addEventListener('submit', function(e) {
  const pass    = document.getElementById('reg_pass').value;
  const confirm = document.getElementById('reg_confirm').value;
  if (pass !== confirm) {
    e.preventDefault();
    alert('Konfirmasi password tidak cocok!');
    return;
  }
  if (pass.length < 6) {
    e.preventDefault();
    alert('Password minimal 6 karakter!');
    return;
  }
});
</script>
</body>
</html>
