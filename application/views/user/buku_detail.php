<?php $b = $buku; ?>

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

<!-- BACK -->
<div style="margin-bottom: 20px;">
  <a href="<?= site_url('user/katalog') ?>" style="color:var(--text-secondary); font-size:13px; display:inline-flex; align-items:center; gap:8px;">
    <i class="fas fa-arrow-left"></i> Kembali ke Katalog
  </a>
</div>

<!-- BUKU DETAIL -->
<div class="card">
  <div class="card-body">
    <div class="buku-detail-header">
      <div class="buku-detail-cover">
        <i class="fas fa-book"></i>
      </div>
      <div class="buku-detail-info">
        <?php if ($b->nama_kategori): ?>
        <span class="badge badge-primary" style="margin-bottom:10px;"><?= $b->nama_kategori ?></span>
        <?php endif; ?>
        <div class="buku-detail-title"><?= $b->judul ?></div>
        <div class="buku-detail-meta">
          <div class="buku-meta-row">
            <span class="label"><i class="fas fa-user-pen"></i> Pengarang</span>
            <span class="value"><?= $b->pengarang ?></span>
          </div>
          <div class="buku-meta-row">
            <span class="label"><i class="fas fa-building"></i> Penerbit</span>
            <span class="value"><?= $b->penerbit ?></span>
          </div>
          <div class="buku-meta-row">
            <span class="label"><i class="fas fa-calendar"></i> Tahun Terbit</span>
            <span class="value"><?= $b->tahun_terbit ?: '-' ?></span>
          </div>
          <div class="buku-meta-row">
            <span class="label"><i class="fas fa-barcode"></i> Kode Buku</span>
            <span class="value"><code style="color:var(--primary-light);"><?= $b->kode_buku ?></code></span>
          </div>
          <?php if ($b->isbn): ?>
          <div class="buku-meta-row">
            <span class="label"><i class="fas fa-id-card"></i> ISBN</span>
            <span class="value"><?= $b->isbn ?></span>
          </div>
          <?php endif; ?>
          <?php if ($b->rak): ?>
          <div class="buku-meta-row">
            <span class="label"><i class="fas fa-layer-group"></i> Rak</span>
            <span class="value"><?= $b->rak ?></span>
          </div>
          <?php endif; ?>
        </div>

        <!-- STOK INFO -->
        <div style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
          <div style="padding:10px 18px; border-radius:10px; background:rgba(34,197,94,.1); border:1px solid rgba(34,197,94,.2); text-align:center;">
            <div style="font-size:22px; font-weight:800; color:#4ade80;"><?= $b->stok_tersedia ?></div>
            <div style="font-size:11px; color:var(--text-muted);">Stok Tersedia</div>
          </div>
          <div style="padding:10px 18px; border-radius:10px; background:rgba(99,102,241,.1); border:1px solid rgba(99,102,241,.2); text-align:center;">
            <div style="font-size:22px; font-weight:800; color:var(--primary-light);"><?= $b->stok ?></div>
            <div style="font-size:11px; color:var(--text-muted);">Total Stok</div>
          </div>
        </div>

        <!-- TOMBOL PINJAM -->
        <?php if (!$anggota): ?>
          <a href="<?= site_url('profile') ?>" class="btn btn-warning">
            <i class="fas fa-user-edit"></i> Lengkapi Profil Dulu
          </a>
        <?php elseif ($sudah_pinjam): ?>
          <button class="btn btn-secondary" disabled>
            <i class="fas fa-clock"></i> Sudah Diajukan / Dipinjam
          </button>
        <?php elseif ($b->stok_tersedia < 1): ?>
          <button class="btn btn-danger" disabled>
            <i class="fas fa-times-circle"></i> Stok Habis
          </button>
        <?php else: ?>
          <button class="btn btn-primary btn-pinjam"
            data-buku-id="<?= $b->id ?>"
            data-judul="<?= htmlspecialchars($b->judul) ?>">
            <i class="fas fa-paper-plane"></i> Ajukan Peminjaman
          </button>
        <?php endif; ?>

        <div style="margin-top:12px; font-size:12px; color:var(--text-muted);">
          <i class="fas fa-info-circle"></i>
          Durasi pinjam: 7 hari. Denda keterlambatan: Rp 2.000/hari.
        </div>
      </div>
    </div>

    <?php if ($b->deskripsi): ?>
    <div style="padding-top:24px; margin-top:4px; border-top:1px solid var(--border);">
      <div class="form-label" style="margin-bottom:10px;">Deskripsi Buku</div>
      <p style="font-size:14px; color:var(--text-secondary); line-height:1.8;"><?= nl2br($b->deskripsi) ?></p>
    </div>
    <?php endif; ?>
  </div>
</div>

<!-- MODAL PINJAM -->
<div class="modal-backdrop" id="modalPinjam">
  <div class="modal-box">
    <div class="modal-header">
      <div class="modal-title"><i class="fas fa-book-open" style="color:var(--primary-light);"></i> Konfirmasi Pinjaman</div>
      <button class="modal-close" data-modal-close><i class="fas fa-times"></i></button>
    </div>
    <form method="POST" action="<?= site_url('user/transaksi/ajukan') ?>">
      <input type="hidden" name="buku_id" id="pinjam_buku_id" value="<?= $b->id ?>">
      <div class="modal-body">
        <div style="text-align:center; padding:16px 0;">
          <div style="width:56px; height:56px; background:var(--grad-primary); border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:22px; color:#fff; margin-bottom:12px;">
            <i class="fas fa-book"></i>
          </div>
          <div style="font-size:16px; font-weight:700; margin-bottom:4px;" id="pinjam_judul"><?= $b->judul ?></div>
          <div style="font-size:13px; color:var(--text-muted);"><?= $b->pengarang ?></div>
        </div>
        <div style="font-size:13px; color:var(--text-secondary); margin-top:12px;">
          <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--border);">
            <span>Tanggal Pinjam</span><span style="font-weight:600;"><?= date('d F Y') ?></span>
          </div>
          <div style="display:flex; justify-content:space-between; padding:8px 0; border-bottom:1px solid var(--border);">
            <span>Tenggat Kembali</span><span style="font-weight:600; color:#fcd34d;"><?= date('d F Y', strtotime('+7 days')) ?></span>
          </div>
          <div style="display:flex; justify-content:space-between; padding:8px 0;">
            <span>Denda / hari terlambat</span><span style="font-weight:600; color:#f87171;">Rp 2.000</span>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary btn-sm" data-modal-close>Batal</button>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-paper-plane"></i> Kirim Pengajuan</button>
      </div>
    </form>
  </div>
</div>
