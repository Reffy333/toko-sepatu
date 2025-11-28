<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Petugas extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Petugas_model');
		$this->load->library('form_validation');
	}

	public function index()
	{
		$data['judul'] = "Petugas | App Apotik";
		$data['petugas'] = $this->Petugas_model->getAllPetugas();

		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('templates/topbar');
		$this->load->view('petugas/index', $data);
		$this->load->view('templates/footer');
	}

	public function tambah()
	{
		$data['judul'] = "Tambah Petugas | App Apotik";

		$this->form_validation->set_rules('username', 'Username', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required', 'md5');
		$this->form_validation->set_rules('level', 'Level', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('Petugas/tambah', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Petugas_model->addPetugas();
			$this->session->set_flashdata('flash', 'DiTambah');
			redirect('petugas');
		}
	}

	public function edit($id)
	{
		$data['judul'] = "Edit Petugas | App Apotik";
		$data['petugas'] = $this->Petugas_model->getPetugasById($id);

		$this->form_validation->set_rules('username', 'Username', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required', 'md5');
		$this->form_validation->set_rules('level', 'Level', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('templates/header', $data);
			$this->load->view('templates/sidebar');
			$this->load->view('templates/topbar');
			$this->load->view('petugas/edit', $data);
			$this->load->view('templates/footer');
		} else {
			$this->Petugas_model->UpdatePetugas($id);
			$this->session->set_flashdata('flash', 'DiUpdate');
			redirect('petugas');
		}
	}
	public function hapus($id)
	{
		$this->Petugas_model->DeletePetugas($id);
		$this->session->set_flashdata('flash', 'DiHapus');
		redirect('petugas');
	}
}
