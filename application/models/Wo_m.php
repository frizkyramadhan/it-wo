<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Wo_m extends CI_Model
{

	public function get_wo_pagination($limit = null, $start = null)
	{
		$user = $this->session->userdata('nik');
		$u = $this->login_m->dataPengguna($user);

		$post = $this->session->userdata('wo');
		// $this->db->select('wo.id_wo, wo.no_wo, wo.nik, wo.name, wo.date, wo.place, subkategori.subkategori, wo.status');
		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('subkategori', 'wo.id_subkat = subkategori.id_subkat', 'left');
		$this->db->join('kategori', 'wo.id_kategori = kategori.id_kategori', 'left');
		$this->db->join('project', 'wo.id_project = project.id_project', 'left');
		$this->db->join('jabatan', 'wo.id_jabatan = jabatan.id_jabatan', 'left');
		// $this->db->join('activity', 'activity.id_wo = wo.id_wo', 'left');
		// $this->db->join('job', 'activity.id_job = job.id_job', 'left');
		if (!empty($post['date1']) && !empty($post['date2'])) {
			$this->db->where("date BETWEEN '$post[date1]' AND '$post[date2]'");
		}
		if (!empty($post['category'])) {
			if ($post['category'] == 'null') {
				$this->db->where("wo.id_kategori IS NULL");
			} else {
				$this->db->where("wo.id_kategori", $post['category']);
			}
		}
		if (!empty($post['subcategory'])) {
			if ($post['subcategory'] == 'null') {
				$this->db->where("wo.id_subkat IS NULL");
			} else {
				$this->db->where("wo.id_subkat", $post['subcategory']);
			}
		}
		if (!empty($post['place'])) {
			if ($post['place'] == 'null') {
				$this->db->where("wo.place IS NULL");
			} else {
				$this->db->where("wo.place", $post['place']);
			}
		}
		if (!empty($post['technician'])) {
			if ($post['technician'] == 'null') {
				$this->db->where("wo.id_karyawan IS NULL");
			} else {
				$this->db->where("wo.id_karyawan", $post['technician']);
			}
		}
		if (!empty($post['no_wo'])) {
			$this->db->like("wo.no_wo", $post['no_wo']);
		}
		if (!empty($post['nik'])) {
			$this->db->like("wo.nik", $post['nik']);
		}
		if (!empty($post['name'])) {
			$this->db->like("wo.name", $post['name']);
		}
		if (!empty($post['status'])) {
			$this->db->like("wo.status", $post['status']);
		}
		if (!empty($post['asset'])) {
			$this->db->like("wo.asset", $post['asset']);
		}
		if (!empty($post['issue'])) {
			$this->db->like("wo.issue", $post['issue']);
		}
		if ($u->level != "Admin") {
			$this->db->where('(wo.created_by = "' . $u->id_karyawan . '" OR wo.acknowledge = "' . $u->id_karyawan . '")');
		}

		$this->db->limit($limit, $start);
		$this->db->order_by('wo.id_wo', 'desc');
		$wo = $this->db->get();
		return $wo;
	}

	public function get_wo_export($limit = null, $start = null)
	{
		$user = $this->session->userdata('nik');
		$u = $this->login_m->dataPengguna($user);

		$post = $this->session->userdata('wo');
		// $this->db->select('wo.id_wo, wo.no_wo, wo.nik, wo.name, wo.date, wo.place, subkategori.subkategori, wo.status');
		$this->db->select('*, wo.nik as "wo_nik", j1.job_code as code_job, j1.job_name as name_job, j2.job_code as code_jobsub, j2.job_name as name_jobsub, score, nama');
		$this->db->from('wo');
		$this->db->join('subkategori', 'wo.id_subkat = subkategori.id_subkat', 'left');
		$this->db->join('kategori', 'wo.id_kategori = kategori.id_kategori', 'left');
		$this->db->join('project', 'wo.id_project = project.id_project', 'left');
		$this->db->join('jabatan', 'wo.id_jabatan = jabatan.id_jabatan', 'left');
		$this->db->join('activity', 'activity.id_wo = wo.id_wo', 'left');
		$this->db->join('karyawan', 'activity.id_karyawan = karyawan.id_karyawan', 'left');
		$this->db->join('job j1', 'activity.id_job = j1.id_job', 'left');
		$this->db->join('job_subkategori', 'activity.id_jobsub = job_subkategori.id_jobsub', 'left');
		$this->db->join('job j2', 'job_subkategori.id_job = j2.id_job', 'left');

		if (!empty($post['date1']) && !empty($post['date2'])) {
			$this->db->where("date BETWEEN '$post[date1]' AND '$post[date2]'");
		}
		if (!empty($post['category'])) {
			if ($post['category'] == 'null') {
				$this->db->where("wo.id_kategori IS NULL");
			} else {
				$this->db->where("wo.id_kategori", $post['category']);
			}
		}
		if (!empty($post['subcategory'])) {
			if ($post['subcategory'] == 'null') {
				$this->db->where("wo.id_subkat IS NULL");
			} else {
				$this->db->where("wo.id_subkat", $post['subcategory']);
			}
		}
		if (!empty($post['place'])) {
			if ($post['place'] == 'null') {
				$this->db->where("wo.place IS NULL");
			} else {
				$this->db->where("wo.place", $post['place']);
			}
		}
		if (!empty($post['technician'])) {
			if ($post['technician'] == 'null') {
				$this->db->where("wo.id_karyawan IS NULL");
			} else {
				$this->db->where("wo.id_karyawan", $post['technician']);
			}
		}
		if (!empty($post['no_wo'])) {
			$this->db->like("wo.no_wo", $post['no_wo']);
		}
		if (!empty($post['nik'])) {
			$this->db->like("wo.nik", $post['nik']);
		}
		if (!empty($post['name'])) {
			$this->db->like("wo.name", $post['name']);
		}
		if (!empty($post['status'])) {
			$this->db->like("wo.status", $post['status']);
		}
		if (!empty($post['asset'])) {
			$this->db->like("wo.asset", $post['asset']);
		}
		if ($u->level != "Admin") {
			$this->db->where('(wo.created_by = "' . $u->id_karyawan . '" OR wo.acknowledge = "' . $u->id_karyawan . '")');
		}

		$this->db->limit($limit, $start);
		$this->db->order_by('wo.id_wo', 'desc');
		$wo = $this->db->get();
		return $wo;
	}

	function jsonAll()
	{
		$button = array('onclick' => "return confirm('Are you sure want to delete this WO?')");

		$this->datatables->select('id_wo,no_wo,nik,name,date,place,subkategori,status');
		$this->datatables->from('wo');
		$this->datatables->join('subkategori', 'wo.id_subkat = subkategori.id_subkat', 'left');
		$this->datatables->add_column('action', '<div align="center"><a href="wo/detail/$1" class="btn btn-outline btn-primary btn-xs">Detail</a> <a href="wo/delete/$1" class="btn btn-outline btn-danger btn-xs" onclick="' . $button['onclick'] . '">Delete</a></div>', 'id_wo');
		return $this->datatables->generate();
	}

	function jsonByProject()
	{
		$nik = $this->session->userdata('nik');
		$kode_project = $this->login_m->dataPengguna($nik);
		$button = array('onclick' => "return confirm('Are you sure want to delete this WO?')");

		$this->datatables->select('id_wo,no_wo,nik,name,date,place,subkategori,status,wo.id_project');
		$this->datatables->from('wo');
		$this->datatables->join('subkategori', 'wo.id_subkat = subkategori.id_subkat', 'left');
		$this->datatables->join('project', 'wo.id_project = project.id_project');
		$this->datatables->where('wo.place = "' . $kode_project->kode_project . '"');
		$this->datatables->add_column('action', '<div align="center"><a href="wo/detail/$1" class="btn btn-outline btn-primary btn-xs">Detail</a> <a href="wo/delete/$1" class="btn btn-outline btn-danger btn-xs" onclick="' . $button['onclick'] . '">Delete</a></div>', 'id_wo');
		return $this->datatables->generate();
	}

	function insert($set)
	{
		$this->db->insert('wo', $set);
	}

	function exportWo()
	{
		return $this->db->query('SELECT wo.date, wo.place, wo.no_wo, wo.name, wo.nik, jabatan.nama_jabatan, project.nama_project, wo.issue, kategori.kategori, subkategori.subkategori, wo.status, wo.date_app_l1, k2.nama as "ack_by", wo.date_app_l2, wo.date_process, k1.nama as "processed_by", date_fin 
        FROM wo 
        left join kategori on wo.id_kategori = kategori.id_kategori 
        left join subkategori on wo.id_subkat = subkategori.id_subkat 
        left join project on wo.id_project = project.id_project
        left join jabatan on wo.id_jabatan = jabatan.id_jabatan
        left join departemen on departemen.id_dept = jabatan.id_dept
        left join karyawan k1 on wo.id_karyawan = k1.id_karyawan
        left join karyawan k2 on wo.acknowledge = k2.id_karyawan
        order by no_wo asc')->result_array();
	}

	function update($id)
	{
		$this->db->where('id_wo', $id)->update('wo', $_POST);
	}

	function select_position($id)
	{
		$this->db->select('jabatan.id_jabatan');
		$this->db->from('jabatan, wo');
		$this->db->where('jabatan.id_jabatan = wo.id_jabatan');
		$this->db->where(array('id_wo' => $id));
		$id = $this->db->get()->row_array();
		return $id;
	}

	function select_project($id)
	{
		$this->db->select('project.kode_project');
		$this->db->from('project, wo');
		$this->db->where('project.kode_project = wo.place');
		$this->db->where(array('id_wo' => $id));
		$id = $this->db->get()->row_array();
		return $id;
	}

	function select_name($id)
	{
		$this->db->select('karyawan.nama');
		$this->db->from('karyawan, wo');
		$this->db->where('karyawan.id_karyawan = wo.id_karyawan');
		$this->db->order_by('karyawan.nama ASC');
		$this->db->where(array('id_wo' => $id));
		$id = $this->db->get()->row_array();
		return $id;
	}

	function select_ack($id)
	{
		$this->db->select('wo.acknowledge');
		$this->db->from('karyawan, wo');
		$this->db->where('karyawan.id_karyawan = wo.acknowledge');
		$this->db->order_by('karyawan.nama ASC');
		$this->db->where(array('acknowledge' => $id));
		$id = $this->db->get()->row_array();
		return $id;
	}

	function select_unit($id)
	{
		$this->db->select('unit');
		$this->db->from('wo');
		$this->db->where(array('id_wo' => $id));
		$id = $this->db->get()->row_array();
		return $id;
	}

	function select($id)
	{
		return $this->db->get_where('wo', array('id_wo' => $id))->row();
	}

	//        function getAllWo() {
	//            return $this->db->query('SELECT * FROM wo, karyawan, jabatan, project, departemen
	//                           WHERE karyawan.id_jabatan = jabatan.id_jabatan
	//                                AND karyawan.id_project = project.id_project
	//                                AND jabatan.id_dept = departemen.id_dept
	//                                AND wo.id_karyawan = karyawan.id_karyawan
	//                                ORDER BY wo.id_wo desc')->result();
	//        }

	function getAllWo()
	{
		$this->db->select('*');
		$this->db->from('wo');
		$this->db->order_by('wo.id_wo desc');
		$query = $this->db->get();
		return $query->result();
	}

	function getAllOpenWo()
	{
		$status = array('Finished', 'Canceled');
		$this->db->select('*');
		$this->db->from('wo');
		$this->db->where_not_in('status', $status);
		$this->db->order_by('wo.id_wo desc');
		$query = $this->db->get();
		return $query->result();
	}

	function getAllAppDevWo()
	{
		$status = array('Finished', 'Canceled');
		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('subkategori', 'wo.id_subkat = subkategori.id_subkat');
		$this->db->where('wo.id_subkat', 5);
		$this->db->where_not_in('status', $status);
		$this->db->order_by('wo.id_wo desc');
		$query = $this->db->get();
		return $query->result();
	}

	function getAllUserIdWo()
	{
		$status = array('Finished', 'Canceled');
		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('subkategori', 'wo.id_subkat = subkategori.id_subkat');
		$this->db->where('wo.id_subkat', 15);
		$this->db->where_not_in('status', $status);
		$this->db->order_by('wo.id_wo desc');
		$query = $this->db->get();
		return $query->result();
	}

	function getAllWoByProject()
	{

		$nik = $this->session->userdata('nik');
		$kode_project = $this->login_m->dataPengguna($nik);

		$this->db->select('*');
		$this->db->from('wo');
		$this->db->from('project');
		$this->db->where('wo.id_project = project.id_project');
		$this->db->where('wo.place = "' . $kode_project->kode_project . '"');
		$this->db->order_by('wo.id_wo', 'desc');

		$query = $this->db->get();
		return $query->result();
	}

	function getAllWoById()
	{

		$nik = $this->session->userdata('nik');
		$id = $this->login_m->dataPengguna($nik);

		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('karyawan', 'wo.id_karyawan = karyawan.id_karyawan');
		$this->db->where('status = "Process"');
		$this->db->where('wo.id_karyawan = "' . $id->id_karyawan . '"');
		$this->db->order_by('wo.id_wo', 'desc');

		$query = $this->db->get();
		return $query;
	}

	function getWoOpenById()
	{

		$nik = $this->session->userdata('nik');
		$id = $this->login_m->dataPengguna($nik);

		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('karyawan', 'wo.id_karyawan = karyawan.id_karyawan');
		$this->db->where('wo.created_by = "' . $id->id_karyawan . '"');
		$this->db->where('status != "Finished"');
		$this->db->where('status != "Canceled"');
		$this->db->order_by('wo.id_wo', 'desc');

		$query = $this->db->get();
		return $query;
	}

	function getWoRateById()
	{

		$nik = $this->session->userdata('nik');
		$id = $this->login_m->dataPengguna($nik);

		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('karyawan', 'wo.id_karyawan = karyawan.id_karyawan');
		$this->db->join('jabatan', 'karyawan.id_jabatan = jabatan.id_jabatan');
		$this->db->where('wo.created_by = "' . $id->id_karyawan . '"');
		$this->db->where('status = "Finished"');
		$this->db->where('rate_status = "Unrated"');
		$this->db->order_by('wo.id_wo', 'desc');

		$query = $this->db->get();
		return $query;
	}

	function getAllWoByAck()
	{

		$nik = $this->session->userdata('nik');
		$ack = $this->login_m->dataPengguna($nik);

		$this->db->select('*');
		$this->db->from('wo');
		$this->db->where('acknowledge = "' . $ack->id_karyawan . '"');
		$this->db->where('app_status_l1 = "Waiting"');
		$this->db->where('status != "Canceled"');
		$this->db->order_by('id_wo', 'desc');

		$query = $this->db->get();
		return $query;
	}

	function getAllWoByApp()
	{

		$this->db->select('*');
		$this->db->from('wo');
		$this->db->where('app_status_l1 = "Approved"');
		$this->db->where('app_status_l2 = "Waiting"');
		$this->db->where('status != "Canceled"');
		$this->db->order_by('id_wo', 'desc');

		$query = $this->db->get();
		return $query;
	}

	function getAllProcessedWO()
	{

		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('karyawan', 'wo.id_karyawan = karyawan.id_karyawan');
		$this->db->where('status = "Process"');
		//$this->db->where('wo.id_karyawan = 4');
		$this->db->order_by('date_app_l2', 'desc');

		$query = $this->db->get();
		return $query;
	}

	function getAck()
	{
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
		$this->db->where('departemen.nama_dept = "' . $crit->nama_dept . '"');
		$this->db->where('akses.level = "Super User"');
		$query = $this->db->get();
		return $query->row_array();
	}


	function getWoDetail($id)
	{
		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('jabatan', 'wo.id_jabatan = jabatan.id_jabatan', 'left');
		$this->db->join('project', 'wo.id_project = project.id_project', 'left');
		$this->db->join('departemen', 'jabatan.id_dept = departemen.id_dept', 'left');
		$this->db->join('kategori', 'wo.id_kategori = kategori.id_kategori', 'left');
		$this->db->join('subkategori', 'wo.id_subkat = subkategori.id_subkat', 'left');
		//$this->db->join('activity', 'wo.id_wo = activity.id_wo', 'left');
		$this->db->where('wo.id_wo = "' . $id . '"');

		$query = $this->db->get();
		return $query->row();
	}

	function generateAutoid()
	{

		$query = $this->db->query("select max(id_wo) as id from wo");
		$result = $query->row_array();
		$num = $result['id'] + 1;
		switch (strlen($num)) {
			case 1:
				$no_wo = "000000" . $num;
				break;
			case 2:
				$no_wo = "00000" . $num;
				break;
			case 3:
				$no_wo = "0000" . $num;
				break;
			case 4:
				$no_wo = "000" . $num;
				break;
			case 5:
				$no_wo = "00" . $num;
				break;
			case 6:
				$no_wo = "0" . $num;
				break;
			default:
				$no_wo = $num;
		}
		return $no_wo;
	}

	function deleteWo($id)
	{
		$this->db->query("delete from wo where id_wo = " . $id);
	}

	function getCommentByID($id)
	{
		$this->db->select('id_komentar, komentar.id_wo, message, image_comment, datetime, id_sender, nama, nama_jabatan, departemen.id_dept, nama_dept');
		$this->db->from('komentar');
		$this->db->join('wo', 'komentar.id_wo = wo.id_wo', 'left');
		$this->db->join('karyawan', 'komentar.id_sender = karyawan.id_karyawan', 'inner');
		$this->db->join('jabatan', 'karyawan.id_jabatan = jabatan.id_jabatan', 'inner');
		$this->db->join('departemen', 'jabatan.id_dept = departemen.id_dept', 'inner');
		$this->db->where('wo.id_wo', $id);
		$this->db->order_by('datetime', 'desc');
		return $this->db->get()->result();
	}

	function updateComment($set)
	{
		$this->db->insert('komentar', $set);
	}

	function getAssignment($id)
	{
		$this->db->select('*');
		$this->db->from('wo');
		$this->db->join('karyawan', 'wo.id_karyawan = karyawan.id_karyawan');
		$this->db->join('subkategori', 'wo.id_subkat = subkategori.id_subkat');
		$this->db->where('wo.id_karyawan = "' . $id . '"');
		$this->db->order_by('wo.id_wo', 'desc');

		$query = $this->db->get();
		return $query->result();
	}

	function getAct($id)
	{
		$this->db->select('activity.*, wo.no_wo, j1.job_code as code_job, j1.job_name as name_job, j2.job_code as code_jobsub, j2.job_name as name_jobsub, score, nama');
		$this->db->from('activity');
		$this->db->join('wo', 'activity.id_wo = wo.id_wo');
		$this->db->join('job j1', 'activity.id_job = j1.id_job', 'left');
		$this->db->join('job_subkategori', 'activity.id_jobsub = job_subkategori.id_jobsub', 'left');
		$this->db->join('job j2', 'job_subkategori.id_job = j2.id_job', 'left');
		$this->db->join('karyawan', 'activity.id_karyawan = karyawan.id_karyawan');
		$this->db->where('wo.id_wo = "' . $id . '"');
		$this->db->order_by('activity.id_act', 'desc');

		$query = $this->db->get();
		return $query->result();
	}

	function getActTotalScore($id)
	{
		$this->db->select('sum(score) as total_score');
		$this->db->from('activity');
		$this->db->join('wo', 'activity.id_wo = wo.id_wo');
		$this->db->join('job_subkategori', 'activity.id_jobsub = job_subkategori.id_jobsub', 'left');
		$this->db->join('karyawan', 'activity.id_karyawan = karyawan.id_karyawan');
		$this->db->where('wo.id_wo = "' . $id . '"');
		$this->db->where('activity.finish_date IS NOT NULL');
		$this->db->order_by('activity.id_act', 'desc');

		$query = $this->db->get();
		return $query->row();
	}

	function getActTotalScorePerPic($id)
	{
		$this->db->select('nama, 
        (select sum(score) as total_score 
        from activity a 
        join job_subkategori js on a.id_jobsub = js.id_jobsub
        join karyawan k on a.id_karyawan = k.id_karyawan
        join wo w on a.id_wo = w.id_wo
        where w.id_wo = "' . $id . '" and k.nama = karyawan.nama) as total_score');
		$this->db->from('activity');
		$this->db->join('wo', 'activity.id_wo = wo.id_wo');
		$this->db->join('job_subkategori', 'activity.id_jobsub = job_subkategori.id_jobsub', 'left');
		$this->db->join('karyawan', 'activity.id_karyawan = karyawan.id_karyawan');
		$this->db->where('wo.id_wo = "' . $id . '"');
		$this->db->where('activity.finish_date IS NOT NULL');
		$this->db->group_by('nama');
		$this->db->order_by('nama', 'asc');

		$query = $this->db->get();
		return $query->result();
	}

	function getPerbekalan()
	{
		$db2 = $this->load->database('db2', TRUE);
		$db2->select('*');
		$result = $db2->get('perbekalan')->result();
		return $result;
	}

	function getTop5ActEko()
	{
		$query = $this->db->query('SELECT DISTINCT w.id_wo, w.no_wo, w.name, w.issue, (select activity.detail from activity where activity.id_wo = w.id_wo order by id_act desc limit 1) as last_act FROM wo w JOIN karyawan k ON w.id_karyawan = k.id_karyawan LEFT JOIN activity a ON a.id_wo = w.id_wo WHERE k.nik = 10917 AND w.status = "Process" ORDER BY `w`.`no_wo` DESC');

		return $query;
	}
	function getTop5ActHendik()
	{
		$query = $this->db->query('SELECT DISTINCT w.id_wo, w.no_wo, w.name, w.issue, (select activity.detail from activity where activity.id_wo = w.id_wo order by id_act desc limit 1) as last_act FROM wo w JOIN karyawan k ON w.id_karyawan = k.id_karyawan LEFT JOIN activity a ON a.id_wo = w.id_wo WHERE k.nik = 11856 AND w.status = "Process" ORDER BY `w`.`no_wo` DESC');

		return $query;
	}
	function getTop5ActYanto()
	{
		$query = $this->db->query('SELECT DISTINCT w.id_wo, w.no_wo, w.name, w.issue, (select activity.detail from activity where activity.id_wo = w.id_wo order by id_act desc limit 1) as last_act FROM wo w JOIN karyawan k ON w.id_karyawan = k.id_karyawan LEFT JOIN activity a ON a.id_wo = w.id_wo WHERE k.nik = 12730 AND w.status = "Process" ORDER BY `w`.`no_wo` DESC');

		return $query;
	}
	function getTop5ActFrizky()
	{
		$query = $this->db->query('SELECT DISTINCT w.id_wo, w.no_wo, w.name, w.issue, (select activity.detail from activity where activity.id_wo = w.id_wo order by id_act desc limit 1) as last_act FROM wo w JOIN karyawan k ON w.id_karyawan = k.id_karyawan LEFT JOIN activity a ON a.id_wo = w.id_wo WHERE k.nik = 13100 AND w.status = "Process" ORDER BY `w`.`no_wo` DESC');

		return $query;
	}
	function getTop5ActFariz()
	{
		$query = $this->db->query('SELECT DISTINCT w.id_wo, w.no_wo, w.name, w.issue, (select activity.detail from activity where activity.id_wo = w.id_wo order by id_act desc limit 1) as last_act FROM wo w JOIN karyawan k ON w.id_karyawan = k.id_karyawan LEFT JOIN activity a ON a.id_wo = w.id_wo WHERE k.nik = 17194 AND w.status = "Process" ORDER BY `w`.`no_wo` DESC');

		return $query;
	}
	function getTop5ActRachman()
	{
		$query = $this->db->query('SELECT DISTINCT w.id_wo, w.no_wo, w.name, w.issue, (select activity.detail from activity where activity.id_wo = w.id_wo order by id_act desc limit 1) as last_act FROM wo w JOIN karyawan k ON w.id_karyawan = k.id_karyawan LEFT JOIN activity a ON a.id_wo = w.id_wo WHERE k.nik = 11230 AND w.status = "Process" ORDER BY `w`.`no_wo` DESC');

		return $query;
	}
	function getTop5ActFadhlan()
	{
		$query = $this->db->query('SELECT DISTINCT w.id_wo, w.no_wo, w.name, w.issue, (select activity.detail from activity where activity.id_wo = w.id_wo order by id_act desc limit 1) as last_act FROM wo w JOIN karyawan k ON w.id_karyawan = k.id_karyawan LEFT JOIN activity a ON a.id_wo = w.id_wo WHERE k.nik = 15275 AND w.status = "Process" ORDER BY `w`.`no_wo` DESC');

		return $query;
	}

	function getTop5ActNabila()
	{
		$query = $this->db->query('SELECT DISTINCT w.id_wo, w.no_wo, w.name, w.issue, (select activity.detail from activity where activity.id_wo = w.id_wo order by id_act desc limit 1) as last_act FROM wo w JOIN karyawan k ON w.id_karyawan = k.id_karyawan LEFT JOIN activity a ON a.id_wo = w.id_wo WHERE k.nik = 17198 AND w.status = "Process" ORDER BY `w`.`no_wo` DESC');

		return $query;
	}

	// Optimized function to get all technician activities in one query
	function getAllTechnicianActivities()
	{
		$query = $this->db->query('SELECT DISTINCT 
			w.id_wo, 
			w.no_wo, 
			w.name, 
			w.issue, 
			k.nik,
			k.nama,
			(SELECT activity.detail 
			 FROM activity 
			 WHERE activity.id_wo = w.id_wo 
			 ORDER BY id_act DESC 
			 LIMIT 1) as last_act 
		FROM wo w 
		JOIN karyawan k ON w.id_karyawan = k.id_karyawan 
		LEFT JOIN activity a ON a.id_wo = w.id_wo 
		WHERE k.nik IN (10917, 11856, 12730, 13100, 15275, 11230, 17194, 17198) 
		AND w.status = "Process" 
		ORDER BY k.nik ASC, w.no_wo DESC');

		return $query->result();
	}

	function getWOWaiting($id_subkat)
	{
		$query = $this->db->query('select *
        from wo w 
        join subkategori s on w.id_subkat = s.id_subkat 
        where w.id_subkat = "' . $id_subkat . '" and w.status = "Waiting" and w.app_status_l1 = "Approved"
        ORDER BY w.id_wo DESC');

		return $query->result();
	}
	function getWOWaitingCount()
	{
		$query = $this->db->query('SELECT DISTINCT 
        s.id_subkat,
        s.subkategori, 
        k.kategori, 
        COUNT(w.id_subkat) as count 
        FROM subkategori s
        JOIN kategori k ON s.id_kategori = k.id_kategori 
        LEFT JOIN wo w ON s.id_subkat = w.id_subkat 
            AND w.status = "Waiting" 
            AND w.app_status_l1 = "Approved"
        GROUP BY s.id_subkat, s.subkategori, k.kategori
        HAVING COUNT(w.id_subkat) > 0
        ORDER BY k.kategori ASC, s.subkategori ASC');

		return $query->result();
	}

	function getWOProcess($id_subkat)
	{
		$query = $this->db->query('select *
        from wo w 
        join subkategori s on w.id_subkat = s.id_subkat 
        join karyawan k on w.id_karyawan = k.id_karyawan
        where w.id_subkat = "' . $id_subkat . '" and w.status = "Process"
        ORDER BY w.id_wo DESC');

		return $query->result();
	}

	function getWOProcessCount()
	{
		$query = $this->db->query('SELECT DISTINCT 
        s.id_subkat,
        s.subkategori, 
        k.kategori, 
        COUNT(w.id_subkat) as count 
        FROM subkategori s
        JOIN kategori k ON s.id_kategori = k.id_kategori 
        LEFT JOIN wo w ON s.id_subkat = w.id_subkat 
            AND w.status = "Process"
        GROUP BY s.id_subkat, s.subkategori, k.kategori
        HAVING COUNT(w.id_subkat) > 0
        ORDER BY k.kategori ASC, s.subkategori ASC');

		return $query->result();
	}

	function getAsset()
	{
		$this->db2 = $this->load->database('db2', true);
		$this->db2->select('*');
		$this->db2->from('perbekalan');
		$this->db2->join('aset', 'perbekalan.id_aset = aset.id_aset', 'left');
		$this->db2->join('kategori', 'aset.id_kategori = kategori.id_kategori', 'left');
		$this->db2->join('karyawan', 'perbekalan.id_karyawan = karyawan.id_karyawan', 'left');
		$this->db2->join('jabatan', 'karyawan.id_jabatan = jabatan.id_jabatan', 'left');
		$this->db2->join('departemen', 'jabatan.id_dept = departemen.id_dept', 'left');
		$this->db2->join('project', 'karyawan.id_project = project.id_project', 'left');
		$this->db2->order_by('perbekalan.id_perbekalan', 'desc');
		$query = $this->db2->get();
		return $query->result();
	}

	function getStartTimeFromDatabase($id)
	{
		$this->db->select('*');
		$this->db->from('komentar');
		$this->db->join('wo', 'komentar.id_wo = wo.id_wo');
		// $this->db->where('komentar.is_finished = "Y"');
		$this->db->where('wo.status != "Finished"');
		$this->db->where('wo.id_wo = "' . $id . '"');
		$this->db->order_by('id_komentar', 'desc');

		$query = $this->db->get();
		return $query->row();
	}

	public function updateStatusToCompleted($id)
	{
		date_default_timezone_set("Asia/Makassar");
		$now = date('Y-m-d H:i:s', time());
		$this->db->set('status', 'Finished');
		$this->db->set('date_fin', $now);
		$this->db->set('finished_by', 'Closed by system');
		$this->db->where('id_wo', $id);
		$this->db->update('wo');
		// redirect('wo');
		//redirect('wo/detail/'.$id);
	}
}
