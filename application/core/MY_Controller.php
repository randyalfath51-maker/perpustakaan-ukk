<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    protected $session_user;

    public function __construct() {
        parent::__construct();
        $this->load->model(['User_model', 'Anggota_model', 'Buku_model', 'Kategori_model', 'Transaksi_model']);
        $this->session_user = $this->session->userdata('user');
    }

    protected function is_logged_in() {
        return !empty($this->session_user);
    }

    protected function require_login() {
        if (!$this->is_logged_in()) {
            redirect('login');
        }
    }

    protected function require_admin() {
        $this->require_login();
        if ($this->session_user['role'] !== 'admin') {
            $this->session->set_flashdata('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
            redirect('user/katalog');
        }
    }

    protected function require_user() {
        $this->require_login();
        if ($this->session_user['role'] !== 'user') {
            redirect('admin/dashboard');
        }
    }

    protected function render($view, $data = [], $layout = 'layouts/main') {
        $data['session_user'] = $this->session_user;
        $this->load->view('layouts/header', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/footer', $data);
    }

    protected function render_admin($view, $data = []) {
        $data['session_user'] = $this->session_user;
        $this->load->view('layouts/admin_header', $data);
        $this->load->view('admin/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/admin_footer', $data);
    }

    protected function render_user($view, $data = []) {
        $data['session_user'] = $this->session_user;
        $this->load->view('layouts/user_header', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/user_footer', $data);
    }
}
