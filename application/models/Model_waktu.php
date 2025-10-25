<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_waktu extends CI_Model
{
    public function tampil_data()
    {
        return $this->db->get('waktu');
    }

    public function tampil_waktu()
    {
        $tahun = date('Y');
        return $this->db->get_where('waktu', array('tahun' => $tahun));
    }

    public function tambah_waktu($data, $table)
    {
        $this->db->insert($table, $data);
    }
    public function tambah_waktut($datat, $table)
    {
        $this->db->insert($table, $datat);
    }

    public function edit_waktu($where, $table)
    {
        return $this->db->get_where($table, $where);
    }

    public function update_data($where, $data, $table)
    {
        $this->db->where($where);
        $this->db->update($table, $data);
    }

    public function hapus_data($where, $table)
    {
        $this->db->where($where);
        $this->db->delete($table);
    }

    public function insert($data)
    {
        $insert = $this->db->insert_batch('waktu', $data);
        if ($insert) {
            return true;
        }
    }
}
