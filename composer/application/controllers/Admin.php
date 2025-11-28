<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->model('Home_model');

        if ($this->session->userdata('status') != "login") {
            redirect(base_url("login"));
        }
    }

    public function index()
    {
        $data['judul'] = "Home | App Inventaris";
        $data['total_petugas'] = $this->Home_model->jumlahPetugas();
        $data['total_kat'] = $this->Home_model->jumlahKat();
        $data['total_brand'] = $this->Home_model->jumlahBrand();
        $data['total_sepatu'] = $this->Home_model->jumlahSepatu();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('home/index', $data);
        $this->load->view('templates/footer');
    }
}
