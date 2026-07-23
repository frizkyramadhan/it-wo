<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Wo extends MY_Controller
{

	function __construct()
	{
		parent::__construct();
		check_not_login();
		// $this->load->library('datatables');
		$this->load->model('wo_m');
		$this->load->model('karyawan_m');
		$this->load->model('login_m');
		$this->load->model('category_m');
		$this->load->model('project_m');
		$this->load->model('job_m');
		$this->load->model('activity_m');
		// $db_asset = $this->load->database('db2', true);
	}

	public function index()
	{
		//penentuan judul
		$data['title'] = "Work Order Data";
		$data['subtitle'] = "Work Order Data";

		$this->load->view('header', $data);
		$this->load->view('nav');

		$this->load->library('pagination');

		if (isset($_POST['reset'])) {
			$this->session->unset_userdata('wo');
		}
		if (isset($_POST['filter'])) {
			$post = $this->input->post(null, TRUE);
			$this->session->set_userdata('wo', $post);
		} else {
			$post = $this->session->userdata('wo');
		}

		$config['base_url'] = site_url('wo/index');
		$config['total_rows'] = $this->wo_m->get_wo_pagination()->num_rows();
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
		$data['category'] = $this->category_m->get_kategori()->result();
		$data['subcategory'] = $this->category_m->get_subkategori()->result();
		$data['technician'] = $this->karyawan_m->get_technician()->result();

		$data['row'] = $this->wo_m->get_wo_pagination($config['per_page'], $this->uri->segment(3));
		// $data['row'] = $this->wo_m->get_wo_pagination();
		$data['post'] = $post;
		$data['query'] = $this->db->last_query();

		//penentuan aset, kategori, dan subkategori

		$this->db->order_by('kategori', 'ASC');
		$data['category'] = $this->db->get('kategori')->result();

		$data['asset'] = isset($post['asset']) ? $post['asset'] : '';
		if ($data['asset'] == 'Company') {
			$this->db->where('is_company', '1');
		} elseif ($data['asset'] == 'Personal') {
			$this->db->where('is_personal', '1');
		}

		$data['category'] = isset($post['category']) ? $post['category'] : '';
		$this->db->where('id_kategori', $data['category']);
		$this->db->order_by('subkategori', 'ASC');
		$data['subcategory'] = $this->db->get('subkategori')->result();

		$this->load->view('wo/wo', $data);
	}

	public function export()
	{
		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setCellValue('A1', 'No');
		$sheet->setCellValue('B1', 'Date Create');
		$sheet->setCellValue('C1', 'Place');
		$sheet->setCellValue('D1', 'WO Number');
		$sheet->setCellValue('E1', 'Name');
		$sheet->setCellValue('F1', 'NIK');
		$sheet->setCellValue('G1', 'Position');
		$sheet->setCellValue('H1', 'Project');
		$sheet->setCellValue('I1', 'Issue');
		$sheet->setCellValue('J1', 'Category');
		$sheet->setCellValue('K1', 'Sub Category');
		$sheet->setCellValue('L1', 'Status');
		$sheet->setCellValue('M1', 'Date Process');
		$sheet->setCellValue('N1', 'Date Finish');
		$sheet->setCellValue('O1', 'Rate Status');
		$sheet->setCellValue('P1', 'Rate');
		$sheet->setCellValue('Q1', 'Rate Date');
		$sheet->setCellValue('R1', 'Rate Review');
		$sheet->setCellValue('S1', 'PIC');
		$sheet->setCellValue('T1', 'Job Code');
		$sheet->setCellValue('U1', 'Job Name');
		$sheet->setCellValue('V1', 'Detail');
		$sheet->setCellValue('W1', 'Start');
		$sheet->setCellValue('X1', 'Finish');
		$sheet->setCellValue('Y1', 'Score');

		if (isset($_POST['reset'])) {
			$this->session->unset_userdata('wo');
		}
		if (isset($_POST['filter'])) {
			$post = $this->input->post(null, TRUE);
			$this->session->set_userdata('wo', $post);
		} else {
			$post = $this->session->userdata('wo');
		}
		$export = $this->wo_m->get_wo_export();

		$no = 1;
		$x = 2;
		foreach ($export->result() as $row) {
			$sheet->setCellValue('A' . $x, $no++);
			$sheet->setCellValue('B' . $x, $row->date);
			$sheet->setCellValue('C' . $x, $row->place);
			$sheet->setCellValue('D' . $x, $row->no_wo);
			$sheet->setCellValue('E' . $x, $row->name);
			$sheet->setCellValue('F' . $x, $row->wo_nik);
			$sheet->setCellValue('G' . $x, $row->nama_jabatan);
			$sheet->setCellValue('H' . $x, $row->nama_project);
			$sheet->setCellValue('I' . $x, $row->issue);
			$sheet->setCellValue('J' . $x, $row->kategori);
			$sheet->setCellValue('K' . $x, $row->subkategori);
			$sheet->setCellValue('L' . $x, $row->status);
			$sheet->setCellValue('M' . $x, $row->date_process);
			$sheet->setCellValue('N' . $x, $row->date_fin);
			$sheet->setCellValue('O' . $x, $row->rate_status);
			$sheet->setCellValue('P' . $x, $row->rate);
			$sheet->setCellValue('Q' . $x, $row->rate_date);
			$sheet->setCellValue('R' . $x, $row->rate_review);
			$sheet->setCellValue('S' . $x, $row->nama);
			if ($row->id_jobsub) {
				$sheet->setCellValue('T' . $x, $row->code_jobsub);
				$sheet->setCellValue('U' . $x, $row->name_jobsub);
			} else {
				$sheet->setCellValue('T' . $x, $row->code_job);
				$sheet->setCellValue('U' . $x, $row->name_job);
			}
			$sheet->setCellValue('V' . $x, $row->detail);
			$sheet->setCellValue('W' . $x, $row->start_date . ' ' . $row->start_time);
			$sheet->setCellValue('X' . $x, $row->finish_date . ' ' . $row->finish_time);
			$sheet->setCellValue('Y' . $x, $row->score);
			$x++;
		}
		$writer = new Xlsx($spreadsheet);
		$filename = 'IT Work Order Report';

		header('Content-Type: application/vnd.ms-excel');
		header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
		header('Cache-Control: max-age=0');

		$writer->save('php://output');
	}

	function json()
	{
		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);
		$data['kode_project'] = $data_pengguna->kode_project;
		$data['level'] = $data_pengguna->level;
		if ($data['kode_project'] == '000H' and $data['level'] == 'Admin') {
			header('Content-Type: application/json');
			echo $this->wo_m->jsonAll();
		} else {
			header('Content-Type: application/json');
			echo $this->wo_m->jsonByProject();
		}
	}

	function add()
	{
		$data['title'] = "Work Order Data";
		$data['subtitle'] = "Add Work Order Data";
		$this->load->view('header', $data);
		$this->load->view('nav');
		//penentuan dropdown nik site
		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);
		$kode_project = $data_pengguna->kode_project;
		if ($kode_project == '000H') {
			$dbres_nik = $this->db->query('select * from karyawan order by nik asc ');
		} else {
			$dbres_nik = $this->db->query('select * from karyawan, project where karyawan.id_project = project.id_project and project.kode_project = "' . $data_pengguna->kode_project . '" order by nik asc');
		}
		$ddmenu_nik = array();
		foreach ($dbres_nik->result_array() as $tablerow) {
			$ddmenu_nik[$tablerow['id_karyawan']] = $tablerow['nik'];
		}
		$data['nik_options'] = $ddmenu_nik;

		//penentuan dropdown jabatan
		$dbres_position = $this->db->query('select * from jabatan order by nama_jabatan asc');
		$ddmenu_position = array();
		foreach ($dbres_position->result_array() as $tablerow) {
			$ddmenu_position[$tablerow['id_jabatan']] = $tablerow['nama_jabatan'];
		}
		$data['position_options'] = $ddmenu_position;

		//penentuan dropdown project
		$dbres_project = $this->db->query('select * from project order by id_project asc');
		$ddmenu_project = array();
		foreach ($dbres_project->result_array() as $tablerow) {
			$ddmenu_project[$tablerow['kode_project']] = $tablerow['kode_project'];
		}
		$data['project_options'] = $ddmenu_project;

		//penentuan dropdown acknowledge

		$nik = $this->session->userdata('nik');
		$crit = $this->login_m->dataPengguna($nik);

		$this->db->select('*');
		$this->db->from('karyawan');
		$this->db->from('akses');
		$this->db->from('project');
		$this->db->from('departemen');
		$this->db->from('jabatan');
		$this->db->where('karyawan.id_project = project.id_project');
		$this->db->where('akses.id_karyawan = karyawan.id_karyawan');
		$this->db->where('karyawan.id_jabatan = jabatan.id_jabatan');
		$this->db->where('jabatan.id_dept = departemen.id_dept');
		$this->db->where('project.kode_project = "' . $crit->kode_project . '"');
		$this->db->where('(departemen.nama_dept = "' . $crit->nama_dept . '" OR departemen.nama_dept = "Management")');
		$this->db->where('akses.level != "User"');
		$this->db->order_by('akses.level', 'asc');

		$dbres_ack = $this->db->get();
		$ddmenu_ack = array();
		foreach ($dbres_ack->result_array() as $tablerow) {
			$ddmenu_ack[$tablerow['id_karyawan']] = $tablerow['nama'];
		}
		$data['ack_options'] = $ddmenu_ack;

		//$data['category'] = $this->category_m->getCategory();

		$data['pengguna'] = $this->login_m->dataPengguna($nik);

		$asset = $this->input->post('asset');
		$subCategory = $this->input->post('id_subkat');
		$this->form_validation->set_rules('date', 'Date', 'required');
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('nik', 'NIK', 'required');
		$this->form_validation->set_rules('cp', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('email_ref', 'Email', 'valid_email');
		$this->form_validation->set_rules('issue', 'Issue', 'required');
		$this->form_validation->set_rules('asset', 'Asset Type', 'required');
		$this->form_validation->set_rules('id_kategori', 'Category', 'required');
		$this->form_validation->set_rules('id_subkat', 'Sub Category', 'required');
		// $this->form_validation->set_rules('ba_kerusakan', 'Supporting Document', 'required');
		if ($asset == 'Company' && ($subCategory == 1 || $subCategory == 2 || $subCategory == 21 || $subCategory == 12 || $subCategory == 13)) {
			$this->form_validation->set_rules('id_perbekalan', 'Asset', 'callback_asset_check');
		}

		if ($this->form_validation->run() == false) {
			$nik = $this->session->userdata('nik');
			$data_pengguna = $this->login_m->dataPengguna($nik);
			$data['ack'] = $this->wo_m->getAck();
			$data['kode_project'] = $data_pengguna->kode_project;
			$data['no_wo'] = $this->wo_m->generateAutoid();
			$data['perbekalan'] = $this->wo_m->getAsset();
			// $this->load->view('wo/add_wo', $data);
			$this->load->view('wo/add_wo_new', $data);
		} else {
			// $this->wo_m->insert($_POST);
			// redirect('wo');

			$path = "./assets/images/upload/";
			$config['upload_path'] = $path; //lokasi folder yang akan digunakan untuk menyimpan file
			$config['allowed_types'] = 'pdf|jpg|png|JPEG|rar|zip|jpeg'; //extension yang diperbolehkan untuk diupload
			$config['max_size'] = '20000'; //maksimum besar file 2M
			$config['file_name'] = url_title($this->input->post('ba_kerusakan'));

			$this->upload->initialize($config); //meng set config yang sudah di atur

			if ($_FILES['ba_kerusakan']['name']) {
				if ($this->upload->do_upload('ba_kerusakan')) {
					echo $this->upload->display_errors();
					$data = array(
						'no_wo' => $_POST['no_wo'],
						'created_by' => $_POST['created_by'],
						'id_karyawan' => $_POST['id_karyawan'],
						'date' => $_POST['date'],
						'time' => $_POST['time'],
						'name' => $_POST['name'],
						'nik' => $_POST['nik'],
						'id_jabatan' => $_POST['id_jabatan'],
						'id_project' => $_POST['id_project'],
						'cp' => $_POST['cp'],
						'asset' => $_POST['asset'],
						'id_kategori' => $_POST['id_kategori'],
						'id_subkat' => $_POST['id_subkat'],
						'id_perbekalan' => $_POST['id_perbekalan'],
						'issue' => $_POST['issue'],
						'acknowledge' => $_POST['acknowledge'],
						'email_ref' => $_POST['email_ref'],
						'place' => $_POST['place'],
						'ba_kerusakan' => $this->upload->file_name
					);
					$this->db->insert('wo', $data);
					$this->session->set_flashdata("pesan", "<div class=\"col-md-12\"><div class=\"alert alert-success\" id=\"alert\">Berhasil</div></div>"); //pesan yang muncul jika berhasil diupload pada session flashdata
					redirect('wo'); //jika berhasil maka akan ditampilkan view vupload
				} else {
					$er_upload = $this->upload->display_errors(); /* untuk melihat error uploadnya apa */
					//pesan yang muncul jika terdapat error dimasukkan pada session flashdata
					$this->session->set_flashdata("pesan", "<div class=\"col-md-12\"><div class=\"alert alert-danger\" id=\"alert\">Gagal " . $er_upload . "</div></div>");
					redirect('wo/add/'); //jika gagal maka akan ditampilkan form upload
				}
			} else {
				$data = array(
					'no_wo' => $_POST['no_wo'],
					'created_by' => $_POST['created_by'],
					'id_karyawan' => $_POST['id_karyawan'],
					'date' => $_POST['date'],
					'time' => $_POST['time'],
					'name' => $_POST['name'],
					'nik' => $_POST['nik'],
					'id_jabatan' => $_POST['id_jabatan'],
					'id_project' => $_POST['id_project'],
					'cp' => $_POST['cp'],
					'asset' => $_POST['asset'],
					'id_kategori' => $_POST['id_kategori'],
					'id_subkat' => $_POST['id_subkat'],
					'id_perbekalan' => $_POST['id_perbekalan'],
					'issue' => $_POST['issue'],
					'acknowledge' => $_POST['acknowledge'],
					'email_ref' => $_POST['email_ref'],
					'place' => $_POST['place']
				);
				$this->db->insert('wo', $data);
			}
			redirect('wo');
		}
	}

	function detail($id)
	{
		$data['title'] = "Work Order Data";
		$data['subtitle'] = "Work Order Data Detail";
		$this->load->view('header', $data);
		$this->load->view('nav');
		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);
		$data['pengguna'] = $this->login_m->dataPengguna($nik);
		$data['level'] = $data_pengguna->level;

		// $data['db_aset'] = $this->db_asset->get('perbekalan');
		$data['db_aset'] = $this->wo_m->getAsset();


		$data['tech'] = $this->activity_m->getAllTech();

		$this->form_validation->set_rules('message', 'Message', 'required');
		if ($this->form_validation->run() == false) {
			$data['cust_detail'] = $this->wo_m->getWoDetail($id);
			$wo_detail = $this->wo_m->getWoDetail($id);
			$data['id_karyawan'] = $wo_detail->id_karyawan;
			$data['trob_detail'] = $this->karyawan_m->select($data['id_karyawan']);
			$data['acknowledge'] = $wo_detail->acknowledge;
			$data['ack_detail'] = $this->karyawan_m->select($data['acknowledge']);
			$data['komentar'] = $this->wo_m->getCommentByID($id);
			$data['activity'] = $this->wo_m->getAct($id);
			$data['job'] = $this->job_m->selectAll();
			$data['jobsub'] = $this->category_m->getKpibySubkat($wo_detail->id_subkat);
			$data['total_score'] = $this->wo_m->getActTotalScore($id);
			$data['total_score_per_pic'] = $this->wo_m->getActTotalScorePerPic($id);
			$this->load->view('wo/detail', $data);
		} else {

			$data = array(
				'id_wo' => $_POST['id_wo'],
				'id_sender' => $_POST['id_sender'],
				'message' => $_POST['message'],
				'is_finished' => $_POST['is_finished']
			);
			$this->db->insert('komentar', $data);

			$this->email_config();

			$wo = "select * from wo 
                join jabatan on wo.id_jabatan = jabatan.id_jabatan
                join project on wo.id_project = project.id_project
                join departemen on jabatan.id_dept = departemen.id_dept
                join karyawan on wo.acknowledge = karyawan.id_karyawan
                join kategori on wo.id_kategori = kategori.id_kategori
                join subkategori on wo.id_subkat = subkategori.id_subkat
                where wo.id_wo = " . $id;
			$result = $this->db->query($wo)->row();

			$komentar = "select * from komentar 
                join karyawan on komentar.id_sender = karyawan.id_karyawan
                join wo on komentar.id_wo = wo.id_wo
                where komentar.id_wo = " . $id;
			$k = $this->db->query($komentar)->result();

			$this->email->clear();

			$body = 'Dear IT WO User,
                <br /><br />Ini adalah pemberitahuan dari Arkananta IT Work Order.<br> Silahkan akses ke http://192.168.32.37/it-wo. </p>
                <br>Anda mendapatkan komentar feedback dari IT WO nomor <b>' . $result->no_wo . '</b> dengan rincian sebagai berikut:<br> 
                <table>
                   <tr>
                        <td>Date</td>
                        <td>:</td>
                        <td><b>' . $result->date . '</b></td>
                    </tr>
                    <tr>
                        <td>Name</td>
                        <td>:</td>
                        <td><b>' . $result->name . '</b></td>
                    </tr>
                    <tr>
                        <td>Position</td>
                        <td>:</td>
                        <td><b>' . $result->nama_jabatan . '</b></td>
                    </tr>
                    <tr>
                        <td>Project</td>
                        <td>:</td>
                        <td><b>' . $result->kode_project . '</b></td>
                    </tr>
                    <tr>
                        <td>Sub Category</td>
                        <td>:</td>
                        <td><b>' . $result->subkategori . '</b></td>
                    </tr>
                    <tr>
                        <td>Issue</td>
                        <td>:</td>
                        <td><b>' . $result->issue . '</b></td>
                    </tr>
                </table>
                <table width="100%" border="1" cellspacing="5" cellpadding="5">
                   <tr>
                        <th bgcolor="#CCCCCC">No</th>
                        <th bgcolor="#CCCCCC">Sender</th>
                        <th bgcolor="#CCCCCC">Message</th>
                        <th bgcolor="#CCCCCC">Image</th>
                        <th bgcolor="#CCCCCC">Date Time</th>
                    </tr>
                    <tr>';
			$i = 1;
			foreach ($k as $row) :
				$body .= '
                        <td>' . $i++ . '</td>
                        <td>' . $row->nama . '</td>
                        <td>' . $row->message . '</td>
                        <td>' . $row->image_comment . '</td>
                        <td>' . $row->datetime . '</td>
                    </tr>';
			endforeach;
			$body .= '</table>
                <br>
                Mohon berikan feedback di kolom Comments. Jika tidak ada feedback dari User dalam waktu 3 jam setelah pemberitahuan ini, maka IT berhak menutup WO ini dan pekerjaan dianggap selesai.
                <br /><br />Terima kasih, Salam ARKA BISA!';

			//$list = array($result->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
			if ($result->email_ref) {
				$list = array($result->cp, $result->email, $result->email_ref);
			} else {
				$list = array($result->cp, $result->email);
			}
			//$this->email->initialize($config);
			$this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
			//$this->email->to($row->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
			$this->email->to($list);
			$this->email->cc('eko.huri@arka.co.id, hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id, muhammad.fadhlan@arka.co.id, nabila.ayu@arka.co.id');
			$this->email->subject('Feedback Comment Arkananta IT Work Order - ' . $result->no_wo);
			$this->email->message($body);

			if ($this->email->send()) {
				redirect('wo/detail/' . $id);
			} else {
				echo $this->email->print_debugger();
			};
		}
	}

	function edit($id)
	{
		$data['title'] = "Work Order Data";
		$data['subtitle'] = "Edit Work Order Data";
		$this->load->view('header', $data);
		$this->load->view('nav');
		//penentuan dropdown nik site
		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);

		$kode_project = $data_pengguna->kode_project;
		if ($kode_project == '000H') {
			$dbres_nik = $this->db->query('select * from karyawan order by nik asc ');
		} else {
			$dbres_nik = $this->db->query('select * from karyawan, project where karyawan.id_project = project.id_project and project.kode_project = "' . $data_pengguna->kode_project . '" order by nik asc');
		}
		$ddmenu_nik = array();
		foreach ($dbres_nik->result_array() as $tablerow) {
			$ddmenu_nik[$tablerow['id_karyawan']] = $tablerow['nik'];
		}
		$data['nik_options'] = $ddmenu_nik;

		//penentuan dropdown jabatan
		$dbres_position = $this->db->query('select * from jabatan order by nama_jabatan asc');
		$ddmenu_position = array();
		foreach ($dbres_position->result_array() as $tablerow) {
			$ddmenu_position[$tablerow['id_jabatan']] = $tablerow['nama_jabatan'];
		}
		$data['position_options'] = $ddmenu_position;

		//penentuan dropdown project
		$dbres_project = $this->db->query('select * from project order by id_project asc');
		$ddmenu_project = array();
		foreach ($dbres_project->result_array() as $tablerow) {
			$ddmenu_project[$tablerow['kode_project']] = $tablerow['kode_project'];
		}
		$data['project_options'] = $ddmenu_project;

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

		//penentuan dropdown acknowledge

		$nik = $this->session->userdata('nik');
		$crit = $this->login_m->dataPengguna($nik);

		$this->db->select('*');
		$this->db->from('karyawan');
		$this->db->from('akses');
		$this->db->from('project');
		$this->db->from('departemen');
		$this->db->from('jabatan');
		$this->db->where('karyawan.id_project = project.id_project');
		$this->db->where('akses.id_karyawan = karyawan.id_karyawan');
		$this->db->where('karyawan.id_jabatan = jabatan.id_jabatan');
		$this->db->where('jabatan.id_dept = departemen.id_dept');

		if ($crit->level != "Admin") {
			$this->db->where('project.kode_project = "' . $crit->kode_project . '"');
			$this->db->where('(departemen.nama_dept = "' . $crit->nama_dept . '" OR departemen.nama_dept = "Management")');
			$this->db->where('akses.level != "User"');
			$this->db->order_by('akses.level', 'ASC');
		} else {
			$this->db->where('akses.level != "User"');
		}
		$this->db->order_by('akses.level', 'ASC');

		$dbres_ack = $this->db->get();
		$ddmenu_ack = array();
		foreach ($dbres_ack->result_array() as $tablerow) {
			$ddmenu_ack[$tablerow['id_karyawan']] = $tablerow['nama'];
		}
		$data['ack_options'] = $ddmenu_ack;

		//penentuan aset, kategori, dan subkategori
		$wo = $this->wo_m->getWoDetail($id);

		if ($wo->asset == 'Company') {
			$this->db->where('is_company', '1');
		} elseif ($wo->asset == 'Personal') {
			$this->db->where('is_personal', '1');
		}
		$this->db->order_by('kategori', 'ASC');
		$data['category'] = $this->db->get('kategori')->result();

		if ($wo->asset == 'Company') {
			$this->db->where('is_company', '1');
		} elseif ($wo->asset == 'Personal') {
			$this->db->where('is_personal', '1');
		}
		$this->db->where('id_kategori', $wo->id_kategori);
		$this->db->order_by('subkategori', 'ASC');
		$data['subcategory'] = $this->db->get('subkategori')->result();

		$asset = $this->input->post('asset');
		$subCategory = $this->input->post('id_subkat');
		$this->form_validation->set_rules('date', 'Date', 'required');
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('nik', 'NIK', 'required');
		$this->form_validation->set_rules('cp', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('email_ref', 'Email', 'valid_email');
		$this->form_validation->set_rules('issue', 'Issue', 'required');
		$this->form_validation->set_rules('asset', 'Asset Type', 'required');
		$this->form_validation->set_rules('id_kategori', 'Category', 'required');
		$this->form_validation->set_rules('id_subkat', 'Sub Category', 'required');
		if ($asset == 'Company' && ($subCategory == 1 || $subCategory == 2 || $subCategory == 21 || $subCategory == 12 || $subCategory == 13)) {
			$this->form_validation->set_rules('id_perbekalan', 'Asset', 'callback_asset_check');
		}

		if ($this->form_validation->run() == false) {
			$nik = $this->session->userdata('nik');
			$data_pengguna = $this->login_m->dataPengguna($nik);
			$data['kode_project'] = $data_pengguna->kode_project;
			$data['level'] = $data_pengguna->level;
			$data['wo'] = $this->wo_m->getWoDetail($id);
			$data['select_position'] = $this->wo_m->select_position($id);
			$data['select_project'] = $this->wo_m->select_project($id);
			$data['select_unit'] = $this->wo_m->select_unit($id);
			$wo_detail = $this->wo_m->getWoDetail($id);
			$data['id_karyawan'] = $wo_detail->id_karyawan;
			$data['select_name'] = $this->wo_m->select_name($data['id_karyawan']);
			$data['ack'] = $wo_detail->acknowledge;
			$data['select_ack'] = $this->wo_m->select_ack($data['ack']);
			$data['pengguna'] = $this->login_m->dataPengguna($nik);
			// $this->load->view('wo/edit_wo', $data);
			$this->load->view('wo/edit_wo_new', $data);
		} else {
			// $this->wo_m->update($id);
			// redirect('wo/detail/' . $id);
			$path = "./assets/images/upload/";
			$config['upload_path'] = $path; //lokasi folder yang akan digunakan untuk menyimpan file
			$config['allowed_types'] = 'pdf|jpg|png|JPEG|rar|zip'; //extension yang diperbolehkan untuk diupload
			$config['max_size'] = '20000'; //maksimum besar file 2M
			$config['file_name'] = url_title($this->input->post('ba_kerusakan'));

			$this->upload->initialize($config); //meng set config yang sudah di atur

			$id = $this->input->post('id_wo'); /* variabel id sop */

			if ($_FILES['ba_kerusakan']['name']) {
				if ($this->upload->do_upload('ba_kerusakan')) {
					$doc = $this->upload->data();
					$data = array(
						'no_wo' => $this->input->post('no_wo'),
						// 'created_by' => $this->input->post('created_by'),
						'date' => $this->input->post('date'),
						// 'name' => $this->input->post('name'),
						// 'nik' => $this->input->post('nik'),
						// 'id_jabatan' => $this->input->post('id_jabatan'),
						// 'id_project' => $this->input->post('id_project'),
						// 'cp' => $this->input->post('cp'),
						'asset' => $this->input->post('asset'),
						'id_kategori' => $this->input->post('id_kategori'),
						'id_subkat' => $this->input->post('id_subkat'),
						'id_perbekalan' => $this->input->post('id_perbekalan'),
						'issue' => $this->input->post('issue'),
						'acknowledge' => $this->input->post('acknowledge'),
						'email_ref' => $this->input->post('email_ref'),
						'place' => $this->input->post('place'),
						// 'id_karyawan' => $this->input->post('id_karyawan'),
						// 'desc' => $this->input->post('desc'),
						'ba_kerusakan' => $this->upload->file_name
					);

					//hapus file lama
					$this->db->where('id_wo', $id);
					$query = $this->db->get('wo');
					$row = $query->row();
					unlink("./assets/images/upload/$row->ba_kerusakan");
					//update data baru
					$where = array('id_wo' => $id);
					$this->db->update('wo', $data, $where);
					$this->session->set_flashdata("pesan", "<div class=\"col-md-12\"><div class=\"alert alert-success\" id=\"alert\">Edit dan Upload SOP Berhasil !!</div></div>"); //pesan yang muncul jika berhasil diupload pada session flashdata
					redirect('wo/detail/' . $id); //jika berhasil maka akan ditampilkan view vupload
				} else {
					$er_upload = $this->upload->display_errors(); /* untuk melihat error uploadnya apa */
					//pesan yang muncul jika terdapat error dimasukkan pada session flashdata
					$this->session->set_flashdata("pesan", "<div class=\"col-md-12\"><div class=\"alert alert-danger\" id=\"alert\">Gagal Edit dan Upload SOP !! " . $er_upload . "</div></div>");
					redirect('wo/edit/' . $id); //jika gagal maka akan ditampilkan form upload
				}
			} else {
				$data = array(
					'no_wo' => $this->input->post('no_wo'),
					// 'created_by' => $this->input->post('created_by'),
					'date' => $this->input->post('date'),
					// 'name' => $this->input->post('name'),
					// 'nik' => $this->input->post('nik'),
					// 'id_jabatan' => $this->input->post('id_jabatan'),
					// 'id_project' => $this->input->post('id_project'),
					// 'cp' => $this->input->post('cp'),
					'asset' => $this->input->post('asset'),
					'id_kategori' => $this->input->post('id_kategori'),
					'id_subkat' => $this->input->post('id_subkat'),
					'id_perbekalan' => $this->input->post('id_perbekalan'),
					'issue' => $this->input->post('issue'),
					'acknowledge' => $this->input->post('acknowledge'),
					'email_ref' => $this->input->post('email_ref'),
					'place' => $this->input->post('place')
					// 'id_karyawan' => $this->input->post('id_karyawan'),
					// 'desc' => $this->input->post('desc')
				);
				$where = array('id_wo' => $id);
				$this->db->update('wo', $data, $where);

				$this->session->set_flashdata("pesan", "<div class=\"col-md-12\"><div class=\"alert alert-danger\" id=\"alert\">Berhasil Edit, file SOP tidak ada diupload !!</div></div>");
				redirect('wo/detail/' . $id); /* jika berhasil maka akan kembali ke home upload */
			}
		}
	}

	//edit activity

	//

	public function delete($id)
	{
		$this->wo_m->deleteWo($id);
		redirect('wo');
	}

	public function listCategory()
	{
		// Ambil data ID Provinsi yang dikirim via ajax post
		$asset = $this->input->post('asset');

		if ($asset == "Company") {
			$this->db->where('is_company', '1');
		} elseif ($asset == "Personal") {
			$this->db->where('is_personal', '1');
		}
		$this->db->order_by('kategori', 'ASC');
		$category = $this->db->get('kategori')->result();

		// Buat variabel untuk menampung tag-tag option nya
		// Set defaultnya dengan tag option Pilih
		$lists = "<option value=''>-- Choose Category --</option>";

		foreach ($category as $data) {
			$lists .= "<option value='" . $data->id_kategori . "'>" . $data->kategori . "</option>"; // Tambahkan tag option ke variabel $lists
		}

		$callback = array('list_category' => $lists); // Masukan variabel lists tadi ke dalam array $callback dengan index array : list_subcategory
		echo json_encode($callback); // konversi varibael $callback menjadi JSON
	}

	public function listSubCategory()
	{
		// Ambil data ID Provinsi yang dikirim via ajax post
		$asset = $this->input->post('asset');
		$id_kategori = $this->input->post('id_kategori');

		if ($asset == "Company") {
			$this->db->where('is_company', '1');
		} elseif ($asset == "Personal") {
			$this->db->where('is_personal', '1');
		}
		$this->db->where('id_kategori', $id_kategori);
		$this->db->order_by('subkategori', 'ASC');
		$subCategory = $this->db->get('subkategori')->result();

		// Buat variabel untuk menampung tag-tag option nya
		// Set defaultnya dengan tag option Pilih
		$lists = "<option value=''>-- Choose Sub Category --</option>";

		foreach ($subCategory as $data) {
			$lists .= "<option value='" . $data->id_subkat . "'>" . $data->subkategori . "</option>"; // Tambahkan tag option ke variabel $lists
		}

		$callback = array('list_subcategory' => $lists); // Masukan variabel lists tadi ke dalam array $callback dengan index array : list_subcategory
		echo json_encode($callback); // konversi varibael $callback menjadi JSON
	}

	public function editListCategory($id)
	{
		//ambil data wo detail
		$wo = $this->wo_m->getWoDetail($id);
		// Ambil data ID kategori yang dikirim via ajax post
		$asset = $this->input->post('asset');

		if ($asset == "Company") {
			$this->db->where('is_company', '1');
		} elseif ($asset == "Personal") {
			$this->db->where('is_personal', '1');
		}
		$this->db->order_by('kategori', 'ASC');
		$category = $this->db->get('kategori')->result();

		// Buat variabel untuk menampung tag-tag option nya
		// Set defaultnya dengan tag option Pilih
		$lists = "<option value=''>-- Choose Sub Category --</option>";

		foreach ($category as $data) {
			if ($data->id_kategori == $wo->id_kategori) {
				$lists .= "<option selected='selected' value='" . $data->id_kategori . "'>" . $data->kategori . "</option>"; // Tambahkan tag option ke variabel $lists
			} else {
				$lists .= "<option value='" . $data->id_kategori . "'>" . $data->kategori . "</option>"; // Tambahkan tag option ke variabel $lists
			}
		}

		$callback = array('list_category' => $lists); // Masukan variabel lists tadi ke dalam array $callback dengan index array : list_subcategory
		echo json_encode($callback); // konversi varibael $callback menjadi JSON
	}
	public function editListSubCategory($id)
	{
		//ambil data wo detail
		$wo = $this->wo_m->getWoDetail($id);
		// Ambil data ID kategori yang dikirim via ajax post
		$asset = $this->input->post('asset');
		$id_kategori = $this->input->post('id_kategori');

		if ($asset == "Company") {
			$this->db->where('is_company', '1');
		} elseif ($asset == "Personal") {
			$this->db->where('is_personal', '1');
		}
		$this->db->where('id_kategori', $id_kategori);
		$this->db->order_by('subkategori', 'ASC');
		$subCategory = $this->db->get('subkategori')->result();

		// Buat variabel untuk menampung tag-tag option nya
		// Set defaultnya dengan tag option Pilih
		$lists = "<option value=''>-- Choose Sub Category --</option>";

		foreach ($subCategory as $data) {
			if ($data->id_subkat == $wo->id_subkat) {
				$lists .= "<option selected='selected' value='" . $data->id_subkat . "'>" . $data->subkategori . "</option>"; // Tambahkan tag option ke variabel $lists
			} else {
				$lists .= "<option value='" . $data->id_subkat . "'>" . $data->subkategori . "</option>"; // Tambahkan tag option ke variabel $lists
			}
		}

		$callback = array('list_subcategory' => $lists); // Masukan variabel lists tadi ke dalam array $callback dengan index array : list_subcategory
		echo json_encode($callback); // konversi varibael $callback menjadi JSON
	}

	public function approve($id)
	{
		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);

		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('app_status_l1', 'Approved');
		$this->db->set('date_app_l1', $now);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');

		$this->email_config();

		$query = "select * from wo 
            join jabatan on wo.id_jabatan = jabatan.id_jabatan
            join project on wo.id_project = project.id_project
            join departemen on jabatan.id_dept = departemen.id_dept
            join karyawan on wo.acknowledge = karyawan.id_karyawan
            join kategori on wo.id_kategori = kategori.id_kategori
            join subkategori on wo.id_subkat = subkategori.id_subkat
            where wo.id_wo = " . $id;
		$result = $this->db->query($query);

		foreach ($result->result() as $row) {
			$this->email->clear();

			// $config['mailtype'] = 'html';
			$body = 'Dear IT Superintendent,
            <br /><br />Ini adalah pemberitahuan dari Arkananta IT Work Order. Silahkan akses ke <br>http://192.168.32.37/it-wo</p>
            <br>Anda mendapatkan perintah kerja IT dengan rincian sebagai berikut<br> 
            <table>
                <tr>
                    <td>WO No</td>
                    <td>:</td>
                    <td><b>' . $row->no_wo . '</b></td>
                 </tr>
                <tr>
                    <td>Date</td>
                    <td>:</td>
                    <td><b>' . $row->date . '</b></td>
                 </tr>
                <tr>
                    <td>Name</td>
                    <td>:</td>
                    <td><b>' . $row->name . '</b></td>
                 </tr>
                <tr>
                    <td>Position</td>
                    <td>:</td>
                    <td><b>' . $row->nama_jabatan . '</b></td>
                 </tr>
                <tr>
                    <td>Project</td>
                    <td>:</td>
                    <td><b>' . $row->kode_project . '</b></td>
                 </tr>
                <tr>
                    <td>Category</td>
                    <td>:</td>
                    <td><b>' . $row->kategori . '</b></td>
                 </tr>
                <tr>
                    <td>Sub Category</td>
                    <td>:</td>
                    <td><b>' . $row->subkategori . '</b></td>
                 </tr>
                <tr>
                    <td>Issue</td>
                    <td>:</td>
                    <td><b>' . $row->issue . '</b></td>
                 </tr>
            </table>
            
            Silahkan ditindaklanjuti permintaan tersebut.
            <br /><br />Terima kasih, Salam ARKA BISA!';

			//$this->email->initialize($config);
			$this->email->to('eko.huri@arka.co.id');
			$this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
			$this->email->cc('hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id, muhammad.fadhlan@arka.co.id, nabila.ayu@arka.co.id');
			$this->email->subject('Approval Arkananta IT Work Order');
			$this->email->message($body);
			$this->email->send();
		}
		if ($data_pengguna->level == 'Admin') {
			redirect('welcome/approval');
		} else {
			redirect('welcome');
		}
	}

	public function disapprove($id)
	{
		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);

		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('app_status_l1', 'Disapproved');
		$this->db->set('status', 'Canceled');
		$this->db->set('date_app_l1', $now);
		$this->db->set('date_app_l2', $now);
		$this->db->set('date_fin', $now);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');

		if ($data_pengguna->level == 'Admin') {
			redirect('welcome/approval');
		} else {
			redirect('welcome');
		}
	}

	public function admin_approve($id)
	{
		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('app_status_l2', 'Approved');
		$this->db->set('status', 'Process');
		$this->db->set('date_app_l2', $now);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');
		redirect('welcome/approval');
	}

	public function admin_disapprove($id)
	{
		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('app_status_l2', 'Disapproved');
		$this->db->set('status', 'Canceled');
		$this->db->set('date_app_l2', $now);
		$this->db->set('date_fin', $now);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');
		redirect('welcome/approval');
	}

	public function finished($id)
	{
		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);

		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('status', 'Finished');
		$this->db->set('date_fin', $now);
		$this->db->set('finished_by', $data_pengguna->nama);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');
		redirect('wo');
		//redirect('wo/detail/'.$id);
	}

	public function canceled($id)
	{
		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);

		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('status', 'Canceled');
		$this->db->set('date_fin', $now);
		$this->db->set('finished_by', $data_pengguna->nama);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');
		redirect('wo');
	}

	public function processBy($id)
	{
		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$nik = $this->session->userdata('nik');
		$troubleshooter = $this->login_m->dataPengguna($nik);
		$this->db->set('id_karyawan', $troubleshooter->id_karyawan);
		$this->db->set('date_process', $now);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');
		redirect('wo/detail/' . $id);
	}

	public function cancelJob($id)
	{
		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('id_karyawan', 4);
		$this->db->set('date_process', $now);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');
		redirect('welcome/approval');
	}

	public function rating($id)
	{
		$rate = $this->input->post('rate');
		$rate_review = $this->input->post('rate_review');

		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('rate_date', $now);
		$this->db->set('rate_status', 'Rated');
		$this->db->set('rate', $rate);
		$this->db->set('rate_review', $rate_review);
		$this->db->where('id_wo', $id);
		$this->db->update('wo');
		redirect('welcome');
	}

	public function set_karyawan()
	{
		if ($this->input->is_ajax_request()) {
			$id_karyawan = $this->input->post('id_karyawan');
			$id_wo = $this->input->post('id_wo');

			date_default_timezone_set("Asia/Makassar");
			$now = date('Y-m-d H:i:s', time());
			$this->db->set('id_karyawan', $id_karyawan);
			$this->db->set('date_process', $now);
			$this->db->where('id_wo', $id_wo);
			$this->db->update('wo');

			$this->email_config();

			$karyawan = $this->db->get_where('karyawan', array('id_karyawan' => $id_karyawan))->row();

			$query = "select * from wo 
            join jabatan on wo.id_jabatan = jabatan.id_jabatan
            join project on wo.id_project = project.id_project
            join departemen on jabatan.id_dept = departemen.id_dept
            join karyawan on wo.acknowledge = karyawan.id_karyawan
            join kategori on wo.id_kategori = kategori.id_kategori
            join subkategori on wo.id_subkat = subkategori.id_subkat
            where wo.id_wo = " . $id_wo;
			$result = $this->db->query($query)->row();

			// foreach ($result->result() as $row) {
			$this->email->clear();

			// $config['mailtype'] = 'html';
			$body = 'Dear ' . $karyawan->nama . ',
            <br /><br />Ini adalah pemberitahuan dari Arkananta IT Work Order. Silahkan akses ke <br>http://192.168.32.37/it-wo</p>
            <br>Anda mendapatkan perintah kerja IT dengan rincian sebagai berikut<br> 
            <table>
                <tr>
                    <td>WO No</td>
                    <td>:</td>
                    <td><b>' . $result->no_wo . '</b></td>
                 </tr>
                <tr>
                    <td>Date</td>
                    <td>:</td>
                    <td><b>' . $result->date . '</b></td>
                 </tr>
                <tr>
                    <td>Name</td>
                    <td>:</td>
                    <td><b>' . $result->name . '</b></td>
                 </tr>
                <tr>
                    <td>Position</td>
                    <td>:</td>
                    <td><b>' . $result->nama_jabatan . '</b></td>
                 </tr>
                <tr>
                    <td>Project</td>
                    <td>:</td>
                    <td><b>' . $result->kode_project . '</b></td>
                 </tr>
                <tr>
                    <td>Category</td>
                    <td>:</td>
                    <td><b>' . $result->kategori . '</b></td>
                 </tr>
                <tr>
                    <td>Sub Category</td>
                    <td>:</td>
                    <td><b>' . $result->subkategori . '</b></td>
                 </tr>
                <tr>
                    <td>Issue</td>
                    <td>:</td>
                    <td><b>' . $result->issue . '</b></td>
                 </tr>
            </table>
            
            Silahkan ditindaklanjuti permintaan tersebut.
            <br /><br />Terima kasih, Salam ARKA BISA!';

			//$this->email->initialize($config);
			$this->email->to($karyawan->email);
			$this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
			$this->email->cc('eko.huri@arka.co.id');
			$this->email->subject('Assignment Arkananta IT Work Order');
			$this->email->message($body);
			$this->email->send();
			// }

			$response = array(
				'status' => 'success',
				'message' => 'Karyawan updated successfully'
			);

			// Send the JSON response back to the JavaScript AJAX call.
			echo json_encode($response);
		} else {
			// Handle non-AJAX requests or unauthorized access.
			show_404();
		}
	}

	function report($id)
	{
		$data['cust_detail'] = $this->wo_m->getWoDetail($id);
		$wo_detail = $this->wo_m->getWoDetail($id);
		$data['id_karyawan'] = $wo_detail->id_karyawan;
		$data['trob_detail'] = $this->karyawan_m->select($data['id_karyawan']);
		$data['trob_sign'] = $this->karyawan_m->select_signature($data['id_karyawan']);
		$data['acknowledge'] = $wo_detail->acknowledge;
		$data['ack_detail'] = $this->karyawan_m->select($data['acknowledge']);
		$data['ack_sign'] = $this->karyawan_m->select_signature($data['acknowledge']);

		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);
		$data['user'] = $data_pengguna->id_karyawan;
		$data['user_sign'] = $this->karyawan_m->select_signature($data['user']);
		$this->load->view('wo/report', $data);
	}

	function spk($id)
	{
		$data['cust_detail'] = $this->wo_m->getWoDetail($id);
		$wo_detail = $this->wo_m->getWoDetail($id);
		$data['id_karyawan'] = $wo_detail->id_karyawan;
		$data['trob_detail'] = $this->karyawan_m->select($data['id_karyawan']);
		$data['trob_sign'] = $this->karyawan_m->select_signature($data['id_karyawan']);
		$data['acknowledge'] = $wo_detail->acknowledge;
		$data['ack_detail'] = $this->karyawan_m->select($data['acknowledge']);
		$data['ack_sign'] = $this->karyawan_m->select_signature($data['acknowledge']);

		$nik = $this->session->userdata('nik');
		$data_pengguna = $this->login_m->dataPengguna($nik);
		$data['user'] = $data_pengguna->id_karyawan;
		$data['user_sign'] = $this->karyawan_m->select_signature($data['user']);
		$this->load->view('wo/spk', $data);
	}

	function delete_file($id)
	{
		$this->db->where('id_wo', $id);
		$query = $this->db->get('wo');
		$row = $query->row();

		unlink(FCPATH . './assets/images/upload/' . $row->ba_kerusakan);

		$data = array('id_wo' => $id, 'ba_kerusakan' => "");
		$this->db->where('id_wo', $id);
		$this->db->update('wo', $data);
		redirect('wo/detail/' . $id);
	}

	public function asset_check($str)
	{
		if ($str) {
			return TRUE;
		} else {
			$this->form_validation->set_message('asset_check', 'Please select your asset if the selected sub category is one of PC Installation, PC Troubleshoot, Peripheral Installation, Peripheral Troubleshoot, Peripheral Replacement on Company Asset');
			return FALSE;
		}
	}

	public function do_upload($id)
	{
		$path = "./assets/images/comment/";
		$config['upload_path'] = $path; //lokasi folder yang akan digunakan untuk menyimpan file
		$config['allowed_types'] = 'pdf|jpg|png|JPEG|rar|zip'; //extension yang diperbolehkan untuk diupload
		$config['max_size'] = '20000'; //maksimum besar file 2M
		$config['file_name'] = url_title($this->input->post('image_comment'));

		$this->upload->initialize($config); //meng set config yang sudah di atur

		if ($_FILES['image_comment']['name']) {
			if ($this->upload->do_upload('image_comment')) {
				echo $this->upload->display_errors();
				$data = array(
					'id_wo' => $_POST['id_wo'],
					'id_sender' => $_POST['id_sender'],
					'message' => $_POST['message'],
					'image_comment' => $this->upload->file_name
				);
				$this->db->insert('komentar', $data);
				$this->session->set_flashdata("pesan", "<small><div class='alert alert-success'>Success</div></small>"); //pesan yang muncul jika berhasil diupload pada session flashdata
				//redirect('wo'); //jika berhasil maka akan ditampilkan view vupload
			} else {
				$er_upload = $this->upload->display_errors(); /* untuk melihat error uploadnya apa */
				//pesan yang muncul jika terdapat error dimasukkan pada session flashdata
				$this->session->set_flashdata("pesan", "<small><div class='alert alert-danger'>" . $er_upload . "</div></small>");
				//redirect('wo/add/'); //jika gagal maka akan ditampilkan form upload
			}
		} else {
			$data = array(
				'id_wo' => $_POST['id_wo'],
				'id_sender' => $_POST['id_sender'],
				'message' => $_POST['message'],
			);
			$this->db->insert('komentar', $data);
		}

		$this->email_config();

		$wo = "select * from wo 
                join jabatan on wo.id_jabatan = jabatan.id_jabatan
                join project on wo.id_project = project.id_project
                join departemen on jabatan.id_dept = departemen.id_dept
                join karyawan on wo.acknowledge = karyawan.id_karyawan
                join kategori on wo.id_kategori = kategori.id_kategori
                join subkategori on wo.id_subkat = subkategori.id_subkat
                where wo.id_wo = " . $id;
		$result = $this->db->query($wo)->row();

		$komentar = "select * from komentar 
                join karyawan on komentar.id_sender = karyawan.id_karyawan
                join wo on komentar.id_wo = wo.id_wo
                where komentar.id_wo = " . $id;
		$k = $this->db->query($komentar)->result();

		$this->email->clear();

		$body = 'Dear IT WO User,
                <br /><br />Ini adalah pemberitahuan dari Arkananta IT Work Order.<br> Silahkan akses ke http://192.168.32.37/it-wo. </p>
                <br>Anda mendapatkan komentar feedback dari IT WO nomor <b>' . $result->no_wo . '</b> dengan rincian sebagai berikut:<br> 
                <table>
                   <tr>
                        <td>Date</td>
                        <td>:</td>
                        <td><b>' . $result->date . '</b></td>
                    </tr>
                    <tr>
                        <td>Name</td>
                        <td>:</td>
                        <td><b>' . $result->name . '</b></td>
                    </tr>
                    <tr>
                        <td>Position</td>
                        <td>:</td>
                        <td><b>' . $result->nama_jabatan . '</b></td>
                    </tr>
                    <tr>
                        <td>Project</td>
                        <td>:</td>
                        <td><b>' . $result->kode_project . '</b></td>
                    </tr>
                    <tr>
                        <td>Sub Category</td>
                        <td>:</td>
                        <td><b>' . $result->subkategori . '</b></td>
                    </tr>
                    <tr>
                        <td>Issue</td>
                        <td>:</td>
                        <td><b>' . $result->issue . '</b></td>
                    </tr>
                </table>
                <table width="100%" border="1" cellspacing="5" cellpadding="5">
                   <tr>
                        <th bgcolor="#CCCCCC">No</th>
                        <th bgcolor="#CCCCCC">Sender</th>
                        <th bgcolor="#CCCCCC">Message</th>
                        <th bgcolor="#CCCCCC">Image</th>
                        <th bgcolor="#CCCCCC">Date Time</th>
                    </tr>
                    <tr>';
		$i = 1;
		foreach ($k as $row) :
			$body .= '
                        <td>' . $i++ . '</td>
                        <td>' . $row->nama . '</td>
                        <td>' . $row->message . '</td>
                        <td>' . $row->image_comment . '</td>
                        <td>' . $row->datetime . '</td>
                    </tr>';
		endforeach;
		$body .= '</table>
                <br>
                Mohon berikan feedback di kolom Comments. Jika tidak ada feedback dari User dalam waktu 3 jam setelah pemberitahuan ini, maka IT berhak menutup WO ini dan pekerjaan dianggap selesai.
                <br /><br />Terima kasih, Salam ARKA BISA!';

		//$list = array($result->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
		if ($result->email_ref) {
			$list = array($result->cp, $result->email, $result->email_ref);
		} else {
			$list = array($result->cp, $result->email);
		}
		//$this->email->initialize($config);
		$this->email->from('notification@it.arka.co.id', 'Noreply Notification IT');
		//$this->email->to($row->cp, 'eko.huri@arka.co.id,hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id');
		$this->email->to($list);
		$this->email->cc('eko.huri@arka.co.id, hendik.saputra@arka.co.id, suyanto@arka.co.id, frizky.ramadhan@arka.co.id, fariz.pramudia@arka.co.id, muhammad.fadhlan@arka.co.id, nabila.ayu@arka.co.id');
		$this->email->subject('Feedback Comment Arkananta IT Work Order - ' . $result->no_wo);
		$this->email->message($body);

		if ($this->email->send()) {
			redirect('wo/detail/' . $id);
		} else {
			echo $this->email->print_debugger();
		};
	}

	public function checkActivity($id)
	{
		$this->db->select('activity.*, wo.no_wo, j1.job_code as code_job, j1.job_name as name_job, j2.job_code as code_jobsub, j2.job_name as name_jobsub, score, nama');
		$this->db->from('activity');
		$this->db->join('wo', 'activity.id_wo = wo.id_wo');
		$this->db->join('job j1', 'activity.id_job = j1.id_job', 'left');
		$this->db->join('job_subkategori', 'activity.id_jobsub = job_subkategori.id_jobsub', 'left');
		$this->db->join('job j2', 'job_subkategori.id_job = j2.id_job', 'left');
		$this->db->join('karyawan', 'activity.id_karyawan = karyawan.id_karyawan');
		$this->db->where('wo.id_wo', $id);
		$this->db->order_by('activity.id_act', 'desc');
		$query = $this->db->get();

		// Menggunakan num_rows() untuk memeriksa apakah ada aktivitas
		if ($query->num_rows() > 0) {
			$response = array(
				'status' => 'activity_exists',
				'data' => $query->result()
			);
		} else {
			$response = array(
				'status' => 'activity_not_exists',
				'data' => $query->result()
			);
		}

		// Mengubah respons menjadi JSON
		echo json_encode($response);
	}

	function checkScore($id)
	{
		$this->db->select('sum(score) as total_score');
		$this->db->from('activity');
		$this->db->join('wo', 'activity.id_wo = wo.id_wo');
		$this->db->join('job_subkategori', 'activity.id_jobsub = job_subkategori.id_jobsub', 'left');
		$this->db->join('karyawan', 'activity.id_karyawan = karyawan.id_karyawan');
		$this->db->where('wo.id_wo = "' . $id . '"');
		$this->db->where('activity.finish_date IS NOT NULL');
		$this->db->order_by('activity.id_act', 'desc');

		$query = $this->db->get()->row();

		if ($query->total_score >= 70) {
			$response = array(
				'status' => 'score_sufficient',
				'data' => $query->total_score
			);
		} else {
			$response = array(
				'status' => 'score_insufficient',
				'data' => $query->total_score
			);
		}

		echo json_encode($response);
	}
}
