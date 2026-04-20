<!-- BUKU LIST -->
<div class="page-header">
  <div>
    <div class="page-title"><i class="fas fa-book" style="color:var(--primary-light);"></i> Kelola Buku</div>
    <div class="page-subtitle">Manajemen koleksi buku perpustakaan</div>
  </div>
  <a href="<?= site_url('admin/buku/tambah') ?>" class="btn btn-primary">
    <i class="fas fa-plus"></i> Tambah Buku
  </a>
</div>

<form action="<?= site_url('admin/buku') ?>" method="GET" id="filterForm" class="filter-bar">
  <div class="filter-group">
    <label class="filter-label">Cari Buku</label>
    <input type="text" name="search" class="filter-control"
      placeholder="Judul, pengarang, kode, ISBN..."
      value="<?= isset($filters['search']) ? $filters['search'] : '' ?>">
  </div>
  <div class="filter-group" style="max-width:200px;">
    <label class="filter-label">Filter Kategori</label>
    <select name="kategori_id" class="filter-control">
      <option value="">Semua Kategori</option>
      <?php foreach ($kategori as $k): ?>
      <option value="<?= $k->id ?>" <?= (isset($filters['kategori_id']) && $filters['kategori_id'] == $k->id) ? 'selected' : '' ?>>
        <?= $k->nama_kategori ?>
      </option>
      <?php endforeach; ?>
    </select>
  </div>
  <div class="filter-actions">
    <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
    <a href="<?= site_url('admin/buku') ?>" class="btn btn-secondary btn-sm"><i class="fas fa-redo"></i></a>
  </div>
</form>

<div class="card">
  <div class="card-header">
    <div class="card-title"><i class="fas fa-list"></i> Daftar Buku</div>
    <span class="data-count"><?= count($buku) ?> buku ditemukan</span>
  </div>
  <?php if ($buku): ?>
  <div class="table-wrap">
    <table class="table">
      <thead>
        <tr>
          <th>#</th>
          <th>Kode</th>
          <th>Judul Buku</th>
          <th>Kategori</th>
          <th>Pengarang</th>
          <th>Stok Total</th>
          <th>Tersedia</th>
          <th>Dipinjam</th>
          <th>Rak</th>
          <th style="text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($buku as $b): ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><code style="color:var(--primary-light); font-size:12px;"><?= $b->kode_buku ?></code></td>
          <td>
            <div style="font-weight:600; max-width:200px;"><?= $b->judul ?></div>
            <div style="font-size:11px; color:var(--text-muted);"><?= $b->penerbit ?> · <?= $b->tahun_terbit ?></div>
          </td>
          <td>
            <?php if ($b->nama_kategori): ?>
            <span class="badge badge-primary"><?= $b->nama_kategori ?></span>
            <?php else: ?>
            <span class="text-muted">-</span>
            <?php endif; ?>
          </td>
          <td style="font-size:13px;"><?= $b->pengarang ?></td>
          <td style="text-align:center;">
            <span class="badge badge-gray"><?= $b->stok ?></span>
          </td>
          <td style="text-align:center;">
            <?php if ($b->stok_tersedia > 0): ?>
              <span class="badge badge-success"><?= $b->stok_tersedia ?></span>
            <?php else: ?>
              <span class="badge badge-danger">0</span>
            <?php endif; ?>
          </td>
          <td style="text-align:center;">
            <span class="badge badge-info"><?= $b->stok - $b->stok_tersedia ?></span>
          </td>
          <td><?= $b->rak ?: '-' ?></td>
          <td>
            <div class="d-flex gap-2" style="justify-content:center;">
              <a href="<?= site_url('admin/buku/detail/' . $b->id) ?>" class="btn btn-secondary btn-xs" title="Detail">
                <i class="fas fa-eye"></i>
              </a>
              <a href="<?= site_url('admin/buku/edit/' . $b->id) ?>" class="btn btn-warning btn-xs" title="Edit">
                <i class="fas fa-edit"></i>
              </a>
              <a href="<?= site_url('admin/buku/hapus/' . $b->id) ?>"
                class="btn btn-danger btn-xs"
                data-confirm="Hapus buku '<?= htmlspecialchars($b->judul) ?>'? Pastikan buku tidak sedang dipinjam."
                title="Hapus">
                <i class="fas fa-trash"></i>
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
    <i class="fas fa-book"></i>
    <h3>Belum Ada Buku</h3>
    <p>Belum ada data buku yang cocok dengan pencarian Anda.</p>
    <a href="<?= site_url('admin/buku/tambah') ?>" class="btn btn-primary mt-3">
      <i class="fas fa-plus"></i> Tambah Buku
    </a>
  </div>
  <?php endif; ?>
</div>

</div><!-- close admin-content-wrapper -->
