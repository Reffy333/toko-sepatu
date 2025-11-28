public function tambah()
{
    $data['judul'] = "Tambah Kategori | App SHOES STORE";

    $this->form_validation->set_rules('nama_kat', 'nama_kat', 'required');

    if ($this->form_validation->run() == FALSE) {
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('templates/topbar');
        $this->load->view('kategori/tambah', $data); // ✅ Ubah jadi huruf kecil
        $this->load->view('templates/footer');
    } else {
        $this->Kategori_model->addKategori();
        $this->session->set_flashdata('flash', 'DiTambah');
        redirect('kategori');
    }
}