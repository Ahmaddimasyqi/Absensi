<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Absensi extends CI_Controller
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

        $this->form_validation->set_rules('pil', 'pil', 'required|trim');
        $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();

        if ($this->form_validation->run() == false) {
            $tanggal = date('Y-m-d');
            $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' ORDER BY masuk_absensi DESC")->result();
            $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();
            $data['kelas_angkatan'] = $this->db->query("SELECT * FROM kelas GROUP BY kelas")->result();
            // $data['siswa'] = $this->db->query("SELECT * FROM siswa ")->result();

            $data['hasil'] = ['index'];
            $this->load->view('template/header', $data);
            $this->load->view('template/sidebar');
            $this->load->view('absensi/laporan', $data);
            $this->load->view('template/footer');
        } else {
            $pilihan = $this->input->post('pilihan');

            if ($pilihan == 'harian') {
                $data['hasil'] = ['harian'];
                $id_kelas = $this->input->post('id_kelas');
                $tanggal = $this->input->post('tanggal');
                // $tahun = $this->input->post('tahun');

                $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->num_rows();
                if ($cari_kelas > 0) {
                    $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' AND id_kelas = $id_kelas ORDER BY id_kelas ASC")->result();
                } elseif ($id_kelas == 111 or $id_kelas == 222 or $id_kelas == 333) {
                    if ($id_kelas == 111) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 7 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
                    } elseif ($id_kelas == 222) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 8 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
                    } elseif ($id_kelas == 333) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 9 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
                    }
                } elseif ($id_kelas == 123) {
                    $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' ORDER BY id_kelas ASC")->result();
                }


                $data['bulan'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' AND id_kelas = $id_kelas")->result();

                $data['id_kelas'] = [$id_kelas];
                $data['tanggal'] = [$tanggal];
                $this->load->view('template/header');
                $this->load->view('template/sidebar');
                $this->load->view('absensi/laporan', $data);
                $this->load->view('template/footer');


            } elseif ($pilihan == 'bulan') {
                $data['hasil'] = ['bulan'];
                $id_kelas = $this->input->post('id_kelas');
                $bulan = $this->input->post('bulan');
                $tahun = $this->input->post('tahun');

                $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->num_rows();
                if ($cari_kelas > 0) {
                    $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE id_kelas = $id_kelas AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' GROUP BY  nis ORDER BY id_kelas, nama ASC")->result();
                } elseif ($id_kelas == 111 or $id_kelas == 222 or $id_kelas == 333) {
                    if ($id_kelas == 111) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 7 AND MONTH(tanggal) = '$bulan' AND YEAR(absensi.tanggal) = '$tahun' GROUP BY  absensi.nis ORDER BY kelas.id_kelas, absensi.nama ASC")->result();
                    } elseif ($id_kelas == 222) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 8 AND MONTH(tanggal) = '$bulan' AND YEAR(absensi.tanggal) = '$tahun' GROUP BY  absensi.nis ORDER BY kelas.id_kelas, absensi.nama ASC")->result();
                    } elseif ($id_kelas == 333) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 9 AND MONTH(tanggal) = '$bulan' AND YEAR(absensi.tanggal) = '$tahun' GROUP BY  absensi.nis ORDER BY kelas.id_kelas, absensi.nama ASC")->result();
                    }
                } elseif ($id_kelas == 123) {
                    $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' GROUP BY nis ORDER BY id_kelas, nama ASC")->result();
                }

                // $data['bulan'] = $this->db->query("SELECT * FROM absensi WHERE MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND id_kelas = $id_kelas")->result();

                $data['id_kelas'] = [$id_kelas];
                $data['bulan_pilih'] = [$bulan];
                $data['tahun_pilih'] = [$tahun];

                $this->load->view('template/header');
                $this->load->view('template/sidebar');
                $this->load->view('absensi/laporan', $data);
                $this->load->view('template/footer');

            } elseif ($pilihan == 'tahun') {
                $data['hasil'] = ['tahun'];
                $id_kelas = $this->input->post('id_kelas');
                // $bulan = $this->input->post('bulan');
                $tahun = $this->input->post('tahun');

                $data['tahun_pilih'] = [$tahun];
                $data['id_kelas'] = [$id_kelas];

                $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->num_rows();
                if ($cari_kelas > 0) {
                    $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE id_kelas = $id_kelas AND YEAR(tanggal) = '$tahun' GROUP BY nis  ORDER BY id_kelas ASC")->result();
                } elseif ($id_kelas == 111 or $id_kelas == 222 or $id_kelas == 333) {
                    if ($id_kelas == 111) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 7 AND YEAR(absensi.tanggal) = '$tahun' GROUP BY absensi.nis ORDER BY kelas.id_kelas ASC")->result();
                    } elseif ($id_kelas == 222) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 8 AND YEAR(absensi.tanggal) = '$tahun' GROUP BY absensi.nis ORDER BY kelas.id_kelas ASC")->result();
                    } elseif ($id_kelas == 333) {
                        $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 9 AND YEAR(absensi.tanggal) = '$tahun' GROUP BY absensi.nis ORDER BY kelas.id_kelas ASC")->result();
                    }
                } elseif ($id_kelas == 123) {
                    $data['siswa'] = $this->db->query("SELECT * FROM absensi  WHERE  YEAR(tanggal) = '$tahun' GROUP BY nis ORDER BY id_kelas ASC")->result();
                }
                $this->load->view('template/header', $data);
                $this->load->view('template/sidebar');
                $this->load->view('absensi/laporan', $data);
                $this->load->view('template/footer');
            } else {
                $tanggal = date('Y-m-d');
                $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' ORDER BY masuk_absensi DESC")->result();
                $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();
                $data['kelas_angkatan'] = $this->db->query("SELECT * FROM kelas GROUP BY kelas")->result();
                // $data['siswa'] = $this->db->query("SELECT * FROM siswa ")->result();

                $data['hasil'] = ['index'];
                $this->load->view('template/header', $data);
                $this->load->view('template/sidebar');
                $this->load->view('absensi/laporan', $data);
                $this->load->view('template/footer');
            }
        }
        // $id_siswa = $this->session->siswadata('id_siswa');
        // $data['surat_valid'] = $this->db->query("SELECT * FROM surat_masuk JOIN disposisi WHERE surat_masuk.status = 4 AND disposisi.id_siswa = $id_siswa ")->result();

    }

    public function ijin()
    {

        $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('absensi/ijin', $data);
        $this->load->view('template/footer');
    }

    public function ijin_aksi()
    {
        $id_kelas = $this->input->post('id_kelas');
        $nis = $this->input->post('nis');
        $keterangan = $this->input->post('keterangan');
        $tanggal =  $this->input->post('tanggal');

        $cari_absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$nis' AND tanggal = '$tanggal' ")->num_rows();
        if ($cari_absen > 0) {
            $absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$nis' AND tanggal = '$tanggal' ")->row();
            $data = [
                'status_absensi' => 'Tidak Masuk',
                'keterangan' => $keterangan
            ];
            $where = [
                'id_absensi' => $absen->id_absensi
            ];
            $this->Model_absensi->update_data($where, $data, 'absensi');
            $this->session->set_flashdata('pesan', "<script> alert('Data absensi".$absen->nama." berhasil di ubah menjadi " . $keterangan . " ')</script>");
            redirect('data/absensi/ijin');
        } elseif ($cari_absen < 1) {
            $cari_siswa = $this->db->query("SELECT * FROM siswa WHERE nis = '$nis' ")->row();

            $datat = [
                'nama' => $cari_siswa->nama,
                'nis' => $cari_siswa->nis,
                'id_kelas' => $cari_siswa->id_kelas,
                'tanggal' => date('Y-m-d'),
                'status_absensi' => 'Tidak Masuk',
                'keterangan' => $keterangan
            ];
            $this->Model_absensi->tambah_absensit($datat, 'absensi');
            $this->session->set_flashdata('pesan', "<script> alert('Data absensi . $cari_siswa->nama .  berhasil di Input " . $keterangan . " ')</script>");
            redirect('data/absensi/ijin');
        }
    }

    function get_siswa()
    {
        $id = $this->input->post('id');
        $data = $this->Model_siswa->get_siswa($id);
        echo json_encode($data);
    }

    public function kunci()
    {

        $data['kelas'] = $this->db->query("SELECT * FROM kelas")->result();

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('absensi/kunci', $data);
        $this->load->view('template/footer');
    }

    public function kunci_absensi()
    {

$id_kelas = $this->input->post("id_kelas");
        $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->num_rows();
        if ($cari_kelas > 0) {
            // $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' AND id_kelas = $id_kelas ORDER BY id_kelas ASC")->result();
            $cari_siswa = $this->db->query("SELECT * FROM siswa  WHERE id_kelas = $id_kelas")->result();
        } elseif ($id_kelas == 111 or $id_kelas == 222 or $id_kelas == 333) {
            if ($id_kelas == 111) {
                // $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 7 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
                $cari_siswa = $this->db->query("SELECT * FROM siswa LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE kelas.kelas = 7 ")->result();
            } elseif ($id_kelas == 222) {
                // $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 8 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
                $cari_siswa = $this->db->query("SELECT * FROM siswa LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE kelas.kelas = 8 ")->result();
            } elseif ($id_kelas == 333) {
                // $data['siswa'] = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 9 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
                $cari_siswa = $this->db->query("SELECT * FROM siswa LEFT JOIN kelas ON siswa.id_kelas = kelas.id_kelas WHERE kelas.kelas = 9 ")->result();
            }
        } elseif ($id_kelas == 123) {
            // $data['siswa'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' ORDER BY id_kelas ASC")->result();
            $cari_siswa = $this->db->query("SELECT * FROM siswa")->result();
        }

        
        $tanggal = date('Y-m-d');
        foreach ($cari_siswa as $carsis) :
            $cari_absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$carsis->nis' AND tanggal = '$tanggal' ")->num_rows();
            if ($cari_absen > 0) {
            } elseif ($cari_absen < 1) {
                $datat = [
                    'nama' => $carsis->nama,
                    'nis' => $carsis->nis,
                    'id_kelas' => $carsis->id_kelas,
                    'tanggal' => date('Y-m-d'),
                    'status_absensi' => 'Tidak Masuk',
                    'keterangan' => 'A'
                ];
                $this->Model_absensi->tambah_absensit($datat, 'absensi');
            }
        endforeach;
        $this->session->set_flashdata('pesan', "<script> alert('Data absensi   berhasil di Kunci  ')</script>");
        redirect('data/absensi/kunci');
    }

    public function harian()
    {
        $id_kelas = $this->input->post('id_kelas');
        $tanggal = $this->input->post('tanggal');
        // $tahun = $this->input->post('tahun');

        $data['siswa'] = $this->db->query("SELECT * FROM siswa WHERE id_kelas = $id_kelas")->result();
        $data['bulan'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' AND id_kelas = $id_kelas")->result();

        $data['id_kelas'] = [$id_kelas];
        $data['tanggal'] = [$tanggal];
        // $data['tahun_pilih']= [$tahun];
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('absensi/laporan_bulan', $data);
        $this->load->view('template/footer');
    }

    public function bulan()
    {
        $id_kelas = $this->input->post('id_kelas');
        $bulan = $this->input->post('bulan');
        $tahun = $this->input->post('tahun');

        $data['siswa'] = $this->db->query("SELECT * FROM siswa WHERE id_kelas = $id_kelas")->result();
        $data['bulan'] = $this->db->query("SELECT * FROM absensi WHERE MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND id_kelas = $id_kelas")->result();

        $data['id_kelas'] = [$id_kelas];
        $data['bulan_pilih'] = [$bulan];
        $data['tahun_pilih'] = [$tahun];
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('absensi/laporan_bulan', $data);
        $this->load->view('template/footer');
    }

    public function tahun()
    {
        $id_kelas = $this->input->post('id_kelas');
        $tanggal = $this->input->post('tanggal');
        // $tahun = $this->input->post('tahun');

        $data['siswa'] = $this->db->query("SELECT * FROM siswa WHERE id_kelas = $id_kelas")->result();
        $data['bulan'] = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' AND id_kelas = $id_kelas")->result();

        $data['id_kelas'] = [$id_kelas];
        $data['tanggal'] = [$tanggal];
        // $data['tahun_pilih']= [$tahun];
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('absensi/laporan_bulan', $data);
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
                $this->session->set_flashdata('pesan', '<span class="glyphicon glyphicon-ok"></span> Data Berhasil di Import ke Database');
                // redirect($_SERVER['HTTP_REFERER']);
                redirect('data/siswa/index');
            } else {
                $this->session->set_flashdata('pesan', '<span class="glyphicon glyphicon-remove"></span> Terjadi Kesalahan');
                // redirect($_SERVER['HTTP_REFERER']);
            }
        } else {
            echo "Tidak ada file yang masuk";
        }
    }

    public function download_harian($id_kelas, $tanggal)
    {
        $data['hasil'] = ['harian'];
        // $id_kelas = $this->input->post('id_kelas');
        // $tanggal = $this->input->post('tanggal');

        $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->num_rows();

        if ($cari_kelas > 0) {
            $siswa = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' AND id_kelas = $id_kelas ORDER BY id_kelas ASC")->result();
        } elseif ($id_kelas == 111 or $id_kelas == 222 or $id_kelas == 333) {
            if ($id_kelas == 111) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 7 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
            } elseif ($id_kelas == 222) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 8 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
            } elseif ($id_kelas == 333) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 9 AND absensi.tanggal = '$tanggal' ORDER BY kelas.id_kelas ASC")->result();
            }
        } elseif ($id_kelas == 123) {
            $siswa = $this->db->query("SELECT * FROM absensi WHERE tanggal = '$tanggal' ORDER BY id_kelas ASC")->result();
        }
        if ($id_kelas == 123) {
            $kel = "Semua ";
        } elseif ($id_kelas == 111) {
            $kel = "7";
        } elseif ($id_kelas == 222) {
            $kel = "8";
        } elseif ($id_kelas == 333) {
            $kel = "9";
        } else {
            $t_kelas = $this->db->query("SELECT sub_kelas FROM kelas WHERE id_kelas = $id_kelas ")->row();
            $kel = $t_kelas->sub_kelas;
        }
        $object = new PHPExcel();

        $object->getProperties()->setCreator("SMP 1 KUDUS");
        $object->getProperties()->setLastModifiedBy("SMP 1 KUDUS");
        $object->getProperties()->setTitle("SMP 1 KUDUS");


        $object->setActiveSheetIndex(0);
        $orgDate = $tanggal;
        $newDate = date("d-m-Y", strtotime($orgDate));
        $object->getActiveSheet()->setCellValue('A1', 'Data Absensi SMP 1 Kudus');
        $object->getActiveSheet()->setCellValue('A2', 'Kelas ' . $kel . ' Tanggal ' . $newDate);

        $object->getActiveSheet()->setCellValue('A4', 'NO');
        $object->getActiveSheet()->setCellValue('B4', 'NIS');
        $object->getActiveSheet()->setCellValue('C4', 'NAMA');
        $object->getActiveSheet()->setCellValue('D4', 'KELAS');
        $object->getActiveSheet()->setCellValue('E4', 'ABSEN');
        $object->getActiveSheet()->setCellValue('F4', 'KETERANGAN');
        $object->getActiveSheet()->setCellValue('G4', 'MASUK PADA');
        // $object->getActiveSheet()->setCellValue('G1', 'MASUK PADA');

        $baris = 5;
        $no = 1;
        foreach ($siswa as $ak) :

            $object->getActiveSheet()->setCellValue('A' . $baris, $no++);
            $object->getActiveSheet()->setCellValue('B' . $baris, $ak->nis);

            $cari_siswa = $this->db->query("SELECT * FROM siswa WHERE nis = $ak->nis ")->row();
            $object->getActiveSheet()->setCellValue('C' . $baris, $cari_siswa->nama);

            $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $ak->id_kelas ")->row();
            $object->getActiveSheet()->setCellValue('D' . $baris, $cari_kelas->sub_kelas);
            $object->getActiveSheet()->setCellValue('E' . $baris, $ak->status_absensi);
            $object->getActiveSheet()->setCellValue('F' . $baris, $ak->keterangan);
            $object->getActiveSheet()->setCellValue('G' . $baris, $ak->masuk_absensi);

            $baris++;
        endforeach;

        $filename = "Data Absensi." . "xlsx";

        $object->getActiveSheet()->setTitle("DATA ABSENSI");

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = PHPExcel_IOFactory::createwriter($object, 'Excel2007');
        $writer->save('php://output');
        exit;
    }


    public function download_bulan($id_kelas, $bulan, $tahun)
    {
        $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->num_rows();
        if ($cari_kelas > 0) {
            $siswa = $this->db->query("SELECT * FROM absensi WHERE id_kelas = $id_kelas AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' GROUP BY  nis ORDER BY id_kelas, nama ASC")->result();
        } elseif ($id_kelas == 111 or $id_kelas == 222 or $id_kelas == 333) {
            if ($id_kelas == 111) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 7 AND MONTH(tanggal) = '$bulan' AND YEAR(absensi.tanggal) = '$tahun' GROUP BY  absensi.nis ORDER BY kelas.id_kelas, absensi.nama ASC")->result();
            } elseif ($id_kelas == 222) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 8 AND MONTH(tanggal) = '$bulan' AND YEAR(absensi.tanggal) = '$tahun' GROUP BY  absensi.nis ORDER BY kelas.id_kelas, absensi.nama ASC")->result();
            } elseif ($id_kelas == 333) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 9 AND MONTH(tanggal) = '$bulan' AND YEAR(absensi.tanggal) = '$tahun' GROUP BY  absensi.nis ORDER BY kelas.id_kelas, absensi.nama ASC")->result();
            }
        } elseif ($id_kelas == 123) {
            $siswa = $this->db->query("SELECT * FROM absensi WHERE MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' GROUP BY nis ORDER BY id_kelas, nama ASC")->result();
        }


        if ($bulan == "01") {
            $bln =  "Januari";
        } elseif ($bulan == "02") {
            $bln =  "Februari";
        } elseif ($bulan == "03") {
            $bln =  "Maret";
        } elseif ($bulan == "04") {
            $bln =  "April";
        } elseif ($bulan == "05") {
            $bln =  "Mei";
        } elseif ($bulan == "06") {
            $bln =  "Juni";
        } elseif ($bulan == "07") {
            $bln =  "Juli";
        } elseif ($bulan == "08") {
            $bln =  "Agustus";
        } elseif ($bulan == "09") {
            $bln =  "September";
        } elseif ($bulan == "10") {
            $bln =  "Oktober";
        } elseif ($bulan == "11") {
            $bln =  "November";
        } elseif ($bulan == "12") {
            $bln = "Desember";
        }
        if ($id_kelas == 123) {
            $kel = "Semua Kelas";
        } elseif ($id_kelas == 111) {
            $kel = "7";
        } elseif ($id_kelas == 222) {
            $kel = "8";
        } elseif ($id_kelas == 333) {
            $kel = "9";
        } else {
            $t_kelas = $this->db->query("SELECT sub_kelas FROM kelas WHERE id_kelas = $id_kelas ")->row();
            $kel = $t_kelas->sub_kelas;
        }


        $object = new PHPExcel();
        $object->getProperties()->setCreator("SMP 1 KUDUS");
        $object->getProperties()->setLastModifiedBy("SMP 1 KUDUS");
        $object->getProperties()->setTitle("SMP 1 KUDUS");

        $object->setActiveSheetIndex(0);

        $object->getActiveSheet()->setCellValue('A1', 'Data Absensi SMP 1 Kudus');
        $object->getActiveSheet()->setCellValue('A2', 'Kelas ' . $kel . ' Periode ' . $bln . " " . $tahun);


        $object->getActiveSheet()->setCellValue('A4', 'NO');
        $object->getActiveSheet()->setCellValue('B4', 'NIS');
        $object->getActiveSheet()->setCellValue('C4', 'NAMA');
        $object->getActiveSheet()->setCellValue('D4', 'KELAS');


        $tanggal = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        for ($i = 1; $i < $tanggal + 1; $i++) {
            if ($i == 1) {
                $cel = "E";
            } elseif ($i == 2) {
                $cel = "F";
            } elseif ($i == 3) {
                $cel = "G";
            } elseif ($i == 4) {
                $cel = "H";
            } elseif ($i == 5) {
                $cel = "I";
            } elseif ($i == 6) {
                $cel = "J";
            } elseif ($i == 7) {
                $cel = "K";
            } elseif ($i == 8) {
                $cel = "L";
            } elseif ($i == 9) {
                $cel = "M";
            } elseif ($i == 10) {
                $cel = "N";
            } elseif ($i == 11) {
                $cel = "O";
            } elseif ($i == 12) {
                $cel = "P";
            } elseif ($i == 13) {
                $cel = "Q";
            } elseif ($i == 14) {
                $cel = "R";
            } elseif ($i == 15) {
                $cel = "S";
            } elseif ($i == 16) {
                $cel = "T";
            } elseif ($i == 17) {
                $cel = "U";
            } elseif ($i == 18) {
                $cel = "V";
            } elseif ($i == 19) {
                $cel = "W";
            } elseif ($i == 20) {
                $cel = "X";
            } elseif ($i == 21) {
                $cel = "Y";
            } elseif ($i == 22) {
                $cel = "Z";
            } elseif ($i == 23) {
                $cel = "AA";
            } elseif ($i == 24) {
                $cel = "AB";
            } elseif ($i == 25) {
                $cel = "AC";
            } elseif ($i == 26) {
                $cel = "AD";
            } elseif ($i == 27) {
                $cel = "AE";
            } elseif ($i == 28) {
                $cel = "AF";
            } elseif ($i == 29) {
                $cel = "AG";
            } elseif ($i == 30) {
                $cel = "AH";
            } elseif ($i == 31) {
                $cel = "AI";
            }

            $object->getActiveSheet()->setCellValue($cel . "4", $i);
        }
        $k = $tanggal + 1;
        if ($k == 29) {
            $cela = "AG";
        } elseif ($k == 30) {
            $cela = "AH";
        } elseif ($k == 31) {
            $cela = "AI";
        } elseif ($k == 32) {
            $cela = "AJ";
        } elseif ($k == 33) {
            $cela = "AK";
        } elseif ($k == 34) {
            $cela = "AL";
        } elseif ($k == 35) {
            $cela = "AM";
        } elseif ($k == 36) {
            $cela = "AN";
        }

        $k2 = $tanggal + 2;
        if ($k2 == 29) {
            $cela2 = "AG";
        } elseif ($k2 == 30) {
            $cela2 = "AH";
        } elseif ($k2 == 31) {
            $cela2 = "AI";
        } elseif ($k2 == 32) {
            $cela2 = "AJ";
        } elseif ($k2 == 33) {
            $cela2 = "AK";
        } elseif ($k2 == 34) {
            $cela2 = "AL";
        } elseif ($k2 == 35) {
            $cela2 = "AM";
        } elseif ($k2 == 36) {
            $cela2 = "AN";
        }

        $k3 = $tanggal + 3;
        if ($k3 == 29) {
            $cela3 = "AG";
        } elseif ($k3 == 30) {
            $cela3 = "AH";
        } elseif ($k3 == 31) {
            $cela3 = "AI";
        } elseif ($k3 == 32) {
            $cela3 = "AJ";
        } elseif ($k3 == 33) {
            $cela3 = "AK";
        } elseif ($k3 == 34) {
            $cela3 = "AL";
        } elseif ($k3 == 35) {
            $cela3 = "AM";
        } elseif ($k3 == 36) {
            $cela3 = "AN";
        }

        $k4 = $tanggal + 4;
        if ($k4 == 29) {
            $cela4 = "AG";
        } elseif ($k4 == 30) {
            $cela4 = "AH";
        } elseif ($k4 == 31) {
            $cela4 = "AI";
        } elseif ($k4 == 32) {
            $cela4 = "AJ";
        } elseif ($k4 == 33) {
            $cela4 = "AK";
        } elseif ($k4 == 34) {
            $cela4 = "AL";
        } elseif ($k4 == 35) {
            $cela4 = "AM";
        } elseif ($k4 == 36) {
            $cela4 = "AN";
        }

        $k5 = $tanggal + 5;
        if ($k5 == 29) {
            $cela5 = "AG";
        } elseif ($k5 == 30) {
            $cela5 = "AH";
        } elseif ($k5 == 31) {
            $cela5 = "AI";
        } elseif ($k5 == 32) {
            $cela5 = "AJ";
        } elseif ($k5 == 33) {
            $cela5 = "AK";
        } elseif ($k5 == 34) {
            $cela5 = "AL";
        } elseif ($k5 == 35) {
            $cela5 = "AM";
        } elseif ($k5 == 36) {
            $cela5 = "AN";
        }
        $object->getActiveSheet()->setCellValue($cela . '4', 'M');
        $object->getActiveSheet()->setCellValue($cela2 . '4', 'T');
        $object->getActiveSheet()->setCellValue($cela3 . '4', 'S');
        $object->getActiveSheet()->setCellValue($cela4 . '4', 'I');
        $object->getActiveSheet()->setCellValue($cela5 . '4', 'A');


        $baris = 5;
        $no = 1;
        foreach ($siswa as $ak) :

            $object->getActiveSheet()->setCellValue('A' . $baris, $no++);
            $object->getActiveSheet()->setCellValue('B' . $baris, $ak->nis);

            // $cari_siswa = $this->db->query("SELECT * FROM siswa WHERE nis = $ak->nis ")->row();
            $object->getActiveSheet()->setCellValue('C' . $baris, $ak->nama);

            $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $ak->id_kelas ")->row();
            $object->getActiveSheet()->setCellValue('D' . $baris, $cari_kelas->sub_kelas);

            $tanggal = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
            for ($i = 1; $i < $tanggal + 1; $i++) {
                if ($i == 1) {
                    $cel = "E";
                } elseif ($i == 2) {
                    $cel = "F";
                } elseif ($i == 3) {
                    $cel = "G";
                } elseif ($i == 4) {
                    $cel = "H";
                } elseif ($i == 5) {
                    $cel = "I";
                } elseif ($i == 6) {
                    $cel = "J";
                } elseif ($i == 7) {
                    $cel = "K";
                } elseif ($i == 8) {
                    $cel = "L";
                } elseif ($i == 9) {
                    $cel = "M";
                } elseif ($i == 10) {
                    $cel = "N";
                } elseif ($i == 11) {
                    $cel = "O";
                } elseif ($i == 12) {
                    $cel = "P";
                } elseif ($i == 13) {
                    $cel = "Q";
                } elseif ($i == 14) {
                    $cel = "R";
                } elseif ($i == 15) {
                    $cel = "S";
                } elseif ($i == 16) {
                    $cel = "T";
                } elseif ($i == 17) {
                    $cel = "U";
                } elseif ($i == 18) {
                    $cel = "V";
                } elseif ($i == 19) {
                    $cel = "W";
                } elseif ($i == 20) {
                    $cel = "X";
                } elseif ($i == 21) {
                    $cel = "Y";
                } elseif ($i == 22) {
                    $cel = "Z";
                } elseif ($i == 23) {
                    $cel = "AA";
                } elseif ($i == 24) {
                    $cel = "AB";
                } elseif ($i == 25) {
                    $cel = "AC";
                } elseif ($i == 26) {
                    $cel = "AD";
                } elseif ($i == 27) {
                    $cel = "AE";
                } elseif ($i == 28) {
                    $cel = "AF";
                } elseif ($i == 29) {
                    $cel = "AG";
                } elseif ($i == 30) {
                    $cel = "AH";
                } elseif ($i == 31) {
                    $cel = "AI";
                }
                $cari_absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis' AND DAY(tanggal) = '$i' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' ")->num_rows();
                if ($cari_absen == 0) {
                    $object->getActiveSheet()->setCellValue($cel . $baris, '');
                } else {
                    $abs = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis' AND DAY(tanggal) = '$i' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' ")->row();
                    $object->getActiveSheet()->setCellValue($cel . $baris, $abs->keterangan);
                }
            }

            $k = $tanggal + 1;
            if ($k == 29) {
                $cela = "AG";
            } elseif ($k == 30) {
                $cela = "AH";
            } elseif ($k == 31) {
                $cela = "AI";
            } elseif ($k == 32) {
                $cela = "AJ";
            } elseif ($k == 33) {
                $cela = "AK";
            } elseif ($k == 34) {
                $cela = "AL";
            } elseif ($k == 35) {
                $cela = "AM";
            } elseif ($k == 36) {
                $cela = "AN";
            }

            $k2 = $tanggal + 2;
            if ($k2 == 29) {
                $cela2 = "AG";
            } elseif ($k2 == 30) {
                $cela2 = "AH";
            } elseif ($k2 == 31) {
                $cela2 = "AI";
            } elseif ($k2 == 32) {
                $cela2 = "AJ";
            } elseif ($k2 == 33) {
                $cela2 = "AK";
            } elseif ($k2 == 34) {
                $cela2 = "AL";
            } elseif ($k2 == 35) {
                $cela2 = "AM";
            } elseif ($k2 == 36) {
                $cela2 = "AN";
            }

            $k3 = $tanggal + 3;
            if ($k3 == 29) {
                $cela3 = "AG";
            } elseif ($k3 == 30) {
                $cela3 = "AH";
            } elseif ($k3 == 31) {
                $cela3 = "AI";
            } elseif ($k3 == 32) {
                $cela3 = "AJ";
            } elseif ($k3 == 33) {
                $cela3 = "AK";
            } elseif ($k3 == 34) {
                $cela3 = "AL";
            } elseif ($k3 == 35) {
                $cela3 = "AM";
            } elseif ($k3 == 36) {
                $cela3 = "AN";
            }

            $k4 = $tanggal + 4;
            if ($k4 == 29) {
                $cela4 = "AG";
            } elseif ($k4 == 30) {
                $cela4 = "AH";
            } elseif ($k4 == 31) {
                $cela4 = "AI";
            } elseif ($k4 == 32) {
                $cela4 = "AJ";
            } elseif ($k4 == 33) {
                $cela4 = "AK";
            } elseif ($k4 == 34) {
                $cela4 = "AL";
            } elseif ($k4 == 35) {
                $cela4 = "AM";
            } elseif ($k4 == 36) {
                $cela4 = "AN";
            }

            $k5 = $tanggal + 5;
            if ($k5 == 29) {
                $cela5 = "AG";
            } elseif ($k5 == 30) {
                $cela5 = "AH";
            } elseif ($k5 == 31) {
                $cela5 = "AI";
            } elseif ($k5 == 32) {
                $cela5 = "AJ";
            } elseif ($k5 == 33) {
                $cela5 = "AK";
            } elseif ($k5 == 34) {
                $cela5 = "AL";
            } elseif ($k5 == 35) {
                $cela5 = "AM";
            } elseif ($k5 == 36) {
                $cela5 = "AN";
            }

            $jumlah_M = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$ak->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->row();
            $jumlah_T = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$ak->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->row();
            $jumlah_S = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$ak->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S'")->row();
            $jumlah_I = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$ak->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->row();
            $jumlah_A = $this->db->query("SELECT COUNT(nis) as jumlah FROM absensi WHERE nis = '$ak->nis' AND MONTH(tanggal) = '$bulan' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A'")->row();

            $object->getActiveSheet()->setCellValue($cela . $baris, $jumlah_M->jumlah);
            $object->getActiveSheet()->setCellValue($cela2 . $baris, $jumlah_T->jumlah);
            $object->getActiveSheet()->setCellValue($cela3 . $baris, $jumlah_S->jumlah);
            $object->getActiveSheet()->setCellValue($cela4 . $baris, $jumlah_I->jumlah);
            $object->getActiveSheet()->setCellValue($cela5 . $baris, $jumlah_A->jumlah);

            $baris++;
        endforeach;

        $filename = "Absensi " . $kel . " " . $bln . " " . $tahun . ".xlsx";

        $object->getActiveSheet()->setTitle("Absensi " . $kel);

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = PHPExcel_IOFactory::createwriter($object, 'Excel2007');
        $writer->save('php://output');
        exit;
    }

    public function download_tahun($id_kelas, $tahun)
    {

        $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $id_kelas ")->num_rows();
        if ($cari_kelas > 0) {
            $siswa = $this->db->query("SELECT * FROM absensi WHERE id_kelas = $id_kelas AND YEAR(tanggal) = '$tahun' GROUP BY nis  ORDER BY id_kelas ASC")->result();
        } elseif ($id_kelas == 111 or $id_kelas == 222 or $id_kelas == 333) {
            if ($id_kelas == 111) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 7 AND YEAR(absensi.tanggal) = '$tahun' GROUP BY absensi.nis ORDER BY kelas.id_kelas ASC")->result();
            } elseif ($id_kelas == 222) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 8 AND YEAR(absensi.tanggal) = '$tahun' GROUP BY absensi.nis ORDER BY kelas.id_kelas ASC")->result();
            } elseif ($id_kelas == 333) {
                $siswa = $this->db->query("SELECT * FROM absensi LEFT JOIN kelas ON absensi.id_kelas = kelas.id_kelas WHERE kelas.kelas = 9 AND YEAR(absensi.tanggal) = '$tahun' GROUP BY absensi.nis ORDER BY kelas.id_kelas ASC")->result();
            }
        } elseif ($id_kelas == 123) {
            $siswa = $this->db->query("SELECT * FROM absensi  WHERE  YEAR(tanggal) = '$tahun' GROUP BY nis ORDER BY id_kelas ASC")->result();
        }


        if ($id_kelas == 123) {
            $kel = "Semua Kelas";
        } elseif ($id_kelas == 111) {
            $kel = "7";
        } elseif ($id_kelas == 222) {
            $kel = "8";
        } elseif ($id_kelas == 333) {
            $kel = "9";
        } else {
            $t_kelas = $this->db->query("SELECT sub_kelas FROM kelas WHERE id_kelas = $id_kelas ")->row();
            $kel = $t_kelas->sub_kelas;
        }


        $object = new PHPExcel();
        $object->getProperties()->setCreator("SMP 1 KUDUS");
        $object->getProperties()->setLastModifiedBy("SMP 1 KUDUS");
        $object->getProperties()->setTitle("SMP 1 KUDUS");

        $object->setActiveSheetIndex(0);

        $object->getActiveSheet()->setCellValue('A1', 'Data Absensi SMP 1 Kudus');
        $object->getActiveSheet()->setCellValue('A2', 'Kelas ' . $kel . ' Periode Tahun '  . $tahun);


        $object->getActiveSheet()->setCellValue('A4', 'NO');
        $object->getActiveSheet()->setCellValue('B4', 'NIS');
        $object->getActiveSheet()->setCellValue('C4', 'NAMA');
        $object->getActiveSheet()->setCellValue('D4', 'KELAS');

        $bln = 60;
        for ($i = 1; $i < $bln + 1; $i++) {
            if ($i == 1) {
                $cel = "E";
            } elseif ($i == 2) {
                $cel = "F";
            } elseif ($i == 3) {
                $cel = "G";
            } elseif ($i == 4) {
                $cel = "H";
            } elseif ($i == 5) {
                $cel = "I";
            } elseif ($i == 6) {
                $cel = "J";
            } elseif ($i == 7) {
                $cel = "K";
            } elseif ($i == 8) {
                $cel = "L";
            } elseif ($i == 9) {
                $cel = "M";
            } elseif ($i == 10) {
                $cel = "N";
            } elseif ($i == 11) {
                $cel = "O";
            } elseif ($i == 12) {
                $cel = "P";
            } elseif ($i == 13) {
                $cel = "Q";
            } elseif ($i == 14) {
                $cel = "R";
            } elseif ($i == 15) {
                $cel = "S";
            } elseif ($i == 16) {
                $cel = "T";
            } elseif ($i == 17) {
                $cel = "U";
            } elseif ($i == 18) {
                $cel = "V";
            } elseif ($i == 19) {
                $cel = "W";
            } elseif ($i == 20) {
                $cel = "X";
            } elseif ($i == 21) {
                $cel = "Y";
            } elseif ($i == 22) {
                $cel = "Z";
            } elseif ($i == 23) {
                $cel = "AA";
            } elseif ($i == 24) {
                $cel = "AB";
            } elseif ($i == 25) {
                $cel = "AC";
            } elseif ($i == 26) {
                $cel = "AD";
            } elseif ($i == 27) {
                $cel = "AE";
            } elseif ($i == 28) {
                $cel = "AF";
            } elseif ($i == 29) {
                $cel = "AG";
            } elseif ($i == 30) {
                $cel = "AH";
            } elseif ($i == 31) {
                $cel = "AI";
            } elseif ($i == 32) {
                $cel = "AJ";
            } elseif ($i == 33) {
                $cel = "AK";
            } elseif ($i == 34) {
                $cel = "AL";
            } elseif ($i == 35) {
                $cel = "AM";
            } elseif ($i == 36) {
                $cel = "AN";
            } elseif ($i == 37) {
                $cel = "AO";
            } elseif ($i == 38) {
                $cel = "AP";
            } elseif ($i == 39) {
                $cel = "AQ";
            } elseif ($i == 40) {
                $cel = "AR";
            } elseif ($i == 41) {
                $cel = "AS";
            } elseif ($i == 42) {
                $cel = "AT";
            } elseif ($i == 43) {
                $cel = "AU";
            } elseif ($i == 44) {
                $cel = "AV";
            } elseif ($i == 45) {
                $cel = "AW";
            } elseif ($i == 46) {
                $cel = "AX";
            } elseif ($i == 47) {
                $cel = "AY";
            } elseif ($i == 48) {
                $cel = "AZ";
            } elseif ($i == 49) {
                $cel = "BA";
            } elseif ($i == 50) {
                $cel = "BB";
            } elseif ($i == 51) {
                $cel = "BC";
            } elseif ($i == 52) {
                $cel = "BD";
            } elseif ($i == 53) {
                $cel = "BE";
            } elseif ($i == 54) {
                $cel = "BF";
            } elseif ($i == 55) {
                $cel = "BG";
            } elseif ($i == 56) {
                $cel = "BH";
            } elseif ($i == 57) {
                $cel = "BI";
            } elseif ($i == 58) {
                $cel = "BJ";
            } elseif ($i == 59) {
                $cel = "BK";
            } elseif ($i == 50) {
                $cel = "BL";
            } elseif ($i == 61) {
                $cel = "BN";
            }

            $lompat = $i - 1;
            if ($lompat == 0) {
                $ak = 'M';
                $isi = 'M';
            } elseif ($ak == 'M') {
                $ak = 'T';
                $isi = 'T';
            } elseif ($ak == 'T') {
                $ak = 'S';
                $isi = 'S';
            } elseif ($ak == 'S') {
                $ak = 'I';
                $isi = 'I';
            } elseif ($ak == 'I') {
                $ak = 'A';
                $isi = 'A';
            } elseif ($ak == 'A') {
                $ak = 'M';
                $isi = 'M';
            } else {
                $ak = '-';
                $isi = '-';
            }

            if ($i == 1) {
                $bln1 =  "Januari";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 6) {
                $bln1 =  "Februari";
            $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 11) {
                $bln1 =  "Maret";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 16) {
                $bln1 =  "April";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 21) {
                $bln1 =  "Mei";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 26) {
                $bln1 =  "Juni";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 31) {
                $bln1 =  "Juli";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 36) {
                $bln1 =  "Agustus";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 41) {
                $bln1 =  "September";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 46) {
                $bln1 =  "Oktober";
            $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 51) {
                $bln1 =  "November";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            } elseif ($i == 56) {
                $bln1 = "Desember";
                $object->getActiveSheet()->setCellValue($cel . "3", $bln1);

            }else{
                $object->getActiveSheet()->setCellValue($cel . "3", "");
            }

            $object->getActiveSheet()->setCellValue($cel . "4", $isi);
        }
        // $k = $bln + 1;

        // $object->getActiveSheet()->setCellValue('Q4', 'JUMLAH');


        $baris = 5;
        $no = 1;
        foreach ($siswa as $ak) :

            $object->getActiveSheet()->setCellValue('A' . $baris, $no++);
            $object->getActiveSheet()->setCellValue('B' . $baris, $ak->nis);

            // $cari_siswa = $this->db->query("SELECT * FROM siswa WHERE nis = $ak->nis ")->row();
            $object->getActiveSheet()->setCellValue('C' . $baris, $ak->nama);

            $cari_kelas = $this->db->query("SELECT * FROM kelas WHERE id_kelas = $ak->id_kelas ")->row();
            $object->getActiveSheet()->setCellValue('D' . $baris, $cari_kelas->sub_kelas);

            $bln = 60;
            for ($i = 1; $i < $bln + 1; $i++) {
                if ($i == 1) {
                    $cel = "E";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '01' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();

                } elseif ($i == 2) {
                    $cel = "F";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '01' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 3) {
                    $cel = "G";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '01' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 4) {
                    $cel = "H";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '01' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 5) {
                    $cel = "I";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '01' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 6) {
                    $cel = "J";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '02' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 7) {
                    $cel = "K";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '02' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 8) {
                    $cel = "L";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '02' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 9) {
                    $cel = "M";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '02' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 10) {
                    $cel = "N";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '02' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 11) {
                    $cel = "O";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '03' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 12) {
                    $cel = "P";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '03' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 13) {
                    $cel = "Q";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '03' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 14) {
                    $cel = "R";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '03' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 15) {
                    $cel = "S";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '03' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 16) {
                    $cel = "T";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '04' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 17) {
                    $cel = "U";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '04' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 18) {
                    $cel = "V";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '04' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 19) {
                    $cel = "W";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '04' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 20) {
                    $cel = "X";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '04' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 21) {
                    $cel = "Y";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '05' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 22) {
                    $cel = "Z";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '05' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 23) {
                    $cel = "AA";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '05' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 24) {
                    $cel = "AB";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '05' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 25) {
                    $cel = "AC";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '05' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 26) {
                    $cel = "AD";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '06' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 27) {
                    $cel = "AE";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '06' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 28) {
                    $cel = "AF";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '06' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 29) {
                    $cel = "AG";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '06' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 30) {
                    $cel = "AH";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '06' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                }elseif ($i == 31) {
                    $cel = "AI";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '07' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 32) {
                    $cel = "AJ";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '07' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 33) {
                    $cel = "AK";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '07' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 34) {
                    $cel = "AL";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '07' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 35) {
                    $cel = "AM";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '07' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 36) {
                    $cel = "AN";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '08' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 37) {
                    $cel = "AO";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '08' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 38) {
                    $cel = "AP";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '08' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 39) {
                    $cel = "AQ";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '08' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 40) {
                    $cel = "AR";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '08' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 41) {
                    $cel = "AS";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '09' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 42) {
                    $cel = "AT";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '09' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 43) {
                    $cel = "AU";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '09' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 44) {
                    $cel = "AV";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '09' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 45) {
                    $cel = "AW";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '09' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 46) {
                    $cel = "AX";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '10' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 47) {
                    $cel = "AY";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '10' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 48) {
                    $cel = "AZ";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '10' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 49) {
                    $cel = "BA";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '10' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 50) {
                    $cel = "BB";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '10' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 51) {
                    $cel = "BC";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '11' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 52) {
                    $cel = "BD";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '11' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 53) {
                    $cel = "BE";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '11' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 54) {
                    $cel = "BF";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '11' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 55) {
                    $cel = "BG";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '11' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 56) {
                    $cel = "BH";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '12' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                } elseif ($i == 57) {
                    $cel = "BI";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '12' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                } elseif ($i == 58) {
                    $cel = "BJ";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '12' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                } elseif ($i == 59) {
                    $cel = "BK";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '12' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                } elseif ($i == 50) {
                    $cel = "BL";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '12' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                } elseif ($i == 61) {
                    $cel = "BN";
                    $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '12' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                }

                // $lompat = $i - 1;
                // if ($lompat == 0) {
                //     $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                //     $abs = 'M';
                //     // $isi = 'M';
                //     // $isi = 1;
                // } elseif ($abs == 'M') {
                //     $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun' AND keterangan = 'T' ")->num_rows();
                //     $abs = 'T';
                //     // $isi = 'T';
                //     // $isi = 2;
                // } elseif ($abs == 'T') {
                //     $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun' AND keterangan = 'S' ")->num_rows();
                //     $abs = 'S';
                //     // $isi = 'S';
                //     // $isi = 3;
                // } elseif ($abs == 'S') {
                //     $isi = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun' AND keterangan = 'I' ")->num_rows();
                //     $abs = 'I';
                //     // $isi = 'I';
                //     // $isi = 4;
                // } elseif ($abs == 'I') {
                //     $isi =  $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun' AND keterangan = 'A' ")->num_rows();
                //     $abs = 'A';
                //     // $isi = 'A';
                //     // $isi = 5;
                // } elseif ($abs == 'A') {
                //     $isi =  $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND MONTH(tanggal) = '$i' AND YEAR(tanggal) = '$tahun' AND keterangan = 'M' ")->num_rows();
                //     $abs = 'M';
                //     // $isi = 'M';
                //     // $isi = 6;
                // } else {
                //     $abs = '-';
                //     $isi = '-';
                // }
            
                
                $object->getActiveSheet()->setCellValue($cel . $baris, $isi);
            }
            // $k = $bln + 1;

            // $jumlah_absen = $this->db->query("SELECT * FROM absensi WHERE nis = '$ak->nis'  AND YEAR(tanggal) = '$tahun' ")->num_rows();
            // $object->getActiveSheet()->setCellValue('Q' . $baris, $jumlah_absen);
            $baris++;
        endforeach;

        $filename = "Absensi " . $kel .  " Tahun " . $tahun . ".xlsx";

        $object->getActiveSheet()->setTitle("Absensi " . $kel);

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
        redirect('data/siswa');
    }
}
