<script>var BASE_URL = '<?= base_url() ?>';</script>
<!-- Dashboard -->
<div class="stats-grid animate-in">
  <div class="stat-card primary">
    <div class="stat-icon primary"><i class="fas fa-book"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $total_buku ?></div>
      <div class="stat-label">Total Koleksi Buku</div>
    </div>
  </div>
  <div class="stat-card success">
    <div class="stat-icon success"><i class="fas fa-users"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $total_anggota ?></div>
      <div class="stat-label">Total Anggota</div>
    </div>
  </div>
  <div class="stat-card info">
    <div class="stat-icon info"><i class="fas fa-book-open"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $total_dipinjam ?></div>
      <div class="stat-label">Sedang Dipinjam</div>
    </div>
  </div>
  <div class="stat-card warning">
    <div class="stat-icon warning"><i class="fas fa-clock"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $total_menunggu ?></div>
      <div class="stat-label">Menunggu Persetujuan</div>
    </div>
  </div>
  <div class="stat-card danger">
    <div class="stat-icon danger"><i class="fas fa-exclamation-triangle"></i></div>
    <div class="stat-info">
      <div class="stat-value"><?= $total_denda ?></div>
      <div class="stat-label">Denda Belum Bayar</div>
    </div>
  </div>
  <div class="stat-card success">
    <div class="stat-icon success"><i class="fas fa-money-bill-wave"></i></div>
    <div class="stat-info">
      <div class="stat-value" style="font-size:18px;">Rp<?= number_format($pendapatan_denda, 0, ',', '.') ?></div>
      <div class="stat-label">Pendapatan Denda</div>
    </div>
  </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 1fr; gap: 20px; flex-wrap:wrap;">

  <!-- Pengajuan Terbaru -->
  <div class="card" style="grid-column: 1 / -1;">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-clock"></i> Pengajuan Peminjaman Terbaru</div>
      <a href="<?= site_url('admin/transaksi?status=menunggu') ?>" class="btn btn-secondary btn-sm">
        Lihat Semua <i class="fas fa-arrow-right"></i>
      </a>
    </div>
    <?php if ($transaksi_terbaru): ?>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Kode</th><th>Anggota</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($transaksi_terbaru as $t): ?>
          <tr>
            <td><code style="color:var(--primary-light);"><?= $t->kode_transaksi ?></code></td>
            <td>
              <div style="font-weight:600;"><?= $t->nama_lengkap ?></div>
              <div style="font-size:11px; color:var(--text-muted);"><?= $t->no_anggota ?></div>
            </td>
            <td><?= $t->judul_buku ?></td>
            <td><?= date('d M Y', strtotime($t->tgl_pinjam)) ?></td>
            <td><?= date('d M Y', strtotime($t->tgl_kembali_rencana)) ?></td>
            <td>
              <div class="d-flex gap-2">
                <a href="<?= site_url('admin/transaksi/acc/' . $t->id) ?>"
                  class="btn btn-success btn-xs">
                  <i class="fas fa-check"></i> Setujui
                </a>
                <button class="btn btn-danger btn-xs" data-tolak-id="<?= $t->id ?>">
                  <i class="fas fa-times"></i> Tolak
                </button>
              </div>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-inbox"></i>
      <h3>Tidak Ada Pengajuan</h3>
      <p>Belum ada pengajuan peminjaman yang perlu diproses.</p>
    </div>
    <?php endif; ?>
  </div>

</div>

<!-- Quick Links -->
<div style="margin-top: 24px; display:flex; gap:12px; flex-wrap:wrap;">
  <a href="<?= site_url('admin/anggota/tambah') ?>" class="btn btn-primary">
    <i class="fas fa-user-plus"></i> Tambah Anggota
  </a>
  <a href="<?= site_url('admin/buku/tambah') ?>" class="btn btn-success">
    <i class="fas fa-plus"></i> Tambah Buku
  </a>
  <a href="<?= site_url('admin/transaksi') ?>" class="btn btn-info">
    <i class="fas fa-exchange-alt"></i> Kelola Transaksi
  </a>
  <a href="<?= site_url('admin/laporan') ?>" class="btn btn-secondary">
    <i class="fas fa-print"></i> Cetak Laporan
  </a>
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
        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-times"></i> Tolak Pengajuan</button>
      </div>
    </form>
  </div>
</div>
