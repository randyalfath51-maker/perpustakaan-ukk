<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota_model extends CI_Model {

    public function get_all($filters = []) {
        $this->db->select('a.*, u.email, u.status as user_status');
        $this->db->from('anggota a');
        $this->db->join('users u', 'u.id = a.user_id', 'left');
        $this->db->where('u.role', 'user');
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('a.nama_lengkap', $filters['search']);
            $this->db->or_like('a.no_anggota', $filters['search']);
            $this->db->or_like('a.kelas', $filters['search']);
            $this->db->or_like('u.email', $filters['search']);
            $this->db->group_end();
        }
        if (!empty($filters['kelas'])) {
            $this->db->where('a.kelas', $filters['kelas']);
        }
        $this->db->order_by('a.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('a.*, u.email, u.status as user_status, u.role');
        $this->db->from('anggota a');
        $this->db->join('users u', 'u.id = a.user_id', 'left');
        $this->db->where('a.id', $id);
        return $this->db->get()->row();
    }

    public function get_by_user_id($user_id) {
        return $this->db->get_where('anggota', ['user_id' => $user_id])->row();
    }

    public function insert($data) {
        $this->db->insert('anggota', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->update('anggota', $data, ['id' => $id]);
    }

    public function update_by_user_id($user_id, $data) {
        return $this->db->update('anggota', $data, ['user_id' => $user_id]);
    }

    public function hapus($id) {
        // Get user_id first
        $anggota = $this->get_by_id($id);
        if ($anggota) {
            $this->db->delete('users', ['id' => $anggota->user_id]);
        }
        return $this->db->delete('anggota', ['id' => $id]);
    }

    public function count() {
        return $this->db->where('role', 'user')->from('users u')->join('anggota a', 'a.user_id = u.id')->count_all_results();
    }

    public function generate_no_anggota() {
        $year = date('Y');
        $last = $this->db->like('no_anggota', 'MBR-' . $year, 'after')->order_by('no_anggota', 'DESC')->limit(1)->get('anggota')->row();
        if ($last) {
            $num = intval(substr($last->no_anggota, -4)) + 1;
        } else {
            $num = 1;
        }
        return 'MBR-' . $year . '-' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function get_kelas_list() {
        return $this->db->distinct()->select('kelas')->order_by('kelas')->get('anggota')->result();
    }
}
