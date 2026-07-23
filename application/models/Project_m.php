<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class Project_m extends CI_Model
{

    public function get($id = null)
    {
        $this->db->from('project');
        $this->db->order_by('kode_project', 'ASC');
        if ($id != null) {
            $this->db->where('id_project', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    function selectAll()
    {
        return $this->db->get('project')->result();
    }

    function insert($set)
    {
        $this->db->insert('project', $set);
    }

    function delete($id)
    {
        $this->db->where('id_project', $id);
        $this->db->delete('project');
    }

    function update($id)
    {
        $this->db->where('id_project', $id)->update('project', $_POST);
    }

    function select($id)
    {
        return $this->db->get_where('project', array('id_project' => $id))->row();
    }
}
