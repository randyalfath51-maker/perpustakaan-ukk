<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function get_by_email($email) {
        return $this->db->get_where('users', ['email' => $email])->row();
    }

    public function get_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }

    public function insert($data) {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->update('users', $data, ['id' => $id]);
    }

    public function get_all($filters = []) {
        $this->db->select('u.*, a.nama_lengkap, a.no_anggota, a.kelas, a.no_hp');
        $this->db->from('users u');
        $this->db->join('anggota a', 'a.user_id = u.id', 'left');
        if (!empty($filters['role'])) {
            $this->db->where('u.role', $filters['role']);
        }
        if (!empty($filters['status'])) {
            $this->db->where('u.status', $filters['status']);
        }
        if (!empty($filters['search'])) {
            $this->db->group_start();
            $this->db->like('u.email', $filters['search']);
            $this->db->or_like('a.nama_lengkap', $filters['search']);
            $this->db->group_end();
        }
        $this->db->order_by('u.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function count_by_role($role) {
        return $this->db->where('role', $role)->from('users')->count_all_results();
    }
}
