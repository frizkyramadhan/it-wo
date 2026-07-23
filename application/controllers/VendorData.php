<?php

class VendorData extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model('vendor_m');
        $this->load->model('login_m');
    }

    function index()
    {
        $data['title'] = "Vendor Data";
        $data['subtitle'] = "Vendor Data";
        $data['vendor'] = $this->vendor_m->selectAll();
        $this->load->view('header', $data);
        $this->load->view('nav');
        $this->load->view('vendor/vendor', $data);
    }

    function add()
    {
        $data['title'] = "Vendor Data";
        $data['subtitle'] = "Add Vendor Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        if ($_POST == NULL) {
            $this->load->view('vendor/add_vendor');
        } else {
            $this->vendor_m->insert($_POST);
            redirect('vendordata');
        }
    }

    function delete($id)
    {
        $this->vendor_m->delete($id);
        redirect('vendordata');
    }

    function edit($id)
    {
        $data['title'] = "Vendor Data";
        $data['subtitle'] = "Edit Vendor Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        if ($_POST == NULL) {
            $data['vendor'] = $this->vendor_m->select($id);
            $this->load->view('vendor/edit_vendor', $data);
        } else {
            $this->vendor_m->update($id);
            redirect('vendordata');
        }
    }
}
