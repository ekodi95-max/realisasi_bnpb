<?php
class Spm_model extends CI_Model
{

    var $table = 'tbl_spm';
    var $column_order = ['no_sp2d', 'tgl_sp2d', 'no_spm', 'tgl_spm', 'uraian_spm', 'jenis_spm'];
    var $column_search = ['no_sp2d', 'no_spm', 'uraian_spm', 'jenis_spm'];
    var $order = ['tgl_spm' => 'desc'];

    private $db_anggaran; // koneksi database anggaran

    public function __construct()
    {
        parent::__construct();

        // ambil tahun dari session
        $tahun = $this->session->userdata('tahun');

        if (!$tahun) {
            show_error("Tahun anggaran belum dipilih. Silakan login kembali.");
        }

        // load koneksi dinamis
        $this->load->library('Anggaran_db');
        $this->db_anggaran = $this->anggaran_db->connect($tahun);
    }
    public function insert_csv($data)
    {
        // Cek apakah no_spm sudah ada
        $this->db_anggaran->where('no_spm', $data['no_spm']);
        $query = $this->db_anggaran->get('tbl_spm');

        if ($query->num_rows() == 0) {
            // Jika belum ada → insert
            $this->db_anggaran->insert('tbl_spm', $data);
            return true;
        } else {
            // Jika sudah ada → skip
            return false;
        }
    }


    private function _get_datatables_query()
    {
        // print_r($this->table);
        $this->db_anggaran->from($this->table);

        $i = 0;
        foreach ($this->column_search as $item) {
            if ($_POST['search']['value']) {
                if ($i === 0) {
                    $this->db_anggaran->group_start();
                    $this->db_anggaran->like($item, $_POST['search']['value']);
                } else {
                    $this->db_anggaran->or_like($item, $_POST['search']['value']);
                }
                if (count($this->column_search) - 1 == $i)
                    $this->db_anggaran->group_end();
            }
            $i++;
        }

        if (isset($_POST['order'])) {
            $this->db_anggaran->order_by(
                $this->column_order[$_POST['order']['0']['column']],
                $_POST['order']['0']['dir']
            );
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db_anggaran->order_by(key($order), $order[key($order)]);
        }
    }

    function get_datatables()
    {
        $this->_get_datatables_query();
        if ($_POST['length'] != -1)
            $this->db_anggaran->limit($_POST['length'], $_POST['start']);
        $query = $this->db_anggaran->get();
        return $query->result();
    }

    function count_filtered()
    {
        $this->_get_datatables_query();
        return $this->db_anggaran->get()->num_rows();
    }

    function count_all()
    {
        $this->db_anggaran->from($this->table);
        return $this->db_anggaran->count_all_results();
    }

    // Simpan nama file PDF
    public function upload_pdf($no_spm, $filename)
    {
        $this->db_anggaran->where('no_spm', $no_spm);
        return $this->db_anggaran->update('tbl_spm', ['file' => $filename]);
    }

    // Ambil nama file PDF
    public function get_pdf($id_spm)
    {
        $this->db_anggaran->select('file');
        $this->db_anggaran->where('id_spm', $id_spm);
        $row = $this->db_anggaran->get('tbl_spm')->row();
        return $row ? $row->file : null;
    }

    public function update_pdf($no_spm, $filename = NULL)
    {
        $this->db_anggaran->where('no_spm', $no_spm);
        return $this->db_anggaran->update('tbl_spm', ['file' => $filename]);
    }
}
