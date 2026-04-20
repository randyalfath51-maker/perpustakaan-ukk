<?php
$t = $transaksi;
$status_map = [
    'menunggu'      => ['label' => 'Menunggu Persetujuan', 'class' => 'badge-warning'],
    'dipinjam'      => ['label' => 'Sedang Dipinjam',      'class' => 'badge-info'],
    'dikembalikan'  => ['label' => 'Sudah Dikembalikan',   'class' => 'badge-success'],
    'ditolak'       => ['label' => 'Ditolak',              'class' => 'badge-danger'],
];
$s = $status_map[$t->status] ?? ['label' => $t->status, 'class' => 'badge-gray'];
?>

<div style="margin-bottom: 16px;">
  <a href="<?= site_url('user/transaksi') ?>" style="color:var(--text-secondary); font-size:13px; display:inline-flex; align-items:center; gap:8px;">
    <i class="fas fa-arrow-left"></i> Kembali ke Transaksi
  </a>
</div>

<div class="card" style="max-width:700px;">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-file-alt"></i> Detail Transaksi</div>
    <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
  </div>
  <div class="card-body">
    <div style="text-align:center; padding:20px 0; border-bottom: 1px solid var(--border); margin-bottom: 20px;">
      <code style="color:var(--primary-light); font-size:18px; font-weight:700;"><?= $t->kode_transaksi ?></code>
      <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Kode Transaksi</div>
    </div>

    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
      <div>
        <div class="form-label">Judul Buku</div>
        <div style="font-weight:700; font-size:15px;"><?= $t->judul_buku ?></div>
        <div style="font-size:12px; color:var(--text-muted);"><?= $t->pengarang ?></div>
        <div style="font-size:11px;"><code><?= $t->kode_buku ?></code></div>
      </div>
      <div>
        <div class="form-label">Status</div>
        <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
      </div>
      <div>
        <div class="form-label"><i class="fas fa-calendar-plus"></i> Tanggal Pinjam</div>
        <div style="font-weight:600;"><?= date('d F Y', strtotime($t->tgl_pinjam)) ?></div>
      </div>
      <div>
        <div class="form-label"><i class="fas fa-calendar-times"></i> Tenggat Kembali</div>
        <div style="font-weight:600; color:#fcd34d;"><?= date('d F Y', strtotime($t->tgl_kembali_rencana)) ?></div>
        <?php if ($t->status === 'dipinjam' && $t->tgl_kembali_rencana < date('Y-m-d')): ?>
          <span class="badge badge-danger" style="margin-top:4px; font-size:10px;"><i class="fas fa-exclamation"></i> TERLAMBAT</span>
        <?php endif; ?>
      </div>
      <?php if ($t->tgl_kembali_aktual): ?>
      <div>
        <div class="form-label"><i class="fas fa-calendar-check"></i> Tgl. Dikembalikan</div>
        <div style="font-weight:600; color:#4ade80;"><?= date('d F Y', strtotime($t->tgl_kembali_aktual)) ?></div>
      </div>
      <?php endif; ?>
      <?php if ($t->catatan): ?>
      <div style="grid-column:1/-1;">
        <div class="form-label">Catatan Admin</div>
        <div class="alert alert-warning" style="margin:0; font-size:13px;"><?= $t->catatan ?></div>
      </div>
      <?php endif; ?>
    </div>

    <?php if ($t->denda > 0): ?>
    <div style="margin-top:20px; padding:16px; background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.2); border-radius:10px;">
      <div style="display:flex; justify-content:space-between; align-items:center;">
        <div>
          <div style="font-size:12px; color:var(--text-muted);">Total Denda</div>
          <div style="font-size:24px; font-weight:800; color:#f87171;">Rp <?= number_format($t->denda, 0, ',', '.') ?></div>
        </div>
        <div>
          <?php if ($t->status_denda === 'belum_bayar'): ?>
            <span class="badge badge-danger"><i class="fas fa-exclamation-circle"></i> Belum Dibayar</span>
            <div style="font-size:11px; color:var(--text-muted); margin-top:6px; text-align:right;">Bayar ke petugas perpustakaan</div>
          <?php elseif ($t->status_denda === 'sudah_bayar'): ?>
            <span class="badge badge-success"><i class="fas fa-check-circle"></i> Sudah Lunas</span>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endif; ?>
  </div>
</div>
