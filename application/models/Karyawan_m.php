<?php

class Karyawan_m extends CI_Model
{

    public function get_technician($id = null)
    {
        $this->db->from('karyawan');
        $this->db->join('akses', 'karyawan.id_karyawan = akses.id_karyawan', 'left');
        $this->db->where('level', 'Admin');
        $this->db->order_by('nama', 'ASC');
        if ($id != null) {
            $this->db->where('id_karyawan', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    function selectAll()
    {
        return $this->db->query('SELECT *
                                FROM karyawan, jabatan, project, departemen
                                WHERE karyawan.id_jabatan = jabatan.id_jabatan
                                AND karyawan.id_project = project.id_project
                                AND jabatan.id_dept = departemen.id_dept
                                ORDER BY nik ASC')->result();
    }

    function insert($set)
    {
        $this->db->insert('karyawan', $set);
    }

    function delete($id)
    {
        $this->db->where('id_karyawan', $id);
        $this->db->delete('karyawan');
    }

    function update($id)
    {
        $this->db->where('id_karyawan', $id)->update('karyawan', $_POST);
    }

    function select($id)
    {
        $this->db->select('*');
        $this->db->from('karyawan');
        $this->db->from('jabatan');
        $this->db->from('project');
        $this->db->from('departemen');
        $this->db->where('karyawan.id_jabatan = jabatan.id_jabatan');
        $this->db->where('karyawan.id_project = project.id_project');
        $this->db->where('jabatan.id_dept = departemen.id_dept');
        $this->db->where('karyawan.id_karyawan = "' . $id . '"');

        $query = $this->db->get();
        return $query->row_array();
    }

    function select_signature($id)
    {
        $this->db->select('*');
        $this->db->from('karyawan');
        $this->db->from('upload');
        $this->db->where('karyawan.id_karyawan = upload.id_karyawan');
        $this->db->where('karyawan.id_karyawan = "' . $id . '"');

        $query = $this->db->get();
        return $query->row_array();
    }

    function select_jabatan($id)
    {
        $this->db->select('jabatan.id_jabatan');
        $this->db->from('jabatan, karyawan');
        $this->db->where('jabatan.id_jabatan = karyawan.id_jabatan');
        $this->db->where(array('id_karyawan' => $id));
        $id = $this->db->get()->row_array();
        return $id;
    }

    function select_project($id)
    {
        $this->db->select('project.id_project');
        $this->db->from('project, karyawan');
        $this->db->where('project.id_project = karyawan.id_project');
        $this->db->where(array('id_karyawan' => $id));
        $id = $this->db->get()->row_array();
        return $id;
    }
}
