<?php
/**
 * Zoom availability panel for WO create/edit forms.
 * Shown when category ZOOM MEETING ID (id=8) is selected; loads via AJAX.
 * Does not show WO numbers (same as user dashboard).
 */
$zoom_date = isset($zoom_date) ? $zoom_date : date('Y-m-d');
?>
<div id="zoomAvailabilityPanel" class="panel panel-primary" style="display: none; margin-top: 10px;">
	<div class="panel-heading">
		<i class="fa fa-video-camera"></i>
		<b>Zoom Meeting ID Availability</b>
		<small>— cek ketersediaan sebelum request</small>
	</div>
	<div class="panel-body">
		<div class="form-inline" style="margin-bottom: 15px;">
			<div class="form-group">
				<label for="wo_zoom_date">Date&nbsp;</label>
				<input type="date" class="form-control" id="wo_zoom_date" value="<?= htmlspecialchars($zoom_date) ?>" />
			</div>
			<button type="button" class="btn btn-primary" id="wo_zoom_check_btn">Check</button>
			<span id="wo_zoom_loading" style="display:none; margin-left: 8px;">
				<img src="<?php echo base_url(); ?>assets/images/loading.gif" width="18" alt=""> <small>Loading...</small>
			</span>
		</div>
		<div class="table-responsive">
			<table class="table table-bordered table-striped table-hover" id="wo_zoom_avail_table">
				<thead>
					<tr>
						<th width="15%">Account</th>
						<th width="30%">Room</th>
						<th width="20%">Status</th>
						<th width="35%">Schedule</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td colspan="4" class="text-center text-muted">Pilih tanggal lalu klik Check</td>
					</tr>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script>
(function() {
	var ZOOM_KATEGORI_ID = '8';

	function escapeHtml(str) {
		if (str === null || str === undefined) return '';
		return String(str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}

	function renderAvailability(data) {
		var accounts = ['131', '132', '134'];
		var html = '';
		accounts.forEach(function(code) {
			var info = (data && data[code]) ? data[code] : null;
			var status = info ? info.status : 'available';
			var roomNames = (info && info.room_names && info.room_names.length) ? info.room_names : [];
			var slots = (info && info.slots) ? info.slots : [];
			var bookings = (info && info.bookings) ? info.bookings : [];
			var label = 'Available';
			var badge = 'success';
			if (status === 'all_day') {
				label = 'Unavailable (All Day)';
				badge = 'danger';
			} else if (status === 'booked') {
				label = 'Booked';
				badge = 'warning';
			}

			var roomsHtml = '<em class="text-muted">-</em>';
			if (roomNames.length) {
				roomsHtml = '<ul style="margin:0;padding-left:18px;">';
				roomNames.forEach(function(rn) {
					roomsHtml += '<li>' + escapeHtml(rn) + '</li>';
				});
				roomsHtml += '</ul>';
			}

			var scheduleHtml = '<em class="text-muted">Free</em>';
			if (status !== 'available') {
				scheduleHtml = escapeHtml(slots.join(', '));
				if (bookings.length) {
					scheduleHtml += '<ul class="list-unstyled" style="margin:8px 0 0;font-size:12px;">';
					bookings.forEach(function(b) {
						scheduleHtml += '<li>' + escapeHtml(b.name) + ' (' + escapeHtml(b.meeting_time) + ')</li>';
					});
					scheduleHtml += '</ul>';
				}
			}

			html += '<tr>'
				+ '<td><b>' + escapeHtml(code) + '</b></td>'
				+ '<td>' + roomsHtml + '</td>'
				+ '<td><span class="label label-' + badge + '">' + label + '</span></td>'
				+ '<td>' + scheduleHtml + '</td>'
				+ '</tr>';
		});
		$('#wo_zoom_avail_table tbody').html(html);
	}

	function loadZoomAvailability() {
		var date = $('#wo_zoom_date').val();
		if (!date) return;
		$('#wo_zoom_loading').show();
		$.ajax({
			type: 'GET',
			url: '<?php echo site_url('zoom/availability_json'); ?>',
			data: { date: date },
			dataType: 'json',
			success: function(res) {
				$('#wo_zoom_loading').hide();
				if (res && res.availability) {
					renderAvailability(res.availability);
				} else {
					$('#wo_zoom_avail_table tbody').html('<tr><td colspan="4" class="text-center text-danger">Gagal memuat data</td></tr>');
				}
			},
			error: function() {
				$('#wo_zoom_loading').hide();
				$('#wo_zoom_avail_table tbody').html('<tr><td colspan="4" class="text-center text-danger">Gagal memuat data</td></tr>');
			}
		});
	}

	window.toggleZoomAvailabilityPanel = function() {
		var cat = $('#category').val();
		if (String(cat) === ZOOM_KATEGORI_ID) {
			$('#zoomAvailabilityPanel').slideDown(150);
			loadZoomAvailability();
		} else {
			$('#zoomAvailabilityPanel').slideUp(150);
		}
	};

	$(document).ready(function() {
		$('#wo_zoom_check_btn').on('click', function(e) {
			e.preventDefault();
			loadZoomAvailability();
		});
		$('#wo_zoom_date').on('change', function() {
			if ($('#zoomAvailabilityPanel').is(':visible')) {
				loadZoomAvailability();
			}
		});
		$(document).on('change', '#category', function() {
			window.toggleZoomAvailabilityPanel();
		});
		// Initial state (edit page may already have ZOOM selected)
		window.toggleZoomAvailabilityPanel();
	});
})();
</script>
