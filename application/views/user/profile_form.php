<!-- PROFILE FORM (User) -->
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

<div class="profile-wrap">
  <div class="profile-header-card">
    <div class="profile-avatar-lg"><i class="fas fa-user-edit"></i></div>
    <h2><?= $anggota ? 'Edit Profil Saya' : 'Lengkapi Data Diri' ?></h2>
    <p>
      <?php if (!$anggota): ?>
        Selamat datang! Sebelum meminjam buku, silakan lengkapi data diri Anda.
      <?php else: ?>
        Perbarui informasi profil anggota Anda.
      <?php endif; ?>
    </p>
  </div>

  <?php if ($anggota): ?>
  <div class="card" style="margin-bottom:20px;">
    <div class="card-body" style="display:flex; align-items:center; gap:16px;">
      <div style="font-size:28px; color:var(--primary-light);">
        <?= strtoupper(substr($anggota->nama_lengkap, 0, 1)) ?>
      </div>
      <div>
        <div style="font-weight:700; font-size:16px;"><?= $anggota->nama_lengkap ?></div>
        <div style="font-size:12px; color:var(--text-muted);"><?= $session_user['email'] ?></div>
        <div style="margin-top:4px;">
          <code style="color:var(--primary-light); font-size:12px;"><?= $anggota->no_anggota ?></code>
          <span class="badge badge-success" style="margin-left:8px;">Anggota Aktif</span>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-id-card"></i> Data Diri</div>
    </div>
    <div class="card-body">
      <form action="<?= site_url('profile/save') ?>" method="POST">
        <div class="form-group">
          <label class="form-label">Nama Lengkap *</label>
          <div class="input-icon-wrap">
            <i class="fas fa-user input-icon"></i>
            <input type="text" name="nama_lengkap" class="form-control"
              value="<?= $anggota ? $anggota->nama_lengkap : '' ?>"
              placeholder="Tulis nama lengkap Anda" required>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Kelas *</label>
            <div class="input-icon-wrap">
              <i class="fas fa-school input-icon"></i>
              <input type="text" name="kelas" class="form-control"
                value="<?= $anggota ? $anggota->kelas : '' ?>"
                placeholder="contoh: XI IPA 1" required>
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">No. HP *</label>
            <div class="input-icon-wrap">
              <i class="fas fa-phone input-icon"></i>
              <input type="text" name="no_hp" class="form-control"
                value="<?= $anggota ? $anggota->no_hp : '' ?>"
                placeholder="08xxxxxxxxxx" required>
            </div>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Alamat Lengkap *</label>
          <textarea name="alamat" class="form-control" rows="3"
            placeholder="Tulis alamat lengkap Anda..." required><?= $anggota ? $anggota->alamat : '' ?></textarea>
        </div>
        <div style="display:flex; gap:12px; align-items:center;">
          <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> <?= $anggota ? 'Perbarui Profil' : 'Simpan & Lanjutkan' ?>
          </button>
          <?php if ($anggota): ?>
          <a href="<?= site_url('user/katalog') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
          </a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>
