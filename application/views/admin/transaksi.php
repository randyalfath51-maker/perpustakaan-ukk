<?php
$status_map = [
    'menunggu'      => ['label' => 'Menunggu',     'class' => 'badge-warning'],
    'dipinjam'      => ['label' => 'Dipinjam',     'class' => 'badge-info'],
    'dikembalikan'  => ['label' => 'Dikembalikan', 'class' => 'badge-success'],
    'ditolak'       => ['label' => 'Ditolak',      'class' => 'badge-danger'],
];
$denda_map = [
    'tidak_ada'   => ['label' => '-',           'class' => 'badge-gray'],
    'belum_bayar' => ['label' => 'Belum Bayar', 'class' => 'badge-danger'],
    'sudah_bayar' => ['label' => 'Lunas',       'class' => 'badge-success'],
];
?>
<script>var BASE_URL = '<?= base_url() ?>';</script>

<!-- PAGE HEADER -->
<div class="page-header">
  <div>
    <div class="page-title"><i class="fas fa-exchange-alt" style="color:var(--primary-light);"></i> Kelola Transaksi</div>
    <div class="page-subtitle">Manajemen peminjaman dan pengembalian buku</div>
  </div>
  <a href="<?= site_url('admin/transaksi/hitung_denda') ?>" class="btn btn-warning btn-sm"
    data-confirm="Hitung ulang denda semua transaksi terlambat?">
    <i class="fas fa-calculator"></i> Hitung Denda Otomatis
  </a>
</div>

<!-- FILTER -->
<form action="<?= site_url('admin/transaksi') ?>" method="GET" id="filterForm" class="filter-bar">
  <div class="filter-group">
    <label class="filter-label">Cari</label>
    <input type="text" name="search" class="filter-control" placeholder="Kode / nama / judul buku..."
      value="<?= isset($filters['search']) ? $filters['search'] : '' ?>">
  </div>
  <div class="filter-group" style="max-width:180px;">
    <label class="filter-label">Status Pinjam</label>
    <select name="status" class="filter-control">
      <option value="">Semua Status</option>
      <option value="menunggu"     <?= ($filters['status'] == 'menunggu')     ? 'selected' : '' ?>>Menunggu</option>
      <option value="dipinjam"     <?= ($filters['status'] == 'dipinjam')     ? 'selected' : '' ?>>Dipinjam</option>
      <option value="dikembalikan" <?= ($filters['status'] == 'dikembalikan') ? 'selected' : '' ?>>Dikembalikan</option>
      <option value="ditolak"      <?= ($filters['status'] == 'ditolak')      ? 'selected' : '' ?>>Ditolak</option>
    </select>
  </div>
  <div class="filter-group" style="max-width:180px;">
    <label class="filter-label">Status Denda</label>
    <select name="status_denda" class="filter-control">
      <option value="">Semua Denda</option>
      <option value="belum_bayar" <?= ($filters['status_denda'] == 'belum_bayar') ? 'selected' : '' ?>>Belum Bayar</option>
      <option value="sudah_bayar" <?= ($filters['status_denda'] == 'sudah_bayar') ? 'selected' : '' ?>>Sudah Bayar</option>
    </select>
  </div>
  <div class="filter-group" style="max-width:160px;">
    <label class="filter-label">Dari Tanggal</label>
    <input type="date" name="tgl_dari" class="filter-control" value="<?= $filters['tgl_dari'] ?>">
  </div>
  <div class="filter-group" style="max-width:160px;">
    <label class="filter-label">Sampai Tanggal</label>
    <input type="date" name="tgl_sampai" class="filter-control" value="<?= $filters['tgl_sampai'] ?>">
  </div>
  <div class="filter-actions">
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Filter</button>
    <a href="<?= site_url('admin/transaksi') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-redo"></i></a>
  </div>
</form>

<!-- TABLE -->
<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-list"></i> Daftar Transaksi</div>
    <span class="data-count"><?= count($transaksi) ?> data ditemukan</span>
  </div>
  <?php if ($transaksi): ?>
  <div class="table-wrap">
    <table class="table" style="min-width: 900px;">
      <thead>
        <tr>
          <th width="30">#</th>
          <th>Transaksi</th>
          <th>Anggota</th>
          <th>Buku</th>
          <th width="110">Tgl Pinjam</th>
          <th width="110">Tgl Kembali</th>
          <th>Status</th>
          <th>Denda</th>
          <th style="text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($transaksi as $t): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td>
            <code style="color:var(--primary-light); font-size:12px; font-weight:bold;"><?= $t->kode_transaksi ?></code>
            <div style="font-size:10px; color:var(--text-muted); margin-top:2px;">
              <?= date('d/m/y H:i', strtotime($t->created_at)) ?>
            </div>
          </td>
          <td>
            <div style="font-weight:600; font-size:13px; color:var(--text-primary);"><?= $t->nama_lengkap ?></div>
            <div style="font-size:11px; color:var(--text-muted); letter-spacing:0.3px;"><?= $t->no_anggota ?></div>
          </td>
          <td style="max-width:180px;">
            <div class="text-truncate" style="font-size:13px; font-weight:600; color:var(--text-primary);" title="<?= $t->judul_buku ?>">
              <?= $t->judul_buku ?>
            </div>
            <div style="font-size:11px; color:var(--text-muted);"><?= $t->kode_buku ?></div>
          </td>
          <td>
            <div style="font-size:13px; white-space:nowrap;"><?= date('d M Y', strtotime($t->tgl_pinjam)) ?></div>
          </td>
          <td>
            <div style="font-size:13px; white-space:nowrap;"><?= date('d M Y', strtotime($t->tgl_kembali_rencana)) ?></div>
            <?php if ($t->status === 'dipinjam' && $t->tgl_kembali_rencana < date('Y-m-d')): ?>
              <span class="badge badge-danger" style="font-size:9px; padding:2px 6px; margin-top:4px;">
                <i class="fas fa-exclamation-triangle"></i> Terlambat
              </span>
            <?php endif; ?>
          </td>
          <td>
            <?php $s = $status_map[$t->status] ?? ['label' => $t->status, 'class' => 'badge-gray']; ?>
            <span class="badge <?= $s['class'] ?>"><?= $s['label'] ?></span>
          </td>
          <td>
            <?php if ($t->denda > 0): ?>
              <div style="font-size:13px; font-weight:700; color:var(--danger);">Rp <?= number_format($t->denda, 0, ',', '.') ?></div>
              <?php $d = $denda_map[$t->status_denda] ?? ['label' => '-', 'class' => 'badge-gray']; ?>
              <span class="badge <?= $d['class'] ?>" style="font-size:9px; padding:2px 6px; margin-top:4px;"><?= $d['label'] ?></span>
            <?php else: ?>
              <span class="text-muted" style="font-size:12px;">-</span>
            <?php endif; ?>
          </td>
          <td>
            <div class="d-flex gap-1" style="justify-content:center;">
              <a href="<?= site_url('admin/transaksi/detail/' . $t->id) ?>"
                class="btn btn-secondary btn-xs" title="Detail"><i class="fas fa-eye"></i></a>

              <?php if ($t->status === 'menunggu'): ?>
                <a href="<?= site_url('admin/transaksi/acc/' . $t->id) ?>"
                  class="btn btn-success btn-xs" title="Setujui">
                  <i class="fas fa-check"></i>
                </a>
                <button class="btn btn-danger btn-xs" data-tolak-id="<?= $t->id ?>" title="Tolak">
                  <i class="fas fa-times"></i>
                </button>
              <?php elseif ($t->status === 'dipinjam'): ?>
                <a href="<?= site_url('admin/transaksi/kembalikan/' . $t->id) ?>"
                  class="btn btn-info btn-xs" title="Kembalikan">
                  <i class="fas fa-undo"></i>
                </a>
              <?php endif; ?>

              <?php if ($t->status_denda === 'belum_bayar'): ?>
                <a href="<?= site_url('admin/transaksi/bayar_denda/' . $t->id) ?>"
                  class="btn btn-warning btn-xs"
                  data-confirm="Tandai denda Rp <?= number_format($t->denda, 0, ',', '.') ?> sebagai sudah dibayar?"
                  title="Bayar Denda">
                  <i class="fas fa-money-bill-wave"></i>
                </a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <i class="fas fa-exchange-alt"></i>
    <h3>Belum Ada Transaksi</h3>
    <p>Belum ada data transaksi yang sesuai dengan filter.</p>
  </div>
  <?php endif; ?>
</div>

</div><!-- close admin-content-wrapper -->

<!-- MODAL TOLAK -->
<div class="modal-backdrop" id="modalTolak">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-times-circle" style="color:#f87171;"></i> Tolak Pengajuan</div>
      <button class="modal-close" data-modal-close><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Alasan Penolakan (opsional)</label>
          <textarea name="catatan" class="form-control" rows="3" placeholder="Tulis alasan penolakan..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Tolak</button>
      </div>
    </form>
  </div>
</div>
