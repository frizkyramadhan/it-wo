<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class Zoom_m extends CI_Model
{
	const KATEGORI_ZOOM = 8;

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('zoom_parser');
	}

	/**
	 * Fetch Zoom WOs (non-canceled) with latest activity detail that contains Meeting ID.
	 */
	public function get_zoom_wos()
	{
		$sql = "
			SELECT
				w.id_wo,
				w.no_wo,
				w.name,
				w.issue,
				w.date,
				w.status,
				a.detail AS activity_detail
			FROM wo w
			LEFT JOIN (
				SELECT a1.id_wo, a1.detail
				FROM activity a1
				INNER JOIN (
					SELECT id_wo, MAX(id_act) AS max_act
					FROM activity
					WHERE detail LIKE '%Meeting ID%' OR detail LIKE '%MeetingID%'
					GROUP BY id_wo
				) latest ON latest.id_wo = a1.id_wo AND latest.max_act = a1.id_act
			) a ON a.id_wo = w.id_wo
			WHERE w.id_kategori = ?
			  AND w.status != 'Canceled'
			ORDER BY w.id_wo DESC
		";

		return $this->db->query($sql, array(self::KATEGORI_ZOOM))->result();
	}

	/**
	 * Build all virtual recap rows from Zoom WOs.
	 *
	 * @return array
	 */
	public function get_all_recap_rows()
	{
		$wos = $this->get_zoom_wos();
		$rows = array();

		foreach ($wos as $wo) {
			$accounts = zoom_parse_activity_detail($wo->activity_detail);
			$sessions = zoom_parse_issue_sessions($wo->issue, $wo->date);
			$built = zoom_build_rows_for_wo($wo, $accounts, $sessions);
			foreach ($built as $row) {
				$rows[] = $row;
			}
		}

		usort($rows, function ($a, $b) {
			$cmp = strcmp($a['meeting_date'], $b['meeting_date']);
			if ($cmp !== 0) {
				return $cmp;
			}
			$ta = ($a['meeting_time'] === 'All Day') ? '00:00' : $a['meeting_time'];
			$tb = ($b['meeting_time'] === 'All Day') ? '00:00' : $b['meeting_time'];
			$cmp = strcmp($ta, $tb);
			if ($cmp !== 0) {
				return $cmp;
			}
			return strcmp($a['account'], $b['account']);
		});

		return $rows;
	}

	/**
	 * Recap rows filtered by meeting date (Y-m-d).
	 */
	public function get_recap_by_date($date)
	{
		$date = substr((string) $date, 0, 10);
		$rows = array();
		foreach ($this->get_all_recap_rows() as $row) {
			if ($row['meeting_date'] === $date) {
				$rows[] = $row;
			}
		}
		return $rows;
	}

	/**
	 * Recap rows filtered by meeting month (Y-m).
	 */
	public function get_recap_by_month($year_month)
	{
		$year_month = substr((string) $year_month, 0, 7);
		$rows = array();
		foreach ($this->get_all_recap_rows() as $row) {
			if (substr($row['meeting_date'], 0, 7) === $year_month) {
				$rows[] = $row;
			}
		}
		return $rows;
	}

	/**
	 * Availability for 131/132/134 on a date.
	 */
	public function get_availability($date)
	{
		$date = substr((string) $date, 0, 10);
		$rows = $this->get_recap_by_date($date);
		return zoom_build_availability($rows, $date);
	}
}
