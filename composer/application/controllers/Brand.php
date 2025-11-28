<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Brand extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Brand_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['judul'] = "Brand | App SHOES STORE";
		$data['brand'] = $this->Brand_model->getAllBrand();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('brand/index', $data);
		$this->load->view('templates/footer');
	}

	public function tambah()
	{
		$data['judul'] = "Tambah Brand | App SHOES STORE";

		$this->form_validation->set_rules('nama_brand', 'nama_brand', 'required');
		$this->form_validation->set_rules('alamat', 'alamat', 'required');
		$this->form_validation->set_rules('no_telp', 'no_telp', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('brand/tambah', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Brand_model->addBrand();
			$this->session->set_flashdata('flash', 'DiTambah');
			redirect('brand');
		}
	}

	public function edit($id)
	{
		$data['judul'] = "Edit Brand | App SHOES STORE";
		$data['brand'] = $this->Brand_model->getBrandById($id);

		$this->form_validation->set_rules('nama_brand', 'nama_brand', 'required');
		$this->form_validation->set_rules('alamat', 'alamat', 'required');
		$this->form_validation->set_rules('no_telp', 'no_telp', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('brand/edit', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Brand_model->UpdateBrand($id);
			$this->session->set_flashdata('flash', 'DiUpdate');
			redirect('brand');
		}
	}
	public function hapus($id)
	{
		$this->Brand_model->DeleteBrand($id);
		$this->session->set_flashdata('flash', 'DiHapus');
		redirect('brand');
	}
}
