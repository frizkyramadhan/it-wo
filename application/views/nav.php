<nav class="navbar navbar-default navbar-fixed-top" role="navigation" style="margin-bottom: 0">
	<div class="navbar-header">
		<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
			<span class="sr-only">Toggle navigation</span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		</button>
		<a class="navbar-brand" href="<?php echo base_url() ?>">Arkananta IT Work Order</a>
	</div>
	<!-- /.navbar-header -->

	<ul class="nav navbar-top-links navbar-right">
		<?php
		$nik = $this->session->userdata('nik');
		$pengguna = $this->login_m->dataPengguna($nik);
		?>
		<li class="dropdown">
			<div class="text-info">Welcome, <b><?= $pengguna->nama; ?></b></div>
		</li>
		<?php if ($pengguna->level == "Admin") : ?>
			<li class="dropdown">
				<a class="dropdown-toggle" data-toggle="dropdown" href="#">
					<sup>
						<b style="color: #ff0000">
							<?php
							$rate_count = $this->db->query("select * from wo where status = 'Finished' and rate_status = 'Unrated' and created_by = " . $pengguna->id_karyawan . " order by id_wo desc")->num_rows();
							echo $rate_count; ?>
						</b>
					</sup>
					<i class="glyphicon glyphicon-star"></i> <i class="fa fa-caret-down"></i>
				</a>
				<ul class="dropdown-menu dropdown-alerts">
					<?php
					$rate = $this->db->query("select * from wo join karyawan on wo.id_karyawan = karyawan.id_karyawan join jabatan on karyawan.id_jabatan = jabatan.id_jabatan where status = 'Finished' and rate_status = 'Unrated' and created_by = " . $pengguna->id_karyawan . " order by id_wo desc")->result();
					foreach ($rate as $list) :
					?>
						<li>
							<a href="#" data-toggle="modal" data-target="#rateDetail<?php echo $list->id_wo ?>">
								<div>
									<i class="glyphicon glyphicon-star"></i> <?php echo $list->no_wo; ?>
									<span class="pull-right text-muted small"><?php echo $list->date; ?></span>
								</div>
							</a>
						</li>
						<!-- modal -->
					<?php endforeach; ?>
					<li class="divider"></li>
					<li>
						<a class="text-center" href="<?php echo base_url(); ?>wo">
							<strong>See All Work Order</strong>
							<i class="fa fa-angle-right"></i>
						</a>
					</li>
				</ul>
				<!--/.dropdown-alerts-->
			</li>
			<li class="dropdown">
				<a class="dropdown-toggle" data-toggle="dropdown" href="#">
					<sup><b style="color: #ff0000"><?php
													$count = $this->db->query("select * from wo where status = 'Waiting' order by date desc")->num_rows();
													echo $count; ?></b></sup>
					<i class="fa fa-bell fa-fw"></i> <i class="fa fa-caret-down"></i>
				</a>
				<ul class="dropdown-menu dropdown-alerts">
					<?php
					$waiting = $this->db->query("select * from wo where status = 'Waiting' order by id_wo desc")->result();
					foreach ($waiting as $list) :
					?>
						<li>
							<a href="<?php echo site_url('wo/detail/' . $list->id_wo); ?>">
								<div>
									<i class="fa fa-tasks fa-fw"></i> <?php echo $list->no_wo; ?>
									<span class="pull-right text-muted small"><?php echo $list->date; ?></span>
								</div>
							</a>
						</li>
					<?php endforeach; ?>
					<li class="divider"></li>
					<li>
						<a class="text-center" href="<?php echo base_url(); ?>wo">
							<strong>See All Work Order</strong>
							<i class="fa fa-angle-right"></i>
						</a>
					</li>
				</ul>
				<!--/.dropdown-alerts-->
			</li>
		<?php endif; ?>
		<li class="dropdown">
			<a href="<?php echo base_url() ?>auth/logout" class="btn btn-danger"><b>LOG OUT</b></a>

		</li>
		<!-- /.dropdown -->
	</ul>
	<!-- /.navbar-top-links -->

	<div class="navbar-default navbar-static-side" role="navigation">
		<div class="sidebar-collapse">
			<ul class="nav" id="side-menu">
				<?php
				$nik = $this->session->userdata('nik');
				$pengguna = $this->login_m->dataPengguna($nik);
				?>
				<?php
				$assignment = $this->db->query("select * from wo where status = 'Process' and app_status_l2 = 'Approved' and id_karyawan = 4 order by date desc")->num_rows();
				$it_approval = $this->db->query("select * from wo where status != 'Canceled' and app_status_l1 = 'Approved' and app_status_l2 = 'Waiting' order by date desc")->num_rows();
				?>
				<?php
				if ($pengguna->level != "Admin") :
				?>
					<li>
						<a href=<?php echo base_url() ?>welcome><i class="fa fa-dashboard fa-fw"></i> Dashboard</a>
					</li>
					<li>
						<a href=<?php echo base_url() ?>wo><i class="fa fa-gear fa-fw"></i> Work Order</a>
					</li>
					<!-- <li>
                        <a href=<?php echo base_url() ?>repair><i class="fa fa-edit fa-fw"></i> IT Repair</a>
                    </li> -->
				<?php else : ?>
					<li>
						<a href=<?php echo base_url() ?>welcome><i class="fa fa-dashboard fa-fw"></i> IT Dashboard</a>
					</li>
					<li>
						<a href="<?php echo base_url() ?>welcome/approval"><i class="fa fa-exclamation fa-fw"></i>Approval <sup style="color: red; font-weight: bold;">(<?= $it_approval ?>)</sup> & Assignment <sup style="color: red; font-weight: bold;">(<?= $assignment ?>)</sup></a>
					</li>
					<li>
						<a href=<?php echo base_url() ?>wo><i class="fa fa-gear fa-fw"></i> IT Work Order</a>
					</li>
					<li>
						<a href="<?php echo base_url() ?>zoom"><i class="fa fa-video-camera fa-fw"></i> Zoom Recap</a>
					</li>
					<li>
						<a href=<?php echo base_url() ?>repair><i class="fa fa-wrench fa-fw"></i> IT Repair</a>
					</li>
					<li>
						<a href="http://192.168.32.37/araim.v2" target="_blank"><i class="fa fa-dropbox fa-fw"></i> IT Asset</a>
					</li>
					<li>
						<a href="http://192.168.32.15/it-store" target="_blank"><i class="fa fa-shopping-cart fa-fw"></i> IT Store</a>
					</li>
					<li>
						<a href="http://10.10.110.74/toolbox" target="_blank"><i class="fa fa-download fa-fw"></i> IT Toolbox</a>
					</li>
					<li>
						<a href="#"><i class="fa fa-edit fa-fw"></i> BAST<span class="fa arrow"></span></a>
						<ul class="nav nav-second-level">
							<li>
								<a href=<?php echo base_url() ?>basta><i class="fa fa-code fa-fw"></i> BAST Aplikasi</a>
							</li>
							<li>
								<a href=<?php echo base_url() ?>baid><i class="fa fa-asterisk fa-fw"></i> BAST UserID & Password</a>
							</li>
						</ul>
					</li>
					<li>
						<a href="#"><i class="fa fa-certificate fa-fw"></i> Master Data<span class="fa arrow"></span></a>
						<ul class="nav nav-second-level">
							<li>
								<a href=<?php echo base_url() ?>category><i class="fa fa-sitemap fa-fw"></i> Work Order Category</a>
							</li>
							<li>
								<a href=<?php echo base_url() ?>job><i class="fa fa-sitemap fa-fw"></i> Job Activity</a>
							</li>
							<li>
								<a href=<?php echo base_url() ?>vendordata><i class="fa fa-users fa-fw"></i> Repair Vendor</a>
							</li>
							<li>
								<a href=<?php echo base_url() ?>user><i class="fa fa-user fa-fw"></i> User</a>
							</li>
							<li>
								<a href=<?php echo base_url() ?>access><i class="fa fa-key fa-fw"></i> User Access</a>
							</li>
							<li>
								<a href=<?php echo base_url() ?>position><i class="fa fa-briefcase fa-fw"></i> Position</a>
							</li>
							<li>
								<a href=<?php echo base_url() ?>department><i class="fa fa-building-o fa-fw"></i> Department</a>
							</li>
							<li>
								<a href=<?php echo base_url() ?>project><i class="fa fa-hospital-o fa-fw"></i> Project</a>
							</li>
						</ul>
						<!-- /.nav-second-level -->
					</li>
				<?php endif; ?>
			</ul>
			<!-- /#side-menu -->
		</div>
		<!-- /.sidebar-collapse -->
	</div>
	<!-- /.navbar-static-side -->
</nav>

<?php if ($pengguna->level == "Admin") : ?>
	<?php foreach ($rate as $list) : ?>
		<div class="modal fade" id="rateDetail<?php echo $list->id_wo ?>" tabindex="-1" role="dialog" aria-labelledby="rateLabel" aria-hidden="true">
			<div class="modal-dialog">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title">Your Rating</h4>
					</div>
					<form id="nav" role="form" action="<?= base_url(); ?>wo/rating/<?php echo $list->id_wo; ?>" method="post">
						<div class="modal-body">
							<div class="row">
								<input name="id_wo" class="form-control" type="hidden" value="<?php echo $list->id_wo; ?>" />
								<div class="col-lg-8">
									<p class="lead text-success"><?= $list->no_wo ?></p>
									<div class="well well-sm">
										<p><?php echo $list->issue; ?></p>
									</div>
								</div>
								<div class="col-lg-4">
									<label>Posting Date</label>
									<p><?= $list->date ?> <?= $list->time ?></p>
									<label>Finish Date</label>
									<p><?= $list->date_fin ?></p>
								</div>
								<div class="col-lg-12">
									<div class="form-group">
										<label>Troubleshooter</label>
										<p><?= $list->nama ?> - <?= $list->nama_jabatan ?></p>
										<?php
										$score = $this->db->query('select sum(score) as total_score
                                                    from activity
                                                    join wo on activity.id_wo = wo.id_wo
                                                    left join job_subkategori on activity.id_jobsub = job_subkategori.id_jobsub
                                                    join karyawan on activity.id_karyawan = karyawan.id_karyawan
                                                    where wo.id_wo = "' . $list->id_wo . '"
                                                    and activity.finish_date IS NOT NULL')->row();
										?>
										<div class="progress">
											<?php if ($score->total_score >= 70) {
												$progress = "progress-bar-primary";
											} elseif ($score->total_score >= 50) {
												$progress = "progress-bar-success";
											} elseif ($score->total_score >= 20) {
												$progress = "progress-bar-warning";
											} else {
												$progress = "progress-bar-danger";
											}
											?>
											<div class="progress-bar <?= $progress ?>" role="progressbar" aria-valuenow="<?= $score->total_score ?>" aria-valuemin="0" aria-valuemax="100" style="min-width: 2em; width: <?= ($score->total_score > 100) ? 100 : $score->total_score ?>%;">
												<?= ($score->total_score) ? $score->total_score : 0 ?>%
											</div>
										</div>
									</div>
								</div>

								<div class="col-lg-12">
									<hr>
									<div class="form-group">
										<div class="rating-container">
											<div id="ratingStars<?= $list->id_wo ?>" class="rating-stars">
												<!-- Star icons will be added here dynamically -->
											</div>
											<span id="selectedRatingText<?= $list->id_wo ?>" class="selected-rating-text"></span>
										</div>

										<input type="hidden" name="rate" id="selectedRating<?= $list->id_wo ?>" required>
									</div>
									<div class="form-group">
										<label>Tell us your review here</label>
										<textarea class="form-control" rows="3" name="rate_review" placeholder=""></textarea>
									</div>
								</div>
							</div>
							<div class="modal-footer">
								<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
								<button type="submit" class="btn btn-primary">Save</button>
							</div>
						</div>
					</form>
				</div>
			</div>
			<!-- /.modal-content -->
		</div>

		<script>
			// Function to generate star icons and text dynamically
			function generateStarNav<?= $list->id_wo ?>() {
				var stars = '';
				for (var i = 1; i <= 5; i++) {
					stars += '<i class="fa fa-star" data-rating="' + i + '"></i>';
				}
				$('#ratingStars<?= $list->id_wo ?>').html(stars);
			}

			// Function to get rating text based on the selected rating
			function getRatingTextNav(rating) {
				switch (rating) {
					case 5:
						return 'Excellent';
					case 4:
						return 'Good';
					case 3:
						return 'Average';
					case 2:
						return 'Below Average';
					case 1:
						return 'Very Poor';
					default:
						return '';
				}
			}

			// Function to handle star clicks
			function handleStarClickNav<?= $list->id_wo ?>() {
				$('#nav .fa-star').on('click', function() {
					var selectedRating = $(this).data('rating');
					$('#selectedRating<?= $list->id_wo ?>').val(selectedRating);
					$('#selectedRatingText<?= $list->id_wo ?>').text(getRatingTextNav(selectedRating));
					// Highlight selected stars
					$('#nav .fa-star').removeClass('rated');
					$(this).prevAll().addBack().addClass('rated');
				});
			}

			// Document ready
			$(document).ready(function() {
				// Generate stars on page load
				generateStarNav<?= $list->id_wo ?>();

				// Handle star clicks
				handleStarClickNav<?= $list->id_wo ?>();
			});
		</script>
	<?php endforeach; ?>
<?php endif; ?>

<style>
	#nav .fa-star {
		font-size: 38px;
		color: #ccc;
		cursor: pointer;
		transition: color 0.1s;
	}

	#nav .fa-star.rated {
		color: #ffcc00;
		/* Highlighted star color */
	}

	#nav .rating-container {
		display: flex;
		align-items: center;
	}

	#nav .selected-rating-text {
		margin-left: 10px;
	}
</style>
