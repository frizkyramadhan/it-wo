<?php

class Baid extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model('wo_m');
        $this->load->model('baid_m');
        $this->load->model('karyawan_m');
        $this->load->model('login_m');
    }

    public function index()
    {
        //penentuan judul
        $data['title'] = "BAST UserID & Password Data";
        $data['subtitle'] = "BAST UserID & Password Data";
        $data['baid'] = $this->baid_m->getAllBaid();
        $this->load->view('header', $data);
        $this->load->view('nav');
        $this->load->view('baid/baid', $data);
    }

    function add()
    {
        $data['title'] = "BAST UserID & Password Data";
        $data['subtitle'] = "Add BAST UserID & Password Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        //penentuan dropdown IT
        $dbres_it = $this->db->query('select * from karyawan, jabatan, departemen where karyawan.id_jabatan = jabatan.id_jabatan and jabatan.id_dept = departemen.id_dept and departemen.nama_dept = "Information Technology" order by karyawan.nama asc');
        $ddmenu_it = array();
        foreach ($dbres_it->result_array() as $tablerow) {
            $ddmenu_it[$tablerow['id_karyawan']] = $tablerow['nama'];
        }
        $data['it_options'] = $ddmenu_it;

        //penentuan dropdown wo
        $dbres_wo = $this->db->query('select * from wo order by id_wo desc');
        $ddmenu_wo = array();
        foreach ($dbres_wo->result_array() as $tablerow) {
            $ddmenu_wo[$tablerow['id_wo']] = $tablerow['no_wo'];
        }
        $data['wo_options'] = $ddmenu_wo;

        $data['wo'] = $this->wo_m->getAllUserIdWo();

        if ($_POST == NULL) {
            $nik = $this->session->userdata('nik');
            $data_pengguna = $this->login_m->dataPengguna($nik);
            $data['kode_project'] = $data_pengguna->kode_project;
            $data['no_baid'] = $this->baid_m->generateAutoid();
            $this->load->view('baid/add_baid', $data);
        } else {
            $this->baid_m->insert($_POST);
            redirect('baid');
        }
    }


    public function delete($id)
    {
        $this->baid_m->deleteBaid($id);
        redirect('baid');
    }

    function edit($id)
    {
        $data['title'] = "BAST UserID & Password Data";
        $data['subtitle'] = "Edit BAST UserID & Password Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        //penentuan dropdown IT
        $dbres_it = $this->db->query('select * from karyawan, jabatan, departemen where karyawan.id_jabatan = jabatan.id_jabatan and jabatan.id_dept = departemen.id_dept and departemen.nama_dept = "Information Technology" order by karyawan.nama asc');
        $ddmenu_it = array();
        foreach ($dbres_it->result_array() as $tablerow) {
            $ddmenu_it[$tablerow['id_karyawan']] = $tablerow['nama'];
        }
        $data['it_options'] = $ddmenu_it;

        //penentuan dropdown wo
        $dbres_wo = $this->db->query('select * from wo order by id_wo desc');
        $ddmenu_wo = array();
        foreach ($dbres_wo->result_array() as $tablerow) {
            $ddmenu_wo[$tablerow['id_wo']] = $tablerow['no_wo'];
        }
        $data['wo_options'] = $ddmenu_wo;

        $data['wo_list'] = $this->wo_m->getAllUserIdWo();

        if ($_POST == NULL) {
            $nik = $this->session->userdata('nik');
            $data_pengguna = $this->login_m->dataPengguna($nik);
            $data['kode_project'] = $data_pengguna->kode_project;
            $data['level'] = $data_pengguna->level;
            $data['baid'] = $this->baid_m->getBaidDetail($id);
            $data['wo'] = $this->baid_m->getBaidCustDetail($id);
            $baid_detail = $this->baid_m->getBaidDetail($id);
            $data['id_karyawan'] = $baid_detail->id_karyawan;
            $data['select_name'] = $this->wo_m->select_name($data['id_karyawan']);
            $this->load->view('baid/edit_baid', $data);
        } else {
            $this->baid_m->update($id);
            redirect('baid/detail/' . $id);
        }
    }

    function detail($id)
    {
        $data['title'] = "BAST UserID & Password Data";
        $data['subtitle'] = "BAST UserID & Password Data Detail";
        $this->load->view('header', $data);
        $this->load->view('nav');

        $data['baid_detail'] = $this->baid_m->getBaidCustDetail($id);
        $baid_detail = $this->baid_m->getBaidDetail($id);
        $data['id_karyawan'] = $baid_detail->id_karyawan;
        $data['it_detail'] = $this->karyawan_m->select($data['id_karyawan']);
        $this->load->view('baid/detail', $data);
    }

    function report($id)
    {
        $data['baid_detail'] = $this->baid_m->getBaidCustDetail($id);
        $baid_detail = $this->baid_m->getBaidDetail($id);
        $data['id_karyawan'] = $baid_detail->id_karyawan;
        $data['it_detail'] = $this->karyawan_m->select($data['id_karyawan']);
        $this->load->view('baid/report', $data);
    }

    function getWoDetail()
    {
        $id_wo = $this->input->post('id_wo');
        $detail = $this->wo_m->getWoDetail($id_wo);
        $data = [
            'name' => $detail->name,
            'nik' => $detail->nik,
            'date' => $detail->date,
            'nama_jabatan' => $detail->nama_jabatan,
            'kode_project' => $detail->kode_project,
            'subkategori' => $detail->subkategori,
            'issue' => $detail->issue
        ];
        $callback = array('woDetail' => $data);
        echo json_encode($callback);
    }
}
