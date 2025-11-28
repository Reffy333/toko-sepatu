<?php
class Sepatu_model extends CI_Model
{
    public function getAllSepatu()
    {
        return $this->db
        ->join('tbl_kategori', 'tbl_sepatu.id_kat=tbl_kategori.id_kat')
        ->join('tbl_brand', 'tbl_sepatu.id_brand=tbl_brand.id_brand')
        ->join('tbl_petugas', 'tbl_sepatu.id_pet=tbl_petugas.id_pet')
        ->get('tbl_sepatu')->result_array();
    }
    // menampilkan data kategori
    public function getAllKategori()
    {
    return $this->db->get('tbl_kategori')->result_array();
    }
    // menampilkan data distributor
    public function getAllBrand()
    {
    return $this->db->get('tbl_brand')->result_array();
    }
    // menampilkan data petugas
    public function getAllPetugas()
    {
    return $this->db->get('tbl_petugas')->result_array();
    }


    public function addSepatu()
    {
        $data = [
            'kode_sepatu' => $this->input->post('kode_sepatu', true),
            'id_brand' => $this->input->post('id_brand', true),
            'id_kat' => $this->input->post('id_kat', true),
            'id_pet' => $this->input->post('id_pet', true),
            'nama_sepatu' => $this->input->post('nama_sepatu', true),
            'barang_masuk' => $this->input->post('barang_masuk', true),
            'harga' => $this->input->post('harga', true),
            'jumlah' => $this->input->post('jumlah', true),
        ];
        $this->db->insert('tbl_sepatu', $data);
    }

    public function getSepatuById($id)
    {
        return $this->db->get_where('tbl_sepatu', ['kode_sepatu' => $id])->row_array();
    }

    public function UpdateSepatu($id)
    {
        $data = [
            'kode_sepatu' => $this->input->post('kode_sepatu', true),
            'id_brand' => $this->input->post('id_brand', true),
            'id_kat' => $this->input->post('id_kat', true),
            'id_pet' => $this->input->post('id_pet', true),
            'nama_sepatu' => $this->input->post('nama_sepatu', true),
            'barang_masuk' => $this->input->post('barang_masuk', true),
            'harga' => $this->input->post('harga', true),
            'jumlah' => $this->input->post('jumlah', true),
        ];
        $this->db->where('kode_sepatu', $id);
        $this->db->update('tbl_sepatu', $data);
    }

    public function DeleteSepatu($id)
    {
        $this->db->where('kode_sepatu', $id);
        $this->db->delete('tbl_sepatu');
    }
}
