<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Basta extends CI_Controller
{

   function __construct()
   {
      parent::__construct();
      check_not_login();
      $this->load->model('basta_m');
      $this->load->model('karyawan_m');
      $this->load->model('login_m');
      $this->load->model('wo_m');
   }

   public function index()
   {
      //penentuan judul
      $data['title'] = "BAST Aplikasi";
      $data['subtitle'] = "BAST Aplikasi";
      $data['basta'] = $this->basta_m->getAllBasta();

      $this->load->view('header', $data);
      $this->load->view('nav');
      $this->load->view('basta/basta', $data);
   }

   function add()
   {
      $data['title'] = "BAST Aplikasi";
      $data['subtitle'] = "Add BAST Aplikasi";
      $this->load->view('header', $data);
      $this->load->view('nav');

      //penentuan dropdown nama
      $dbres_nama = $this->db->query('SELECT * FROM karyawan, jabatan, departemen, akses WHERE karyawan.id_jabatan = jabatan.id_jabatan AND jabatan.id_dept = departemen.id_dept AND karyawan.id_karyawan = akses.id_karyawan AND akses.level = "Admin" ORDER BY karyawan.nama ASC');
      $ddmenu_nama = array();
      foreach ($dbres_nama->result_array() as $tablerow) {
         $ddmenu_nama[$tablerow['id_karyawan']] = $tablerow['nama'];
      }
      $data['it_name'] = $ddmenu_nama;

      $data['wo'] = $this->wo_m->getAllAppDevWo();

      if ($_POST == NULL) {
         $data['no_basta'] = $this->basta_m->generateAutoid();
         $this->load->view('basta/add_basta', $data);
      } else {
         $this->basta_m->insert($_POST);
         redirect('basta');
      }
   }

   public function delete($id)
   {
      $this->basta_m->delete($id);
      redirect('basta');
   }

   function detail($id)
   {
      $data['title'] = "BAST Aplikasi";
      $data['subtitle'] = "BAST Aplikasi Detail";
      $this->load->view('header', $data);
      $this->load->view('nav');
      $data['basta'] = $this->basta_m->getBastaDetail($id);
      $data['wo'] = $this->basta_m->getWoBastaDetail($id);
      $this->load->view('basta/detail', $data);
   }

   function report($id)
   {
      $data['title'] = "BAST Aplikasi";
      $data['subtitle'] = "BAST Aplikasi Detail";
      // $this->load->view('header', $data);
      $data['basta'] = $this->basta_m->getBastaDetail($id);
      $data['wo'] = $this->basta_m->getWoBastaDetail($id);
      $this->load->view('basta/print', $data);
   }

   function edit($id)
   {
      $data['title'] = "BAST Aplikasi";
      $data['subtitle'] = "Edit BAST Aplikasi";
      $this->load->view('header', $data);
      $this->load->view('nav');

      //penentuan dropdown nama
      $dbres_nama = $this->db->query('SELECT * FROM karyawan, jabatan, departemen, akses WHERE karyawan.id_jabatan = jabatan.id_jabatan AND jabatan.id_dept = departemen.id_dept AND karyawan.id_karyawan = akses.id_karyawan AND akses.level = "Admin" ORDER BY karyawan.nama ASC');
      $ddmenu_nama = array();
      foreach ($dbres_nama->result_array() as $tablerow) {
         $ddmenu_nama[$tablerow['id_karyawan']] = $tablerow['nama'];
      }
      $data['it_name'] = $ddmenu_nama;

      $data['wo_list'] = $this->wo_m->getAllAppDevWo();

      if ($_POST == NULL) {
         $data['basta'] = $this->basta_m->getBastaDetail($id);
         $data['wo'] = $this->basta_m->getWoBastaDetail($id);
         $data['select_it'] = $this->basta_m->select_it($id);
         $this->load->view('basta/edit_basta', $data);
      } else {
         $this->basta_m->update($id);
         redirect('basta/detail/' . $id);
      }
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
         $this->session->unset_userdata('search');
      }
      if (isset($_POST['filter'])) {
         $post = $this->input->post(null, TRUE);
         $this->session->set_userdata('search', $post);
      } else {
         $post = $this->session->userdata('search');
      }
      $export = $this->basta_m->get_repair_pagination();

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
      $filename = 'BAST Aplikasi Report';

      header('Content-Type: application/vnd.ms-excel');
      header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
      header('Cache-Control: max-age=0');

      $writer->save('php://output');
   }
}
