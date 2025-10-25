<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends CI_Controller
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
        // $id_user = $this->session->userdata('id_user');
        // $data['surat_valid'] = $this->db->query("SELECT * FROM surat_masuk JOIN disposisi WHERE surat_masuk.status = 4 AND disposisi.id_user = $id_user ")->result();

        $data['user'] = $this->db->query("SELECT * FROM user")->result();

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('user/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah()
    {
        $this->load->view('template/header' );
        $this->load->view('template/sidebar');
        $this->load->view('user/tambah');
        $this->load->view('template/footer');
    }
    public function excel()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('user/excel');
        $this->load->view('template/footer');
    }

    public function edit($id_user)
    {
        $data['user'] = $this->db->query("SELECT * FROM user WHERE id_user = $id_user ")->row();
        $data['hakakses'] = ['admin', 'petugas'];
        $data['status'] = ['Aktif', 'Tidak Aktif'];

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('user/edit', $data);
        $this->load->view('template/footer');
    }

    public function lihat($id_user)
    {
 
        $data['user'] = $this->db->query("SELECT * FROM user WHERE id_user = $id_user ")->row();
        $data['hakakses'] = ['admin', 'petugas'];
        $data['status'] = ['Aktif', 'Tidak Aktif'];
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('user/lihat', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        $hakakses = $this->input->post('hakakses');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $jabatan = $this->input->post('jabatan');
        $status = $this->input->post('status');
        $nama = $this->input->post('nama');
        $nip = $this->input->post('nip');

        $data = array(
            'nama'    =>  $nama,
            'nip' =>  $nip,
            'jabatan'    =>  $jabatan,
            'hakakses'    =>  $hakakses,
            'username'    =>  $username,
            'password'    =>  $password,
            'status'      =>  $status
        );
        $this->Model_user->tambah_usert($data, 'user');
        redirect('data/user/index');
     }

    public function aksi_edit()
    {
        $id_user = $this->input->post('id_user');
        $hakakses = $this->input->post('hakakses');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $jabatan = $this->input->post('jabatan');
        $status = $this->input->post('status');
        $nama = $this->input->post('nama');
        $nip = $this->input->post('nip');

        $data = array(
            'nama'    =>  $nama,
            'nip' =>  $nip,
            'jabatan'    =>  $jabatan,
            'hakakses'    =>  $hakakses,
            'username'    =>  $username,
            'password'    =>  $password,
            'status'      =>  $status
        );
        $where = [
            'id_user' => $id_user
        ];
            $this->Model_user->update_data($where, $data, 'user');
       

        redirect('data/user/index');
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
                    $username = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                    $password = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                    $nip = $worksheet->getCellByColumnAndRow(4, $row)->getValue();
                    $jabatan = $worksheet->getCellByColumnAndRow(5, $row)->getValue();
                    $hakakses = $worksheet->getCellByColumnAndRow(6, $row)->getValue();
                    $status = $worksheet->getCellByColumnAndRow(7, $row)->getValue();
                    $temp_data[] = array(
                        'nama'    => $nama,
                        'username'    => $username,
                        'password'    => $password,
                        'nip'    => $nip,
                        'jabatan'    => $jabatan,
                        'hakakses'    => $hakakses,
                        'status'    => $status
                    );
                }
            }
            $this->load->model('Model_user');
            $insert = $this->Model_user->insert($temp_data);
            if ($insert) {
                $this->session->set_flashdata('pesan', "<script> alert('Data Berhasil di Import ke Database')</script>");
                
                // $this->session->set_flashdata('pesan', '<span class="glyphicon glyphicon-ok"></span> Data Berhasil di Import ke Database');
                // redirect($_SERVER['HTTP_REFERER']);
                redirect('data/user/index');
            } else {
                $this->session->set_flashdata('pesan', "<script> alert('Terjadi Kesalahan')</script>");                
                // $this->session->set_flashdata('pesan', '<span class="glyphicon glyphicon-remove"></span> Terjadi Kesalahan');
                // redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            echo "Tidak ada file yang masuk";
        }
    }

        public function download_excel()
    {

        $tbl_data2 = $this->db->query("SELECT * FROM user ")->result();
        // require(APPPATH . 'PHPExcel-1.8/Classes/PHPExcel.php');
        // require(APPPATH . 'PHPExcel-1.8/Classes/PHPExcel/Writer/Excel2007.php');

        $object = new PHPExcel();

        $object->getProperties()->setCreator("SMP 1 KUDUS");
        $object->getProperties()->setLastModifiedBy("SMP 1 KUDUS");
        $object->getProperties()->setTitle("SMP 1 KUDUS");


        $object->setActiveSheetIndex(0);

        $object->getActiveSheet()->setCellValue('A1', 'NO');
        $object->getActiveSheet()->setCellValue('B1', 'NAMA');
        $object->getActiveSheet()->setCellValue('C1', 'USERNAME');
        $object->getActiveSheet()->setCellValue('D1', 'PASSWORD');
        $object->getActiveSheet()->setCellValue('E1', 'NIP');
        $object->getActiveSheet()->setCellValue('F1', 'JABATAN');
        $object->getActiveSheet()->setCellValue('G1', 'HAK AKSES');
        $object->getActiveSheet()->setCellValue('H1', 'STATUS');

        $baris = 2;
        $no = 1;
        foreach ($tbl_data2 as $ak) :

            $object->getActiveSheet()->setCellValue('A' . $baris, $no++);
            $object->getActiveSheet()->setCellValue('B' . $baris, $ak->nama);
            $object->getActiveSheet()->setCellValue('C' . $baris, $ak->username);
            $object->getActiveSheet()->setCellValue('D' . $baris, $ak->password);
            $object->getActiveSheet()->setCellValue('E' . $baris, $ak->nip);
            $object->getActiveSheet()->setCellValue('F' . $baris, $ak->jabatan);
            $object->getActiveSheet()->setCellValue('G' . $baris, $ak->hakakses);
            $object->getActiveSheet()->setCellValue('H' . $baris, $ak->status);

            // $object->getActiveSheet()->setCellValue('E' . $baris, $ak->tanggal);
            $baris++;
        endforeach;

        $filename = "Data User." . "xlsx";

        $object->getActiveSheet()->setTitle("Data User");

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = PHPExcel_IOFactory::createwriter($object, 'Excel2007');
        $writer->save('php://output');
        exit;
    }

    public function hapus($id_user)
    {

        // $cek_hakakses = $this->db->query("SELECT * FROM user WHERE id_user = $id_user")->rows();
    
        $this->db->delete('user', array('id_user' => $id_user));
        redirect('data/user');
    }
}
