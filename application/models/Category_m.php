<?php

/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

class Category_m extends CI_Model
{

    //digunakan di controller Category.php
    function selectAll()
    {
        return $this->db->get('kategori')->result();
    }

    function insert($set)
    {
        $this->db->insert('kategori', $set);
    }

    function delete($id)
    {
        $this->db->where('id_kategori', $id);
        $this->db->delete('kategori');
    }

    function update($id)
    {
        $this->db->where('id_kategori', $id)->update('kategori', $_POST);
    }

    function select($id)
    {
        return $this->db->get_where('kategori', array('id_kategori' => $id))->row();
    }

    //digunakan di controller Category.php
    function getSubCategory($id)
    {
        $this->db->where('id_kategori', $id);
        return $this->db->get('subkategori')->result();
    }

    function insert_sub($set)
    {
        $this->db->insert('subkategori', $set);
    }

    function delete_sub($id)
    {
        $this->db->where('id_subkat', $id);
        $this->db->delete('subkategori');
    }

    function update_sub($id)
    {
        $this->db->where('id_subkat', $id)->update('subkategori', $_POST);
    }

    function select_sub($id)
    {
        return $this->db->get_where('subkategori', array('id_subkat' => $id))->row();
    }

    //digunakan di controller Wo.php

    public function get_kategori($id = null)
    {
        $this->db->from('kategori');
        $this->db->order_by('kategori', 'ASC');
        if ($id != null) {
            $this->db->where('id_kategori', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    public function get_subkategori($id = null)
    {
        $this->db->from('subkategori');
        $this->db->order_by('subkategori', 'ASC');
        if ($id != null) {
            $this->db->where('id_subkat', $id);
        }
        $query = $this->db->get();
        return $query;
    }

    function getSubByCategory($id_kategori)
    {
        $this->db->where('id_kategori', $id_kategori);
        $this->db->order_by('subkategori', 'ASC');
        return $this->db->get('subkategori')->result();
    }

    function getSubByWO($id_wo)
    {
        $this->db->select('s.id_subkat, s.subkategori');
        $this->db->from('subkategori s');
        $this->db->join('kategori k', 's.id_kategori = k.id_kategori', 'inner');
        $this->db->join('wo w', 'k.id_kategori = w.id_kategori', 'inner');
        $this->db->where('w.id_wo',  $id_wo);
        $this->db->order_by('subkategori', 'ASC');
        return $this->db->get()->result();
    }

    function getSubCat()
    {
        $this->db->join('kategori', 'subkategori.id_kategori = kategori.id_kategori');
        $this->db->order_by('kategori', 'ASC');
        $this->db->order_by('subkategori', 'ASC');
        return $this->db->get('subkategori')->result();
    }

    function getKpibySubkat($id_subkat)
    {
        $this->db->select('*');
        $this->db->from('job_subkategori js');
        $this->db->join('job j', 'js.id_job = j.id_job', 'inner');
        $this->db->join('subkategori sk', 'js.id_subkat = sk.id_subkat', 'inner');
        $this->db->join('kategori k', 'sk.id_kategori = k.id_kategori', 'inner');
        $this->db->where('js.id_subkat', $id_subkat);
        // $this->db->order_by('j.job_code', 'ASC');
        return $this->db->get()->result();
    }

    function getKpibyJob($id_job)
    {
        $this->db->select('*');
        $this->db->from('job_subkategori js');
        $this->db->join('job j', 'js.id_job = j.id_job', 'inner');
        $this->db->join('subkategori sk', 'js.id_subkat = sk.id_subkat', 'inner');
        $this->db->join('kategori k', 'sk.id_kategori = k.id_kategori', 'inner');
        $this->db->where('js.id_job', $id_job);
        $this->db->order_by('k.kategori', 'ASC');
        $this->db->order_by('sk.subkategori', 'ASC');
        return $this->db->get()->result();
    }

    function delete_score($id)
    {
        $this->db->where('id_jobsub', $id);
        $this->db->delete('job_subkategori');
    }
}
