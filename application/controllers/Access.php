<?php

class Access extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model('akses_m');
        $this->load->model('karyawan_m');
        $this->load->model('login_m');
    }

    function index()
    {
        $data['title'] = "User Access";
        $data['subtitle'] = "User Access";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $data['akses'] = $this->akses_m->selectAll();
        $this->load->view('access/access', $data);
    }

    function add()
    {
        $data['title'] = "User Access";
        $data['subtitle'] = "Add User Access";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $dbres = $this->db->get('karyawan');
        $ddmenu = array();
        foreach ($dbres->result_array() as $tablerow) {
            $ddmenu[$tablerow['id_karyawan']] = $tablerow['nama'];
        }
        $data['options'] = $ddmenu;
        if ($_POST == NULL) {
            $this->load->view('access/add_access', $data);
        } else {
            $this->akses_m->insert($_POST);
            redirect('access');
        }
    }

    function add_multiple()
    {
        $data['title'] = "User Accesss";
        $data['subtitle'] = "Add User Access";
        $this->load->view('header', $data);
        $this->load->view('nav');

        if ($_POST == NULL) {
            $this->load->view('access/add_multiple');
        } else {
            redirect('access/add_multiple_post/' . $_POST['banyak_data']);
        }
    }

    function add_multiple_post($banyak_data = 0)
    {
        $data['title'] = "User Access";
        $data['subtitle'] = "Add User Access";
        $this->load->view('header', $data);
        $this->load->view('nav');

        $dbres = $this->db->get('karyawan');
        $ddmenu = array();
        foreach ($dbres->result_array() as $tablerow) {
            $ddmenu[$tablerow['id_karyawan']] = $tablerow['nama'];
        }
        $data['options'] = $ddmenu;

        if ($_POST == NULL) {
            $data['banyak_data'] = $banyak_data;
            $this->load->view('access/add_multiple_form', $data);
        } else {
            foreach ($_POST['data'] as $d) {
                $this->db->insert('akses', $d);
            }
            redirect('access');
        }
    }

    function delete($id)
    {
        $this->akses_m->delete($id);
        redirect('access');
    }

    function edit($id)
    {
        $data['title'] = "User Access";
        $data['subtitle'] = "Edit User Access";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $dbres = $this->db->get('karyawan');
        $ddmenu = array();
        foreach ($dbres->result_array() as $tablerow) {
            $ddmenu[$tablerow['id_karyawan']] = $tablerow['nama'];
        }
        $data['options'] = $ddmenu;
        if ($_POST == NULL) {
            $data['akses'] = $this->akses_m->select($id);
            $this->load->view('access/edit_access', $data);
        } else {
            $this->akses_m->update($id);
            redirect('access');
        }
    }

    function send_email($id)
    {
        $this->email_config();

        $query = "select * from akses, karyawan WHERE akses.id_karyawan = karyawan.id_karyawan AND akses.id_akses = " . $id;
        $result = $this->db->query($query)->row();
        // print_r($result);
        // die;
        $this->email->clear();

        $body = 'Dear ' . $result->nama . ',
        <br /><br />Ini adalah layanan Arkananta IT Work Order. Silahkan akses ke <br>http://192.168.32.37/it-wo</p><br>Silahkan login dengan<br> 
        NIK: <b>' . $result->nik . '</b><br />
        Password: <b>' . $result->password . '</b><br />
        Mohon dibaca Petunjuk Penggunaannya terlebih dahulu.
        <br />Terima kasih, Salam ARKA BISA!';

        //$this->email->initialize($config);
        $this->email->to($result->email);
        $this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
        $this->email->cc('frizky.ramadhan@arka.co.id, nabila.ayu@arka.co.id');
        $this->email->subject('User & Password Arkananta IT Work Order');
        $this->email->message($body);
        $this->email->send();
        
        redirect('access');
    }
}
