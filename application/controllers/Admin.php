<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_admin();
        // Hitung denda otomatis setiap admin akses
        $this->Transaksi_model->hitung_denda_otomatis();
    }

    // ============================
    // DASHBOARD
    // ============================
    public function dashboard() {
        $data = [
            'title'               => 'Dashboard - Admin Perpustakaan',
            'total_buku'          => $this->Buku_model->count(),
            'total_anggota'       => $this->Anggota_model->count(),
            'total_dipinjam'      => $this->Transaksi_model->count_by_status('dipinjam'),
            'total_menunggu'      => $this->Transaksi_model->count_by_status('menunggu'),
            'total_denda'         => $this->Transaksi_model->count_denda_belum_bayar(),
            'total_dikembalikan'  => $this->Transaksi_model->count_by_status('dikembalikan'),
            'pendapatan_denda'    => $this->Transaksi_model->total_denda_terkumpul(),
            'transaksi_terbaru'   => $this->Transaksi_model->get_all(['status' => 'menunggu']),
        ];
        $this->render_admin('admin/dashboard', $data);
    }

    // ============================
    // ANGGOTA
    // ============================
    public function anggota() {
        $filters = [
            'search' => $this->input->get('search', TRUE),
            'kelas'  => $this->input->get('kelas', TRUE),
        ];
        $data = [
            'title'       => 'Kelola Anggota',
            'anggota'     => $this->Anggota_model->get_all($filters),
            'kelas_list'  => $this->Anggota_model->get_kelas_list(),
            'filters'     => $filters,
        ];
        $this->render_admin('admin/anggota', $data);
    }

    public function anggota_tambah() {
        $data = ['title' => 'Tambah Anggota'];
        $this->render_admin('admin/anggota_form', $data);
    }

    public function anggota_simpan() {
        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);

        // Validasi email unik
        if ($this->User_model->get_by_email($email)) {
            $this->session->set_flashdata('error', 'Email sudah digunakan.');
            redirect('admin/anggota/tambah');
        }

        $user_id = $this->User_model->insert([
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role'     => 'user',
            'status'   => 'active',
        ]);

        $no_anggota = $this->Anggota_model->generate_no_anggota();
        $this->Anggota_model->insert([
            'user_id'      => $user_id,
            'no_anggota'   => $no_anggota,
            'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
            'kelas'        => $this->input->post('kelas', TRUE),
            'no_hp'        => $this->input->post('no_hp', TRUE),
            'alamat'       => $this->input->post('alamat', TRUE),
        ]);

        $this->session->set_flashdata('success', 'Anggota berhasil ditambahkan. No. Anggota: ' . $no_anggota);
        redirect('admin/anggota');
    }

    public function anggota_edit($id) {
        $anggota = $this->Anggota_model->get_by_id($id);
        if (!$anggota) show_404();
        $data = ['title' => 'Edit Anggota', 'anggota' => $anggota];
        $this->render_admin('admin/anggota_form', $data);
    }

    public function anggota_update($id) {
        $anggota = $this->Anggota_model->get_by_id($id);
        if (!$anggota) show_404();

        $this->Anggota_model->update($id, [
            'nama_lengkap' => $this->input->post('nama_lengkap', TRUE),
            'kelas'        => $this->input->post('kelas', TRUE),
            'no_hp'        => $this->input->post('no_hp', TRUE),
            'alamat'       => $this->input->post('alamat', TRUE),
        ]);

        // Update status user jika ada
        $status = $this->input->post('status', TRUE);
        if ($status) {
            $this->User_model->update($anggota->user_id, ['status' => $status]);
        }

        // Update password jika diisi
        $password = $this->input->post('password', TRUE);
        if ($password) {
            $this->User_model->update($anggota->user_id, [
                'password' => password_hash($password, PASSWORD_BCRYPT)
            ]);
        }

        $this->session->set_flashdata('success', 'Data anggota berhasil diperbarui.');
        redirect('admin/anggota');
    }

    public function anggota_hapus($id) {
        $anggota = $this->Anggota_model->get_by_id($id);
        if (!$anggota) show_404();

        // Cek apakah punya transaksi aktif
        $aktif = $this->Transaksi_model->get_all(['anggota_id' => $id, 'status' => 'dipinjam']);
        if ($aktif) {
            $this->session->set_flashdata('error', 'Tidak bisa hapus anggota yang masih meminjam buku.');
            redirect('admin/anggota');
        }

        $this->User_model->update($anggota->user_id, ['status' => 'inactive']);
        $this->session->set_flashdata('success', 'Anggota berhasil dinonaktifkan.');
        redirect('admin/anggota');
    }

    public function anggota_detail($id) {
        $anggota = $this->Anggota_model->get_by_id($id);
        if (!$anggota) show_404();
        $data = [
            'title'     => 'Detail Anggota',
            'anggota'   => $anggota,
            'transaksi' => $this->Transaksi_model->get_all(['anggota_id' => $id]),
        ];
        $this->render_admin('admin/anggota_detail', $data);
    }

    // ============================
    // KATEGORI
    // ============================
    public function kategori() {
        $data = [
            'title'    => 'Kelola Kategori',
            'kategori' => $this->Kategori_model->get_all(),
        ];
        $this->render_admin('admin/kategori', $data);
    }

    public function kategori_tambah() {
        $data = ['title' => 'Tambah Kategori'];
        $this->render_admin('admin/kategori_form', $data);
    }

    public function kategori_simpan() {
        $this->Kategori_model->insert([
            'nama_kategori' => $this->input->post('nama_kategori', TRUE),
            'deskripsi'     => $this->input->post('deskripsi', TRUE),
        ]);
        $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
        redirect('admin/kategori');
    }

    public function kategori_edit($id) {
        $kategori = $this->Kategori_model->get_by_id($id);
        if (!$kategori) show_404();
        $data = ['title' => 'Edit Kategori', 'kategori' => $kategori];
        $this->render_admin('admin/kategori_form', $data);
    }

    public function kategori_update($id) {
        $this->Kategori_model->update($id, [
            'nama_kategori' => $this->input->post('nama_kategori', TRUE),
            'deskripsi'     => $this->input->post('deskripsi', TRUE),
        ]);
        $this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
        redirect('admin/kategori');
    }

    public function kategori_hapus($id) {
        // Cek apakah ada buku dengan kategori ini
        $buku = $this->Buku_model->get_all(['kategori_id' => $id]);
        if ($buku) {
            $this->session->set_flashdata('error', 'Tidak bisa hapus kategori yang masih memiliki buku.');
            redirect('admin/kategori');
        }
        $this->Kategori_model->hapus($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('admin/kategori');
    }

    // ============================
    // BUKU
    // ============================
    public function buku() {
        $filters = [
            'search'      => $this->input->get('search', TRUE),
            'kategori_id' => $this->input->get('kategori_id', TRUE),
        ];
        $data = [
            'title'    => 'Kelola Buku',
            'buku'     => $this->Buku_model->get_all($filters),
            'kategori' => $this->Kategori_model->get_all(),
            'filters'  => $filters,
        ];
        $this->render_admin('admin/buku', $data);
    }

    public function buku_tambah() {
        $data = [
            'title'    => 'Tambah Buku',
            'kategori' => $this->Kategori_model->get_all(),
            'kode'     => $this->Buku_model->generate_kode(),
        ];
        $this->render_admin('admin/buku_form', $data);
    }

    public function buku_simpan() {
        $stok = (int) $this->input->post('stok', TRUE);
        $this->Buku_model->insert([
            'kategori_id'  => $this->input->post('kategori_id', TRUE),
            'kode_buku'    => $this->input->post('kode_buku', TRUE),
            'judul'        => $this->input->post('judul', TRUE),
            'pengarang'    => $this->input->post('pengarang', TRUE),
            'penerbit'     => $this->input->post('penerbit', TRUE),
            'tahun_terbit' => $this->input->post('tahun_terbit', TRUE),
            'isbn'         => $this->input->post('isbn', TRUE),
            'stok'         => $stok,
            'stok_tersedia'=> $stok,
            'deskripsi'    => $this->input->post('deskripsi', TRUE),
            'rak'          => $this->input->post('rak', TRUE),
        ]);
        $this->session->set_flashdata('success', 'Buku berhasil ditambahkan.');
        redirect('admin/buku');
    }

    public function buku_edit($id) {
        $buku = $this->Buku_model->get_by_id($id);
        if (!$buku) show_404();
        $data = [
            'title'    => 'Edit Buku',
            'buku'     => $buku,
            'kategori' => $this->Kategori_model->get_all(),
        ];
        $this->render_admin('admin/buku_form', $data);
    }

    public function buku_update($id) {
        $buku = $this->Buku_model->get_by_id($id);
        if (!$buku) show_404();

        $stok_baru      = (int) $this->input->post('stok', TRUE);
        $stok_lama      = $buku->stok;
        $tersedia_lama  = $buku->stok_tersedia;
        $dipinjam       = $stok_lama - $tersedia_lama;
        $tersedia_baru  = max(0, $stok_baru - $dipinjam);

        $this->Buku_model->update($id, [
            'kategori_id'   => $this->input->post('kategori_id', TRUE),
            'judul'         => $this->input->post('judul', TRUE),
            'pengarang'     => $this->input->post('pengarang', TRUE),
            'penerbit'      => $this->input->post('penerbit', TRUE),
            'tahun_terbit'  => $this->input->post('tahun_terbit', TRUE),
            'isbn'          => $this->input->post('isbn', TRUE),
            'stok'          => $stok_baru,
            'stok_tersedia' => $tersedia_baru,
            'deskripsi'     => $this->input->post('deskripsi', TRUE),
            'rak'           => $this->input->post('rak', TRUE),
        ]);
        $this->session->set_flashdata('success', 'Data buku berhasil diperbarui.');
        redirect('admin/buku');
    }

    public function buku_hapus($id) {
        $buku = $this->Buku_model->get_by_id($id);
        if (!$buku) show_404();

        if ($buku->stok !== $buku->stok_tersedia) {
            $this->session->set_flashdata('error', 'Buku masih dalam peminjaman, tidak bisa dihapus.');
            redirect('admin/buku');
        }

        $this->Buku_model->hapus($id);
        $this->session->set_flashdata('success', 'Buku berhasil dihapus.');
        redirect('admin/buku');
    }

    public function buku_detail($id) {
        $buku = $this->Buku_model->get_by_id($id);
        if (!$buku) show_404();
        $data = ['title' => 'Detail Buku', 'buku' => $buku];
        $this->render_admin('admin/buku_detail', $data);
    }

    // ============================
    // TRANSAKSI
    // ============================
    public function transaksi() {
        $filters = [
            'search'      => $this->input->get('search', TRUE),
            'status'      => $this->input->get('status', TRUE),
            'status_denda'=> $this->input->get('status_denda', TRUE),
            'tgl_dari'    => $this->input->get('tgl_dari', TRUE),
            'tgl_sampai'  => $this->input->get('tgl_sampai', TRUE),
        ];
        $data = [
            'title'     => 'Kelola Transaksi',
            'transaksi' => $this->Transaksi_model->get_all($filters),
            'filters'   => $filters,
        ];
        $this->render_admin('admin/transaksi', $data);
    }

    public function transaksi_detail($id) {
        $transaksi = $this->Transaksi_model->get_by_id($id);
        if (!$transaksi) show_404();
        $data = ['title' => 'Detail Transaksi', 'transaksi' => $transaksi];
        $this->render_admin('admin/transaksi_detail', $data);
    }

    public function transaksi_acc($id) {
        $transaksi = $this->Transaksi_model->get_by_id($id);
        if (!$transaksi || $transaksi->status !== 'menunggu') {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan atau sudah diproses.');
            redirect('admin/transaksi');
        }

        // Cek stok
        $buku = $this->Buku_model->get_by_id($transaksi->buku_id);
        if ($buku->stok_tersedia < 1) {
            $this->session->set_flashdata('error', 'Stok buku habis, tidak bisa disetujui.');
            redirect('admin/transaksi');
        }

        // Kurangi stok
        $this->Buku_model->kurangi_stok($transaksi->buku_id);

        // Update transaksi
        $this->Transaksi_model->update($id, [
            'status'   => 'dipinjam',
            'admin_id' => $this->session_user['id'],
        ]);

        $this->session->set_flashdata('success', 'Pengajuan peminjaman disetujui. Stok buku berkurang.');
        redirect('admin/transaksi');
    }

    public function transaksi_tolak($id) {
        $transaksi = $this->Transaksi_model->get_by_id($id);
        if (!$transaksi || $transaksi->status !== 'menunggu') {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan atau sudah diproses.');
            redirect('admin/transaksi');
        }

        $catatan = $this->input->post('catatan', TRUE);
        $this->Transaksi_model->update($id, [
            'status'   => 'ditolak',
            'catatan'  => $catatan,
            'admin_id' => $this->session_user['id'],
        ]);

        $this->session->set_flashdata('success', 'Pengajuan peminjaman ditolak.');
        redirect('admin/transaksi');
    }

    public function transaksi_kembalikan($id) {
        $transaksi = $this->Transaksi_model->get_by_id($id);
        if (!$transaksi || $transaksi->status !== 'dipinjam') {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan atau sudah diproses.');
            redirect('admin/transaksi');
        }

        $today = date('Y-m-d');
        $tgl_rencana = $transaksi->tgl_kembali_rencana;
        // Gunakan denda dari database sebagai dasar
        $denda = $transaksi->denda;
        $status_denda = $transaksi->status_denda;

        // Hitung denda aktual hari ini jika terlambat
        if ($today > $tgl_rencana) {
            $tgl1 = new DateTime($tgl_rencana);
            $tgl2 = new DateTime($today);
            $selisih = $tgl2->diff($tgl1)->days;
            $denda_aktual = $selisih * 2000;

            // Jika denda aktual lebih besar dari yang tercatat (ada penambahan telat hari)
            // atau jika sebelumnya belum ada denda
            if ($denda_aktual > $transaksi->denda || $transaksi->status_denda === 'tidak_ada') {
                $denda = $denda_aktual;
                $status_denda = 'belum_bayar';
            }
            // Jika denda_aktual == transaksi->denda, biarkan status_denda apa adanya (mungkin sudah_bayar)
        } else {
            // Jika dikembalikan tepat waktu/lebih awal
            $denda = 0;
            $status_denda = 'tidak_ada';
        }

        // Tambah stok kembali
        $this->Buku_model->tambah_stok($transaksi->buku_id);

        $this->Transaksi_model->update($id, [
            'status'             => 'dikembalikan',
            'tgl_kembali_aktual' => $today,
            'denda'              => $denda,
            'status_denda'       => $status_denda,
            'admin_id'           => $this->session_user['id'],
        ]);

        $msg = 'Buku berhasil dikembalikan. ';
        if ($denda > 0) {
            $msg .= 'Denda keterlambatan: Rp ' . number_format($denda, 0, ',', '.');
        }
        $this->session->set_flashdata('success', $msg);
        redirect('admin/transaksi');
    }

    public function transaksi_bayar_denda($id) {
        $transaksi = $this->Transaksi_model->get_by_id($id);
        if (!$transaksi || $transaksi->status_denda !== 'belum_bayar') {
            $this->session->set_flashdata('error', 'Transaksi tidak ditemukan atau denda sudah dibayar.');
            redirect('admin/transaksi');
        }

        $this->Transaksi_model->update($id, ['status_denda' => 'sudah_bayar']);
        $this->session->set_flashdata('success', 'Denda senilai Rp ' . number_format($transaksi->denda, 0, ',', '.') . ' telah dicatat sebagai sudah dibayar.');
        redirect('admin/transaksi');
    }

    public function hitung_denda() {
        $updated = $this->Transaksi_model->hitung_denda_otomatis();
        $this->session->set_flashdata('success', "Berhasil menghitung denda. {$updated} transaksi diperbarui.");
        redirect('admin/transaksi');
    }

    // ============================
    // LAPORAN
    // ============================
    public function laporan() {
        $filters = [
            'tgl_dari'   => $this->input->get('tgl_dari', TRUE) ?: date('Y-m-01'),
            'tgl_sampai' => $this->input->get('tgl_sampai', TRUE) ?: date('Y-m-d'),
            'status'     => $this->input->get('status', TRUE),
        ];
        $data = [
            'title'     => 'Laporan Perpustakaan',
            'transaksi' => $this->Transaksi_model->get_all($filters),
            'filters'   => $filters,
            'rekap'     => [
                'total_transaksi'    => count($this->Transaksi_model->get_all($filters)),
                'total_dipinjam'     => count($this->Transaksi_model->get_all(array_merge($filters, ['status' => 'dipinjam']))),
                'total_dikembalikan' => count($this->Transaksi_model->get_all(array_merge($filters, ['status' => 'dikembalikan']))),
                'total_denda'        => $this->Transaksi_model->total_denda_terkumpul(),
            ],
        ];
        $this->render_admin('admin/laporan', $data);
    }

    public function laporan_cetak() {
        $filters = [
            'tgl_dari'   => $this->input->get('tgl_dari', TRUE) ?: date('Y-m-01'),
            'tgl_sampai' => $this->input->get('tgl_sampai', TRUE) ?: date('Y-m-d'),
            'status'     => $this->input->get('status', TRUE),
        ];
        $data = [
            'title'     => 'Laporan Perpustakaan',
            'transaksi' => $this->Transaksi_model->get_all($filters),
            'filters'   => $filters,
        ];
        $this->load->view('admin/laporan_cetak', $data);
    }
}
