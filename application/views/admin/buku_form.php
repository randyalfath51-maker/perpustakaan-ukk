<?php $edit = isset($buku) && $buku; ?>
<div class="page-header">
  <div>
    <div class="page-title">
      <?= $edit ? '<i class="fas fa-book-open"></i> Edit Buku' : '<i class="fas fa-plus"></i> Tambah Buku' ?>
    </div>
  </div>
  <a href="<?= site_url('admin/buku') ?>" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

<div class="card" style="max-width:800px;">
  <div class="card-header">
    <div class="card-title"><?= $edit ? 'Form Edit Buku' : 'Form Tambah Buku Baru' ?></div>
  </div>
  <div class="card-body">
    <form action="<?= $edit ? site_url('admin/buku/update/' . $buku->id) : site_url('admin/buku/simpan') ?>" method="POST">

      <div class="form-section">
        <div class="form-section-title">Identitas Buku</div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kode Buku *</label>
            <div class="input-icon-wrap">
              <i class="fas fa-barcode input-icon"></i>
              <input type="text" name="kode_buku" class="form-control"
                value="<?= $edit ? $buku->kode_buku : (isset($kode) ? $kode : '') ?>"
                placeholder="BK-0001" required <?= $edit ? 'readonly' : '' ?>>
            </div>
            <?php if ($edit): ?>
            <div class="form-hint">Kode buku tidak bisa diubah.</div>
            <?php endif; ?>
          </div>
          <div class="form-group">
            <label class="form-label">ISBN</label>
            <input type="text" name="isbn" class="form-control"
              value="<?= $edit ? $buku->isbn : '' ?>" placeholder="Nomor ISBN (opsional)">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Judul Buku *</label>
          <input type="text" name="judul" class="form-control"
            value="<?= $edit ? $buku->judul : '' ?>" placeholder="Judul lengkap buku" required>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Pengarang *</label>
            <input type="text" name="pengarang" class="form-control"
              value="<?= $edit ? $buku->pengarang : '' ?>" placeholder="Nama pengarang" required>
          </div>
          <div class="form-group">
            <label class="form-label">Penerbit *</label>
            <input type="text" name="penerbit" class="form-control"
              value="<?= $edit ? $buku->penerbit : '' ?>" placeholder="Nama penerbit" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Tahun Terbit</label>
            <input type="number" name="tahun_terbit" class="form-control"
              value="<?= $edit ? $buku->tahun_terbit : date('Y') ?>"
              min="1900" max="<?= date('Y') ?>" placeholder="Tahun">
          </div>
          <div class="form-group">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-control">
              <option value="">-- Pilih Kategori --</option>
              <?php foreach ($kategori as $k): ?>
              <option value="<?= $k->id ?>"
                <?= ($edit && $buku->kategori_id == $k->id) ? 'selected' : '' ?>>
                <?= $k->nama_kategori ?>
              </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
      </div>

      <div class="form-section">
        <div class="form-section-title">Stok & Lokasi</div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Jumlah Stok *</label>
            <input type="number" name="stok" class="form-control"
              value="<?= $edit ? $buku->stok : 1 ?>" min="0" required>
            <?php if ($edit): ?>
            <div class="form-hint">
              Stok tersedia: <?= $buku->stok_tersedia ?> | Sedang dipinjam: <?= $buku->stok - $buku->stok_tersedia ?>
            </div>
            <?php endif; ?>
          </div>
          <div class="form-group">
            <label class="form-label">Lokasi Rak</label>
            <input type="text" name="rak" class="form-control"
              value="<?= $edit ? $buku->rak : '' ?>" placeholder="contoh: A1, B2">
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Deskripsi</label>
          <textarea name="deskripsi" class="form-control" rows="4"
            placeholder="Sinopsis atau deskripsi singkat buku..."><?= $edit ? $buku->deskripsi : '' ?></textarea>
        </div>
      </div>

      <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> <?= $edit ? 'Perbarui Buku' : 'Simpan Buku' ?>
        </button>
        <a href="<?= site_url('admin/buku') ?>" class="btn btn-secondary">
          <i class="fas fa-times"></i> Batal
        </a>
      </div>
    </form>
  </div>
</div>

</div><!-- close admin-content-wrapper -->
