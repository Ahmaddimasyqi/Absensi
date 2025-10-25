<?php
defined('BASEPATH') or exit('No direct script access allowed');

class T extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

      
        $this->load->helper('tgl_indo');
    }

    public function index()
    {
        $nis = $this->input->post('nis');

        if ($nis == '') {
            $data['siswa'] = ['Aplikasi '];
            $data['ada'] = ['Siap di Pakai'];
            $this->load->view('t/index', $data);
        } else {

            //Cek data siswa
            $ceksiswa = $this->db->query("SELECT * FROM siswa WHERE nis = '$nis' ")->num_rows();

            if ($ceksiswa > 0) {
                $siswa = $this->db->query("SELECT * FROM siswa WHERE nis = '$nis' ")->row();
                // $data['ada'] = ['ada'];
                // $this->load->view('t/index', $data);

                //Cek absensi siswa
                $tanggal_hari_ini = date('Y-m-d');
                $cekabsensi = $this->db->query("SELECT * FROM absensi WHERE nis = '$nis' AND tanggal = '$tanggal_hari_ini' ");
                //Jika absensi udah tadi
                if ($cekabsensi->num_rows() < 1) {

                    $cek_waktu = $this->db->query("SELECT * FROM waktu")->row();
                    if (gmdate("H:i:s", time()+60*60*7) > $cek_waktu->masuk_tepat_awal && gmdate("H:i:s", time()+60*60*7) < $cek_waktu->masuk_tepat_akhir) {
                        // $status = 'Tepat waktu';
                        $data['siswa'] = [$siswa->nama];
                        $data['ada'] = ['Tepat waktu'];

                        $datat = [
                            'nis' => $nis,
                            'id_kelas' => $siswa->id_kelas,
                            'tanggal' => date('Y-m-d'),
                            'masuk_absensi' => gmdate("H:i:s", time()+60*60*7),
                            'edit_absensi' => gmdate("H:i:s", time()+60*60*7),
                            'status_absensi' => 'Tepat waktu'
                        ];
                        $this->Model_absensi->tambah_absensit($datat, 'absensi');
                        $this->load->view('t/index', $data);
                    } elseif (gmdate("H:i:s", time()+60*60*7) > $cek_waktu->masuk_telat_awal && gmdate("H:i:s", time()+60*60*7) < $cek_waktu->masuk_telat_akhir) {
                        // $status = 'Telat';
                        $data['siswa'] = [$siswa->nama];
                        $data['ada'] = ['Telat'];

                        $datat = [
                            'nis' => $nis,
                            'id_kelas' => $siswa->id_kelas,
                            'tanggal' => date('Y-m-d'),
                            'masuk_absensi' => gmdate("H:i:s", time()+60*60*7),
                            'edit_absensi' => gmdate("H:i:s", time()+60*60*7),
                            'status_absensi' => 'Terlambat'
                        ];
                        $this->Model_absensi->tambah_absensit($datat, 'absensi');

                        $this->load->view('t/index', $data);
                    } elseif(gmdate("H:i:s", time()+60*60*7) > $cek_waktu->tidak_masuk_awal && gmdate("H:i:s", time()+60*60*7) < $cek_waktu->tidak_masuk_akhir) {
                        //Pesan tampil sudah melakukan absensi
                        $data['ada'] = ['Tidak dapat absen masuk'];
                        $data['siswa'] = [$siswa->nama];

                        $datat = [
                            'nis' => $nis,
                            'id_kelas' => $siswa->id_kelas,
                            'tanggal' => date('Y-m-d'),
                            'masuk_absensi' => date("Y-m-d H:i:s"),
                            'edit_absensi' => date("Y-m-d H:i:s"),
                            'status_absensi' => 'Kesiangan'
                        ];
                        $this->Model_absensi->tambah_absensit($datat, 'absensi');

                        $this->load->view('t/index', $data);
                    }
                } else {
                    //Pesan data siswa tidak ditemukan
                    $data['ada'] = ['sudah absen'];
                    $data['siswa'] = [$siswa->nama];
                    $this->load->view('t/index', $data);
                }
            } else {
                //Pesan data siswa tidak ditemukan
                $data['ada'] = ['tidak ada'];
                $data['siswa'] = ['Data Siswa '];
                $this->load->view('t/index', $data);
            }
        }
    }

    // Select-siswa(nis)
    // Select kelas
    // Insert->absensi


    // SELECT * FROM absensi WHERE id_kelas = $id_kelas 
    // SELECT * FROM absensi WHERE id_sub_kelas = $id_sub_kelas
    // SELECT * FROM absensi WHERE id_sub_kelas = $id_sub_kelas AND tanggal_absensi = $tanggal_absensi

    //Laporan
    //Hari 
    //Tampil data siswa kelas per hari
    // $siswa = $this->db->qurry("SELECT * FROM siswa where id_kelas = $id_kelas ")->result_array();

    // foreach($siswa as $sis){
    //     $cek_absensi = $this->db->qurry("SELECT * FROM absensi where nis = $sis->nis AND tanggal_absensi =  date('Y-m-d') ");
    //     if($cek_absensi > 0){
    //         $t_absensi = $cek_absensi->row();
    //         echo 'Masuk '. $t_absensi->status;
    //     }else{
    //         echo ' Tidak hadir';
    //     }
    // }


    public function cari()
    {
        $nis = $this->input->post('keyword', TRUE);
        //Cek data siswa


        $tanggal_hari_ini = date('Y-m-d');
        $hari = hari($tanggal_hari_ini);

        // cari hari
        $cari_hari = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'hari' AND status = 'aktif' AND hari = '$hari' ")->num_rows();

        // cari tanggal libur
        $cari_tanggal_libur = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal' AND tanggal_libur = '$tanggal_hari_ini' ")->num_rows();

        // cari tanggal awal libur
        $cari_tanggal_libur_lama = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'tanggal_lama' AND tanggal_awal_libur <= '$tanggal_hari_ini' AND tanggal_akhir_libur >= '$tanggal_hari_ini' ")->num_rows();

        if ($cari_hari > 0) {
            $hasil = "Hari ini Libur";
            $oke = ['terima_kasih', $hasil];
            echo json_encode($oke);
        } elseif ($cari_tanggal_libur > 0) {
            $hasil = "Hari ini Libur";
            $oke = ['terima_kasih', $hasil];
            echo json_encode($oke);
        } elseif ($cari_tanggal_libur_lama > 0) {
            $hasil = "Hari ini Libur";
            $oke = ['terima_kasih', $hasil];
            echo json_encode($oke);
        } else {
            // Hari ini tidak libur
            $ceksiswa = $this->db->query("SELECT * FROM siswa WHERE nis = '$nis' ")->num_rows();
            if ($ceksiswa > 0) {
                $siswa = $this->db->query("SELECT * FROM siswa WHERE nis = '$nis' ")->row();
                // $data['ada'] = ['ada'];
                // $this->load->view('t/index', $data);

                //Cek absensi siswa
                $tanggal_hari_ini = date('Y-m-d');
                $cekabsensi = $this->db->query("SELECT * FROM absensi WHERE nis = '$nis' AND tanggal = '$tanggal_hari_ini' ");
                //Jika absensi udah tadi
                if ($cekabsensi->num_rows() < 1) {
                    $cek_waktu = $this->db->query("SELECT * FROM waktu")->row();

                    //waktu masuk tepat waktu
                    if (gmdate("H:i:s", time() + 60 * 60 * 7) > $cek_waktu->masuk_tepat_awal && gmdate("H:i:s", time() + 60 * 60 * 7) < $cek_waktu->masuk_tepat_akhir) {
                        // $status = 'Tepat waktu';
                        $data['siswa'] = [$siswa->nama];
                        $data['ada'] = ['Tepat waktu'];
                        $datat = [
                            'nama' => $siswa->nama,
                            'nis' => $nis,
                            'id_kelas' => $siswa->id_kelas,
                            'tanggal' => date('Y-m-d'),
                            'masuk_absensi' => gmdate('Y-m-d H:i:s', time() + 60 * 60 * 7),
                            'edit_absensi' => gmdate('Y-m-d H:i:s', time() + 60 * 60 * 7),
                            'status_absensi' => 'Tepat waktu',
                            'keterangan' => 'M'
                        ];
                        $this->Model_absensi->tambah_absensit($datat, 'absensi');

                        $hasil = "<span id='nama'>" . $siswa->nama . " Tepat waktu</span>";
                        $oke = ['terima_kasih', $hasil];
                        echo json_encode($oke);

                        // waktu masuk telat
                    } elseif (gmdate("H:i:s", time() + 60 * 60 * 7) > $cek_waktu->masuk_telat_awal && gmdate("H:i:s", time() + 60 * 60 * 7) < $cek_waktu->masuk_telat_akhir) {
                        // $status = 'Telat';
                        $data['siswa'] = [$siswa->nama];
                        $data['ada'] = ['Telat'];
                        $datat = [
                            'nama' => $siswa->nama,
                            'nis' => $nis,
                            'id_kelas' => $siswa->id_kelas,
                            'tanggal' => date('Y-m-d'),
                            'masuk_absensi' => gmdate('Y-m-d H:i:s', time() + 60 * 60 * 7),
                            'edit_absensi' => gmdate('Y-m-d H:i:s', time() + 60 * 60 * 7),
                            'status_absensi' => 'Terlambat',
                            'keterangan' => 'T'
                        ];
                        $this->Model_absensi->tambah_absensit($datat, 'absensi');

                        $hasil = "<span id='nama'>" . $siswa->nama . " Telat</span>";
                        $oke = ['terima_kasih', $hasil];

                        echo json_encode($oke);

                        // waktu absen tidak dapat
                    } elseif (gmdate("H:i:s", time() + 60 * 60 * 7) > $cek_waktu->tidak_masuk_awal && gmdate("H:i:s", time() + 60 * 60 * 7) < $cek_waktu->tidak_masuk_akhir) {
                        //Pesan tampil sudah melakukan absensi
                        $data['ada'] = ['Tidak dapat absen masuk'];
                        $data['siswa'] = [$siswa->nama];
                        // $datat = [
                        //     'nis' => $nis,
                        //     'id_kelas' => $siswa->id_kelas,
                        //     'tanggal' => date('Y-m-d'),
                        //     'masuk_absensi' => gmdate('Y-m-d H:i:s', time() + 60 * 60 * 7),
                        //     'edit_absensi' => gmdate('Y-m-d H:i:s', time() + 60 * 60 * 7),
                        //     'status_absensi' => 'Kesiangan'
                        // ];
                        // $this->Model_absensi->tambah_absensit($datat, 'absensi');
                        // $oke = "<span id='nama'>". $siswa->nama . "</span> Tidak dapat absen masuk";
                        $hasil = "<span id='nama'>" . $siswa->nama . "Tidak dapat absen masuk</span>";

                        // $oke = ['tidak_absen',  $siswa->nama];
                        $oke = ['terima_kasih', $hasil];

                        echo json_encode($oke);
                    } else {
                        //Pesan data siswa tidak dapat absen
                        // $data['ada'] = ['sudah absen'];
                        // $data['siswa'] = [$siswa->nama];

                        // $this->load->view('t/index', $data);
                        $hasil = "<span id='nama'>" . $siswa->nama . " Tidak dapat absen</span>";
                        // $oke = ['tidak_absen',  $siswa->nama];
                        $oke = ['terima_kasih', $hasil];

                        echo json_encode($oke);
                    }

                    // Siswa sudah masuk
                } else {
                    //Pesan data siswa tidak ditemukan
                    // $data['ada'] = ['sudah absen'];
                    // $data['siswa'] = [$siswa->nama];

                    // $this->load->view('t/index', $data);
                    $hasil = "<span id='nama'>" . $siswa->nama . " Sudah Absen </span>";
                    $oke = ['terima_kasih', $hasil];

                    echo json_encode($oke);
                }

                // Data siswa tidak ditemukan
            } else {
                //Pesan data siswa tidak ditemukan
                // $data['ada'] = ['tidak ada'];
                // $data['siswa'] = ['Data Siswa '];
                // $this->load->view('t/index', $data);
                // $oke = ['tidak_absen', 'a'. $siswa->nama . ' Tidak dapat absen'];
                // $oke = ['tidak_absen',  'Tidak dapat absen'];

                $hasil = "<span id='cobalagi'>Data Siswa Tidak Ditemukan </span>";
                $oke = ['coba_lagi', $hasil];

                echo json_encode($oke);
            }

        }                  


    }
 
    
    
            // $barang = $this->Model_barang->get_barang($keyword);
    
            // if (count($barang) > 0) {
    
            // 	$barang_loop = '';
            // 	$barang_loop .= '<tr><th>Kode Barang</th><th>Nama Barang</th><th>Add</th></tr>';
            // 	foreach ($barang as $brg) {
            // 		$barang_loop .= '<tr><td>' . $brg->kode_barang . '</td><td>' . $brg->nama_barang . '</td><td> <a href="' . base_url("pemilik/transaksi/aksi_tambah_barang/$pembeli/$brg->id_barang").'" class="btn btn-danger"><i class="fa fa-plus" </i></a></td></tr>';
            // 	}
            // 	echo json_encode($barang_loop);
            // }



    public function a()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('template/content');
        $this->load->view('template/footer');
    }
}
