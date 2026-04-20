<?php
$status_map = [
    'menunggu'      => ['label' => 'Menunggu Persetujuan', 'class' => 'badge-warning', 'icon' => 'fa-clock', 'color' => 'warning'],
    'dipinjam'      => ['label' => 'Sedang Dipinjam',      'class' => 'badge-info',    'icon' => 'fa-book-open', 'color' => 'info'],
    'dikembalikan'  => ['label' => 'Sudah Dikembalikan',   'class' => 'badge-success', 'icon' => 'fa-check-circle', 'color' => 'success'],
    'ditolak'       => ['label' => 'Ditolak',              'class' => 'badge-danger',  'icon' => 'fa-times-circle', 'color' => 'danger'],
];
?>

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

<!-- HEADER -->
<div style="background: linear-gradient(135deg, #1e293b, #0f172a); border:1px solid var(--border); border-radius: var(--radius-lg); padding: 24px; margin-bottom: 24px;">
  <h1 style="font-size:20px; font-weight:800; margin-bottom:4px;"><i class="fas fa-history"></i> Transaksi Saya</h1>
  <p style="color:var(--text-secondary); font-size:13px;">
    Riwayat peminjaman buku atas nama <strong><?= $anggota->nama_lengkap ?></strong>
    &bull; <code style="color:var(--primary-light);"><?= $anggota->no_anggota ?></code>
  </p>
</div>

<?php if ($transaksi): ?>
<?php foreach ($transaksi as $t):
  $s = $status_map[$t->status] ?? ['label' => $t->status, 'class' => 'badge-gray', 'icon' => 'fa-question', 'color' => 'gray'];
  $late = ($t->status === 'dipinjam' && $t->tgl_kembali_rencana < date('Y-m-d'));
?>
<div class="trx-card" style="border-left: 4px solid var(--<?= $s['color'] == 'warning' ? 'warning' : ($s['color'] == 'info' ? 'info' : ($s['color'] == 'success' ? 'success' : ($s['color'] == 'danger' ? 'danger' : 'border'))) ?>);">
  <div class="trx-card-icon" style="background: rgba(<?= $s['color'] == 'warning' ? '245,158,11' : ($s['color'] == 'info' ? '6,182,212' : ($s['color'] == 'success' ? '34,197,94' : ($s['color'] == 'danger' ? '239,68,68' : '100,116,139'))) ?>,.15);">
    <i class="fas <?= $s['icon'] ?>" style="color: var(--<?= in_array($s['color'], ['warning','info','success','danger']) ? $s['color'] : 'text-muted' ?>);"></i>
  </div>
  <div class="trx-card-body">
    <div class="trx-kode"><?= $t->kode_transaksi ?></div>
    <div class="trx-judul"><?= $t->judul_buku ?></div>
    <div class="trx-meta">
      <span><i class="fas fa-calendar-plus"></i> Pinjam: <?= date('d M Y', strtotime($t->tgl_pinjam)) ?></span>
      <span><i class="fas fa-calendar-check"></i> Kembali: <?= date('d M Y', strtotime($t->tgl_kembali_rencana)) ?></span>
      <?php if ($t->tgl_kembali_aktual): ?>
        <span><i class="fas fa-check"></i> Aktual: <?= date('d M Y', strtotime($t->tgl_kembali_aktual)) ?></span>
      <?php endif; ?>
    </div>
    <?php if ($late): ?>
    <div class="trx-denda"><i class="fas fa-exclamation-triangle"></i> TERLAMBAT! Denda berjalan.</div>
    <?php endif; ?>
    <?php if ($t->denda > 0): ?>
    <div class="trx-denda">
      <i class="fas fa-money-bill-wave"></i> Denda: Rp <?= number_format($t->denda, 0, ',', '.') ?>
      <?php if ($t->status_denda === 'sudah_bayar'): ?>
        <span class="badge badge-success" style="margin-left:6px; font-size:10px;">Lunas</span>
      <?php else: ?>
        <span class="badge badge-danger" style="margin-left:6px; font-size:10px;">Belum Bayar</span>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>
  <div style="display:flex; flex-direction:column; align-items:flex-end; gap:8px; flex-shrink:0;">
    <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
    <a href="<?= site_url('user/transaksi/detail/' . $t->id) ?>" class="btn btn-secondary btn-xs">
      <i class="fas fa-eye"></i> Detail
    </a>
  </div>
</div>
<?php endforeach; ?>

<?php else: ?>
<div class="empty-state" style="margin-top:40px;">
  <i class="fas fa-exchange-alt"></i>
  <h3>Belum Ada Transaksi</h3>
  <p>Anda belum pernah meminjam buku. Yuk mulai pinjam sekarang!</p>
  <a href="<?= site_url('user/katalog') ?>" class="btn btn-primary mt-3">
    <i class="fas fa-book-open"></i> Lihat Katalog
  </a>
</div>
<?php endif; ?>
