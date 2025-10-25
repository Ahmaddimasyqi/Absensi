<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kelas extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if ($this->session->userdata('status') != "Aktif") {
            $this->session->set_flashdata('pesan', "<script> alert('Anda belum Login. Silahkan login terlebih dahulu')</script>");
            $this->session->sess_destroy();
            redirect('auth/login');
        }
        $this->load->helper('tgl_indo');
    }
    public function index()
    {
        // $id_Kelas = $this->session->Kelasdata('id_Kelas');
        // $data['surat_valid'] = $this->db->query("SELECT * FROM surat_masuk JOIN disposisi WHERE surat_masuk.status = 4 AND disposisi.id_Kelas = $id_Kelas ")->result();

        $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('kelas/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('Kelas/tambah');
        $this->load->view('template/footer');
    }
    public function excel()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('Kelas/excel');
        $this->load->view('template/footer');
    }

    public function edit($id_Kelas)
    {
        $data['kelas'] = $this->db->query("SELECT * FROM kelas WHERE id_Kelas = $id_Kelas ")->row();
        $data['hakakses'] = ['admin', 'petugas'];
        $data['status'] = ['Aktif', 'Tidak Aktif'];

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('kelas/edit', $data);
        $this->load->view('template/footer');
    }

    public function lihat($id_kelas)
    {

        $data['kelas'] = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->row();
        $data['hakakses'] = ['admin', 'petugas'];
        $data['status'] = ['Aktif', 'Tidak Aktif'];
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('Kelas/lihat', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        $kelas = $this->input->post('kelas');
        $sub_kelas = $this->input->post('sub_kelas');
      
        $data = array(
            'kelas'    =>  $kelas,
            'sub_kelas' =>  $sub_kelas
                 );
        $this->Model_kelas->tambah_kelas($data, 'kelas');
        redirect('data/kelas/index');
    }

    public function aksi_edit()
    {
        $id_kelas = $this->input->post('id_kelas');
        $kelas = $this->input->post('kelas');
        $sub_kelas = $this->input->post('sub_kelas');

        $data = array(
            'kelas'    =>  $kelas,
            'sub_kelas' =>  $sub_kelas
        );
        $where = [
            'id_kelas' => $id_kelas
        ];
        $this->Model_kelas->update_data($where, $data, 'kelas');

        redirect('data/kelas/index');
    }

    public function import_excel()
    {
        if (isset($_FILES["fileExcel"]["name"])) {
            $path = $_FILES["fileExcel"]["tmp_name"];
            $object = PHPExcel_IOFactory::load($path);
            foreach ($object->getWorksheetIterator() as $worksheet) {
                $highestRow = $worksheet->getHighestRow();
                $highestColumn = $worksheet->getHighestColumn();
                for ($row = 2; $row <= $highestRow; $row++) {
                    $nama = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                    $Kelasname = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                    $password = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                    $nip = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                    $jabatan = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                    $hakakses = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                    $status = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
                    $temp_data[] = array(
                        'nama'    => $nama,
                        'Kelasname'    => $Kelasname,
                        'password'    => $password,
                        'nip'    => $nip,
                        'jabatan'    => $jabatan,
                        'hakakses'    => $hakakses,
                        'status'    => $status
                    );
                }
            }
            $this->load->model('Model_Kelas');
            $insert = $this->Model_Kelas->insert($temp_data);
            if ($insert) {
                $this->session->set_flashdata('pesan', '<span class="glyphicon glyphicon-ok"></span> Data Berhasil di Import ke Database');
                // redirect($_SERVER['HTTP_REFERER']);
                redirect('data/Kelas/index');
            } else {
                $this->session->set_flashdata('pesan', '<span class="glyphicon glyphicon-remove"></span> Terjadi Kesalahan');
                // redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            echo "Tidak ada file yang masuk";
        }
    }

    public function hapus($id_kelas)
    {

        // $cek_hakakses = $this->db->query("SELECT * FROM Kelas WHERE id_Kelas = $id_Kelas")->rows();

        $this->db->delete('Kelas', array('id_kelas' => $id_kelas));
        redirect('data/kelas');
    }
}
