<!-- BUKU DETAIL (ADMIN) -->
<?php $b = $buku; ?>
<div class="page-header">
  <div>
    <div class="page-title">Detail Buku</div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= site_url('admin/buku/edit/' . $b->id) ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
    <a href="<?= site_url('admin/buku') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
  </div>
</div>

<div class="card" style="max-width:700px;">
  <div class="card-body">
    <div class="buku-detail-header">
      <div class="buku-detail-cover">
        <i class="fas fa-book"></i>
      </div>
      <div class="buku-detail-info">
        <div class="buku-detail-title"><?= $b->judul ?></div>
        <?php if ($b->nama_kategori): ?>
        <span class="badge badge-primary"><?= $b->nama_kategori ?></span>
        <?php endif; ?>
        <div class="buku-detail-meta">
          <div class="buku-meta-row"><span class="label">Kode Buku</span><span class="value"><code style="color:var(--primary-light);"><?= $b->kode_buku ?></code></span></div>
          <div class="buku-meta-row"><span class="label">Pengarang</span><span class="value"><?= $b->pengarang ?></span></div>
          <div class="buku-meta-row"><span class="label">Penerbit</span><span class="value"><?= $b->penerbit ?></span></div>
          <div class="buku-meta-row"><span class="label">Tahun Terbit</span><span class="value"><?= $b->tahun_terbit ?: '-' ?></span></div>
          <div class="buku-meta-row"><span class="label">ISBN</span><span class="value"><?= $b->isbn ?: '-' ?></span></div>
          <div class="buku-meta-row"><span class="label">Rak</span><span class="value"><?= $b->rak ?: '-' ?></span></div>
        </div>
        <div style="display:flex; gap:12px; margin-top:12px; flex-wrap:wrap;">
          <div style="text-align:center; padding:12px 20px; background:rgba(99,102,241,.1); border-radius:10px; border:1px solid rgba(99,102,241,.2);">
            <div style="font-size:22px; font-weight:800;"><?= $b->stok ?></div>
            <div style="font-size:11px; color:var(--text-muted);">Total Stok</div>
          </div>
          <div style="text-align:center; padding:12px 20px; background:rgba(34,197,94,.1); border-radius:10px; border:1px solid rgba(34,197,94,.2);">
            <div style="font-size:22px; font-weight:800; color:#4ade80;"><?= $b->stok_tersedia ?></div>
            <div style="font-size:11px; color:var(--text-muted);">Tersedia</div>
          </div>
          <div style="text-align:center; padding:12px 20px; background:rgba(6,182,212,.1); border-radius:10px; border:1px solid rgba(6,182,212,.2);">
            <div style="font-size:22px; font-weight:800; color:#67e8f9;"><?= $b->stok - $b->stok_tersedia ?></div>
            <div style="font-size:11px; color:var(--text-muted);">Dipinjam</div>
          </div>
        </div>
      </div>
    </div>
    <?php if ($b->deskripsi): ?>
    <div style="margin-top:20px; padding-top:20px; border-top:1px solid var(--border);">
      <div class="form-label">Deskripsi</div>
      <p style="font-size:14px; color:var(--text-secondary); line-height:1.7;"><?= nl2br($b->deskripsi) ?></p>
    </div>
    <?php endif; ?>
  </div>
</div>

</div><!-- close admin-content-wrapper -->
