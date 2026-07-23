<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Repair extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        check_not_login();
        $this->load->model('repair_m');
        $this->load->model('karyawan_m');
        $this->load->model('login_m');
        $this->load->model('wo_m');
        $this->load->model('vendor_m');
    }

    public function index()
    {
        //penentuan judul
        $data['title'] = "IT Repair Data";
        $data['subtitle'] = "IT Repair Data";
        //jika yg login orang HO, muncul semua data, jika yg login orang site, yg muncul hanya data site
        $nik = $this->session->userdata('nik');
        $data_pengguna = $this->login_m->dataPengguna($nik);
        $data['kode_project'] = $data_pengguna->kode_project;
        $data['level'] = $data_pengguna->level;

        $this->load->library('pagination');

        if (isset($_POST['reset'])) {
            $this->session->unset_userdata('repair');
        }
        if (isset($_POST['filter'])) {
            $post = $this->input->post(null, TRUE);
            $this->session->set_userdata('repair', $post);
        } else {
            $post = $this->session->userdata('repair');
        }

        $config['base_url'] = site_url('repair/index');
        $config['total_rows'] = $this->repair_m->get_repair_pagination()->num_rows();
        $config['per_page'] = 10;
        $config['uri_segment'] = 3;
        $config['first_link'] = 'First';
        $config['last_link'] = 'Last';
        $config['next_link'] = '&gt;';
        $config['prev_link'] = '&lt';;
        $config['cur_tag_open'] = '<button class="btn btn-primary">';
        $config['cur_tag_close'] = '</button>';
        $config['attributes'] = array('class' => 'btn');

        $this->pagination->initialize($config);

        $data['pagination'] = $this->pagination->create_links();
        $data['project'] = $this->project_m->get()->result();
        $data['vendor'] = $this->vendor_m->get()->result();
        $data['technician'] = $this->karyawan_m->get_technician()->result();

        $data['row'] = $this->repair_m->get_repair_pagination($config['per_page'], $this->uri->segment(3));
        $data['post'] = $post;

        $data['repair'] = $this->repair_m->getAllRepair();
        //penentuan tampilan header, navigation, isi
        $this->load->view('header', $data);
        $this->load->view('nav');
        $this->load->view('repair/repair', $data);
    }

    public function export()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Repair No');
        $sheet->setCellValue('C1', 'WO No');
        $sheet->setCellValue('D1', 'Name');
        $sheet->setCellValue('E1', 'Position');
        $sheet->setCellValue('F1', 'Project');
        $sheet->setCellValue('G1', 'Issue');
        $sheet->setCellValue('H1', 'Inventory No');
        $sheet->setCellValue('I1', 'Asset Name');
        $sheet->setCellValue('J1', 'Merk');
        $sheet->setCellValue('K1', 'Model');
        $sheet->setCellValue('L1', 'S/N');
        $sheet->setCellValue('M1', 'Received Date');
        $sheet->setCellValue('N1', 'Item');
        $sheet->setCellValue('O1', 'Vendor');
        $sheet->setCellValue('P1', 'Address');
        $sheet->setCellValue('Q1', 'Phone');
        $sheet->setCellValue('R1', 'Repair Date');
        $sheet->setCellValue('S1', 'Description');
        $sheet->setCellValue('T1', 'Cost');
        $sheet->setCellValue('U1', 'Status');
        $sheet->setCellValue('V1', 'Handled By');

        if (isset($_POST['reset'])) {
            $this->session->unset_userdata('repair');
        }
        if (isset($_POST['filter'])) {
            $post = $this->input->post(null, TRUE);
            $this->session->set_userdata('repair', $post);
        } else {
            $post = $this->session->userdata('repair');
        }
        $export = $this->repair_m->get_repair_pagination();

        $no = 1;
        $x = 2;
        foreach ($export->result() as $row) {
            $sheet->setCellValue('A' . $x, $no++);
            $sheet->setCellValue('B' . $x, $row->no_repair);
            $sheet->setCellValue('C' . $x, $row->no_wo);
            $sheet->setCellValue('D' . $x, $row->name);
            $sheet->setCellValue('E' . $x, $row->nama_jabatan);
            $sheet->setCellValue('F' . $x, $row->kode_project);
            $sheet->setCellValue('G' . $x, $row->issue);
            $sheet->setCellValue('H' . $x, $row->no_inv);
            $sheet->setCellValue('I' . $x, $row->nama_aset);
            $sheet->setCellValue('J' . $x, $row->merk);
            $sheet->setCellValue('K' . $x, $row->model);
            $sheet->setCellValue('L' . $x, $row->sn);
            $sheet->setCellValue('M' . $x, $row->date_received);
            $sheet->setCellValue('N' . $x, $row->item);
            $sheet->setCellValue('O' . $x, $row->nama_vendor);
            $sheet->setCellValue('P' . $x, $row->alamat);
            $sheet->setCellValue('Q' . $x, $row->telp);
            $sheet->setCellValue('R' . $x, $row->date_repair);
            $sheet->setCellValue('S' . $x, $row->description);
            $sheet->setCellValue('T' . $x, $row->cost);
            $sheet->setCellValue('U' . $x, $row->status);
            $sheet->setCellValue('V' . $x, $row->nama);
            $x++;
        }
        $writer = new Xlsx($spreadsheet);
        $filename = 'IT Repair Data Report';

        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
        header('Cache-Control: max-age=0');

        $writer->save('php://output');
    }

    function add()
    {
        $data['title'] = "IT Repair Data";
        $data['subtitle'] = "Add IT Repair Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        //penentuan dropdown project
        $dbres_project = $this->db->query('select * from project order by id_project asc');
        $ddmenu_project = array();
        foreach ($dbres_project->result_array() as $tablerow) {
            $ddmenu_project[$tablerow['id_project']] = $tablerow['kode_project'];
        }
        $data['project_options'] = $ddmenu_project;

        //penentuan dropdown departemen
        $dbres_dept = $this->db->query('select * from departemen order by nama_dept asc');
        $ddmenu_dept = array();
        foreach ($dbres_dept->result_array() as $tablerow) {
            $ddmenu_dept[$tablerow['id_dept']] = $tablerow['nama_dept'];
        }
        $data['dept_options'] = $ddmenu_dept;

        //penentuan dropdown vendor
        $dbres_vendor = $this->db->query('select * from vendor order by nama_vendor asc');
        $ddmenu_vendor = array();
        foreach ($dbres_vendor->result_array() as $tablerow) {
            $ddmenu_vendor[$tablerow['id_vendor']] = $tablerow['nama_vendor'];
        }
        $data['vendor_options'] = $ddmenu_vendor;

        //penentuan dropdown nama
        $dbres_nama = $this->db->query('SELECT * 
                    FROM karyawan, jabatan, departemen
                    WHERE karyawan.id_jabatan = jabatan.id_jabatan
                    AND jabatan.id_dept = departemen.id_dept
                    AND departemen.nama_dept = "Information Technology"
                    ORDER BY karyawan.nik ASC');
        $ddmenu_nama = array();
        foreach ($dbres_nama->result_array() as $tablerow) {
            $ddmenu_nama[$tablerow['id_karyawan']] = $tablerow['nama'];
        }
        $data['name_options'] = $ddmenu_nama;

        $data['wo'] = $this->wo_m->getAllOpenWo();

        if ($_POST == NULL) {
            $data['rep_no'] = $this->repair_m->generateAutoid();
            $this->load->view('repair/add_repair', $data);
        } else {
            // $this->repair_m->insert($_POST);
            //input mol header
            $input = array(
                'id_wo' => $this->input->post('id_wo'),
                'no_repair' => $this->input->post('no_repair'),
                'date_received' => $this->input->post('date_received'),
                'ref_no' => $this->input->post('ref_no'),
                'item' => $this->input->post('item'),
                'sn' => $this->input->post('sn'),
                'pic' => $this->input->post('pic'),
                'id_dept' => $this->input->post('id_dept'),
                'id_project' => $this->input->post('id_project'),
                'id_vendor' => $this->input->post('id_vendor'),
                'date_repair' => $this->input->post('date_repair'),
                'status' => $this->input->post('status'),
                'id_karyawan' => $this->input->post('id_karyawan'),
                'description' => $this->input->post('description')
            );
            $this->db->insert('repair', $input);
            //input part
            $id_repair = $this->db->insert_id();
            foreach ($_POST['rows'] as $key => $count) {
                $id_spesifikasi = $_POST['id_spesifikasi_' . $count];
                $damage = $_POST['damage_' . $count];
                $cost = $_POST['cost_' . $count];
                $remarks = $_POST['remarks_' . $count];

                $query_2 = "INSERT INTO damage (id_repair, id_spesifikasi, damage, cost, remarks) VALUES ('$id_repair','$id_spesifikasi','$damage','$cost','$remarks')";
                $this->db->query($query_2);
            }
            redirect('repair');
        }
    }

    public function delete($id)
    {
        $this->repair_m->deleteRepair($id);
        redirect('repair');
    }

    public function delete_damage($id_repair, $id_damage)
    {
        $this->repair_m->deleteDamage($id_damage);
        redirect('repair/edit/' . $id_repair);
    }

    function detail($id)
    {
        $data['title'] = "IT Repair Data";
        $data['subtitle'] = "IT Repair Data Detail";
        $this->load->view('header', $data);
        $this->load->view('nav');
        $data['repair'] = $this->repair_m->getRepairDetail($id);
        $data['damage'] = $this->repair_m->getDamageDetail($id);
        $data['d'] = $this->repair_m->getDamageDetailJson($id);
        $this->load->view('repair/detail', $data);
    }

    function report($id)
    {
        $data['title'] = "IT Repair Data";
        $data['subtitle'] = "IT Repair Data Detail";
        $this->load->view('header', $data);
        $data['repair'] = $this->repair_m->getRepairDetail($id);
        $this->load->view('repair/report', $data);
    }

    function edit($id)
    {
        $data['title'] = "IT Repair Data";
        $data['subtitle'] = "Edit IT Repair Data";
        $this->load->view('header', $data);
        $this->load->view('nav');

        //penentuan dropdown project
        $dbres_project = $this->db->query('select * from project order by id_project asc');
        $ddmenu_project = array();
        foreach ($dbres_project->result_array() as $tablerow) {
            $ddmenu_project[$tablerow['id_project']] = $tablerow['kode_project'];
        }
        $data['project_options'] = $ddmenu_project;

        //penentuan dropdown departemen
        $dbres_dept = $this->db->query('select * from departemen order by id_dept asc');
        $ddmenu_dept = array();
        foreach ($dbres_dept->result_array() as $tablerow) {
            $ddmenu_dept[$tablerow['id_dept']] = $tablerow['nama_dept'];
        }
        $data['dept_options'] = $ddmenu_dept;

        //penentuan dropdown vendor
        $dbres_vendor = $this->db->query('select * from vendor order by nama_vendor asc');
        $ddmenu_vendor = array();
        foreach ($dbres_vendor->result_array() as $tablerow) {
            $ddmenu_vendor[$tablerow['id_vendor']] = $tablerow['nama_vendor'];
        }
        $data['vendor_options'] = $ddmenu_vendor;

        //penentuan dropdown nama
        $dbres_nama = $this->db->query('SELECT * 
                    FROM karyawan, jabatan, departemen
                    WHERE karyawan.id_jabatan = jabatan.id_jabatan
                    AND jabatan.id_dept = departemen.id_dept
                    AND departemen.nama_dept = "Information Technology"
                    ORDER BY karyawan.nik ASC');
        $ddmenu_nama = array();
        foreach ($dbres_nama->result_array() as $tablerow) {
            $ddmenu_nama[$tablerow['id_karyawan']] = $tablerow['nama'];
        }
        $data['name_options'] = $ddmenu_nama;

        $data['wo'] = $this->wo_m->getAllWo();

        if ($_POST == NULL) {
            $data['repair'] = $this->repair_m->getRepairDetail($id);
            $data['select_project'] = $this->repair_m->select_project($id);
            $data['select_dept'] = $this->repair_m->select_dept($id);
            $data['select_vendor'] = $this->repair_m->select_vendor($id);
            $data['select_name'] = $this->repair_m->select_name($id);
            $data['d'] = $this->repair_m->getDamageDetailJson($id);
            $this->load->view('repair/edit_repair', $data);
        } else {
            // $this->repair_m->update($id);
            $input = array(
                'id_wo' => $this->input->post('id_wo'),
                'no_repair' => $this->input->post('no_repair'),
                'date_received' => $this->input->post('date_received'),
                'ref_no' => $this->input->post('ref_no'),
                'item' => $this->input->post('item'),
                'sn' => $this->input->post('sn'),
                'pic' => $this->input->post('pic'),
                'id_dept' => $this->input->post('id_dept'),
                'id_project' => $this->input->post('id_project'),
                'id_vendor' => $this->input->post('id_vendor'),
                'date_repair' => $this->input->post('date_repair'),
                'status' => $this->input->post('status'),
                'id_karyawan' => $this->input->post('id_karyawan'),
                'description' => $this->input->post('description')
            );
            $this->db->where('id_repair', $id);
            $this->db->update('repair', $input);
            //update part
            $id_damage = $this->input->post('id_damage');
            foreach ($_POST['rows'] as $key => $count) {
                $id_damage = $_POST['id_damage_' . $count];
                $id_spesifikasi = $_POST['id_spesifikasi_' . $count];
                $damage = $_POST['damage_' . $count];
                $cost = $_POST['cost_' . $count];
                $remarks = $_POST['remarks_' . $count];

                if ($id_damage) { // jika ada id damagenya maka update query
                    $query = "UPDATE damage SET id_repair = '$id', id_spesifikasi = '$id_spesifikasi', damage = '$damage', cost = '$cost', remarks = '$remarks' WHERE id_damage = '$id_damage'";
                } elseif (empty($id_damage)) { //jika tidak ada id_damage maka insert query
                    $query = "INSERT INTO damage (id_repair, id_spesifikasi, damage, cost, remarks) VALUES ('$id','$id_spesifikasi','$damage','$cost','$remarks')";
                }
                $this->db->query($query);
            }

            redirect('repair/detail/' . $id);
        }
    }

    function getWoDetail()
    {
        $id_wo = $this->input->post('id_wo');
        $detail = $this->wo_m->getWoDetail($id_wo);
        $data = [
            'name' => $detail->name,
            'nama_jabatan' => $detail->nama_jabatan,
            'kode_project' => $detail->kode_project,
            'issue' => $detail->issue,
            'id_perbekalan' => $detail->id_perbekalan,
        ];
        $callback = array('woDetail' => $data);
        echo json_encode($callback);
    }
}
