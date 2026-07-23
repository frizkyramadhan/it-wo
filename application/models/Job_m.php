<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class Job_m extends CI_Model
{

    function selectAll()
    {
        return $this->db->order_by('job_code', 'ASC')->get('job')->result();
    }

    function insert($set)
    {
        $this->db->insert('job', $set);
    }

    function delete($id)
    {
        $this->db->where('id_job', $id);
        $this->db->delete('job');
    }

    function update($id)
    {
        $this->db->where('id_job', $id)->update('job', $_POST);
    }

    function select($id)
    {
        return $this->db->get_where('job', array('id_job' => $id))->row();
    }
}
