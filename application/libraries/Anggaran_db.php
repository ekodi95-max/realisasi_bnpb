<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Anggaran_db
{

    protected $CI;
    protected $conn;

    public function __construct()
    {
        $this->CI = &get_instance();
    }

    // Koneksi dinamis sesuai tahun anggaran
    public function connect($tahun)
    {
        $config = $this->CI->db->conn_id; // ambil config dari pa_master
        $db_params = array(
            'dsn'      => '',
            'hostname' => $this->CI->db->hostname,
            'username' => $this->CI->db->username,
            'password' => $this->CI->db->password,
            'database' => 'pa_ta_' . $tahun, // beda di sini
            'dbdriver' => $this->CI->db->dbdriver,
            'dbprefix' => '',
            'pconnect' => FALSE,
            'db_debug' => (ENVIRONMENT !== 'production'),
            'cache_on' => FALSE,
            'cachedir' => '',
            'char_set' => 'utf8',
            'dbcollat' => 'utf8_general_ci',
            'swap_pre' => '',
            'encrypt'  => FALSE,
            'compress' => FALSE,
            'stricton' => FALSE,
            'failover' => array(),
            'save_queries' => TRUE
        );

        $this->conn = $this->CI->load->database($db_params, TRUE);
        return $this->conn;
    }
}
