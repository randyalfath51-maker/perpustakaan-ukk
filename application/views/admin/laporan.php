<!-- LAPORAN -->
<div class="page-header">
  <div>
    <div class="page-title"><i class="fas fa-chart-bar" style="color:var(--primary-light);"></i> Laporan Transaksi</div>
    <div class="page-subtitle">Rekap dan cetak laporan peminjaman buku</div>
  </div>
</div>

<!-- FILTER -->
<form action="<?= site_url('admin/laporan') ?>" method="GET" class="filter-bar">
  <div class="filter-group" style="max-width:180px;">
    <label class="filter-label">Dari Tanggal</label>
    <input type="date" name="tgl_dari" class="filter-control" value="<?= $filters['tgl_dari'] ?>">
  </div>
  <div class="filter-group" style="max-width:180px;">
    <label class="filter-label">Sampai Tanggal</label>
    <input type="date" name="tgl_sampai" class="filter-control" value="<?= $filters['tgl_sampai'] ?>">
  </div>
  <div class="filter-group" style="max-width:180px;">
    <label class="filter-label">Status</label>
    <select name="status" class="filter-control">
      <option value="">Semua Status</option>
      <option value="menunggu"     <?= ($filters['status'] == 'menunggu')     ? 'selected' : '' ?>>Menunggu</option>
      <option value="dipinjam"     <?= ($filters['status'] == 'dipinjam')     ? 'selected' : '' ?>>Dipinjam</option>
      <option value="dikembalikan" <?= ($filters['status'] == 'dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
      <option value="ditolak"      <?= ($filters['status'] == 'ditolak')      ? 'selected' : '' ?>>Ditolak</option>
    </select>
  </div>
  <div class="filter-actions">
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
    <a href="<?= site_url('admin/laporan') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-redo"></i></a>
    <a href="<?= site_url('admin/laporan/cetak?' . http_build_query($filters)) ?>"
      target="_blank" class="btn btn-success btn-sm">
      <i class="fas fa-print"></i> Cetak PDF
    </a>
  </div>
</form>

<!-- REKAP STATS -->
<div class="stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom:20px;">
  <div class="stat-card primary">
    <div class="stat-icon primary"><i class="fas fa-exchange-alt"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $rekap['total_transaksi'] ?></div>
      <div class="stat-label">Total Transaksi</div>
    </div>
  </div>
  <div class="stat-card info">
    <div class="stat-icon info"><i class="fas fa-book-open"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $rekap['total_dipinjam'] ?></div>
      <div class="stat-label">Sedang Dipinjam</div>
    </div>
  </div>
  <div class="stat-card success">
    <div class="stat-icon success"><i class="fas fa-check-circle"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $rekap['total_dikembalikan'] ?></div>
      <div class="stat-label">Sudah Dikembalikan</div>
    </div>
  </div>
  <div class="stat-card warning">
    <div class="stat-icon warning"><i class="fas fa-money-bill-wave"></i></div>
    <div class="stat-info">
      <div class="stat-value" style="font-size:16px;">Rp<?= number_format($rekap['total_denda'], 0, ',', '.') ?></div>
      <div class="stat-label">Total Denda Terkumpul</div>
    </div>
  </div>
</div>

<!-- TABLE LAPORAN -->
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-table"></i> Data Transaksi</div>
    <div class="d-flex align-center gap-2">
      <span class="data-count"><?= count($transaksi) ?> transaksi</span>
      <span style="color:var(--text-muted); font-size:12px;">
        <?= date('d M Y', strtotime($filters['tgl_dari'])) ?> - <?= date('d M Y', strtotime($filters['tgl_sampai'])) ?>
      </span>
    </div>
  </div>
  <?php
    $status_map = [
        'menunggu'     => ['label' => 'Menunggu',     'class' => 'badge-warning'],
        'dipinjam'     => ['label' => 'Dipinjam',     'class' => 'badge-info'],
        'dikembalikan' => ['label' => 'Dikembalikan', 'class' => 'badge-success'],
        'ditolak'      => ['label' => 'Ditolak',      'class' => 'badge-danger'],
    ];
  ?>
  <?php if ($transaksi): ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>#</th><th>Kode</th><th>Anggota</th><th>Buku</th>
          <th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th><th>Status Denda</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($transaksi as $t):
          $s = $status_map[$t->status] ?? ['label' => $t->status, 'class' => 'badge-gray'];
        ?>
        <tr>
          <td><?= $no++ ?></td>
          <td style="font-size:11px;"><code style="color:var(--primary-light);"><?= $t->kode_transaksi ?></code></td>
          <td>
            <div style="font-weight:600; font-size:13px;"><?= $t->nama_lengkap ?></div>
            <div style="font-size:10px; color:var(--text-muted);"><?= $t->no_anggota ?></div>
          </td>
          <td style="font-size:13px; max-width:150px;"><?= $t->judul_buku ?></td>
          <td style="font-size:12px;"><?= date('d/m/Y', strtotime($t->tgl_pinjam)) ?></td>
          <td style="font-size:12px;">
            <?= date('d/m/Y', strtotime($t->tgl_kembali_rencana)) ?>
            <?php if ($t->tgl_kembali_aktual): ?>
            <br><small style="color:#4ade80;">Aktual: <?= date('d/m/Y', strtotime($t->tgl_kembali_aktual)) ?></small>
            <?php endif; ?>
          </td>
          <td><span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span></td>
          <td>
            <?php if ($t->denda > 0): ?>
              <span style="color:#f87171; font-weight:700; font-size:12px;">Rp<?= number_format($t->denda,0,',','.') ?></span>
            <?php else: ?>-<?php endif; ?>
          </td>
          <td>
            <?php if ($t->status_denda == 'belum_bayar'): ?>
              <span class="badge badge-danger">Belum</span>
            <?php elseif ($t->status_denda == 'sudah_bayar'): ?>
              <span class="badge badge-success">Lunas</span>
            <?php else: ?>
              <span class="text-muted" style="font-size:12px;">-</span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <i class="fas fa-search"></i>
    <h3>Tidak Ada Data</h3>
    <p>Tidak ada transaksi pada periode yang dipilih.</p>
  </div>
  <?php endif; ?>
</div>

</div><!-- close admin-content-wrapper -->
