<?php

class Category extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model('category_m');
        $this->load->model('login_m');
        $this->load->model('job_m');
    }

    function index()
    {
        $data['title'] = "Category Data";
        $data['subtitle'] = "Category Data";
        $data['category'] = $this->category_m->selectAll();
        $this->load->view('header', $data);
        $this->load->view('nav');
        $this->load->view('category/category', $data);
    }

    function add()
    {
        $data['title'] = "Category Data";
        $data['subtitle'] = "Add Category Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        if ($_POST == NULL) {
            $this->load->view('category/add_category');
        } else {
            $this->category_m->insert($_POST);
            redirect('category');
        }
    }

    function delete($id)
    {
        $this->category_m->delete($id);
        redirect('category');
    }

    function edit($id)
    {
        $data['title'] = "Category Data";
        $data['subtitle'] = "Edit category Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        if ($_POST == NULL) {
            $data['category'] = $this->category_m->select($id);
            $this->load->view('category/edit_category', $data);
        } else {
            $this->category_m->update($id);
            redirect('category');
        }
    }

    function c_active($id)
    {
        $this->db->set('is_company', '1');
        $this->db->where('id_kategori', $id);
        $this->db->update('kategori');
        redirect('category');
    }

    function c_nonactive($id)
    {
        $this->db->set('is_company', '0');
        $this->db->where('id_kategori', $id);
        $this->db->update('kategori');
        redirect('category');
    }

    function p_active($id)
    {
        $this->db->set('is_personal', '1');
        $this->db->where('id_kategori', $id);
        $this->db->update('kategori');
        redirect('category');
    }

    function p_nonactive($id)
    {
        $this->db->set('is_personal', '0');
        $this->db->where('id_kategori', $id);
        $this->db->update('kategori');
        redirect('category');
    }

    function subcategory($id)
    {
        $data['title'] = "Sub Category Data";
        $data['subtitle'] = "Sub Category Data";
        $data['category'] = $this->category_m->select($id);
        $data['subcategory'] = $this->category_m->getSubCategory($id);
        $this->load->view('header', $data);
        $this->load->view('nav');
        $this->load->view('category/subcategory', $data);
    }

    function add_subcategory($id)
    {
        $data['title'] = "Sub Category Data";
        $data['subtitle'] = "Add Sub Category Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $data['category'] = $this->category_m->select($id);
        if ($_POST == NULL) {
            $this->load->view('category/add_subcategory', $data);
        } else {
            $this->category_m->insert_sub($_POST);
            redirect('category/subcategory/' . $id);
        }
    }

    function edit_subcategory($id_kategori, $id_subkat)
    {
        $data['title'] = "Sub Category Data";
        $data['subtitle'] = "Edit Sub Category Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $data['category'] = $this->category_m->select($id_kategori);
        $data['subcategory'] = $this->category_m->select_sub($id_subkat);
        if ($_POST == NULL) {
            $this->load->view('category/edit_subcategory', $data);
        } else {
            $this->category_m->update_sub($id_subkat);
            redirect('category/subcategory/' . $id_kategori);
        }
    }

    function detail_subcategory($id_kategori, $id_subkat)
    {
        $data['title'] = "Sub Category Data";
        $data['subtitle'] = "Detail Sub Category Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        if ($_POST == NULL) {
            $data['category'] = $this->category_m->select($id_kategori);
            $data['subcategory'] = $this->category_m->select_sub($id_subkat);
            $data['kpis'] = $this->category_m->getKpibySubkat($id_subkat);
            $data['jobs'] = $this->job_m->selectAll();
            $this->load->view('category/detail_subcategory', $data);
        } else {
            foreach ($_POST['id_job'] as $row => $value) {
                $data = array(
                    'id_subkat' => $id_subkat,
                    'id_job' => $_POST['id_job'][$row],
                    'score' => $_POST['score'][$row],
                );
                // insert id_job, id_subkat, score ke tabel job_subkategori
                $this->db->insert('job_subkategori', $data);
            }
            redirect('category/detail_subcategory/' . $id_kategori . '/' . $id_subkat);
        }
    }

    function edit_score($id_kategori, $id_subkat, $id)
    {
        $data = array(
            'score' => $_POST['score'],
        );
        $this->db->update('job_subkategori', $data, array('id_jobsub' => $id));
        redirect('category/detail_subcategory/' . $id_kategori . '/' . $id_subkat);
    }

    function delete_score($id_kategori, $id_subkat, $id)
    {
        $this->category_m->delete_score($id);
        redirect('category/detail_subcategory/' . $id_kategori . '/' . $id_subkat);
    }

    function delete_subcategory($id_kategori, $id_subkat)
    {
        $this->category_m->delete_sub($id_subkat);
        redirect('category/subcategory/' . $id_kategori);
    }

    function sc_active($id_kategori, $id)
    {
        $this->db->set('is_company', '1');
        $this->db->where('id_subkat', $id);
        $this->db->update('subkategori');
        redirect('category/subcategory/' . $id_kategori);
    }

    function sc_nonactive($id_kategori, $id)
    {
        $this->db->set('is_company', '0');
        $this->db->where('id_subkat', $id);
        $this->db->update('subkategori');
        redirect('category/subcategory/' . $id_kategori);
    }

    function sp_active($id_kategori, $id)
    {
        $this->db->set('is_personal', '1');
        $this->db->where('id_subkat', $id);
        $this->db->update('subkategori');
        redirect('category/subcategory/' . $id_kategori);
    }

    function sp_nonactive($id_kategori, $id)
    {
        $this->db->set('is_personal', '0');
        $this->db->where('id_subkat', $id);
        $this->db->update('subkategori');
        redirect('category/subcategory/' . $id_kategori);
    }
}
