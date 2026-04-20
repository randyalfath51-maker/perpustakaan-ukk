<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile extends MY_Controller {

    public function index() {
        $this->require_login();

        if ($this->session_user['role'] === 'admin') {
            redirect('admin/dashboard');
        }

        $anggota = $this->Anggota_model->get_by_user_id($this->session_user['id']);
        $data = [
            'title'   => 'Lengkapi Profil - Perpustakaan Digital',
            'anggota' => $anggota,
        ];
        $this->render_user('user/profile_form', $data);
    }

    public function save() {
        $this->require_login();

        $user_id      = $this->session_user['id'];
        $nama_lengkap = $this->input->post('nama_lengkap', TRUE);
        $kelas        = $this->input->post('kelas', TRUE);
        $no_hp        = $this->input->post('no_hp', TRUE);
        $alamat       = $this->input->post('alamat', TRUE);

        if (!$nama_lengkap || !$kelas || !$no_hp || !$alamat) {
            $this->session->set_flashdata('error', 'Semua field wajib diisi.');
            redirect('profile');
        }

        $anggota = $this->Anggota_model->get_by_user_id($user_id);

        if ($anggota) {
            // Update
            $this->Anggota_model->update_by_user_id($user_id, [
                'nama_lengkap' => $nama_lengkap,
                'kelas'        => $kelas,
                'no_hp'        => $no_hp,
                'alamat'       => $alamat,
            ]);
            $anggota_id = $anggota->id;
        } else {
            // Insert baru
            $no_anggota = $this->Anggota_model->generate_no_anggota();
            $anggota_id = $this->Anggota_model->insert([
                'user_id'      => $user_id,
                'no_anggota'   => $no_anggota,
                'nama_lengkap' => $nama_lengkap,
                'kelas'        => $kelas,
                'no_hp'        => $no_hp,
                'alamat'       => $alamat,
            ]);
        }

        // Update session
        $session_data = $this->session_user;
        $session_data['anggota_id'] = $anggota_id;
        $this->session->set_userdata('user', $session_data);

        $this->session->set_flashdata('success', 'Profil berhasil disimpan!');
        redirect('user/katalog');
    }
}
