<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaksi_model extends CI_Model {

    public function get_all($filters = []) {
        $this->db->select('t.*, a.nama_lengkap, a.no_anggota, b.judul as judul_buku, b.kode_buku, u.email');
        $this->db->from('transaksi t');
        $this->db->join('anggota a', 'a.id = t.anggota_id', 'left');
        $this->db->join('buku b', 'b.id = t.buku_id', 'left');
        $this->db->join('users u', 'u.id = a.user_id', 'left');
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('t.kode_transaksi', $filters['search']);
            $this->db->or_like('a.nama_lengkap', $filters['search']);
            $this->db->or_like('b.judul', $filters['search']);
            $this->db->group_end();
        }
        if (!empty($filters['status'])) {
            $this->db->where('t.status', $filters['status']);
        }
        if (!empty($filters['status_denda'])) {
            $this->db->where('t.status_denda', $filters['status_denda']);
        }
        if (!empty($filters['anggota_id'])) {
            $this->db->where('t.anggota_id', $filters['anggota_id']);
        }
        if (!empty($filters['tgl_dari'])) {
            $this->db->where('t.tgl_pinjam >=', $filters['tgl_dari']);
        }
        if (!empty($filters['tgl_sampai'])) {
            $this->db->where('t.tgl_pinjam <=', $filters['tgl_sampai']);
        }
        $this->db->order_by('t.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('t.*, a.nama_lengkap, a.no_anggota, a.kelas, a.no_hp, a.alamat, b.judul as judul_buku, b.kode_buku, b.pengarang, b.penerbit, u.email, adm.email as admin_email');
        $this->db->from('transaksi t');
        $this->db->join('anggota a', 'a.id = t.anggota_id', 'left');
        $this->db->join('buku b', 'b.id = t.buku_id', 'left');
        $this->db->join('users u', 'u.id = a.user_id', 'left');
        $this->db->join('users adm', 'adm.id = t.admin_id', 'left');
        $this->db->where('t.id', $id);
        return $this->db->get()->row();
    }

    public function get_by_anggota($anggota_id) {
        $this->db->select('t.*, b.judul as judul_buku, b.kode_buku, b.cover');
        $this->db->from('transaksi t');
        $this->db->join('buku b', 'b.id = t.buku_id', 'left');
        $this->db->where('t.anggota_id', $anggota_id);
        $this->db->order_by('t.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function insert($data) {
        $this->db->insert('transaksi', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->update('transaksi', $data, ['id' => $id]);
    }

    public function hitung_denda_otomatis() {
        // Hitung denda untuk transaksi yang terlambat (dipinjam > 7 hari)
        $today = date('Y-m-d');
        $updated = 0;

        $transaksis = $this->db->select('t.id, t.tgl_kembali_rencana, t.denda')
            ->from('transaksi t')
            ->where('t.status', 'dipinjam')
            ->where('t.tgl_kembali_rencana <', $today)
            ->get()->result();

        foreach ($transaksis as $t) {
            $tgl_rencana = new DateTime($t->tgl_kembali_rencana);
            $tgl_today   = new DateTime($today);
            
            // Hitung selisih hari (pastikan positif dan hanya jika telat)
            $interval = $tgl_today->diff($tgl_rencana);
            $selisih_hari = $interval->days;
            
            if ($selisih_hari > 0) {
                $denda_baru = $selisih_hari * 2000;

                // Hanya update jika denda berubah (meningkat)
                if ($t->denda != $denda_baru) {
                    $this->db->update('transaksi', [
                        'denda'        => $denda_baru,
                        'status_denda' => 'belum_bayar', // Set ke belum bayar lagi karena denda bertambah
                    ], ['id' => $t->id]);
                    $updated++;
                }
            }
        }
        return $updated;
    }

    public function generate_kode() {
        $year  = date('Y');
        $month = date('m');
        $prefix = 'TRX-' . $year . $month . '-';
        $last = $this->db->like('kode_transaksi', $prefix, 'after')
            ->order_by('kode_transaksi', 'DESC')
            ->limit(1)
            ->get('transaksi')->row();
        $num = $last ? intval(substr($last->kode_transaksi, -4)) + 1 : 1;
        return $prefix . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function count_by_status($status) {
        return $this->db->where('status', $status)->from('transaksi')->count_all_results();
    }

    public function count_denda_belum_bayar() {
        return $this->db->where('status_denda', 'belum_bayar')->from('transaksi')->count_all_results();
    }

    public function total_denda_terkumpul() {
        $this->db->select_sum('denda');
        $this->db->where('status_denda', 'sudah_bayar');
        $result = $this->db->get('transaksi')->row();
        return $result ? $result->denda : 0;
    }

    public function cek_pinjam_aktif($anggota_id, $buku_id) {
        return $this->db->where('anggota_id', $anggota_id)
            ->where('buku_id', $buku_id)
            ->where_in('status', ['menunggu', 'dipinjam'])
            ->from('transaksi')
            ->count_all_results();
    }
}
