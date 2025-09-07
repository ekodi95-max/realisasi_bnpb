<?php
class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        // database user di pa_master
        $this->db = $this->load->database('pa_master', TRUE);
    }

    public function login($username, $password) {
        // cari user
        $this->db->select('username, nama, nip');
        $this->db->from('tbl_users');
        $this->db->where('username', $username);
        $this->db->where('password', md5($password));
        $query = $this->db->get();

        if ($query->num_rows() == 1) {
            $user = $query->row();

            // ambil roles via join
            $this->db->select('r.id as role_id, r.role_name');
            $this->db->from('tbl_roles r');
            $this->db->join('tbl_user_roles ur', 'ur.role_id = r.id');
            $this->db->where('ur.user_id', $user->id);
            $roles = $this->db->get()->result_array();

            // masukkan roles ke object user
            $user->roles = $roles;

            return $user;
        }
        return false;
    }
}
