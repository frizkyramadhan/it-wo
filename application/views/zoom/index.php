<div id="page-wrapper">
	<div class="row">
		<div class="col-lg-12">
			<h1 class="page-header"><?= htmlspecialchars($subtitle) ?></h1>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-info" id="zoomRoomCatalog">
				<div class="panel-heading" data-toggle="collapse" data-parent="#zoomRoomCatalog" href="#collapseRoomCatalog" style="cursor: pointer;">
					<a data-toggle="collapse" href="#collapseRoomCatalog" class="text-info">
						<i class="fa fa-book"></i> <b>Zoom Meeting ID Reference</b> (Admin)
					</a>
				</div>
				<div id="collapseRoomCatalog" class="panel-collapse collapse">
					<div class="panel-body">
						<?php if (!empty($room_catalog)) : ?>
							<?php foreach ($room_catalog as $account_code => $rooms) : ?>
								<h4 style="margin-top: 0;"><span class="label label-primary"><?= htmlspecialchars($account_code) ?></span></h4>
								<div class="table-responsive" style="margin-bottom: 20px;">
									<table class="table table-bordered table-condensed table-striped">
										<thead>
											<tr>
												<th width="22%">Room</th>
												<th width="63%">Activity Text (copy-paste)</th>
												<th width="15%" class="text-center">Copy</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ($rooms as $idx => $room) :
												$activity_text = 'Topic: ' . $room['name']
													. ' Meeting ID: ' . $room['meeting_id']
													. ' Passcode: ' . $room['passcode']
													. ' URL: ' . $room['url'];
												$input_id = 'zoomCopy_' . $account_code . '_' . $idx;
											?>
												<tr>
													<td><?= htmlspecialchars($room['name']) ?></td>
													<td>
														<code id="<?= $input_id ?>" style="white-space: normal; word-break: break-all; display: block;">
															<?= htmlspecialchars($activity_text) ?>
														</code>
													</td>
													<td class="text-center">
														<button type="button" class="btn btn-primary btn-xs btn-zoom-copy" data-target="<?= $input_id ?>">
															<i class="fa fa-clipboard"></i> Copy
														</button>
													</td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
							<?php endforeach; ?>
						<?php endif; ?>
						<p class="text-muted" style="margin-bottom: 0; font-size: 12px;">
							<strong>Format:</strong>
							<code>Topic: [Room] Meeting ID: [Meeting ID] Passcode: [Passcode] URL: [URL]</code>
							— tempel ke kolom Detail activity pada WO Zoom.
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<script>
		(function() {
			function copyZoomText(targetId, btn) {
				var el = document.getElementById(targetId);
				if (!el) return;
				var text = (el.textContent || el.innerText || '').replace(/\s+/g, ' ').trim();
				var done = function() {
					var original = btn.innerHTML;
					btn.innerHTML = '<i class="fa fa-check"></i> Copied';
					btn.classList.remove('btn-primary');
					btn.classList.add('btn-success');
					setTimeout(function() {
						btn.innerHTML = original;
						btn.classList.remove('btn-success');
						btn.classList.add('btn-primary');
					}, 1500);
				};
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(text).then(done).catch(function() {
						fallbackCopy(text, done);
					});
				} else {
					fallbackCopy(text, done);
				}
			}

			function fallbackCopy(text, done) {
				var ta = document.createElement('textarea');
				ta.value = text;
				ta.style.position = 'fixed';
				ta.style.left = '-9999px';
				document.body.appendChild(ta);
				ta.select();
				try {
					document.execCommand('copy');
					done();
				} catch (e) {}
				document.body.removeChild(ta);
			}

			$(document).on('click', '.btn-zoom-copy', function() {
				copyZoomText($(this).data('target'), this);
			});

			function toggleZoomRecapFilter() {
				var mode = $('#zoom_filter_mode').val();
				if (mode === 'month') {
					$('#zoomFilterDay').hide();
					$('#zoomFilterMonth').show();
				} else {
					$('#zoomFilterMonth').hide();
					$('#zoomFilterDay').show();
				}
			}
			$('#zoom_filter_mode').on('change', toggleZoomRecapFilter);
			toggleZoomRecapFilter();
		})();
	</script>

	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-heading">
					<i class="fa fa-search"></i> <b>Filter</b>
				</div>
				<div class="panel-body">
					<?php
					$filter_mode = isset($filter_mode) ? $filter_mode : 'day';
					$zoom_month = isset($zoom_month) ? $zoom_month : date('Y-m');
					$export_qs = ($filter_mode === 'month')
						? 'mode=month&month=' . urlencode($zoom_month)
						: 'mode=day&date=' . urlencode($zoom_date);
					?>
					<form method="get" action="<?= site_url('zoom') ?>" class="form-inline" id="zoomRecapFilterForm">
						<div class="form-group">
							<label for="zoom_filter_mode">Tampilan&nbsp;</label>
							<select class="form-control" id="zoom_filter_mode" name="mode">
								<option value="day" <?= $filter_mode === 'day' ? 'selected' : '' ?>>Harian</option>
								<option value="month" <?= $filter_mode === 'month' ? 'selected' : '' ?>>Bulanan</option>
							</select>
						</div>
						<div class="form-group" id="zoomFilterDay" style="margin-left: 8px; <?= $filter_mode === 'month' ? 'display:none;' : '' ?>">
							<label for="date">Meeting Date&nbsp;</label>
							<input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($zoom_date) ?>" />
						</div>
						<div class="form-group" id="zoomFilterMonth" style="margin-left: 8px; <?= $filter_mode === 'day' ? 'display:none;' : '' ?>">
							<label for="month">Bulan&nbsp;</label>
							<input type="month" class="form-control" id="month" name="month" value="<?= htmlspecialchars($zoom_month) ?>" />
						</div>
						<button type="submit" class="btn btn-primary" style="margin-left: 8px;">Show</button>
						<a href="<?= site_url('zoom/export?' . $export_qs) ?>" class="btn btn-success" style="margin-left: 4px;">
							<i class="fa fa-file-excel-o"></i> Export Excel
						</a>
					</form>
					<?php if ($filter_mode === 'month') : ?>
						<p class="text-muted" style="margin: 10px 0 0; font-size: 12px;">
							Rekap bulanan menampilkan semua permintaan meeting Zoom (tanggal meeting dari issue WO) dalam bulan yang dipilih.
						</p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<?php if (!isset($filter_mode) || $filter_mode === 'day') : ?>
	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-primary">
				<div class="panel-heading">
					<i class="fa fa-video-camera"></i>
					<b>Zoom Meeting ID Availability</b>
					<span class="pull-right"><?= htmlspecialchars($zoom_date) ?></span>
				</div>
				<div class="panel-body">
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
									$info = isset($availability[$code]) ? $availability[$code] : null;
									$status = $info ? $info['status'] : 'available';
									$room_names = ($info && !empty($info['room_names'])) ? $info['room_names'] : zoom_account_room_names($code);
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
											<?php endif; ?>
										</td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php endif; ?>

	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-heading">
					<i class="fa fa-list"></i> <b>Zoom Recap</b> —
					<?php if (isset($filter_mode) && $filter_mode === 'month') : ?>
						Bulan <?= htmlspecialchars($zoom_month) ?>
						<small class="text-muted">(<?= count($rows) ?> baris)</small>
					<?php else : ?>
						<?= htmlspecialchars($zoom_date) ?>
					<?php endif; ?>
				</div>
				<div class="panel-body">
					<div class="table-responsive">
						<table class="table table-striped table-bordered table-hover">
							<thead>
								<tr>
									<th>No WO</th>
									<th>Name</th>
									<th>Account</th>
									<th>Meeting ID / Passcode</th>
									<th>Date</th>
									<th>Time</th>
									<th>Status</th>
								</tr>
							</thead>
							<tbody>
								<?php if (empty($rows)) : ?>
									<tr>
										<td colspan="7" class="text-center">
											<?= (isset($filter_mode) && $filter_mode === 'month')
												? 'No Zoom meeting found for this month.'
												: 'No Zoom meeting found for this date.' ?>
										</td>
									</tr>
								<?php else : ?>
									<?php foreach ($rows as $row) : ?>
										<tr>
											<td>
												<a href="<?= site_url('wo/detail/' . $row['id_wo']) ?>">
													<?= htmlspecialchars($row['no_wo']) ?>
												</a>
											</td>
											<td><?= htmlspecialchars($row['name']) ?></td>
											<td>
												<?php if ($row['account'] !== '') : ?>
													<?= htmlspecialchars($row['account']) ?>
													<?php if (!empty($row['room_name'])) : ?>
														<br><small><?= htmlspecialchars($row['room_name']) ?></small>
													<?php endif; ?>
												<?php else : ?>
													<em class="text-muted">-</em>
												<?php endif; ?>
											</td>
											<td>
												<?php if ($row['meeting_id'] !== '') : ?>
													Meeting ID: <?= htmlspecialchars($row['meeting_id']) ?>
													<?php if ($row['passcode'] !== '') : ?>
														Passcode: <?= htmlspecialchars($row['passcode']) ?>
													<?php endif; ?>
													<?php if ($row['url'] !== '') : ?>
														<br><a href="<?= htmlspecialchars($row['url']) ?>" target="_blank" rel="noopener"><?= htmlspecialchars($row['url']) ?></a>
													<?php endif; ?>
												<?php else : ?>
													<em class="text-muted">Not assigned yet</em>
												<?php endif; ?>
											</td>
											<td>
												<?= htmlspecialchars($row['meeting_date']) ?>
												<?php if (!empty($row['date_source']) && $row['date_source'] === 'wo') : ?>
													<br><small class="text-muted">(from WO date)</small>
												<?php endif; ?>
											</td>
											<td><?= htmlspecialchars($row['meeting_time']) ?></td>
											<td>
												<?php if ($row['status'] === 'Done') : ?>
													<span class="label label-success">Done</span>
												<?php else : ?>
													<span class="label label-warning">Waiting</span>
												<?php endif; ?>
											</td>
										</tr>
									<?php endforeach; ?>
								<?php endif; ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
