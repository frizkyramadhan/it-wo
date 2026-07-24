<?php
/**
 * Shared Zoom Meeting ID Availability panel.
 * Expects: $zoom_date, $zoom_availability, optional $zoom_form_action (default current welcome URL)
 */
if (!isset($zoom_date)) {
	$zoom_date = date('Y-m-d');
}
if (!isset($zoom_availability) || !is_array($zoom_availability)) {
	$zoom_availability = array();
}
$zoom_form_action = isset($zoom_form_action) ? $zoom_form_action : site_url('welcome');
$zoom_show_wo = isset($zoom_show_wo) ? (bool) $zoom_show_wo : true;
?>
<div class="panel panel-primary">
	<div class="panel-heading">
		<i class="fa fa-video-camera"></i>
		<b>Zoom Meeting ID Availability</b>
	</div>
	<div class="panel-body">
		<form method="get" action="<?= $zoom_form_action ?>" class="form-inline" style="margin-bottom: 15px;">
			<div class="form-group">
				<label for="zoom_date">Date&nbsp;</label>
				<input type="date" class="form-control" id="zoom_date" name="zoom_date" value="<?= htmlspecialchars($zoom_date) ?>" />
			</div>
			<button type="submit" class="btn btn-primary">Check</button>
		</form>
		<div class="table-responsive">
			<table class="table table-bordered table-striped table-hover">
				<thead>
					<tr>
						<th width="15%">Account</th>
						<th width="30%">Room</th>
						<th width="20%">Status</th>
						<th width="35%">Schedule</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach (array('131', '132', '134') as $code) :
						$info = isset($zoom_availability[$code]) ? $zoom_availability[$code] : null;
						$status = $info ? $info['status'] : 'available';
						$room_names = ($info && !empty($info['room_names'])) ? $info['room_names'] : (function_exists('zoom_account_room_names') ? zoom_account_room_names($code) : array());
						$slots = $info ? $info['slots'] : array();
						$label = 'Available';
						$badge = 'success';
						if ($status === 'all_day') {
							$label = 'Unavailable (All Day)';
							$badge = 'danger';
						} elseif ($status === 'booked') {
							$label = 'Booked';
							$badge = 'warning';
						}
					?>
						<tr>
							<td><b><?= $code ?></b></td>
							<td>
								<?php if (!empty($room_names)) : ?>
									<ul style="margin: 0; padding-left: 18px;">
										<?php foreach ($room_names as $rn) : ?>
											<li><?= htmlspecialchars($rn) ?></li>
										<?php endforeach; ?>
									</ul>
								<?php else : ?>
									<em class="text-muted">-</em>
								<?php endif; ?>
							</td>
							<td><span class="label label-<?= $badge ?>"><?= $label ?></span></td>
							<td>
								<?php if ($status === 'available') : ?>
									<em class="text-muted">Free</em>
								<?php else : ?>
									<?= htmlspecialchars(implode(', ', $slots)) ?>
									<?php if (!empty($info['bookings'])) : ?>
										<ul class="list-unstyled" style="margin: 8px 0 0; font-size: 12px;">
											<?php foreach ($info['bookings'] as $b) : ?>
												<li>
													<?php if ($zoom_show_wo) : ?>
														<a href="<?= site_url('wo/detail/' . $b['id_wo']) ?>"><?= htmlspecialchars($b['no_wo']) ?></a>
														—
													<?php endif; ?>
													<?= htmlspecialchars($b['name']) ?>
													(<?= htmlspecialchars($b['meeting_time']) ?><?php if ($zoom_show_wo) : ?>, <?= htmlspecialchars($b['status']) ?><?php endif; ?>)
												</li>
											<?php endforeach; ?>
										</ul>
									<?php endif; ?>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</div>
