<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
    }

    public function index() {
        // tampilkan form login
        $this->load->view('auth/login');
    }

    public function login() {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);
        $tahun    = $this->input->post('tahun', TRUE); // pilihan tahun anggaran

        $user = $this->User_model->login($username, $password);

        if ($user) {
            // simpan ke session
            $this->session->set_userdata([
                'username'  => $user->username,
                'nama'      => $user->nama,
                'roles'     => $user->roles,   // array roles
                'tahun'     => $tahun,         // tahun anggaran
                'logged_in' => TRUE
            ]);

            redirect('dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
