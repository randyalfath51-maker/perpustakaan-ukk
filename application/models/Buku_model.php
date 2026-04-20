<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku_model extends CI_Model {

    public function get_all($filters = []) {
        $this->db->select('b.*, k.nama_kategori');
        $this->db->from('buku b');
        $this->db->join('kategori k', 'k.id = b.kategori_id', 'left');
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('b.judul', $filters['search']);
            $this->db->or_like('b.pengarang', $filters['search']);
            $this->db->or_like('b.kode_buku', $filters['search']);
            $this->db->or_like('b.isbn', $filters['search']);
            $this->db->group_end();
        }
        if (!empty($filters['kategori_id'])) {
            $this->db->where('b.kategori_id', $filters['kategori_id']);
        }
        if (isset($filters['tersedia']) && $filters['tersedia'] == 1) {
            $this->db->where('b.stok_tersedia >', 0);
        }
        $this->db->order_by('b.judul', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('b.*, k.nama_kategori');
        $this->db->from('buku b');
        $this->db->join('kategori k', 'k.id = b.kategori_id', 'left');
        $this->db->where('b.id', $id);
        return $this->db->get()->row();
    }

    public function insert($data) {
        $this->db->insert('buku', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->update('buku', $data, ['id' => $id]);
    }

    public function hapus($id) {
        return $this->db->delete('buku', ['id' => $id]);
    }

    public function kurangi_stok($id) {
        $this->db->set('stok_tersedia', 'stok_tersedia - 1', FALSE);
        $this->db->where('id', $id);
        $this->db->where('stok_tersedia >', 0);
        return $this->db->update('buku');
    }

    public function tambah_stok($id) {
        $this->db->set('stok_tersedia', 'stok_tersedia + 1', FALSE);
        $this->db->where('id', $id);
        return $this->db->update('buku');
    }

    public function count() {
        return $this->db->count_all('buku');
    }

    public function count_tersedia() {
        return $this->db->where('stok_tersedia >', 0)->from('buku')->count_all_results();
    }

    public function generate_kode() {
        $last = $this->db->like('kode_buku', 'BK-', 'after')->order_by('kode_buku', 'DESC')->limit(1)->get('buku')->row();
        if ($last) {
            $num = intval(substr($last->kode_buku, 3)) + 1;
        } else {
            $num = 1;
        }
        return 'BK-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}
