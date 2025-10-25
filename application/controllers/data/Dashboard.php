<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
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
    public function index(){

        $this->load->view('template/header');
        $this->load->view('template/sidebar');
        $this->load->view('dashboard/index');
        $this->load->view('template/footer');
    }
}
