<?php
class Cetak_model extends Ci_model
{
    // panggil kategori
    public function getAllKategori()
    {
        return $this->db->get('tbl_kategori')->result_array();
    }
    public function getAllBrand()
    {
        return $this->db->get('tbl_brand')->result_array();
    }

    public function getAllPetugas()
    {
        return $this->db->get('tbl_petugas')->result_array();
    }

    // panggil barang
    public function getAllSepatu()
    {
        return $this->db->get('tbl_sepatu')->result_array();
    }
    // menampilkan data keseluruhan
    public function getAllCetak()
    {
        return $this->db
            ->join('tbl_kategori', 'tbl_kategori.id_kat=tbl_sepatu.id_kat')
            ->join('tbl_brand', 'tbl_brand.id_brand=tbl_sepatu.id_brand')
            ->join('tbl_petugas', 'tbl_petugas.id_pet=tbl_sepatu.id_pet')
            ->get('tbl_sepatu')->result_array();
    }
}
