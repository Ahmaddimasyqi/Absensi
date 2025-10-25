<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_hari_libur extends CI_Model
{
    public function tampil_data()
    {
        return $this->db->get('hari_libur');
    }

    public function tampil_hari_libur()
    {
        $tahun = date('Y');
        return $this->db->get_where('hari_libur', array('tahun' => $tahun));
    }

    public function tambah_hari_libur($data, $table)
    {
        $this->db->insert($table, $data);
    }
    public function tambah_hari_liburt($datat, $table)
    {
        $this->db->insert($table, $datat);
    }

    public function edit_hari_libur($where, $table)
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
        $insert = $this->db->insert_batch('hari_libur', $data);
        if ($insert) {
            return true;
        }
    }

    function get_hari_libur($id_hari_libur)
    {
        $hasil = $this->db->query("SELECT * FROM hari_libur WHERE id_hari_libur = '$id_hari_libur'");
        return $hasil->row();
    }
}
