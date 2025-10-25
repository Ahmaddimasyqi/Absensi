<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Siswa extends CI_Controller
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
        // $id_siswa = $this->session->siswadata('id_siswa');
        // $data['surat_valid'] = $this->db->query("SELECT * FROM surat_masuk JOIN disposisi WHERE surat_masuk.status = 4 AND disposisi.id_siswa = $id_siswa ")->result();

        $data['siswa'] = $this->db->query("SELECT * FROM siswa ORDER BY id_kelas, nama ASC")->result();

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('siswa/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah()
    {
        $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('siswa/tambah', $data);
        $this->load->view('template/footer');
    }
    public function excel()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('siswa/excel');
        $this->load->view('template/footer');
    }

    public function edit($id_siswa)
    {
        $data['siswa'] = $this->db->query("SELECT * FROM siswa WHERE id_siswa = $id_siswa ")->row();
        $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();

        $data['hakakses'] = ['admin', 'petugas'];
        $data['status'] = ['Aktif', 'Tidak Aktif'];

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('siswa/edit', $data);
        $this->load->view('template/footer');
    }

    public function lihat($id_siswa)
    {
        $data['siswa'] = $this->db->query("SELECT * FROM siswa WHERE id_siswa = $id_siswa ")->row();
        $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('siswa/lihat', $data);
        $this->load->view('template/footer');
    }

    public function aksi_tambah()
    {
        $nis = $this->input->post('nis');
        $nama = $this->input->post('nama');
        $id_kelas = $this->input->post('id_kelas');
       
        $data = array(
            'nis'    =>  $nis,
            'nama' =>  $nama,
            'id_kelas'    =>  $id_kelas
        );
        $this->Model_siswa->tambah_siswa($data, 'siswa');
        $this->session->set_flashdata('pesan', "<script> alert('Data Siswa Berhasil di Tambahkan  ')</script>");

        redirect('data/siswa/index');
    }

    public function aksi_edit()
    {
        $id_siswa = $this->input->post('id_siswa');
        $nis = $this->input->post('nis');
        $nama = $this->input->post('nama');
        $id_kelas = $this->input->post('id_kelas');

        $data = array(
            'nis'    =>  $nis,
            'nama' =>  $nama,
            'id_kelas'    =>  $id_kelas
        );

  
        $where = [
            'id_siswa' => $id_siswa
        ];
        $this->Model_siswa->update_data($where, $data, 'siswa');

        $this->session->set_flashdata('pesan', "<script> alert('Data Siswa Berhasil di Ubah  ')</script>");

        redirect('data/siswa/index');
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
                    $nis = $worksheet->getCellByColumnAndRow(1, $row)->getValue();
                    $nama = $worksheet->getCellByColumnAndRow(2, $row)->getValue();
                    $id_kelas = $worksheet->getCellByColumnAndRow(3, $row)->getValue();
                 
                    $temp_data[] = array(
                        'nis'    => $nis,
                        'nama'    => $nama,
                        'id_kelas'    => $id_kelas
                        
                    );
                }
            }
            $this->load->model('Model_siswa');
            $insert = $this->Model_siswa->insert($temp_data);
            if ($insert) {
        $this->session->set_flashdata('pesan', "<script> alert('Data Berhasil Siswa di Import ke Database ')</script>");

                // $this->session->set_flashdata('pesan', '<span class="glyphicon glyphicon-ok"></span> Data Berhasil di Import ke Database');
                // redirect($_SERVER['HTTP_REFERER']);
                redirect('data/siswa/index');
            } else {
        $this->session->set_flashdata('pesan', "<script> alert('Terjadi Kesalahan ')</script>");
                redirect('data/siswa/index');

                // $this->session->set_flashdata('pesan', '<span class="glyphicon glyphicon-remove"></span> Terjadi Kesalahan');
                // redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            // echo "";
            $this->session->set_flashdata('pesan', "<script> alert('Tidak ada file yang masuk ')</script>");
            redirect('data/siswa/index');
        }
    }

    public function download_excel()
    {

        $tbl_data2 = $this->db->query("SELECT * FROM siswa ")->result();
        // require(APPPATH . 'PHPExcel-1.8/Classes/PHPExcel.php');
        // require(APPPATH . 'PHPExcel-1.8/Classes/PHPExcel/Writer/Excel2007.php');

        $object = new PHPExcel();

        $object->getProperties()->setCreator("SMP 1 KUDUS");
        $object->getProperties()->setLastModifiedBy("SMP 1 KUDUS");
        $object->getProperties()->setTitle("SMP 1 KUDUS");


        $object->setActiveSheetIndex(0);

        $object->getActiveSheet()->setCellValue('A1', 'NO');
        $object->getActiveSheet()->setCellValue('B1', 'NIS');
        $object->getActiveSheet()->setCellValue('C1', 'NAMA');
        $object->getActiveSheet()->setCellValue('D1', 'KELAS');

        $baris = 2;
        $no = 1;
        foreach ($tbl_data2 as $ak) :

            $object->getActiveSheet()->setCellValue('A' . $baris, $no++);
            $object->getActiveSheet()->setCellValue('B' . $baris, $ak->nis);
            $object->getActiveSheet()->setCellValue('C' . $baris, $ak->nama);

            $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $ak->id_kelas ")->row();
            $object->getActiveSheet()->setCellValue('D' . $baris, $cari_kelas->sub_kelas);
            // $object->getActiveSheet()->setCellValue('E' . $baris, $ak->tanggal);
            $baris++;
        endforeach;

        $filename = "Data Siswa." . "xlsx";

        $object->getActiveSheet()->setTitle("Data Siswa");

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = PHPExcel_IOFactory::createwriter($object, 'Excel2007');
        $writer->save('php://output');
        exit;
    }

    public function hapus($id_siswa)
    {

        // $cek_hakakses = $this->db->query("SELECT * FROM siswa WHERE id_siswa = $id_siswa")->rows();

        $this->db->delete('siswa', array('id_siswa' => $id_siswa));
        $this->session->set_flashdata('pesan', "<script> alert('Data Siswa Berhasil di Hapus  ')</script>");

        redirect('data/siswa');
    }


    public function hapus_siswa()
    {
        $this->form_validation->set_rules('id_kelas', 'id_kelas', 'required|trim');
        $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();

        if ($this->form_validation->run() == false) {

            $this->load->view('template/header');
            $this->load->view('template/sidebar');
            $this->load->view('siswa/hapus_siswa', $data);
            $this->load->view('template/footer');
        } else {
            $id_kelas = $this->input->post('id_kelas');

            $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->num_rows();
            if ($cari_kelas > 0) {
                $this->db->delete('siswa', array('id_kelas' => $id_kelas));
                $this->session->set_flashdata('pesan', "<script> alert('Data Siswa Berhasil di Hapus  ')</script>");
                redirect('data/siswa/hapus_siswa');
            } elseif ($id_kelas == 111 or $id_kelas == 222 or $id_kelas == 333) {
                if ($id_kelas == 111) {
                    $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE kelas = '7' ")->result();
                    foreach ($cari_kelas as $car_klas) :
                        $this->db->delete('siswa', array('id_kelas' => $car_klas->id_kelas));
                    endforeach;
                    $this->session->set_flashdata('pesan', "<script> alert('Data Siswa Berhasil di Hapus  ')</script>");
                    redirect('data/siswa/hapus_siswa');
                } elseif ($id_kelas == 222) {
                    $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE kelas = '8' ")->result();
                    foreach ($cari_kelas as $car_klas) :
                        $this->db->delete('siswa', array('id_kelas' => $car_klas->id_kelas));
                    endforeach;
                    $this->session->set_flashdata('pesan', "<script> alert('Data Siswa Berhasil di Hapus  ')</script>");
                    redirect('data/siswa/hapus_siswa');
                } elseif ($id_kelas == 333) {
                    $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE kelas = '9' ")->result();
                    foreach ($cari_kelas as $car_klas) :
                        $this->db->delete('siswa', array('id_kelas' => $car_klas->id_kelas));
                    endforeach;
                    $this->session->set_flashdata('pesan', "<script> alert('Data Siswa Berhasil di Hapus  ')</script>");
                    redirect('data/siswa/hapus_siswa');
                }
            } elseif ($id_kelas == 123) {
                $this->db->empty_table('siswa');
                $this->session->set_flashdata('pesan', "<script> alert('Data Siswa Berhasil di Hapus  ')</script>");
                redirect('data/siswa/hapus_siswa');

            }
        }
    }
}
