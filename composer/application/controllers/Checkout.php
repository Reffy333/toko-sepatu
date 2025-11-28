<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checkout extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Checkout_model');
        $this->load->model('Sepatu_model');
    }

    public function index()
    {
        $data['judul'] = "Data Checkout";
        $data['checkout'] = $this->Checkout_model->getAllCheckout();
        $this->load->view('templates/header', $data);
        $this->load->view('checkout/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data['judul'] = "Tambah Checkout";
        $data['sepatu'] = $this->Sepatu_model->getAllSepatu();

        $this->form_validation->set_rules('nama_pembeli', 'Nama Pembeli', 'required');
        $this->form_validation->set_rules('kode_sepatu', 'Kode Sepatu', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->form_validation->run() == false) {
            $this->load->view('templates/header', $data);
            $this->load->view('checkout/tambah', $data);
            $this->load->view('templates/footer');
        } else {
            $this->Checkout_model->tambahCheckout();
            redirect('checkout');
        }
    }

    public function edit($id_checkout)
    {
        $data['judul'] = "Edit Checkout";
        $data['checkout'] = $this->Checkout_model->getCheckoutById($id_checkout);
        $data['sepatu'] = $this->Sepatu_model->getAllSepatu();

        $this->form_validation->set_rules('nama_pembeli', 'Nama Pembeli', 'required');
        $this->form_validation->set_rules('kode_sepatu', 'Kode Sepatu', 'required');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'required|numeric');
        $this->form_validation->set_rules('status'
