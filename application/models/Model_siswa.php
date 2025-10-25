<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_siswa extends CI_Model
{
    public function tampil_data()
    {
        return $this->db->get('siswa');
    }

    public function tampil_siswa()
    {
        $tahun = date('Y');
        return $this->db->get_where('siswa', array('tahun' => $tahun));
    }

    public function tambah_siswa($data, $table)
    {
        $this->db->insert($table, $data);
    }
    public function tambah_siswat($datat, $table)
    {
        $this->db->insert($table, $datat);
    }

    public function edit_siswa($where, $table)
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
        $insert = $this->db->insert_batch('siswa', $data);
        if ($insert) {
            return true;
        }
    }

    function get_siswa($id)
    {
        $hasil = $this->db->query("SELECT * FROM siswa WHERE id_kelas='$id'");
        return $hasil->result();
    }
}
