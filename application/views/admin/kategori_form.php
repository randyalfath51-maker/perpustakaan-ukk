<?php $edit = isset($kategori) && $kategori; ?>
<div class="page-header">
  <div>
    <div class="page-title"><?= $edit ? 'Edit Kategori' : 'Tambah Kategori' ?></div>
  </div>
  <a href="<?= site_url('admin/kategori') ?>" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

<div class="card" style="max-width:500px;">
  <div class="card-body">
    <form action="<?= $edit ? site_url('admin/kategori/update/' . $kategori->id) : site_url('admin/kategori/simpan') ?>" method="POST">
      <div class="form-group">
        <label class="form-label">Nama Kategori *</label>
        <input type="text" name="nama_kategori" class="form-control"
          value="<?= $edit ? $kategori->nama_kategori : '' ?>"
          placeholder="contoh: Fiksi, Sains, Sejarah..." required>
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3"
          placeholder="Deskripsi singkat kategori..."><?= $edit ? $kategori->deskripsi : '' ?></textarea>
      </div>
      <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> <?= $edit ? 'Perbarui' : 'Simpan' ?>
        </button>
        <a href="<?= site_url('admin/kategori') ?>" class="btn btn-secondary">
          <i class="fas fa-times"></i> Batal
        </a>
      </div>
    </form>
  </div>
</div>

</div><!-- close admin-content-wrapper -->
