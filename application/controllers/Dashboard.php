<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $this->load->model('Dashboard_model');
    }

    public function index() {
        // $data['jenis_spm'] = $this->Dashboard_model->get_jenis_spm();
        $this->load->view('template/header');
        $this->load->view('dashboard/index');
        $this->load->view('template/footer');
    }

    public function tambah_spm() {
        // if ($this->input->method() === 'post') {
        //     $data = [
        //         'no_spm'     => $this->input->post('no_spm'),
        //         'tgl_spm'    => $this->input->post('tgl_spm'),
        //         'jenis_spm'  => $this->input->post('jenis_spm'),
        //         'jumlah'     => $this->input->post('jumlah'),
        //         'keterangan' => $this->input->post('keterangan'),
        //     ];

        //     if ($this->Dashboard_model->insert_spm($data)) {
        //         $this->session->set_flashdata('success', 'Data SPM berhasil ditambahkan');
        //     } else {
        //         $this->session->set_flashdata('error', 'Gagal menambahkan data SPM');
        //     }

        //     redirect('dashboard');
        // }
    }
}
