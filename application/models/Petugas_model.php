<?php
class Petugas_model extends CI_Model
{
    public function getAllPetugas()
    {
        return $this->db->get('tbl_petugas')->result_array();
    }

    public function addPetugas()
    {
        $data = [
            'username' => $this->input->post('username', true),
            'password' => md5($this->input->post('password', true)),
            'level' => $this->input->post('level', true),
        ];
        $this->db->insert('tbl_petugas', $data);
    }

    public function getPetugasById($id)
    {
        return $this->db->get_where('tbl_petugas', ['id_pet' => $id])->row_array();
    }

    public function UpdatePetugas($id)
    {
        $data = [
            'username' => $this->input->post('username', true),
            'password' => md5($this->input->post('password', true)),
            'level' => $this->input->post('level', true),
        ];
        $this->db->where('id_pet', $id);
        $this->db->update('tbl_petugas', $data);
    }

    public function DeletePetugas($id)
    {
        $this->db->where('id_pet', $id);
        $this->db->delete('tbl_petugas');
    }
}
