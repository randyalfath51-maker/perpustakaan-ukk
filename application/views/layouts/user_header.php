<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($title) ? $title : 'Perpustakaan Digital' ?></title>
<meta name="description" content="Sistem Manajemen Perpustakaan Digital - Temukan dan pinjam buku favoritmu">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body class="user-body">
<!-- USER NAVBAR -->
<nav class="user-navbar">
  <div class="navbar-brand">
    <i class="fas fa-book-open"></i>
    <span>Perpustakaan Digital</span>
  </div>
  <div class="navbar-links">
    <a href="<?= site_url('user/katalog') ?>" class="nav-link <?= (strpos(current_url(), 'katalog') !== false) ? 'active' : '' ?>">
      <i class="fas fa-th-large"></i> Katalog
    </a>
    <a href="<?= site_url('user/transaksi') ?>" class="nav-link <?= (strpos(current_url(), 'transaksi') !== false) ? 'active' : '' ?>">
      <i class="fas fa-history"></i> Transaksi Saya
    </a>
  </div>
  <div class="navbar-user">
    <?php $anggota_nav = $this->Anggota_model->get_by_user_id($session_user['id']); ?>
    <div class="user-avatar-wrap">
      <div class="user-avatar-sm"><i class="fas fa-user"></i></div>
      <div class="user-info-nav">
        <span class="user-name-nav"><?= $anggota_nav ? $anggota_nav->nama_lengkap : $session_user['email'] ?></span>
        <span class="user-role-nav">Member</span>
      </div>
    </div>
    <a href="<?= site_url('profile') ?>" class="btn-nav-profile"><i class="fas fa-cog"></i></a>
    <a href="<?= site_url('logout') ?>" class="btn-nav-logout"><i class="fas fa-sign-out-alt"></i></a>
  </div>
</nav>
<div class="user-content">
