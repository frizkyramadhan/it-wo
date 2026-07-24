<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Welcome extends CI_Controller
{

	function __construct()
	{
		parent::__construct();
		check_not_login();
		$this->load->model('login_m');
		$this->load->model('akses_m');
		$this->load->model('wo_m');
		$this->load->model('activity_m');
		$this->load->model('zoom_m');
	}


	function index()
	{
		$nik = $this->session->userdata('nik');
		$pengguna = $this->login_m->dataPengguna($nik);

		$data['title'] = "Dashboard";
		$this->load->view('header', $data);
		$this->load->view('nav');
		$data['pengguna'] = $pengguna; // Use cached data instead of calling again

		// Load cache driver for performance optimization
		$this->load->driver('cache');
		$cache_key = 'dashboard_data_' . $nik;

		// Try to get cached data first (5 minutes cache)
		$cached_data = $this->cache->get($cache_key);
		if ($cached_data !== FALSE) {
			$data = array_merge($data, $cached_data);
		} else {
			// Execute queries only if not cached
			$data['wo_ack'] = $this->wo_m->getAllWoByAck()->result();
			$data['wo_approve'] = $this->wo_m->getAllWoByApp()->result();
			$data['wo_process'] = $this->wo_m->getAllProcessedWO()->result();
			$data['wo_open_by_id'] = $this->wo_m->getWoOpenById()->result();
			$data['wo_rate_by_id'] = $this->wo_m->getWoRateById()->result();
			$data['waitings'] = $this->wo_m->getWOWaitingCount();
			$data['processes'] = $this->wo_m->getWOProcessCount();

			// Get all technician activities in one optimized query
			$all_tech_activities = $this->wo_m->getAllTechnicianActivities();
			$data['tech_activities'] = array();

			// Group activities by technician NIK
			foreach ($all_tech_activities as $activity) {
				$data['tech_activities'][$activity->nik][] = $activity;
			}

			// Keep individual arrays for backward compatibility (limit to 5 each)
			$data['act_eko'] = isset($data['tech_activities'][10917]) ? array_slice($data['tech_activities'][10917], 0, 5) : array();
			$data['count_eko'] = isset($data['tech_activities'][10917]) ? count($data['tech_activities'][10917]) : 0;
			$data['act_fariz'] = isset($data['tech_activities'][17194]) ? array_slice($data['tech_activities'][17194], 0, 5) : array();
			$data['count_fariz'] = isset($data['tech_activities'][17194]) ? count($data['tech_activities'][17194]) : 0;
			$data['act_frizky'] = isset($data['tech_activities'][13100]) ? array_slice($data['tech_activities'][13100], 0, 5) : array();
			$data['count_frizky'] = isset($data['tech_activities'][13100]) ? count($data['tech_activities'][13100]) : 0;
			$data['act_yanto'] = isset($data['tech_activities'][12730]) ? array_slice($data['tech_activities'][12730], 0, 5) : array();
			$data['count_yanto'] = isset($data['tech_activities'][12730]) ? count($data['tech_activities'][12730]) : 0;
			$data['act_hendik'] = isset($data['tech_activities'][11856]) ? array_slice($data['tech_activities'][11856], 0, 5) : array();
			$data['count_hendik'] = isset($data['tech_activities'][11856]) ? count($data['tech_activities'][11856]) : 0;
			$data['act_rachman'] = isset($data['tech_activities'][11230]) ? array_slice($data['tech_activities'][11230], 0, 5) : array();
			$data['count_rachman'] = isset($data['tech_activities'][11230]) ? count($data['tech_activities'][11230]) : 0;
			$data['act_fadhlan'] = isset($data['tech_activities'][15275]) ? array_slice($data['tech_activities'][15275], 0, 5) : array();
			$data['count_fadhlan'] = isset($data['tech_activities'][15275]) ? count($data['tech_activities'][15275]) : 0;
			$data['act_nabila'] = isset($data['tech_activities'][17198]) ? array_slice($data['tech_activities'][17198], 0, 5) : array();
			$data['count_nabila'] = isset($data['tech_activities'][17198]) ? count($data['tech_activities'][17198]) : 0;

			// Cache the dashboard data for 5 minutes
			$cache_data = array(
				'wo_ack' => $data['wo_ack'],
				'wo_approve' => $data['wo_approve'],
				'wo_process' => $data['wo_process'],
				'wo_open_by_id' => $data['wo_open_by_id'],
				'wo_rate_by_id' => $data['wo_rate_by_id'],
				'waitings' => $data['waitings'],
				'processes' => $data['processes'],
				'tech_activities' => $data['tech_activities'],
				'act_eko' => $data['act_eko'],
				'count_eko' => $data['count_eko'],
				'act_fariz' => $data['act_fariz'],
				'count_fariz' => $data['count_fariz'],
				'act_frizky' => $data['act_frizky'],
				'count_frizky' => $data['count_frizky'],
				'act_yanto' => $data['act_yanto'],
				'count_yanto' => $data['count_yanto'],
				'act_hendik' => $data['act_hendik'],
				'count_hendik' => $data['count_hendik'],
				'act_rachman' => $data['act_rachman'],
				'count_rachman' => $data['count_rachman'],
				'act_fadhlan' => $data['act_fadhlan'],
				'count_fadhlan' => $data['count_fadhlan'],
				'act_nabila' => $data['act_nabila'],
				'count_nabila' => $data['count_nabila']
			);
			$this->cache->save($cache_key, $cache_data, 300); // 5 minutes cache
		}

		// Zoom availability widget (not cached — depends on selected date)
		$zoom_date = $this->input->get('zoom_date', true);
		if (empty($zoom_date) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $zoom_date)) {
			$zoom_date = date('Y-m-d');
		}
		$data['zoom_date'] = $zoom_date;
		$data['zoom_availability'] = $this->zoom_m->get_availability($zoom_date);
		$data['zoom_form_action'] = site_url('welcome');

		if ($pengguna->level == "Admin") {
			$this->load->view('welcome_it', $data);
		} else {
			$this->load->view('welcome', $data);
		}
	}

	function approval()
	{
		$nik = $this->session->userdata('nik');
		$pengguna = $this->login_m->dataPengguna($nik);

		$data['title'] = "Approval & Assignment";
		$data['subtitle'] = "Approval & Assignment";
		$this->load->view('header', $data);
		$this->load->view('nav');
		$nik = $this->session->userdata('nik');
		$data['pengguna'] = $this->login_m->dataPengguna($nik);
		$data['tech'] = $this->activity_m->getAllTech();
		$data['wo_ack'] = $this->wo_m->getAllWoByAck()->result();
		$data['wo_approve'] = $this->wo_m->getAllWoByApp()->result();
		$data['wo_process'] = $this->wo_m->getAllProcessedWO()->result();
		$data['wo_process_by_id'] = $this->wo_m->getAllWoById()->result();
		$this->load->view('approval', $data);
	}

	public function assignment($id)
	{
		$data['title'] = "IT Assignment";
		$data['subtitle'] = "IT Assignment";

		$this->load->model('karyawan_m');
		$this->load->view('header', $data);
		$this->load->view('nav');
		$data['assignment'] = $this->wo_m->getAssignment($id);
		$data['it'] = $this->karyawan_m->select($id);
		$this->load->view('assignment/assignment', $data);
	}

	public function waiting_wo($id_subkat)
	{
		$data['title'] = "IT WO";
		$data['subtitle'] = "IT WO with Waiting Status";

		$this->load->view('header', $data);
		$this->load->view('nav');
		$data['waitings'] = $this->wo_m->getWOWaiting($id_subkat);
		$this->load->view('assignment/waiting_status', $data);
	}

	public function process_wo($id_subkat)
	{
		$data['title'] = "IT WO";
		$data['subtitle'] = "IT WO with Process Status";

		$this->load->view('header', $data);
		$this->load->view('nav');
		$data['processes'] = $this->wo_m->getWOProcess($id_subkat);
		$this->load->view('assignment/process_status', $data);
	}

	public function it_chart()
	{
		// Ambil nilai tanggal mulai dan tanggal berakhir dari permintaan AJAX
		$startDate = $this->input->get('startDate');
		$endDate = $this->input->get('endDate');

		$data_it = array();

		// Modifikasi query SQL untuk memfilter data berdasarkan rentang tanggal
		$sql = "SELECT DISTINCT k.id_karyawan, k.nama, 
            (SELECT COUNT(id_karyawan) 
             FROM wo 
             WHERE wo.id_karyawan = w.id_karyawan ";

		// Tambahkan filter berdasarkan rentang tanggal jika tanggal dimasukkan
		if (!empty($startDate) && !empty($endDate)) {
			$sql .= "AND date >= ? AND date <= ? ";
		}

		$sql .= ") AS count 
             FROM wo w 
             JOIN karyawan k ON w.id_karyawan = k.id_karyawan 
             WHERE k.id_karyawan != 4 
             ORDER BY count ASC";

		// Eksekusi query SQL dengan parameter tanggal jika diberikan
		if (!empty($startDate) && !empty($endDate)) {
			$it = $this->db->query($sql, array($startDate, $endDate))->result_array();
		} else {
			$it = $this->db->query($sql)->result_array();
		}

		foreach ($it as $row) {
			$point_it = array("label" => $row['nama'], "y" => $row['count'], "link" => "welcome/assignment/$row[id_karyawan]");
			array_push($data_it, $point_it);
		}

		// Keluarkan data dalam format JSON
		echo json_encode($data_it, JSON_NUMERIC_CHECK);
	}


	public function pro_chart()
	{
		$startDate = $this->input->get('startDate');
		$endDate = $this->input->get('endDate');

		$data_pro = array();

		$sql = "select id_project, kode_project,(select count(id_wo) from wo where wo.id_project = project.id_project";

		if (!empty($startDate) && !empty($endDate)) {
			$sql .= " AND date >= ? AND date <= ? ";
		}

		$sql .= ") as countpro from project order by countpro desc";

		if (!empty($startDate) && !empty($endDate)) {
			$pro = $this->db->query($sql, array($startDate, $endDate))->result_array();
		} else {
			$pro = $this->db->query($sql)->result_array();
		}

		// $pro = $this->db->query("select id_project, kode_project,(select count(id_wo) from wo where wo.id_project = project.id_project) as countpro from project order by countpro desc")->result_array();

		foreach ($pro as $row) {
			$point_pro = array("label" => $row['kode_project'], "y" => $row['countpro'], "link" => "summary/project/$row[id_project]");

			array_push($data_pro, $point_pro);
		}

		echo json_encode($data_pro, JSON_NUMERIC_CHECK);
	}

	public function aging_chart()
	{
		$startDate = $this->input->get('startDate');
		$endDate = $this->input->get('endDate');

		$data_aging = array();

		$sql = "SELECT id_wo,no_wo,datediff(curdate(),date_process) as aging FROM wo WHERE app_status_l2 = 'Approved' and status = 'Process' and id_karyawan != 4";

		if (!empty($startDate) && !empty($endDate)) {
			$sql .= " AND date_process >= ? AND date_process <= ? ";
		}

		$sql .= " ORDER BY aging ASC";

		if (!empty($startDate) && !empty($endDate)) {
			$aging = $this->db->query($sql, array($startDate, $endDate))->result_array();
		} else {
			$aging = $this->db->query($sql)->result_array();
		}

		// $aging = $this->db->query("SELECT id_wo,no_wo,datediff(curdate(),date_process) as aging FROM wo WHERE app_status_l2 = 'Approved' and status = 'Process' and id_karyawan != 4 ORDER BY aging ASC")->result_array();

		foreach ($aging as $row) {
			$point_aging = array("label" => $row['no_wo'], "y" => $row['aging'], "link" => "wo/detail/$row[id_wo]");

			array_push($data_aging, $point_aging);
		}

		echo json_encode($data_aging, JSON_NUMERIC_CHECK);
	}

	public function m_chart()
	{
		$data_m = array();

		$m = $this->db->query("select year(date_req) as y, month(date_req) as m, count(id_dcr) as c from dcr group by year(date_req), month(date_req)")->result_array();

		foreach ($m as $row) {
			if ($row['m'] == 1) {
				$month = "Jan";
			} elseif ($row['m'] == 2) {
				$month = "Feb";
			} elseif ($row['m'] == 3) {
				$month = "Mar";
			} elseif ($row['m'] == 4) {
				$month = "Apr";
			} elseif ($row['m'] == 5) {
				$month = "May";
			} elseif ($row['m'] == 6) {
				$month = "Jun";
			} elseif ($row['m'] == 7) {
				$month = "Jul";
			} elseif ($row['m'] == 8) {
				$month = "Aug";
			} elseif ($row['m'] == 9) {
				$month = "Sep";
			} elseif ($row['m'] == 10) {
				$month = "Oct";
			} elseif ($row['m'] == 11) {
				$month = "Nov";
			} elseif ($row['m'] == 12) {
				$month = "Dec";
			}

			$point_m = array("label" => $row['y'] . "-" . $month, "y" => $row['c']);

			array_push($data_m, $point_m);
		}

		echo json_encode($data_m, JSON_NUMERIC_CHECK);
	}

	public function cat_chart()
	{
		$startDate = $this->input->get('startDate');
		$endDate = $this->input->get('endDate');

		$data_cat = array();

		$sql = "SELECT DISTINCT s.subkategori, k.kategori, (select count(id_subkat) 
        from wo 
        where wo.id_subkat = w.id_subkat ";

		if (!empty($startDate) && !empty($endDate)) {
			$sql .= "AND date >= ? AND date <= ?";
		}

		$sql .= ") AS count from wo w join kategori k on w.id_kategori = k.id_kategori join subkategori s on w.id_subkat = s.id_subkat ORDER BY count ASC";

		if (!empty($startDate) && !empty($endDate)) {
			$cat = $this->db->query($sql, array($startDate, $endDate))->result_array();
		} else {
			$cat = $this->db->query($sql)->result_array();
		}

		foreach ($cat as $row) {
			$point_cat = array("label" => $row['subkategori'], "y" => $row['count']);

			array_push($data_cat, $point_cat);
		}

		echo json_encode($data_cat, JSON_NUMERIC_CHECK);
	}
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
