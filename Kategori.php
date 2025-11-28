<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kategori extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Kategori_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['judul'] = "Kategori | App SHOES STORE";
		$data['kategori'] = $this->Kategori_model->getAllKategori();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('kategori/index', $data);
		$this->load->view('templates/footer');
	}

	public function tambah()
	{
		$data['judul'] = "Tambah Kategori | App SHOES STORE";

		$this->form_validation->set_rules('nama_kat', 'nama_kat', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('Kategori/tambah', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Kategori_model->addKategori();
			$this->session->set_flashdata('flash', 'DiTambah');
			redirect('kategori');
		}
	}

	public function edit($id)
	{
		$data['judul'] = "Edit Kategori | App SHOES STORE";
		$data['kategori'] = $this->Kategori_model->getKategoriById($id);

		$this->form_validation->set_rules('nama_kat', 'nama_kat', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('kategori/edit', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Kategori_model->UpdateKategori($id);
			$this->session->set_flashdata('flash', 'DiUpdate');
			redirect('kategori');
		}
	}
	public function hapus($id)
	{
		$this->Kategori_model->DeleteKategori($id);
		$this->session->set_flashdata('flash', 'DiHapus');
		redirect('kategori');
	}
}
