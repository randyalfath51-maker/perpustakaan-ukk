<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Laporan Perpustakaan - <?= date('d M Y') ?></title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  body { font-family: Arial, sans-serif; font-size: 12px; color: #222; background: #fff; }
  .print-container { padding: 20px 30px; max-width: 950px; margin: 0 auto; }
  .print-header { text-align: center; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #333; }
  .print-header h1 { font-size: 20px; margin-bottom: 4px; }
  .print-header p { font-size: 12px; color: #555; }
  .report-info { display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 12px; }
  .rekap { display: flex; gap: 16px; margin-bottom: 20px; }
  .rekap-item { flex: 1; border: 1px solid #ddd; border-radius: 6px; padding: 12px; text-align: center; }
  .rekap-item strong { display: block; font-size: 20px; margin-bottom: 4px; }
  table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
  th { background: #f0f0f0; border: 1px solid #ccc; padding: 7px 10px; text-align: left; font-size: 11px; }
  td { border: 1px solid #ddd; padding: 7px 10px; font-size: 11px; vertical-align: middle; }
  tr:nth-child(even) { background: #fafafa; }
  .badge-print { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: bold; }
  .badge-menunggu     { background: #fef9c3; color: #92400e; }
  .badge-dipinjam     { background: #dbeafe; color: #1e40af; }
  .badge-dikembalikan { background: #dcfce7; color: #166534; }
  .badge-ditolak      { background: #fee2e2; color: #991b1b; }
  .print-footer { margin-top: 40px; display: flex; justify-content: space-between; }
  .signature-box { text-align: center; min-width: 180px; }
  .signature-line { margin-top: 60px; border-top: 1px solid #333; padding-top: 4px; font-size: 12px; }
  .no-print { margin-bottom: 16px; }
  @media print {
    .no-print { display: none !important; }
    body { font-size: 10px; }
  }
</style>
</head>
<body>
<div class="print-container">

  <div class="no-print" style="display:flex; gap:10px;">
    <button onclick="window.print()" style="padding:8px 20px; background:#4f46e5; color:#fff; border:none; border-radius:6px; cursor:pointer; font-size:14px;">
      🖨️ Cetak / Simpan PDF
    </button>
    <button onclick="window.close()" style="padding:8px 20px; background:#64748b; color:#fff; border:none; border-radius:6px; cursor:pointer; font-size:14px;">
      ✕ Tutup
    </button>
  </div>

  <div class="print-header">
    <h1>📚 LAPORAN TRANSAKSI PERPUSTAKAAN</h1>
    <p>Sistem Manajemen Perpustakaan Digital</p>
  </div>

  <div class="report-info">
    <div>
      <strong>Periode:</strong>
      <?= date('d F Y', strtotime($filters['tgl_dari'])) ?> s/d <?= date('d F Y', strtotime($filters['tgl_sampai'])) ?>
      <?php if (!empty($filters['status'])): ?>
        | <strong>Status:</strong> <?= ucfirst($filters['status']) ?>
      <?php endif; ?>
    </div>
    <div><strong>Dicetak:</strong> <?= date('d F Y, H:i') ?> WIB</div>
  </div>

  <div class="rekap">
    <div class="rekap-item">
      <strong><?= count($transaksi) ?></strong>
      Total Transaksi
    </div>
    <div class="rekap-item">
      <strong><?= count(array_filter($transaksi, fn($t) => $t->status == 'dipinjam')) ?></strong>
      Sedang Dipinjam
    </div>
    <div class="rekap-item">
      <strong><?= count(array_filter($transaksi, fn($t) => $t->status == 'dikembalikan')) ?></strong>
      Dikembalikan
    </div>
    <div class="rekap-item" style="color:#c0392b;">
      <strong>Rp<?= number_format(array_sum(array_column(array_filter($transaksi, fn($t) => $t->status_denda == 'sudah_bayar'), 'denda')), 0, ',', '.') ?></strong>
      Denda Terkumpul
    </div>
  </div>

  <?php if ($transaksi): ?>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Kode Transaksi</th>
        <th>Nama Anggota</th>
        <th>No. Anggota</th>
        <th>Judul Buku</th>
        <th>Tgl Pinjam</th>
        <th>Tgl Kembali</th>
        <th>Status</th>
        <th>Denda</th>
        <th>Ket. Denda</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; foreach ($transaksi as $t): ?>
      <tr>
        <td><?= $no++ ?></td>
        <td><?= $t->kode_transaksi ?></td>
        <td><?= $t->nama_lengkap ?></td>
        <td><?= $t->no_anggota ?></td>
        <td><?= $t->judul_buku ?></td>
        <td><?= date('d/m/Y', strtotime($t->tgl_pinjam)) ?></td>
        <td>
          <?= date('d/m/Y', strtotime($t->tgl_kembali_rencana)) ?>
          <?= $t->tgl_kembali_aktual ? '(' . date('d/m/Y', strtotime($t->tgl_kembali_aktual)) . ')' : '' ?>
        </td>
        <td>
          <span class="badge-print badge-<?= $t->status ?>">
            <?= ucfirst($t->status) ?>
          </span>
        </td>
        <td><?= $t->denda > 0 ? 'Rp' . number_format($t->denda, 0, ',', '.') : '-' ?></td>
        <td><?= $t->status_denda == 'sudah_bayar' ? 'Lunas' : ($t->status_denda == 'belum_bayar' ? 'Belum' : '-') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php else: ?>
  <p style="text-align:center; color:#888; padding: 30px 0;">Tidak ada data transaksi pada periode ini.</p>
  <?php endif; ?>

  <div class="print-footer">
    <div class="signature-box">
      <p>Mengetahui,</p>
      <p>Kepala Perpustakaan</p>
      <div class="signature-line">(_____________________)</div>
    </div>
    <div class="signature-box">
      <p><?= date('d F Y') ?></p>
      <p>Petugas Perpustakaan</p>
      <div class="signature-line">(_____________________)</div>
    </div>
  </div>

</div>
<script>
// Auto print on load (optional)
// window.onload = function() { window.print(); }
</script>
</body>
</html>
