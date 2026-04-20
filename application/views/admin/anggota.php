<!-- ANGGOTA LIST -->
<div class="page-header">
  <div>
    <div class="page-title"><i class="fas fa-users" style="color:var(--primary-light);"></i> Kelola Anggota</div>
    <div class="page-subtitle">Manajemen data anggota perpustakaan</div>
  </div>
  <a href="<?= site_url('admin/anggota/tambah') ?>" class="btn btn-primary">
    <i class="fas fa-user-plus"></i> Tambah Anggota
  </a>
</div>

<!-- FILTER -->
<form action="<?= site_url('admin/anggota') ?>" method="GET" id="filterForm" class="filter-bar">
  <div class="filter-group">
    <label class="filter-label">Cari Anggota</label>
    <input type="text" name="search" class="filter-control"
      placeholder="Nama, No. Anggota, Kelas, Email..."
      value="<?= isset($filters['search']) ? $filters['search'] : '' ?>">
  </div>
  <div class="filter-group" style="max-width:200px;">
    <label class="filter-label">Filter Kelas</label>
    <select name="kelas" class="filter-control">
      <option value="">Semua Kelas</option>
      <?php foreach ($kelas_list as $k): ?>
      <option value="<?= $k->kelas ?>" <?= (isset($filters['kelas']) && $filters['kelas'] == $k->kelas) ? 'selected' : '' ?>>
        <?= $k->kelas ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filter-actions">
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
    <a href="<?= site_url('admin/anggota') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-redo"></i></a>
  </div>
</form>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-list"></i> Daftar Anggota</div>
    <span class="data-count"><?= count($anggota) ?> anggota ditemukan</span>
  </div>
  <?php if ($anggota): ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>No. Anggota</th>
          <th>Nama Lengkap</th>
          <th>Email</th>
          <th>Kelas</th>
          <th>No. HP</th>
          <th>Status</th>
          <th>Tgl. Daftar</th>
          <th style="text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($anggota as $a): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><code style="color:var(--primary-light);"><?= $a->no_anggota ?></code></td>
          <td>
            <div style="display:flex; align-items:center; gap:10px;">
              <div style="width:34px; height:34px; border-radius:50%; background:var(--grad-primary); display:flex; align-items:center; justify-content:center; font-size:13px; color:#fff; flex-shrink:0;">
                <?= strtoupper(substr($a->nama_lengkap, 0, 1)) ?>
              </div>
              <div>
                <div style="font-weight:600;"><?= $a->nama_lengkap ?></div>
              </div>
            </div>
          </td>
          <td style="font-size:12px;"><?= $a->email ?></td>
          <td><?= $a->kelas ?></td>
          <td><?= $a->no_hp ?></td>
          <td>
            <?php if ($a->user_status == 'active'): ?>
              <span class="badge badge-success">Aktif</span>
            <?php else: ?>
              <span class="badge badge-danger">Nonaktif</span>
            <?php endif; ?>
          </td>
          <td style="font-size:12px;"><?= date('d M Y', strtotime($a->created_at)) ?></td>
          <td>
            <div class="d-flex gap-2" style="justify-content:center;">
              <a href="<?= site_url('admin/anggota/detail/' . $a->id) ?>" class="btn btn-secondary btn-xs" title="Detail">
                <i class="fas fa-eye"></i>
              </a>
              <a href="<?= site_url('admin/anggota/edit/' . $a->id) ?>" class="btn btn-warning btn-xs" title="Edit">
                <i class="fas fa-edit"></i>
              </a>
              <a href="<?= site_url('admin/anggota/hapus/' . $a->id) ?>"
                class="btn btn-danger btn-xs"
                title="Nonaktifkan">
                <i class="fas fa-user-slash"></i>
              </a>
            </div>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php else: ?>
  <div class="empty-state">
    <i class="fas fa-users"></i>
    <h3>Belum Ada Anggota</h3>
    <p>Belum ada data anggota yang sesuai dengan pencarian.</p>
    <a href="<?= site_url('admin/anggota/tambah') ?>" class="btn btn-primary mt-3">
      <i class="fas fa-user-plus"></i> Tambah Anggota
    </a>
  </div>
  <?php endif; ?>
</div>

</div><!-- close admin-content-wrapper -->
