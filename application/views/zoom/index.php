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
												<th width="28%">Room</th>
												<th width="22%">Meeting ID</th>
												<th width="12%">Passcode</th>
												<th width="38%">URL</th>
											</tr>
										</thead>
										<tbody>
											<?php foreach ($rooms as $room) : ?>
												<tr>
													<td><?= htmlspecialchars($room['name']) ?></td>
													<td><code><?= htmlspecialchars($room['meeting_id']) ?></code></td>
													<td><code><?= htmlspecialchars($room['passcode']) ?></code></td>
													<td>
														<a href="<?= htmlspecialchars($room['url']) ?>" target="_blank" rel="noopener">
															<?= htmlspecialchars($room['url']) ?>
														</a>
													</td>
												</tr>
											<?php endforeach; ?>
										</tbody>
									</table>
								</div>
							<?php endforeach; ?>
						<?php endif; ?>
						<p class="text-muted" style="margin-bottom: 0; font-size: 12px;">
							<strong>Format activity (IT):</strong>
							<code>Topic: ARKNANTA 131 Center Room Meeting Meeting ID: 890 4553 3638 Passcode: 36987</code>
							— URL opsional: <code>URL: https://....zoom.us/j/...</code>
						</p>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-heading">
					<i class="fa fa-search"></i> <b>Filter</b>
				</div>
				<div class="panel-body">
					<form method="get" action="<?= site_url('zoom') ?>" class="form-inline">
						<div class="form-group">
							<label for="date">Meeting Date&nbsp;</label>
							<input type="date" class="form-control" id="date" name="date" value="<?= htmlspecialchars($zoom_date) ?>" />
						</div>
						<button type="submit" class="btn btn-primary">Show</button>
						<a href="<?= site_url('zoom/export?date=' . urlencode($zoom_date)) ?>" class="btn btn-success">
							<i class="fa fa-file-excel-o"></i> Export Excel
						</a>
					</form>
				</div>
			</div>
		</div>
	</div>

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

	<div class="row">
		<div class="col-lg-12">
			<div class="panel panel-default">
				<div class="panel-heading">
					<i class="fa fa-list"></i> <b>Zoom Recap</b> — <?= htmlspecialchars($zoom_date) ?>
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
										<td colspan="7" class="text-center">No Zoom meeting found for this date.</td>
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
