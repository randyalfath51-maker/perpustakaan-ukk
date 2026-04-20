<?php
$current_uri = $this->uri->uri_string();
function is_active($path) {
    global $current_uri;
    return (strpos($current_uri, $path) !== false) ? 'active' : '';
}
?>
<!-- ADMIN SIDEBAR -->
<div class="admin-sidebar" id="sidebar">
  <div class="sidebar-header">
    <div class="sidebar-logo">
      <i class="fas fa-book-reader"></i>
      <span class="sidebar-title">LibraryPro</span>
    </div>
    <button class="sidebar-toggle-btn" id="sidebarToggle">
      <i class="fas fa-bars"></i>
    </button>
  </div>

  <div class="sidebar-user">
    <div class="sidebar-avatar"><i class="fas fa-user-shield"></i></div>
    <div class="sidebar-user-info">
      <span class="sidebar-user-name"><?= $session_user['email'] ?></span>
      <span class="sidebar-user-role">Administrator</span>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="nav-section-title">MENU UTAMA</div>

    <a href="<?= site_url('admin/dashboard') ?>" class="sidebar-link <?= is_active('admin/dashboard') ?>">
      <i class="fas fa-tachometer-alt"></i>
      <span>Dashboard</span>
    </a>

    <div class="nav-section-title">MANAJEMEN</div>

    <a href="<?= site_url('admin/anggota') ?>" class="sidebar-link <?= is_active('admin/anggota') ?>">
      <i class="fas fa-users"></i>
      <span>Kelola Anggota</span>
    </a>

    <a href="<?= site_url('admin/kategori') ?>" class="sidebar-link <?= is_active('admin/kategori') ?>">
      <i class="fas fa-tags"></i>
      <span>Kelola Kategori</span>
    </a>

    <a href="<?= site_url('admin/buku') ?>" class="sidebar-link <?= is_active('admin/buku') ?>">
      <i class="fas fa-book"></i>
      <span>Kelola Buku</span>
    </a>

    <a href="<?= site_url('admin/transaksi') ?>" class="sidebar-link <?= is_active('admin/transaksi') ?>">
      <i class="fas fa-exchange-alt"></i>
      <span>Kelola Transaksi</span>
    </a>

    <div class="nav-section-title">LAPORAN</div>

    <a href="<?= site_url('admin/laporan') ?>" class="sidebar-link <?= is_active('admin/laporan') ?>">
      <i class="fas fa-chart-bar"></i>
      <span>Cetak Laporan</span>
    </a>

    <div class="nav-section-title">AKUN</div>

    <a href="<?= site_url('logout') ?>" class="sidebar-link logout-link">
      <i class="fas fa-sign-out-alt"></i>
      <span>Logout</span>
    </a>
  </nav>
</div>

<!-- ADMIN MAIN CONTENT -->
<div class="admin-main" id="adminMain">
  <!-- TOP BAR -->
  <div class="admin-topbar">
    <div class="topbar-left">
      <button class="topbar-menu-btn" id="topbarMenuBtn">
        <i class="fas fa-bars"></i>
      </button>
      <div class="breadcrumb-nav">
        <span><?= isset($title) ? $title : 'Dashboard' ?></span>
      </div>
    </div>
    <div class="topbar-right">
      <div class="topbar-date">
        <i class="fas fa-calendar-alt"></i>
        <span><?= date('d F Y') ?></span>
      </div>
      <a href="<?= site_url('logout') ?>" class="topbar-logout-btn">
        <i class="fas fa-sign-out-alt"></i>
      </a>
    </div>
  </div>

  <!-- FLASH MESSAGES -->
  <?php if ($this->session->flashdata('success')): ?>
  <div class="alert alert-success" id="flashAlert">
    <i class="fas fa-check-circle"></i>
    <span><?= $this->session->flashdata('success') ?></span>
    <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
  </div>
  <?php endif; ?>

  <?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger" id="flashAlert">
    <i class="fas fa-exclamation-circle"></i>
    <span><?= $this->session->flashdata('error') ?></span>
    <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
  </div>
  <?php endif; ?>

  <div class="admin-content-wrapper">
