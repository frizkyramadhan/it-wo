<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class Vendor_m extends CI_Model
{

    public function get($id = null)
    {
        $this->db->from('vendor');
        $this->db->order_by('nama_vendor', 'ASC');
        if ($id != null) {
            $this->db->where('id_vendor', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    function selectAll()
    {
        return $this->db->get('vendor')->result();
    }

    function insert($set)
    {
        $this->db->insert('vendor', $set);
    }

    function delete($id)
    {
        $this->db->where('id_vendor', $id);
        $this->db->delete('vendor');
    }

    function update($id)
    {
        $this->db->where('id_vendor', $id)->update('vendor', $_POST);
    }

    function select($id)
    {
        return $this->db->get_where('vendor', array('id_vendor' => $id))->row();
    }
}
