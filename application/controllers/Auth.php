<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('form_validation');
    }

    public function index() {
        if ($this->is_logged_in()) {
            $role = $this->session_user['role'];
            redirect($role === 'admin' ? 'admin/dashboard' : 'user/katalog');
        }
        redirect('login');
    }

    public function login() {
        if ($this->is_logged_in()) {
            redirect($this->session_user['role'] === 'admin' ? 'admin/dashboard' : 'user/katalog');
        }
        $data['title'] = 'Login - Perpustakaan Digital';
        $this->load->view('auth/login', $data);
    }

    public function login_process() {
        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);

        if (!$email || !$password) {
            $this->session->set_flashdata('error', 'Email dan password wajib diisi.');
            redirect('login');
        }

        $user = $this->User_model->get_by_email($email);

        if (!$user || !password_verify($password, $user->password)) {
            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('login');
        }

        if ($user->status === 'inactive') {
            $this->session->set_flashdata('error', 'Akun Anda dinonaktifkan. Hubungi admin.');
            redirect('login');
        }

        // Cek apakah sudah mengisi profil (untuk user biasa)
        $anggota = $this->Anggota_model->get_by_user_id($user->id);

        $session_data = [
            'id'         => $user->id,
            'email'      => $user->email,
            'role'       => $user->role,
            'status'     => $user->status,
            'anggota_id' => $anggota ? $anggota->id : null,
        ];
        $this->session->set_userdata('user', $session_data);

        if ($user->role === 'admin') {
            redirect('admin/dashboard');
        } else {
            // Jika belum punya profil, arahkan ke form profil
            if (!$anggota && $user->status === 'pending') {
                // Aktifkan dulu
                $this->User_model->update($user->id, ['status' => 'active']);
                $updated = $session_data;
                $updated['status'] = 'active';
                $this->session->set_userdata('user', $updated);
                redirect('profile');
            }
            redirect('user/katalog');
        }
    }

    public function register() {
        if ($this->is_logged_in()) {
            redirect('login');
        }
        $data['title'] = 'Daftar Akun - Perpustakaan Digital';
        $this->load->view('auth/register', $data);
    }

    public function register_process() {
        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password', TRUE);
        $confirm  = $this->input->post('confirm_password', TRUE);

        if (!$email || !$password || !$confirm) {
            $this->session->set_flashdata('error', 'Semua field wajib diisi.');
            redirect('register');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->session->set_flashdata('error', 'Format email tidak valid.');
            redirect('register');
        }

        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password minimal 6 karakter.');
            redirect('register');
        }

        if ($password !== $confirm) {
            $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok.');
            redirect('register');
        }

        // Cek email sudah dipakai
        $existing = $this->User_model->get_by_email($email);
        if ($existing) {
            $this->session->set_flashdata('error', 'Email sudah terdaftar.');
            redirect('register');
        }

        $user_id = $this->User_model->insert([
            'email'    => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'role'     => 'user',
            'status'   => 'pending',
        ]);

        // Set session dan redirect ke form profil
        $session_data = [
            'id'         => $user_id,
            'email'      => $email,
            'role'       => 'user',
            'status'     => 'pending',
            'anggota_id' => null,
        ];
        $this->session->set_userdata('user', $session_data);

        // Aktifkan akun
        $this->User_model->update($user_id, ['status' => 'active']);
        $session_data['status'] = 'active';
        $this->session->set_userdata('user', $session_data);

        $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan lengkapi data diri Anda.');
        redirect('profile');
    }

    public function logout() {
        $this->session->unset_userdata('user');
        $this->session->sess_destroy();
        redirect('login');
    }
}
