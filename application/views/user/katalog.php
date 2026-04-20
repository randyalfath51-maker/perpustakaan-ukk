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

<!-- HERO BANNER -->
<div style="background: var(--grad-primary); border-radius: var(--radius-lg); padding: 32px; margin-bottom: 28px; position:relative; overflow:hidden;">
  <div style="position:absolute; right: -20px; top:-20px; width:200px; height:200px; background:rgba(255,255,255,.05); border-radius:50%;"></div>
  <div style="position:absolute; right: 60px; bottom:-40px; width:140px; height:140px; background:rgba(255,255,255,.05); border-radius:50%;"></div>
  <div style="position:relative; z-index:1;">
    <h1 style="font-size:26px; font-weight:800; color:#fff; margin-bottom:6px;">
      <i class="fas fa-book-open"></i> Katalog Buku
    </h1>
    <p style="color:rgba(255,255,255,.85); font-size:14px; margin-bottom:0;">
      Temukan buku yang ingin kamu pinjam. Tersedia <?= count($buku) ?> koleksi.
    </p>
  </div>
</div>

<?php if ($anggota): ?>
<!-- PESAN JIKA BELUM PUNYA ANGGOTA -->
<?php else: ?>
<div class="alert alert-warning">
  <i class="fas fa-exclamation-triangle"></i>
  <span>
    Anda belum mengisi data diri. Silakan
    <a href="<?= site_url('profile') ?>" style="color:#fcd34d; font-weight:700;">lengkapi profil</a>
    terlebih dahulu sebelum meminjam buku.
  </span>
</div>
<?php endif; ?>

<!-- FILTER & SEARCH -->
<form action="<?= site_url('user/katalog') ?>" method="GET" class="filter-bar">
  <div class="filter-group" style="flex:2;">
    <label class="filter-label">🔍 Cari Buku</label>
    <div class="input-icon-wrap">
      <i class="fas fa-search input-icon"></i>
      <input type="text" name="search" class="filter-control" style="padding-left:40px;"
        placeholder="Cari judul, pengarang, atau kode buku..."
        value="<?= isset($filters['search']) ? $filters['search'] : '' ?>">
    </div>
  </div>
  <div class="filter-group" style="max-width:200px;">
    <label class="filter-label">Kategori</label>
    <select name="kategori_id" class="filter-control" onchange="this.form.submit()">
      <option value="">Semua Kategori</option>
      <?php foreach ($kategori as $k): ?>
      <option value="<?= $k->id ?>" <?= (isset($filters['kategori_id']) && $filters['kategori_id'] == $k->id) ? 'selected' : '' ?>>
        <?= $k->nama_kategori ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filter-group" style="max-width:180px;">
    <label class="filter-label">Ketersediaan</label>
    <select name="tersedia" class="filter-control" onchange="this.form.submit()">
      <option value="">Semua</option>
      <option value="1" <?= (isset($filters['tersedia']) && $filters['tersedia'] == 1) ? 'selected' : '' ?>>Tersedia Saja</option>
    </select>
  </div>
  <div class="filter-actions">
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
    <a href="<?= site_url('user/katalog') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-redo"></i></a>
  </div>
</form>

<!-- BUKU GRID -->
<?php if ($buku): ?>
<div style="margin-bottom: 12px; font-size:13px; color:var(--text-muted);">
  Menampilkan <strong style="color:var(--text-primary);"><?= count($buku) ?></strong> buku
</div>
<div class="buku-grid">
  <?php foreach ($buku as $b): ?>
  <div class="buku-card animate-in" onclick="window.location='<?= site_url('user/buku/' . $b->id) ?>'">
    <div class="buku-card-cover">
      <i class="fas fa-book"></i>
      <?php if ($b->stok_tersedia > 0): ?>
        <span class="buku-stok-badge badge-success buku-stok-badge" style="background:rgba(34,197,94,.9); color:#fff;">
          <?= $b->stok_tersedia ?> tersedia
        </span>
      <?php else: ?>
        <span class="buku-stok-badge badge-danger buku-stok-badge" style="background:rgba(239,68,68,.9); color:#fff;">
          Habis
        </span>
      <?php endif; ?>
    </div>
    <div class="buku-card-body">
      <div class="buku-judul"><?= $b->judul ?></div>
      <div class="buku-pengarang"><i class="fas fa-user-pen"></i> <?= $b->pengarang ?></div>
      <?php if ($b->nama_kategori): ?>
      <div class="buku-kategori"><i class="fas fa-tag"></i> <?= $b->nama_kategori ?></div>
      <?php endif; ?>
    </div>
    <div class="buku-card-footer">
      <a href="<?= site_url('user/buku/' . $b->id) ?>"
        class="btn btn-primary btn-sm w-100"
        onclick="event.stopPropagation();">
        <?= $b->stok_tersedia > 0 ? '<i class="fas fa-book-open"></i> Lihat Detail' : '<i class="fas fa-eye"></i> Lihat Detail' ?>
      </a>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<?php else: ?>
<div class="empty-state">
  <i class="fas fa-search"></i>
  <h3>Buku Tidak Ditemukan</h3>
  <p>Tidak ada buku yang sesuai dengan pencarian Anda. Coba kata kunci lain.</p>
  <a href="<?= site_url('user/katalog') ?>" class="btn btn-secondary mt-3">
    <i class="fas fa-redo"></i> Reset Pencarian
  </a>
</div>
<?php endif; ?>

<!-- MODAL PINJAM -->
<div class="modal-backdrop" id="modalPinjam">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-book-open" style="color:var(--primary-light);"></i> Ajukan Pinjaman</div>
      <button class="modal-close" data-modal-close><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="<?= site_url('user/transaksi/ajukan') ?>">
      <input type="hidden" name="buku_id" id="pinjam_buku_id" value="">
      <div class="modal-body">
        <div style="text-align:center; padding:16px 0;">
          <div style="width:56px; height:56px; background:var(--grad-primary); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:22px; color:#fff; margin-bottom:12px;">
            <i class="fas fa-book"></i>
          </div>
          <div style="font-size:16px; font-weight:700; margin-bottom:4px;" id="pinjam_judul"></div>
          <div style="font-size:12px; color:var(--text-muted);">Durasi peminjaman: <strong style="color:var(--primary-light);">7 hari</strong></div>
        </div>
        <div class="alert alert-info" style="margin:0;">
          <i class="fas fa-info-circle"></i>
          Denda keterlambatan: <strong>Rp 2.000 / hari</strong> setelah jatuh tempo.
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-paper-plane"></i> Kirim Pengajuan</button>
      </div>
    </form>
  </div>
</div>
