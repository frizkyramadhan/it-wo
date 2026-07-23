<?php

class Department extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model('departemen_m');
        $this->load->model('login_m');
    }

    function index()
    {
        $data['title'] = "Department Data";
        $data['subtitle'] = "Department Data";
        $data['departemen'] = $this->departemen_m->selectAll();
        $this->load->view('header', $data);
        $this->load->view('nav');
        $this->load->view('department/department', $data);
    }

    function add()
    {
        $data['title'] = "Department Data";
        $data['subtitle'] = "Add Department Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        if ($_POST == NULL) {
            $this->load->view('department/add_department');
        } else {
            $this->departemen_m->insert($_POST);
            redirect('department');
        }
    }

    function delete($id)
    {
        $this->departemen_m->delete($id);
        redirect('department');
    }

    function edit($id)
    {
        $data['title'] = "Department Data";
        $data['subtitle'] = "Edit Department Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        if ($_POST == NULL) {
            $data['departemen'] = $this->departemen_m->select($id);
            $this->load->view('department/edit_department', $data);
        } else {
            $this->departemen_m->update($id);
            redirect('department');
        }
    }
}
