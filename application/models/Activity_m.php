<?php

class Activity_m extends CI_Model
{

    function getAllTech()
    {
        return $this->db->query('SELECT * 
        FROM karyawan, jabatan, departemen, akses
        WHERE karyawan.id_jabatan = jabatan.id_jabatan
        AND jabatan.id_dept = departemen.id_dept
        AND karyawan.id_karyawan = akses.id_karyawan
        AND akses.level = "Admin"
        ORDER BY karyawan.nama ASC')->result();
    }

    function select($id)
    {
        $this->db->select('*');
        $this->db->from('activity');
        $this->db->join('wo', 'activity.id_wo = wo.id_wo');
        $this->db->join('job', 'activity.id_job = job.id_job');
        $this->db->join('karyawan', 'activity.id_karyawan = karyawan.id_karyawan');
        $this->db->where(array('id_act' => $id));
        $id = $this->db->get()->row();
        return $id;
    }

    function getActivityByWo($id_wo)
    {
        $this->db->select('*');
        $this->db->from('activity');
        $this->db->join('wo', 'activity.id_wo = wo.id_wo');
        // $this->db->join('job', 'activity.id_job = job.id_job');
        $this->db->join('karyawan', 'activity.id_karyawan = karyawan.id_karyawan');
        $this->db->where(array('wo.id_wo' => $id_wo));
        $id_wo = $this->db->get()->result();
        return $id_wo;
    }
}
