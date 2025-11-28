<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Checkout_model extends CI_Model
{
    public function getAllCheckout()
    {
        return $this->db->get('checkout')->result_array();
    }

    public function getCheckoutById($id_checkout)
    {
        return $this->db->get_where('checkout', ['id_checkout' => $id_checkout])->row_array();
    }

    public function tambahCheckout()
    {
        $data = [
            "nama_pembeli" => $this->input->post('nama_pembeli', true),
            "kode_sepatu" => $this->input->post('kode_sepatu', true),
            "jumlah" => $this->input->post('jumlah', true),
            "total_harga" => $this->hitungTotalHarga(),
            "status" => $this->input->post('status', true)
        ];

        $this->db->insert('checkout', $data);
    }

    public function updateCheckout($id_checkout)
    {
        $data = [
            "nama_pembeli" => $this->input->post('nama_pembeli', true),
            "kode_sepatu" => $this->input->post('kode_sepatu', true),
            "jumlah" => $this->input->post('jumlah', true),
            "total_harga" => $this->hitungTotalHarga(),
            "status" => $this->input->post('status', true)
        ];

        $this->db->where('id_checkout', $id_checkout);
        $this->db->update('checkout', $data);
    }

    public function hapusCheckout($id_checkout)
    {
        $this->db->delete('checkout', ['id_checkout' => $id_checkout]);
    }

    private function hitungTotalHarga()
    {
        $kode_sepatu = $this->input->post('kode_sepatu', true);
        $jumlah = $this->input->post('jumlah', true);

        $this->db->select('harga');
        $this->db->from('sepatu');
        $this->db->where('kode_sepatu', $kode_sepatu);
        $sepatu = $this->db->get()->row_array();

        return $sepatu ? $sepatu['harga'] * $jumlah : 0;
    }
}
