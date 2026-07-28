<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Zoom extends MY_Controller
{
	function __construct()
	{
		parent::__construct();
		check_not_login();
		$this->load->model('login_m');
		$this->load->model('zoom_m');
		$this->load->helper('zoom_parser');
	}

	private function require_admin()
	{
		$nik = $this->session->userdata('nik');
		$pengguna = $this->login_m->dataPengguna($nik);
		if (!$pengguna || $pengguna->level != 'Admin') {
			redirect('welcome');
		}
		return $pengguna;
	}

	public function index()
	{
		$pengguna = $this->require_admin();

		$mode = $this->input->get_post('mode', true);
		$mode = ($mode === 'month') ? 'month' : 'day';

		$data['title'] = 'Zoom Recap';
		$data['subtitle'] = 'Zoom Meeting Recap';
		$data['pengguna'] = $pengguna;
		$data['filter_mode'] = $mode;
		$data['room_catalog'] = zoom_room_catalog();

		if ($mode === 'month') {
			$month = $this->input->get_post('month', true);
			if (empty($month) || !preg_match('/^\d{4}-\d{2}$/', $month)) {
				$month = date('Y-m');
			}
			$data['zoom_month'] = $month;
			$data['zoom_date'] = $month . '-01';
			$data['rows'] = $this->zoom_m->get_recap_by_month($month);
			$data['availability'] = array();
		} else {
			$date = $this->input->get_post('date', true);
			if (empty($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
				$date = date('Y-m-d');
			}
			$data['zoom_month'] = substr($date, 0, 7);
			$data['zoom_date'] = $date;
			$data['rows'] = $this->zoom_m->get_recap_by_date($date);
			$data['availability'] = $this->zoom_m->get_availability($date);
		}

		$this->load->view('header', $data);
		$this->load->view('nav');
		$this->load->view('zoom/index', $data);
	}

	public function export()
	{
		$this->require_admin();

		$mode = $this->input->get_post('mode', true);
		$mode = ($mode === 'month') ? 'month' : 'day';

		if ($mode === 'month') {
			$month = $this->input->get_post('month', true);
			if (empty($month) || !preg_match('/^\d{4}-\d{2}$/', $month)) {
				$month = date('Y-m');
			}
			$rows = $this->zoom_m->get_recap_by_month($month);
			$filename_suffix = $month;
		} else {
			$date = $this->input->get_post('date', true);
			if (empty($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
				$date = date('Y-m-d');
			}
			$rows = $this->zoom_m->get_recap_by_date($date);
			$filename_suffix = $date;
		}

		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Zoom Recap');
		$sheet->setCellValue('A1', 'No WO');
		$sheet->setCellValue('B1', 'Name');
		$sheet->setCellValue('C1', 'Account');
		$sheet->setCellValue('D1', 'Meeting ID / Passcode');
		$sheet->setCellValue('E1', 'URL');
		$sheet->setCellValue('F1', 'Date');
		$sheet->setCellValue('G1', 'Time');
		$sheet->setCellValue('H1', 'Status');

		$x = 2;
		foreach ($rows as $row) {
			$cred = '';
			if ($row['meeting_id'] !== '') {
				$cred = 'Meeting ID: ' . $row['meeting_id'];
				if ($row['passcode'] !== '') {
					$cred .= ' Passcode: ' . $row['passcode'];
				}
			}
			$sheet->setCellValue('A' . $x, $row['no_wo']);
			$sheet->setCellValue('B' . $x, $row['name']);
			$sheet->setCellValue('C' . $x, $row['account']);
			$sheet->setCellValue('D' . $x, $cred);
			$sheet->setCellValue('E' . $x, $row['url']);
			$sheet->setCellValue('F' . $x, $row['meeting_date']);
			$sheet->setCellValue('G' . $x, $row['meeting_time']);
			$sheet->setCellValue('H' . $x, $row['status']);
			$x++;
		}

		$writer = new Xlsx($spreadsheet);
		$filename = 'Zoom_Recap_' . $filename_suffix;

		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
		header('Cache-Control: max-age=0');
		$writer->save('php://output');
	}

	/**
	 * JSON availability for WO create/edit (any logged-in user).
	 * GET ?date=YYYY-MM-DD
	 */
	public function availability_json()
	{
		$date = $this->input->get_post('date', true);
		if (empty($date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
			$date = date('Y-m-d');
		}

		$availability = $this->zoom_m->get_availability($date);

		header('Content-Type: application/json');
		echo json_encode(array(
			'date' => $date,
			'availability' => $availability,
		));
	}
}
