<!-- ANGGOTA DETAIL -->
<?php $a = $anggota; ?>
<div class="page-header">
  <div>
    <div class="page-title"><i class="fas fa-user"></i> Detail Anggota</div>
    <div class="page-subtitle">Informasi lengkap anggota perpustakaan</div>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= site_url('admin/anggota/edit/' . $a->id) ?>" class="btn btn-warning btn-sm">
      <i class="fas fa-edit"></i> Edit
    </a>
    <a href="<?= site_url('admin/anggota') ?>" class="btn btn-secondary btn-sm">
      <i class="fas fa-arrow-left"></i> Kembali
    </a>
  </div>
</div>

<div style="display:grid; grid-template-columns: 1fr 2fr; gap:20px; flex-wrap:wrap;">
  <!-- PROFIL CARD -->
  <div class="card">
    <div class="card-body" style="text-align:center;">
      <div style="width:80px; height:80px; border-radius:50%; background:var(--grad-primary); display:flex; align-items:center; justify-content:center; margin:0 auto 16px; font-size:32px; color:#fff;">
        <?= strtoupper(substr($a->nama_lengkap, 0, 1)) ?>
      </div>
      <h3 style="font-size:18px; font-weight:700; margin-bottom:4px;"><?= $a->nama_lengkap ?></h3>
      <div style="margin-bottom:12px;">
        <code style="color:var(--primary-light); font-size:13px;"><?= $a->no_anggota ?></code>
      </div>
      <?php if ($a->user_status == 'active'): ?>
        <span class="badge badge-success">Aktif</span>
      <?php else: ?>
        <span class="badge badge-danger">Nonaktif</span>
      <?php endif; ?>
      <div style="margin-top:20px; text-align:left; display:flex; flex-direction:column; gap:12px;">
        <div class="buku-meta-row">
          <span class="label"><i class="fas fa-envelope"></i> Email</span>
          <span class="value" style="font-size:12px;"><?= $a->email ?></span>
        </div>
        <div class="buku-meta-row">
          <span class="label"><i class="fas fa-school"></i> Kelas</span>
          <span class="value"><?= $a->kelas ?></span>
        </div>
        <div class="buku-meta-row">
          <span class="label"><i class="fas fa-phone"></i> No. HP</span>
          <span class="value"><?= $a->no_hp ?></span>
        </div>
        <div class="buku-meta-row">
          <span class="label"><i class="fas fa-map-marker-alt"></i> Alamat</span>
          <span class="value" style="font-size:12px;"><?= $a->alamat ?></span>
        </div>
        <div class="buku-meta-row">
          <span class="label"><i class="fas fa-calendar"></i> Tgl. Daftar</span>
          <span class="value"><?= date('d M Y', strtotime($a->created_at)) ?></span>
        </div>
      </div>
    </div>
  </div>

  <!-- RIWAYAT TRANSAKSI -->
  <div class="card">
    <div class="card-header">
      <div class="card-title"><i class="fas fa-history"></i> Riwayat Transaksi</div>
      <span class="data-count"><?= count($transaksi) ?> transaksi</span>
    </div>
    <?php if ($transaksi):
      $status_map = [
          'menunggu'     => ['label' => 'Menunggu',     'class' => 'badge-warning'],
          'dipinjam'     => ['label' => 'Dipinjam',     'class' => 'badge-info'],
          'dikembalikan' => ['label' => 'Dikembalikan', 'class' => 'badge-success'],
          'ditolak'      => ['label' => 'Ditolak',      'class' => 'badge-danger'],
      ];
    ?>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr><th>Kode</th><th>Buku</th><th>Tgl Pinjam</th><th>Status</th><th>Denda</th><th>Aksi</th></tr>
        </thead>
        <tbody>
          <?php foreach ($transaksi as $t):
            $sm = $status_map[$t->status] ?? ['label' => $t->status, 'class' => 'badge-gray'];
          ?>
          <tr>
            <td><code style="font-size:11px; color:var(--primary-light);"><?= $t->kode_transaksi ?></code></td>
            <td style="font-size:13px; max-width:140px;"><?= $t->judul_buku ?></td>
            <td style="font-size:12px;"><?= date('d M Y', strtotime($t->tgl_pinjam)) ?></td>
            <td><span class="badge <?= $sm['class'] ?>"><?= $sm['label'] ?></span></td>
            <td>
              <?= $t->denda > 0 ? '<span class="text-danger">Rp ' . number_format($t->denda,0,',','.') . '</span>' : '-' ?>
            </td>
            <td>
              <a href="<?= site_url('admin/transaksi/detail/' . $t->id) ?>" class="btn btn-secondary btn-xs">
                <i class="fas fa-eye"></i>
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php else: ?>
    <div class="empty-state">
      <i class="fas fa-exchange-alt"></i>
      <h3>Belum Ada Transaksi</h3>
      <p>Anggota ini belum memiliki riwayat peminjaman.</p>
    </div>
    <?php endif; ?>
  </div>
</div>

</div><!-- close admin-content-wrapper -->
