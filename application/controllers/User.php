<?php

class User extends CI_Controller{
        
    function __construct() {
        parent::__construct();
        check_not_login();
        $this->load->model('karyawan_m');
        $this->load->model('jabatan_m');
        $this->load->model('project_m');
        $this->load->model('login_m');
        $this->load->model('upload_m');
    }
    
    function index() {
        $data['title'] = "User Data";
        $data['subtitle'] = "User Data";
        $data['karyawan'] = $this->karyawan_m->selectAll();
        $this->load->view('header', $data);
        $this->load->view('nav');
        $this->load->view('user/user', $data);
    }
    
    function add() {
        $data['title'] = "User Data";
        $data['subtitle'] = "Add User Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $dbres = $this->db->query('select * from jabatan order by nama_jabatan asc');
        $ddmenu = array();
        foreach ($dbres->result_array() as $tablerow) {
            $ddmenu[$tablerow['id_jabatan']] = $tablerow['nama_jabatan'];
        }
        $data['jabatan'] = $ddmenu;
        
        $dbres1 = $this->db->get('project');
        $ddmenu1 = array();
        foreach ($dbres1->result_array() as $tablerow) {
            $ddmenu1[$tablerow['id_project']] = $tablerow['nama_project'];
        }
        $data['project'] = $ddmenu1;
        
        if($_POST==NULL){
            $this->load->view('user/add_user', $data);
        } else {
            $this->karyawan_m->insert($_POST);
            redirect('user');
        }
    }
	
	function add_multiple() {
        $data['title'] = "User Data";
        $data['subtitle'] = "Add User Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        
        if($_POST==NULL) {
            $this->load->view('user/add_multiple');
        }else{
            redirect('user/add_multiple_post/'.$_POST['banyak_data']);
        }
    }
    
    function add_multiple_post($banyak_data=0) {
        $data['title'] = "User Data";
        $data['subtitle'] = "Add User Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        
        $dbres = $this->db->query('select * from jabatan order by nama_jabatan asc');
        $ddmenu = array();
        foreach ($dbres->result_array() as $tablerow) {
            $ddmenu[$tablerow['id_jabatan']] = $tablerow['nama_jabatan'];
        }
        $data['jabatan'] = $ddmenu;
        
        $dbres1 = $this->db->get('project');
        $ddmenu1 = array();
        foreach ($dbres1->result_array() as $tablerow) {
            $ddmenu1[$tablerow['id_project']] = $tablerow['nama_project'];
        }
        $data['project'] = $ddmenu1;
        
        if($_POST==NULL) {
            $data['banyak_data'] = $banyak_data;
            $this->load->view('user/add_multiple_form',$data);
        }else {
            foreach($_POST['data'] as $d){
                $this->db->insert('karyawan',$d);
            }
            redirect('user');
        }
    }
    
    function delete($id) {
        $this->karyawan_m->delete($id);
        redirect('user');
    }
    
    function delete_file($id) {
        $this->db->where('id_karyawan',$id);
        $query = $this->db->get('upload');
        $row = $query->row();

        unlink("./images/signature/$row->name_file");

        $this->db->delete('upload', array('id_karyawan' => $id));
        redirect('user');
    }
    
    function edit($id) {
        $data['title'] = "User Data";
        $data['subtitle'] = "Edit User Data";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $dbres = $this->db->query('SELECT * FROM jabatan ORDER BY nama_jabatan ASC');
        $ddmenu = array();
        foreach ($dbres->result_array() as $tablerow) {
            $ddmenu[$tablerow['id_jabatan']] = $tablerow['nama_jabatan'];
        }
        $data['jabatan'] = $ddmenu;
        
        $dbres1 = $this->db->get('project');
        $ddmenu1 = array();
        foreach ($dbres1->result_array() as $tablerow) {
            $ddmenu1[$tablerow['id_project']] = $tablerow['nama_project'];
        }
        $data['project'] = $ddmenu1;
        
        if($_POST==NULL){
            $data['karyawan'] = $this->karyawan_m->select($id);
            $data['select_jabatan'] = $this->karyawan_m->select_jabatan($id);
            $data['select_project'] = $this->karyawan_m->select_project($id);
            $this->load->view('user/edit_user', $data);
        } else {
            $this->karyawan_m->update($id);
            redirect('user');
        }
    }
    
    function detail($id) {
        $data['title'] = "Data User Detail";
        $data['subtitle'] = "Data User Detail";
        $this->load->view('header', $data);
        $this->load->view('nav');
        if($_POST==NULL){
            $data['detail'] = $this->karyawan_m->select($id);
            $data['detail_sign'] = $this->karyawan_m->select_signature($id);
            $this->load->view('user/detail', $data);
        } else {
            redirect('user');
        }
    }
    
    function upload ($id){
        $data['title'] = "User Data";
        $data['subtitle'] = "User Signature Data Upload";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $data['id'] = $this->karyawan_m->select($id);
        $this->load->view('user/form_upload', $data);
    }
    
    public function do_upload(){
         $config['upload_path'] = "./images/signature/"; //lokasi folder yang akan digunakan untuk menyimpan file
         $config['allowed_types'] = 'pdf|jpg|png|JPEG'; //extension yang diperbolehkan untuk diupload
         $config['file_name'] = url_title($this->input->post('name_file'));

         $this->upload->initialize($config); //meng set config yang sudah di atur
         if( !$this->upload->do_upload('name_file')){
             echo $this->upload->display_errors();
         }else{
            $data = array(
            'id_karyawan' => $_POST['id_karyawan'],
            'name_file'=>$this->upload->file_name
            );
            $this->upload_m->insert($data,'upload');
            redirect('user');
         }
    }
}
