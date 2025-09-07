<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {

    private $db_anggaran; // koneksi database anggaran

    public function __construct()
    {
        parent::__construct();

        // ambil tahun dari session
        $tahun = $this->session->userdata('tahun_anggaran');

        if ($tahun) {
            // buat nama database sesuai tahun input user
            $db_name = "pa_ta_" . $tahun;

            // load database anggaran
            $this->db_anggaran = $this->load->database($db_name, TRUE);
        }
    }

    /**
     * Ambil total anggaran
     */
    public function get_total_anggaran()
    {
        $this->db_anggaran->select_sum('jumlah', 'total');
        $query = $this->db_anggaran->get('anggaran');
        return $query->row()->total ?? 0;
    }

    /**
     * Ambil total realisasi
     */
    public function get_total_realisasi()
    {
        $this->db_anggaran->select_sum('jumlah', 'total');
        $query = $this->db_anggaran->get('realisasi');
        return $query->row()->total ?? 0;
    }

    /**
     * Ambil data summary per unit kerja
     */
    public function get_summary_unitkerja()
    {
        $this->db_anggaran->select('unit_kerja, SUM(jumlah) as total');
        $this->db_anggaran->from('anggaran');
        $this->db_anggaran->group_by('unit_kerja');
        $query = $this->db_anggaran->get();
        return $query->result();
    }

    /**
     * Contoh ambil 10 transaksi realisasi terakhir
     */
    public function get_recent_realisasi()
    {
        $this->db_anggaran->order_by('tanggal', 'DESC');
        $query = $this->db_anggaran->get('realisasi', 10);
        return $query->result();
    }
}
