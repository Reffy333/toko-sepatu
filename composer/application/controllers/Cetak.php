<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cetak extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Cetak_model');
	}

	public function index()
	{
        $data['judul'] = "Cetak | APP SHOES STORE";
        $data['cetak'] = $this->Cetak_model->getAllCetak();

		$this->load->view('cetak/index', $data);
	}
}
