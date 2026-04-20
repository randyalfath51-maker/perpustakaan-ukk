<?php $edit = isset($anggota) && $anggota; ?>
<div class="page-header">
  <div>
    <div class="page-title">
      <?= $edit ? '<i class="fas fa-user-edit"></i> Edit Anggota' : '<i class="fas fa-user-plus"></i> Tambah Anggota' ?>
    </div>
  </div>
  <a href="<?= site_url('admin/anggota') ?>" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Kembali
  </a>
</div>

<div class="card" style="max-width:700px;">
  <div class="card-header">
    <div class="card-title">
      <?= $edit ? 'Edit Data Anggota' : 'Form Tambah Anggota' ?>
    </div>
  </div>
  <div class="card-body">
    <form action="<?= $edit ? site_url('admin/anggota/update/' . $anggota->id) : site_url('admin/anggota/simpan') ?>" method="POST">

      <?php if (!$edit): ?>
      <div class="form-section">
        <div class="form-section-title">Akun Login</div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Email *</label>
            <div class="input-icon-wrap">
              <i class="fas fa-envelope input-icon"></i>
              <input type="email" name="email" class="form-control" placeholder="Email anggota" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Password *</label>
            <div class="input-icon-wrap">
              <i class="fas fa-lock input-icon"></i>
              <input type="password" name="password" class="form-control" placeholder="Min. 6 karakter" required minlength="6">
            </div>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <div class="form-section">
        <div class="form-section-title">Data Diri</div>
        <div class="form-row">
          <div class="form-group" style="flex:2;">
            <label class="form-label">Nama Lengkap *</label>
            <input type="text" name="nama_lengkap" class="form-control"
              value="<?= $edit ? $anggota->nama_lengkap : '' ?>"
              placeholder="Nama lengkap anggota" required>
          </div>
          <div class="form-group">
            <label class="form-label">Kelas *</label>
            <input type="text" name="kelas" class="form-control"
              value="<?= $edit ? $anggota->kelas : '' ?>"
              placeholder="contoh: XI IPA 1" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">No. HP *</label>
            <div class="input-icon-wrap">
              <i class="fas fa-phone input-icon"></i>
              <input type="text" name="no_hp" class="form-control"
                value="<?= $edit ? $anggota->no_hp : '' ?>"
                placeholder="08xxxxxxxxxx" required>
            </div>
          </div>
          <?php if ($edit): ?>
          <div class="form-group">
            <label class="form-label">Status Akun</label>
            <select name="status" class="form-control">
              <option value="active" <?= $anggota->user_status == 'active' ? 'selected' : '' ?>>Aktif</option>
              <option value="inactive" <?= $anggota->user_status == 'inactive' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
          </div>
          <?php endif; ?>
        </div>
        <div class="form-group">
          <label class="form-label">Alamat *</label>
          <textarea name="alamat" class="form-control" rows="3"
            placeholder="Alamat lengkap anggota" required><?= $edit ? $anggota->alamat : '' ?></textarea>
        </div>
        <?php if ($edit): ?>
        <div class="form-group">
          <label class="form-label">Reset Password (kosongkan jika tidak ingin mengubah)</label>
          <div class="input-icon-wrap">
            <i class="fas fa-key input-icon"></i>
            <input type="password" name="password" class="form-control" placeholder="Password baru (opsional)" minlength="6">
          </div>
        </div>
        <?php endif; ?>
      </div>

      <div class="d-flex gap-3">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> <?= $edit ? 'Perbarui Data' : 'Simpan Anggota' ?>
        </button>
        <a href="<?= site_url('admin/anggota') ?>" class="btn btn-secondary">
          <i class="fas fa-times"></i> Batal
        </a>
      </div>
    </form>
  </div>
</div>

</div><!-- close admin-content-wrapper -->
