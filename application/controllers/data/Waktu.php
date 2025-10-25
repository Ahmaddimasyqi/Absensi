<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Waktu extends CI_Controller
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
        // $id_waktu = $this->session->waktudata('id_waktu');
        // $data['surat_valid'] = $this->db->query("SELECT * FROM surat_masuk JOIN disposisi WHERE surat_masuk.status = 4 AND disposisi.id_waktu = $id_waktu ")->result();

        $data['waktu'] = $this->db->query("SELECT * FROM waktu")->row();

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('waktu/index', $data);
        $this->load->view('template/footer');
    }

    public function tambah()
    {
        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('waktu/tambah');
        $this->load->view('template/footer');
    }


    public function edit($id_waktu)
    {
        $data['waktu'] = $this->db->query("SELECT * FROM waktu WHERE id_waktu = $id_waktu ")->row();
        $data['hakakses'] = ['admin', 'petugas'];
        $data['status'] = ['Aktif', 'Tidak Aktif'];

        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('waktu/edit', $data);
        $this->load->view('template/footer');
    }

    public function lihat($id_waktu)
    {

        $data['waktu'] = $this->db->query("SELECT * FROM waktu WHERE id_waktu = $id_waktu ")->row();
        $data['hakakses'] = ['admin', 'petugas'];
        $data['status'] = ['Aktif', 'Tidak Aktif'];
        $this->load->view('template/header', $data);
        $this->load->view('template/sidebar');
        $this->load->view('waktu/lihat', $data);
        $this->load->view('template/footer');
    }


    public function aksi_edit()
    {
        $id_waktu = $this->input->post('id_waktu');
        $masuk_tepat_awal = $this->input->post('masuk_tepat_awal');
        $masuk_tepat_akhir = $this->input->post('masuk_tepat_akhir');
        $masuk_telat_awal = $this->input->post('masuk_telat_awal');
        $masuk_telat_akhir = $this->input->post('masuk_telat_akhir');
        $tidak_masuk_awal = $this->input->post('tidak_masuk_awal');
        $tidak_masuk_akhir = $this->input->post('tidak_masuk_akhir');
        $pulang_awal = $this->input->post('pulang_awal');
        $pulang_akhir = $this->input->post('pulang_akhir');


        $data = array(

            'masuk_tepat_awal'    =>  $masuk_tepat_awal . ':00',
            'masuk_tepat_akhir'    =>  $masuk_tepat_akhir . ':00',
            'masuk_telat_awal'    =>  $masuk_telat_awal . ':00',
            'masuk_telat_akhir'    =>  $masuk_telat_akhir . ':00',
            'tidak_masuk_awal'    =>  $tidak_masuk_awal . ':00',
            'tidak_masuk_akhir'    =>  $tidak_masuk_akhir . ':00'
        );
        // var_dump($data);
        $where = [
            'id_waktu' => $id_waktu
        ];
        $this->Model_waktu->update_data($where, $data, 'waktu');
        $this->session->set_flashdata('pesan', "<script> alert('Data Waktu Berhasil di Ubah  ')</script>");

        redirect('data/waktu/');
    }

    public function hari_libur()
    {
        $data['kelas'] = $this->db->query("SELECT * FROM kelas  ")->result();

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('waktu/hari_libur', $data);
        $this->load->view('template/footer');
    }

    public function hari_libur_tanggal_aksi()
    {
        // $nis = $this->input->post('nis');
        $tanggal_libur =  $this->input->post('tanggal_libur');
        $keterangan = $this->input->post('keterangan');
        $datat = [
            'tanggal_libur' => $tanggal_libur,
            'keterangan' => $keterangan
        ];
        $this->Model_hari_libur->tambah_hari_libur($datat, 'hari_libur');
        redirect('data/waktu/hari_libur');
    }

    public function tanggal_libur_get()
    {
        $id_hari_libur = $this->input->post('id');
        $data = $this->Model_hari_libur->get_hari_libur($id_hari_libur);
        // $cari = $this->db->query("SELECT * FROM hari_libur WHERE id_hari_libur = ")
        echo json_encode($data);
    }

    public function tanggal_libur_aksi_edit()
    {
        $id_hari_libur = $this->input->post('id_hari_libur');
        $tanggal_libur = $this->input->post('tanggal_libur');
        $data = array(
            'tanggal_libur'    =>  $tanggal_libur
        );
        // var_dump($data);
        $where = [
            'id_hari_libur' => $id_hari_libur
        ];
        $this->Model_hari_libur->update_data($where, $data, 'hari_libur');

        redirect('data/waktu/hari_libur');
    }

    public function hari_libur_tanggal_lama_aksi()
    {
        // $nis = $this->input->post('nis');
        $tanggal_awal_libur =  $this->input->post('tanggal_awal_libur');
        $tanggal_akhir_libur =  $this->input->post('tanggal_akhir_libur');
        $keterangan = $this->input->post('keterangan');
        $datat = [
            'tanggal_awal_libur' => $tanggal_awal_libur,
            'tanggal_akhir_libur' => $tanggal_akhir_libur,
            'keterangan' => $keterangan
        ];
        $this->Model_hari_libur->tambah_hari_libur($datat, 'hari_libur');
        redirect('data/waktu/hari_libur');
    }


    public function tanggal_libur_lama_aksi_edit()
    {
        $id_hari_libur = $this->input->post('id_hari_libur');
        $tanggal_awal_libur =  $this->input->post('tanggal_awal_libur');
        $tanggal_akhir_libur =  $this->input->post('tanggal_akhir_libur');
        $data = array(
            'tanggal_awal_libur' => $tanggal_awal_libur,
            'tanggal_akhir_libur' => $tanggal_akhir_libur,
        );
        // var_dump($data);
        $where = [
            'id_hari_libur' => $id_hari_libur
        ];
        $this->Model_hari_libur->update_data($where, $data, 'hari_libur');

        redirect('data/waktu/hari_libur');
    }


    public function cek_hari()
    {
        $id_hari_libur = $this->input->post('id');
        $hari =  $this->input->post('cek');

        $cari_hari = $this->db->query("SELECT * FROM hari_libur WHERE keterangan = 'hari' AND hari = '$hari' AND status = 'aktif' ");

        $num_hari =  $cari_hari->num_rows();
        if ($num_hari > 0) {
            $data = array(
                'status' => 'tidak'
            );
            // var_dump($data);
            $where = [
                'id_hari_libur' => $id_hari_libur
            ];
            $this->Model_hari_libur->update_data($where, $data, 'hari_libur');
            echo json_encode('Di Non aktifkan');
        } elseif ($num_hari < 1) {
            $data = array(
                'status' => 'aktif'
            );
            // var_dump($data);
            $where = [
                'id_hari_libur' => $id_hari_libur
            ];
            $this->Model_hari_libur->update_data($where, $data, 'hari_libur');
            echo json_encode('Di aktifkan');
        }
    }
}
