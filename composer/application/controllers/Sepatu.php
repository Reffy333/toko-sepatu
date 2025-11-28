<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sepatu extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Sepatu_model');
		$this->load->library('form_validation');
	}
	
	public function index()
	{
		$data['judul'] = "Sepatu | App SHOES STORE";
		$data['sepatu'] = $this->Sepatu_model->getAllSepatu();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('sepatu/index', $data);
		$this->load->view('templates/footer');
	}

	public function tambah()
	{
		$data['judul'] = "Tambah Sepatu | App SHOES STORE";
        $data['brand'] = $this->Sepatu_model->getAllBrand();
        $data['kategori'] = $this->Sepatu_model->getAllKategori();
        $data['petugas'] = $this->Sepatu_model->getAllPetugas();

		$this->form_validation->set_rules('kode_sepatu', 'kode_sepatu', 'required');
		$this->form_validation->set_rules('id_brand', 'id_brand', 'required');
		$this->form_validation->set_rules('id_kat', 'id_kat', 'required');
		$this->form_validation->set_rules('id_pet', 'id_pet', 'required');
		$this->form_validation->set_rules('nama_sepatu', 'nama_sepatu', 'required');
		$this->form_validation->set_rules('barang_masuk', 'barang_masuk', 'required');
		$this->form_validation->set_rules('harga', 'harga', 'required');
		$this->form_validation->set_rules('jumlah', 'jumlah', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('sepatu/tambah', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Sepatu_model->addSepatu();
			$this->session->set_flashdata('flash', 'DiTambah');
			redirect('sepatu');
		}
	}

	public function edit($id)
	{
		$data['judul'] = "Edit Sepatu | App SHOES STORE";
		$data['sepatu'] = $this->Sepatu_model->getSepatuById($id);
        $data['brand'] = $this->Sepatu_model->getAllBrand();
        $data['kategori'] = $this->Sepatu_model->getAllKategori();
        $data['petugas'] = $this->Sepatu_model->getAllPetugas();

		$this->form_validation->set_rules('kode_sepatu', 'kode_sepatu', 'required');
		$this->form_validation->set_rules('id_brand', 'id_brand', 'required');
		$this->form_validation->set_rules('id_kat', 'id_kat', 'required');
		$this->form_validation->set_rules('id_pet', 'id_pet', 'required');
		$this->form_validation->set_rules('nama_sepatu', 'nama_sepatu', 'required');
		$this->form_validation->set_rules('barang_masuk', 'barang_masuk', 'required');
		$this->form_validation->set_rules('harga', 'harga', 'required');
		$this->form_validation->set_rules('jumlah', 'jumlah', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('sepatu/edit', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Sepatu_model->UpdateSepatu($id);
			$this->session->set_flashdata('flash', 'DiUpdate');
			redirect('sepatu');
		}
	}
	public function hapus($id)
	{
		$this->Sepatu_model->DeleteSepatu($id);
		$this->session->set_flashdata('flash', 'DiHapus');
		redirect('sepatu');
	}
}
