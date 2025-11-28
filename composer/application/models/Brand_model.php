<?php
class Brand_model extends CI_Model
{
    public function getAllBrand()
    {
        return $this->db->get('tbl_brand')->result_array();
    }

    public function addBrand()
    {
        $data = [
            'nama_brand' => $this->input->post('nama_brand', true),
            'alamat' => $this->input->post('alamat', true),
            'no_telp' => $this->input->post('no_telp', true),
        ];
        $this->db->insert('tbl_brand', $data);
    }

    public function getBrandById($id)
    {
        return $this->db->get_where('tbl_brand', ['id_brand' => $id])->row_array();
    }

    public function UpdateBrand($id)
    {
        $data = [
            'nama_brand' => $this->input->post('nama_brand', true),
            'alamat' => $this->input->post('alamat', true),
            'no_telp' => $this->input->post('no_telp', true),
        ];
        $this->db->where('id_brand', $id);
        $this->db->update('tbl_brand', $data);
    }

    public function DeleteBrand($id)
    {
        $this->db->where('id_brand', $id);
        $this->db->delete('tbl_brand');
    }
}
