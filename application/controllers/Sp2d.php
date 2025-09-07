<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sp2d extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }

        $this->load->model('spm_model');
    }

    public function index()
    {
        // $data['jenis_spm'] = $this->Dashboard_model->get_jenis_spm();
        $this->load->view('template/header');
        $this->load->view('data/sp2d/list');
        $this->load->view('template/footer');
    }

    // Ajax untuk DataTables
    public function get_data()
    {
        $list = $this->spm_model->get_datatables();
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $spm) {
            $no++;
            $row = [];
            $row[] = $no;
            $row[] = $spm->no_sp2d;
            $row[] = $spm->tgl_sp2d;
            $row[] = $spm->no_spm;
            $row[] = $spm->tgl_spm;
            $row[] = $spm->jenis_spm;
            $row[] = $spm->uraian_spm;
            $row[] = $spm->file; // tambahkan kolom file_pdf untuk digunakan di DataTable
            $data[] = $row;
        }

        $output = [
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->spm_model->count_all(),
            "recordsFiltered" => $this->spm_model->count_filtered(),
            "data" => $data,
        ];

        echo json_encode($output);
    }

    public function import_csv()
    {

        if (isset($_FILES['file_csv']['name']) && $_FILES['file_csv']['name'] != '') {
            $file_tmp = $_FILES['file_csv']['tmp_name'];

            if (($handle = fopen($file_tmp, "r")) !== FALSE) {
                $row = 0;
                // print_r("<pre>");
                while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
                    // skip baris kosong
                    if ($data === null || count(array_filter($data)) == 0) {
                        continue;
                    }

                    // skip baris judul yang bukan header
                    if ($row == 0 && stripos($data[0], 'DAFTAR SP2D') !== false) {
                        $row++;
                        continue;
                    }

                    // skip header tabel
                    if ($row < 2) {
                        $row++;
                        continue;
                    }

                    // skip baris judul yang bukan header
                    if ($row == 0 && stripos($data[0], 'No') !== false) {
                        $row++;
                        continue;
                    }



                    // cek jumlah kolom sesuai file kamu (misalnya 6 kolom)

                    if (count($data) >= 6) {
                        $no_invoice = explode("/", $data[10]);
                        // print_r($data);
                        $insertData = array(
                            'no_spm'    => $no_invoice[0],
                            'tgl_spm'    => $this->convertToMysqlDate($data[11]),
                            'uraian_spm'    => $data[13],
                            'jenis_spm'    => $data[12],
                            'nilai_spm'    => $data[8],
                            'no_sp2d'    => $data[1],
                            'tgl_sp2d'    => $this->convertToMysqlDate($data[3]),
                            'tahun_anggaran'    => DateTime::createFromFormat('Y', $no_invoice[1]),
                        );
                        $this->spm_model->insert_csv($insertData);
                    }

                    $row++;
                }
                // print_r("</pre>");
                // die();
                fclose($handle);
                $this->session->set_flashdata('success', "Import CSV berhasil! Total data: " . ($row - 1));
            } else {
                $this->session->set_flashdata('error', "Gagal membuka file CSV.");
            }
        } else {
            $this->session->set_flashdata('error', "File CSV belum dipilih.");
        }

        redirect('sp2d');
    }
    function convertToMysqlDate($date)
    {
        // Buat object dari format d-m-Y
        $d = DateTime::createFromFormat('d-m-Y', $date);
        if ($d) {
            return $d->format('Y-m-d'); // format untuk database MySQL
        }
        return null; // jika format salah
    }

    public function delete_pdf($no_spm)
    {
        $file = $this->spm_model->get_pdf($no_spm);
        if ($file && file_exists('./uploads/pdf/' . $file)) {
            unlink('./uploads/pdf/' . $file);
        }
        $this->spm_model->update_pdf($no_spm, null);

        echo json_encode(['status' => 'success']);
    }

    // Lihat PDF
    public function view_pdf($id)
    {
        $pdf = $this->spm_model->get_pdf($id);
        if ($pdf && file_exists(FCPATH . 'uploads/pdf/' . $pdf)) {
            redirect(base_url('uploads/pdf/' . $pdf));
        } else {
            echo "File tidak ditemukan.";
        }
    }

    public function upload_pdf()
    {
        $id = $this->input->post('no_spm');

        $config['upload_path']   = './uploads/pdf/';
        $config['allowed_types'] = 'pdf';
        $config['max_size']      = 5000;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file_pdf')) {
            echo json_encode(['status' => 'error', 'msg' => $this->upload->display_errors()]);
        } else {
            $data = $this->upload->data();
            $this->spm_model->upload_pdf($id, $data['file_name']);
            echo json_encode(['status' => 'success', 'msg' => 'File berhasil diupload']);
        }
    }
}
