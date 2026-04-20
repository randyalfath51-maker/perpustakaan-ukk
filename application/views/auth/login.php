<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($title) ? $title : 'Login' ?></title>
<meta name="description" content="Login ke Sistem Manajemen Perpustakaan Digital">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
<div class="auth-page">
  <div class="auth-container">

    <?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
      <i class="fas fa-exclamation-circle"></i>
      <span><?= $this->session->flashdata('error') ?></span>
    </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
      <i class="fas fa-check-circle"></i>
      <span><?= $this->session->flashdata('success') ?></span>
    </div>
    <?php endif; ?>

    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">
          <i class="fas fa-book-open"></i>
        </div>
        <h1>Perpustakaan Digital</h1>
        <p>Sistem Manajemen Perpustakaan Modern</p>
      </div>

      <form action="<?= site_url('login/process') ?>" method="POST" id="loginForm">
        <div class="form-group">
          <label class="form-label">Alamat Email</label>
          <div class="input-icon-wrap">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" id="email" class="form-control"
              placeholder="Masukkan email Anda" required autocomplete="email"
              value="<?= set_value('email') ?>">
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Password</label>
          <div class="input-icon-wrap">
            <i class="fas fa-lock input-icon"></i>
            <input type="password" name="password" id="password" class="form-control"
              placeholder="Masukkan password Anda" required autocomplete="current-password">
          </div>
        </div>

        <button type="submit" class="btn btn-primary" id="loginBtn">
          <i class="fas fa-sign-in-alt"></i>
          Masuk
        </button>
      </form>

      <div class="auth-footer">
        Belum punya akun?
        <a href="<?= site_url('register') ?>">Daftar Sekarang</a>
      </div>


  </div>
</div>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
