<?php
class Home_model extends CI_Model
{
    public function jumlahPetugas()
    {
        $query = $this->db->get('tbl_petugas');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }

    public function jumlahKat()
    {
        $query = $this->db->get('tbl_kategori');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }

    public function jumlahBrand()
    {
        $query = $this->db->get('tbl_brand');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }


    public function jumlahSepatu()
    {
        $query = $this->db->get('tbl_sepatu');
        if ($query->num_rows() > 0) {
            return $query->num_rows();
        } else {
            return 0;
        }
    }
}
