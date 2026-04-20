<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

    public function get_all() {
        return $this->db->order_by('nama_kategori', 'ASC')->get('kategori')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('kategori', ['id' => $id])->row();
    }

    public function insert($data) {
        $this->db->insert('kategori', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->update('kategori', $data, ['id' => $id]);
    }

    public function hapus($id) {
        return $this->db->delete('kategori', ['id' => $id]);
    }

    public function count() {
        return $this->db->count_all('kategori');
    }
}
