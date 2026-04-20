<?php
$status_map = [
    'menunggu'      => ['label' => 'Menunggu',     'class' => 'badge-warning', 'icon' => 'fa-clock'],
    'dipinjam'      => ['label' => 'Dipinjam',     'class' => 'badge-info',    'icon' => 'fa-book-open'],
    'dikembalikan'  => ['label' => 'Dikembalikan', 'class' => 'badge-success', 'icon' => 'fa-check'],
    'ditolak'       => ['label' => 'Ditolak',      'class' => 'badge-danger',  'icon' => 'fa-times'],
];
$t = $transaksi;
$s = $status_map[$t->status] ?? ['label' => $t->status, 'class' => 'badge-gray', 'icon' => 'fa-question'];
?>
<div class="page-header">
  <div>
    <div class="page-title">Detail Transaksi</div>
    <div class="page-subtitle">
      <code style="color:var(--primary-light);"><?= $t->kode_transaksi ?></code>
    </div>
  </div>
  <a href="<?= site_url('admin/transaksi') ?>" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

<div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px; flex-wrap:wrap;">

  <!-- INFO TRANSAKSI -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-info-circle"></i> Informasi Transaksi</div>
      <span class="badge <?= $s['class'] ?>"><i class="fas <?= $s['icon'] ?>"></i> <?= $s['label'] ?></span>
    </div>
    <div class="card-body">
      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>
          <div class="form-label">Nama Anggota</div>
          <div style="font-weight:700; font-size:16px;"><?= $t->nama_lengkap ?></div>
        </div>
        <div>
          <div class="form-label">No. Anggota</div>
          <div><code style="color:var(--primary-light);"><?= $t->no_anggota ?></code></div>
        </div>
        <div>
          <div class="form-label">Kelas</div>
          <div><?= $t->kelas ?></div>
        </div>
        <div>
          <div class="form-label">No. HP</div>
          <div><?= $t->no_hp ?></div>
        </div>
        <div style="grid-column: 1 / -1;">
          <div class="form-label">Alamat</div>
          <div><?= nl2br($t->alamat) ?></div>
        </div>
        <hr style="grid-column:1/-1; border-color:var(--border);">
        <div>
          <div class="form-label">Judul Buku</div>
          <div style="font-weight:700;"><?= $t->judul_buku ?></div>
          <div style="font-size:12px; color:var(--text-muted);"><?= $t->pengarang ?></div>
        </div>
        <div>
          <div class="form-label">Kode Buku</div>
          <div><code><?= $t->kode_buku ?></code></div>
        </div>
        <div>
          <div class="form-label">Tanggal Pinjam</div>
          <div><?= date('d F Y', strtotime($t->tgl_pinjam)) ?></div>
        </div>
        <div>
          <div class="form-label">Tgl. Kembali Rencana</div>
          <div><?= date('d F Y', strtotime($t->tgl_kembali_rencana)) ?></div>
        </div>
        <?php if ($t->tgl_kembali_aktual): ?>
        <div>
          <div class="form-label">Tgl. Kembali Aktual</div>
          <div><?= date('d F Y', strtotime($t->tgl_kembali_aktual)) ?></div>
        </div>
        <?php endif; ?>
        <?php if ($t->catatan): ?>
        <div style="grid-column:1/-1;">
          <div class="form-label">Catatan</div>
          <div class="alert alert-warning" style="margin:0;"><?= $t->catatan ?></div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- DENDA & AKSI -->
  <div style="display:flex; flex-direction:column; gap:20px;">
    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-money-bill-wave"></i> Info Denda</div>
      </div>
      <div class="card-body">
        <?php if ($t->denda > 0): ?>
          <div style="text-align:center; padding: 16px 0;">
            <div style="font-size:32px; font-weight:800; color:#f87171;">
              Rp <?= number_format($t->denda, 0, ',', '.') ?>
            </div>
            <div style="font-size:12px; color:var(--text-muted); margin-top:4px;">Total Denda</div>
          </div>
          <div class="text-center">
            <?php if ($t->status_denda === 'belum_bayar'): ?>
              <span class="badge badge-danger"><i class="fas fa-exclamation-circle"></i> Belum Dibayar</span>
              <div class="mt-3">
                <a href="<?= site_url('admin/transaksi/bayar_denda/' . $t->id) ?>"
                  class="btn btn-warning btn-sm w-100"
                  data-confirm="Tandai denda sebagai sudah dibayar?">
                  <i class="fas fa-check"></i> Tandai Lunas
                </a>
              </div>
            <?php elseif ($t->status_denda === 'sudah_bayar'): ?>
              <span class="badge badge-success"><i class="fas fa-check-circle"></i> Sudah Dibayar</span>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="empty-state" style="padding:20px;">
            <i class="fas fa-check-circle" style="color:#4ade80;"></i>
            <p>Tidak ada denda</p>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div class="card-title"><i class="fas fa-cogs"></i> Tindakan</div>
      </div>
      <div class="card-body" style="display:flex; flex-direction:column; gap:10px;">
        <?php if ($t->status === 'menunggu'): ?>
          <a href="<?= site_url('admin/transaksi/acc/' . $t->id) ?>"
            class="btn btn-success btn-sm w-100">
            <i class="fas fa-check"></i> Setujui Pengajuan
          </a>
          <button class="btn btn-danger btn-sm w-100" data-tolak-id="<?= $t->id ?>">
            <i class="fas fa-times"></i> Tolak Pengajuan
          </button>
        <?php elseif ($t->status === 'dipinjam'): ?>
          <a href="<?= site_url('admin/transaksi/kembalikan/' . $t->id) ?>"
            class="btn btn-info btn-sm w-100">
            <i class="fas fa-undo"></i> Proses Pengembalian
          </a>
        <?php else: ?>
          <div class="empty-state" style="padding:12px; font-size:13px;">
            <p>Tidak ada tindakan tersedia.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

</div><!-- close admin-content-wrapper -->

<!-- MODAL TOLAK -->
<div class="modal-backdrop" id="modalTolak">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-times-circle" style="color:#f87171;"></i> Tolak Pengajuan</div>
      <button class="modal-close" data-modal-close><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="<?= site_url('admin/transaksi/tolak/' . $t->id) ?>">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Alasan Penolakan</label>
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
