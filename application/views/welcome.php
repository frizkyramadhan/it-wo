    <script type="text/javascript">
        $(document).ready(function() {
            $.getJSON("welcome/unit_chart", function(result) {
                var chart = new CanvasJS.Chart("unit_chart", {
                    animationEnabled: true,
                    exportEnabled: true,
                    theme: "light1", // "light1", "light2", "dark1", "dark2"
                    data: [{
                        dataPoints: result,
                        //cursor: "pointer",
                        //click: onClick,
                    }]
                });
                chart.render();

                function onClick(e) {
                    window.open(e.dataPoint.link, '_blank');
                };
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $.getJSON("welcome/pro_chart", function(result) {
                var chart = new CanvasJS.Chart("pro_chart", {
                    animationEnabled: true,
                    exportEnabled: true,
                    theme: "light1", // "light1", "light2", "dark1", "dark2"
                    data: [{
                        type: "pie",
                        dataPoints: result,
                        //cursor: "pointer",
                        //click: onClick,
                    }]
                });
                chart.render();

                function onClick(e) {
                    window.open(e.dataPoint.link, '_blank');
                };
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $.getJSON("welcome/aging_chart", function(result) {
                var chart = new CanvasJS.Chart("aging_chart", {
                    animationEnabled: true,
                    exportEnabled: true,
                    theme: "light1", // "light1", "light2", "dark1", "dark2"
                    data: [{
                        type: "bar",
                        dataPoints: result,
                        cursor: "pointer",
                        click: onClick,
                    }]
                });
                chart.render();

                function onClick(e) {
                    window.open(e.dataPoint.link, '_blank');
                };
            });
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            $.getJSON("welcome/cat_chart", function(result) {
                var chart = new CanvasJS.Chart("cat_chart", {
                    animationEnabled: true,
                    exportEnabled: true,
                    theme: "light2", // "light1", "light2", "dark1", "dark2"
                    axisX: {
                        interval: 1
                    },
                    data: [{
                        type: "bar",
                        dataPoints: result
                    }]
                });
                chart.render();

                function onClick(e) {
                    window.open(e.dataPoint.link, '_blank');
                };
            });
        });
    </script>


    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Dashboard IT Work Order</h1>
                <p><b>Best Used</b> on <b>Google Chrome</b> and <b>Mozilla Firefox</b></p>
            </div>
            <div class="col-lg-12">
                <div class="panel panel-info" id="accordion">
                    <div class="panel-heading" data-toggle="collapse" data-parent="#accordion" href="#petunjuk">
                        <a data-toggle="collapse" data-parent="#accordion" href="#petunjuk" class="text-info">
                            <i class="fa fa-thumb-tack"></i> <b>Petunjuk Penggunaan:</b>
                        </a>
                    </div>
                    <div id="petunjuk" class="panel-collapse collapse">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <address>
                                        <p>
                                            1. Input data pada <b>Work Order > Add Work Order</b>, sesuai dengan permasalahan yang terjadi. Pastikan <b>memilih kategori dan subkategori</b> yang sesuai. Jika kategori dan subkategori tidak tersedia, silahkan menghubungi IT.<br>
                                            2. Kemudian <b>silahkan meminta persetujuan</b> dari Atasan yang dipilih pada waktu pembuatan WO<br>
                                            3. Setelah Work Order <b>diketahui dan disetujui</b> oleh pimpinan departemen dan IT Section Head, Work Order akan diproses.<br>
                                            4. Departemen IT akan memberikan komentar terkait WO tersebut yang dapat dilihat pada kolom <b>Comments</b> dan User akan mendapatkan email notifikasi.<br>
                                            5. Klik <b>Detail</b> pada WO yang berkaitan, berikan komentar/feedback pada kolom <b>Comments</b> mengenai pekerjaan yang telah dilakukan.<br>
                                            6. <b>Jika dirasa cukup</b> oleh User, User mengubah status WO menjadi <b>Finished</b> dan User tidak dapat memberi komentar kembali.<br>
                                            7. <b>Jika tidak ada komentar/feedback</b> dari User dalam 3 jam setelah IT memberikan keterangan di poin 4, maka IT berhak untuk menutup Work Order dan pekerjaan dianggap selesai.
                                        </p>
                                    </address>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="panel panel-warning" id="accordion">
                    <div class="panel-heading" data-toggle="collapse" data-parent="#accordion" href="#ketentuan">
                        <a data-toggle="collapse" data-parent="#accordion" href="#ketentuan" class="text-info">
                            <i class="fa fa-exclamation-circle"></i> <b>Ketentuan Persyaratan:</b>
                        </a>
                    </div>
                    <div id="ketentuan" class="panel-collapse collapse">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <address>
                                        <p>
                                            1. Penerbitan form Work Order <b>harus dengan persetujuan</b> atau sepengetahuan pimpinan departemen yang terkait.<br>
                                            2. Penerbit form Work Order <b>bertanggung jawab sepenuhnya</b> dengan hal dan akibat yang terjadi apabila dikemudian hari, isi dari form Work Order tersebut, diketahui tidak disetujui oleh masing-masing nama yang tertera pada kolom Approval.<br>
                                        </p>
                                    </address>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel panel-danger" id="accordion">
                    <div class="panel-heading" data-toggle="collapse" data-parent="#accordion" href="#whatsNew">
                        <a data-toggle="collapse" data-parent="#accordion" href="#whatsNew" class="text-info">
                            <i class="fa fa-rss"></i> <b>What's New!</b>
                        </a>
                    </div>
                    <div id="whatsNew" class="panel-collapse collapse">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <address>
                                        <strong>24 Juli 2026 :</strong>
                                        <ol>
                                            <li>Fitur baru <b>Zoom Meeting ID Availability</b> di Dashboard — user dapat mengecek ketersediaan Zoom Meeting ID (account 131, 132, 134) pada tanggal yang diinginkan sebelum mengajukan Work Order Zoom</li>
                                            <li>Pilih tanggal pada panel Zoom Meeting ID Availability, lalu klik <b>Check</b> untuk melihat status Available / Booked beserta jam penggunaan</li>
                                        </ol>
                                    </address>
                                    <address>
                                        <strong>13 September 2023 :</strong>
                                        <ol>
                                            <li>Tampilan Dashboard IT WO baru</li>
                                            <li>Score list activity di detail IT WO</li>
                                            <li>Progress per PIC (IT) di detail IT WO, sesuai jumlah score setiap PIC</li>
                                            <li>Keterangan "Finished By" di detail IT WO, tinggal arahkan cursor ke status Finish, akan muncul keterangan "by: [nama]"</li>
                                        </ol>
                                    </address>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <?php $this->load->view('zoom/availability_widget', array(
                    'zoom_date' => isset($zoom_date) ? $zoom_date : date('Y-m-d'),
                    'zoom_availability' => isset($zoom_availability) ? $zoom_availability : array(),
                    'zoom_form_action' => isset($zoom_form_action) ? $zoom_form_action : site_url('welcome'),
                    'zoom_show_wo' => false,
                )); ?>
            </div>
            <?php if ($pengguna->level == "Super User" || $pengguna->level == "Ultimate User") : ?>
                <div class="col-lg-12">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <i class="fa fa-check-square-o"></i>
                            <b>User Approval</b>
                        </div>
                        <!-- /.panel-heading -->
                        <div class="panel-body">
                            <div class="table-responsive">
                                <table class="table table-border">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="10%">WO Number</th>
                                            <th width="15%">Name</th>
                                            <th width="40%">Issue</th>
                                            <th width="5%">Status</th>
                                            <th width="15%">
                                                <div align='center'>Action</div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <?php if ($wo_ack == array()) : ?>
                                                <td colspan="6" class="text-center">You don't have Work Order to be approved.</>
                                                <?php else : ?>
                                                    <?php $i = 1; ?>
                                                    <?php foreach ($wo_ack as $row) : ?>
                                                <td><?php echo $i++; ?></td>
                                                <td><a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a></td>
                                                <td><?php echo $row->name; ?></td>
                                                <td><textarea cols="50" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                                <td><?php echo $row->app_status_l1; ?></td>
                                                <td>
                                                    <div align='center'><?php echo anchor('wo/approve/' . $row->id_wo, 'Approve', array('class' => 'btn btn-outline btn-success btn-xs', 'onclick' => "return confirm('Are you sure want to approve this WO?')")) . ' ' . anchor('wo/disapprove/' . $row->id_wo, 'Disapprove', array('class' => 'btn btn-outline btn-danger btn-xs', 'onclick' => "return confirm('Are you sure want to disapprove this WO?')")); ?></div>
                                                </td>
                                        </tr>
                                    <?php endforeach ?>
                                <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <!-- /.panel-body -->
                        <!-- /.panel-footer -->
                    </div>
                    <!-- /.panel .chat-panel -->
                </div>
            <?php endif; ?>

            <div class="col-lg-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <i class="fa fa-cog"></i>
                        <b>IT WO Progress</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <?php if ($wo_open_by_id == array()) : ?>
                            <p>You don't have Work Order to be done.</p>
                            <hr>
                        <?php else : ?>
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed">
                                    <?php $i = 1; ?>
                                    <?php foreach ($wo_open_by_id as $row) : ?>
                                        <thead>
                                            <tr class="info">
                                                <th width="5%">No</th>
                                                <th width="10%">WO Number</th>
                                                <th width="15%">Name</th>
                                                <th width="35%">Issue</th>
                                                <th>
                                                    <div align='center'>Status</div>
                                                </th>
                                                <th>
                                                    <div align='center'>Duration</div>
                                                </th>
                                                <th width="15%" class="text-center">Troubleshooter</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a></td>
                                                <td><?php echo $row->name; ?></td>
                                                <td><textarea cols="50" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                                <td>
                                                    <div align='center'>
                                                        <?php
                                                        if ($row->app_status_l1 == 'Waiting') {
                                                            echo 'Waiting Approval';
                                                        } elseif ($row->app_status_l1 == 'Approved' && $row->app_status_l2 == 'Waiting') {
                                                            echo 'Waiting Approval from IT Department';
                                                        } elseif ($row->status == 'Process') {
                                                            echo 'On Process';
                                                        }; ?>
                                                    </div>
                                                </td>
                                                <?php
                                                $datel2 = new DateTime($row->date);
                                                $today = new DateTime("today");
                                                $interval = $datel2->diff($today);
                                                $title = $interval->y . " years, " . $interval->m . " months, " . $interval->d . " days ";
                                                ?>
                                                <td class="text-right 
                                                        <?php
                                                        if ($interval->days < 31) {
                                                            echo "text-success";
                                                        } else {
                                                            echo "text-danger";
                                                        } ?>
                                                            ">
                                                    <p title="<?= $title ?>"><?= $interval->days . ' days'; ?></p>
                                                </td>
                                                <td>
                                                    <div align='center'>
                                                        <?php echo $row->nama; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                            $score = $this->db->query('select sum(score) as total_score
                                                    from activity
                                                    join wo on activity.id_wo = wo.id_wo
                                                    left join job_subkategori on activity.id_jobsub = job_subkategori.id_jobsub
                                                    join karyawan on activity.id_karyawan = karyawan.id_karyawan
                                                    where wo.id_wo = "' . $row->id_wo . '"
                                                    and activity.finish_date IS NOT NULL')->row();
                                            ?>
                                            <tr>
                                                <td colspan="7">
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
                                                </td>
                                            </tr>
                                        </tbody>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-12">
                <div class="panel panel-green">
                    <div class="panel-heading">
                        <i class="fa fa-star-o"></i>
                        <b>Your Rating</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <?php if ($wo_rate_by_id == array()) : ?>
                            <p>You don't have Work Order to be rated.</p>
                            <hr>
                        <?php else : ?>
                            <div class="table-responsive">
                                <table class="table table-hover table-condensed">
                                    <thead>
                                        <tr class="info">
                                            <th width="5%">No</th>
                                            <th width="10%">WO Number</th>
                                            <th width="15%">Name</th>
                                            <th width="35%">Issue</th>
                                            <th>
                                                <div align='center'>Posting Date</div>
                                            </th>
                                            <th>
                                                <div align='center'>Finish Date</div>
                                            </th>
                                            <th>
                                                <div align='center'>Action</div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <?php $i = 1; ?>
                                    <?php foreach ($wo_rate_by_id as $row) : ?>
                                        <tbody>
                                            <tr>
                                                <td><?php echo $i++; ?></td>
                                                <td><a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a></td>
                                                <td><?php echo $row->name; ?></td>
                                                <td><textarea cols="50" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                                <td>
                                                    <div class='text-center'>
                                                        <?= $row->date ?>
                                                        <?= $row->time ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class='text-center'>
                                                        <?= $row->date_fin ?>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class='text-center'>
                                                        <button class="btn btn-success" data-toggle="modal" data-target="#rateDetail<?php echo $row->id_wo ?>">Rate</button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    <?php endforeach; ?>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>

            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i> Project
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div id="pro_chart" style="width: 100%; height: 400px;"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
        </div>
        <!-- /.row -->

        <?php foreach ($wo_rate_by_id as $row) : ?>
            <div class="modal fade" id="rateDetail<?php echo $row->id_wo ?>" tabindex="-1" role="dialog" aria-labelledby="rateLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                            <h4 class="modal-title">Your Rating</h4>
                        </div>
                        <form role="form" action="<?= base_url(); ?>wo/rating/<?php echo $row->id_wo; ?>" method="post">
                            <div class="modal-body">
                                <div class="row">
                                    <input name="id_wo" class="form-control" type="hidden" value="<?php echo $row->id_wo; ?>" />
                                    <div class="col-lg-8">
                                        <p class="lead text-success"><?= $row->no_wo ?></p>
                                        <div class="well well-sm">
                                            <p><?php echo $row->issue; ?></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Posting Date</label>
                                        <p><?= $row->date ?> <?= $row->time ?></p>
                                        <label>Finish Date</label>
                                        <p><?= $row->date_fin ?></p>
                                    </div>
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>Troubleshooter</label>
                                            <p><?= $row->nama ?> - <?= $row->nama_jabatan ?></p>
                                            <?php
                                            $score = $this->db->query('select sum(score) as total_score
                                                    from activity
                                                    join wo on activity.id_wo = wo.id_wo
                                                    left join job_subkategori on activity.id_jobsub = job_subkategori.id_jobsub
                                                    join karyawan on activity.id_karyawan = karyawan.id_karyawan
                                                    where wo.id_wo = "' . $row->id_wo . '"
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
                                                <div id="ratingStars<?= $row->id_wo ?>" class="rating-stars">
                                                    <!-- Star icons will be added here dynamically -->
                                                </div>
                                                <span id="selectedRatingText<?= $row->id_wo ?>" class="selected-rating-text"></span>
                                            </div>

                                            <input type="hidden" name="rate" id="selectedRating<?= $row->id_wo ?>" required>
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
        <?php endforeach; ?>

    </div>
    <!-- /#page-wrapper -->
    <?php foreach ($wo_rate_by_id as $row) : ?>
        <script>
            // Function to generate star icons and text dynamically
            function generateStars<?= $row->id_wo ?>() {
                var stars = '';
                for (var i = 1; i <= 5; i++) {
                    stars += '<i class="fa fa-star" data-rating="' + i + '"></i>';
                }
                $('#ratingStars<?= $row->id_wo ?>').html(stars);
            }

            // Function to get rating text based on the selected rating
            function getRatingText(rating) {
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
            function handleStarClick<?= $row->id_wo ?>() {
                $('.fa-star').on('click', function() {
                    var selectedRating = $(this).data('rating');
                    $('#selectedRating<?= $row->id_wo ?>').val(selectedRating);
                    $('#selectedRatingText<?= $row->id_wo ?>').text(getRatingText(selectedRating));
                    // Highlight selected stars
                    $('.fa-star').removeClass('rated');
                    $(this).prevAll().addBack().addClass('rated');
                });
            }

            // Document ready
            $(document).ready(function() {
                // Generate stars on page load
                generateStars<?= $row->id_wo ?>();

                // Handle star clicks
                handleStarClick<?= $row->id_wo ?>();
            });
        </script>
    <?php endforeach ?>

    <style>
        .fa-star {
            font-size: 38px;
            color: #ccc;
            cursor: pointer;
            transition: color 0.1s;
        }

        .fa-star.rated {
            color: #ffcc00;
            /* Highlighted star color */
        }

        .rating-container {
            display: flex;
            align-items: center;
        }

        .selected-rating-text {
            margin-left: 10px;
        }
    </style>
