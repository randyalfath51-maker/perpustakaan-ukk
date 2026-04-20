<!-- KATEGORI LIST -->
<div class="page-header">
  <div>
    <div class="page-title"><i class="fas fa-tags" style="color:var(--primary-light);"></i> Kelola Kategori</div>
    <div class="page-subtitle">Manajemen kategori buku perpustakaan</div>
  </div>
  <a href="<?= site_url('admin/kategori/tambah') ?>" class="btn btn-primary">
    <i class="fas fa-plus"></i> Tambah Kategori
  </a>
</div>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-list"></i> Daftar Kategori</div>
    <span class="data-count"><?= count($kategori) ?> kategori</span>
  </div>
  <?php if ($kategori): ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Kategori</th>
          <th>Deskripsi</th>
          <th>Ditambahkan</th>
          <th style="text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($kategori as $k): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td>
            <span class="badge badge-primary" style="font-size:13px; padding:6px 14px;"><?= $k->nama_kategori ?></span>
          </td>
          <td style="color:var(--text-secondary); font-size:13px;"><?= $k->deskripsi ?: '-' ?></td>
          <td style="font-size:12px;"><?= date('d M Y', strtotime($k->created_at)) ?></td>
          <td>
            <div class="d-flex gap-2" style="justify-content:center;">
              <a href="<?= site_url('admin/kategori/edit/' . $k->id) ?>" class="btn btn-warning btn-xs">
                <i class="fas fa-edit"></i> Edit
              </a>
              <a href="<?= site_url('admin/kategori/hapus/' . $k->id) ?>"
                class="btn btn-danger btn-xs"
                data-confirm="Hapus kategori '<?= htmlspecialchars($k->nama_kategori) ?>'?">
                <i class="fas fa-trash"></i> Hapus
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
    <i class="fas fa-tags"></i>
    <h3>Belum Ada Kategori</h3>
    <p>Tambahkan kategori buku terlebih dahulu.</p>
    <a href="<?= site_url('admin/kategori/tambah') ?>" class="btn btn-primary mt-3">
      <i class="fas fa-plus"></i> Tambah Kategori
    </a>
  </div>
  <?php endif; ?>
</div>

</div><!-- close admin-content-wrapper -->
