<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->require_user();
    }

    private function get_anggota_or_redirect() {
        $anggota = $this->Anggota_model->get_by_user_id($this->session_user['id']);
        if (!$anggota) {
            $this->session->set_flashdata('error', 'Silakan lengkapi data profil Anda terlebih dahulu.');
            redirect('profile');
        }
        return $anggota;
    }

    // ============================
    // KATALOG
    // ============================
    public function katalog() {
        $filters = [
            'search'      => $this->input->get('search', TRUE),
            'kategori_id' => $this->input->get('kategori_id', TRUE),
            'tersedia'    => $this->input->get('tersedia', TRUE),
        ];
        $data = [
            'title'    => 'Katalog Buku - Perpustakaan Digital',
            'buku'     => $this->Buku_model->get_all($filters),
            'kategori' => $this->Kategori_model->get_all(),
            'filters'  => $filters,
            'anggota'  => $this->Anggota_model->get_by_user_id($this->session_user['id']),
        ];
        $this->render_user('user/katalog', $data);
    }

    public function buku_detail($id) {
        $buku = $this->Buku_model->get_by_id($id);
        if (!$buku) show_404();

        $anggota = $this->Anggota_model->get_by_user_id($this->session_user['id']);
        $sudah_pinjam = false;
        if ($anggota) {
            $sudah_pinjam = $this->Transaksi_model->cek_pinjam_aktif($anggota->id, $id) > 0;
        }

        $data = [
            'title'       => $buku->judul . ' - Perpustakaan Digital',
            'buku'        => $buku,
            'anggota'     => $anggota,
            'sudah_pinjam'=> $sudah_pinjam,
        ];
        $this->render_user('user/buku_detail', $data);
    }

    // ============================
    // TRANSAKSI
    // ============================
    public function transaksi() {
        $anggota = $this->get_anggota_or_redirect();
        // Hitung denda otomatis
        $this->Transaksi_model->hitung_denda_otomatis();
        $data = [
            'title'     => 'Transaksi Saya - Perpustakaan Digital',
            'transaksi' => $this->Transaksi_model->get_by_anggota($anggota->id),
            'anggota'   => $anggota,
        ];
        $this->render_user('user/transaksi', $data);
    }

    public function transaksi_detail($id) {
        $anggota = $this->get_anggota_or_redirect();
        $transaksi = $this->Transaksi_model->get_by_id($id);
        if (!$transaksi || $transaksi->anggota_id != $anggota->id) {
            show_404();
        }
        $data = [
            'title'     => 'Detail Transaksi',
            'transaksi' => $transaksi,
            'anggota'   => $anggota,
        ];
        $this->render_user('user/transaksi_detail', $data);
    }

    public function ajukan_pinjam() {
        $anggota = $this->get_anggota_or_redirect();
        $buku_id = $this->input->post('buku_id', TRUE);

        if (!$buku_id) {
            $this->session->set_flashdata('error', 'ID buku tidak valid.');
            redirect('user/katalog');
        }

        $buku = $this->Buku_model->get_by_id($buku_id);
        if (!$buku) {
            $this->session->set_flashdata('error', 'Buku tidak ditemukan.');
            redirect('user/katalog');
        }

        if ($buku->stok_tersedia < 1) {
            $this->session->set_flashdata('error', 'Stok buku habis, tidak bisa meminjam.');
            redirect('user/buku/' . $buku_id);
        }

        // Cek apakah sudah pinjam buku yang sama
        $sudah_pinjam = $this->Transaksi_model->cek_pinjam_aktif($anggota->id, $buku_id);
        if ($sudah_pinjam > 0) {
            $this->session->set_flashdata('error', 'Anda sudah meminjam atau mengajukan peminjaman buku ini.');
            redirect('user/buku/' . $buku_id);
        }

        $tgl_pinjam         = date('Y-m-d');
        $tgl_kembali_rencana = date('Y-m-d', strtotime('+7 days'));
        $kode_transaksi     = $this->Transaksi_model->generate_kode();

        $this->Transaksi_model->insert([
            'kode_transaksi'       => $kode_transaksi,
            'anggota_id'           => $anggota->id,
            'buku_id'              => $buku_id,
            'tgl_pinjam'           => $tgl_pinjam,
            'tgl_kembali_rencana'  => $tgl_kembali_rencana,
            'status'               => 'menunggu',
            'denda'                => 0,
            'status_denda'         => 'tidak_ada',
        ]);

        $this->session->set_flashdata('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu persetujuan admin. Kode: ' . $kode_transaksi);
        redirect('user/transaksi');
    }
}
