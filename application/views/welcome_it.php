    <style>
        #backButton {
            border-radius: 4 px;
            padding: 8 px;
            border: none;
            font-size: 16 px;
            background-color: #2eacd1;
            color: white;
            position: absolute;
            top: 55px;
            right: 30px;
            cursor: pointer;
        }

        .invisible {
            display: none;
        }

        /* table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        } */
    </style>

    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">Dashboard IT Work Order (IT)</h1>
                <div class="panel panel-info" id="accordion">
                    <div class="panel-heading" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne" class="text-info">
                            <i class="fa fa-rss"></i> <b>What's New!</b>
                        </a>
                    </div>
                    <div id="collapseOne" class="panel-collapse collapse">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <address>
                                        <strong>24 Juli 2026 :</strong>
                                        <ol>
                                            <li>Menu <b>Zoom Recap</b> untuk Admin — rekap penggunaan Zoom Meeting per tanggal, referensi Meeting ID, dan export Excel</li>
                                            <li>Panel <b>Zoom Meeting ID Availability</b> di Dashboard untuk cek ketersediaan account 131 / 132 / 134</li>
                                        </ol>
                                    </address>
                                    <address>
                                        <strong>14 Oktober 2023 :</strong>
                                        <ol>
                                            <li>Di halaman IT Dashboard, Top 5 Activity diubah menjadi Process IT WO per Troubleshooter</li>
                                            <li>Notifikasi email setiap ada penugasan (IT Assignment) dari IT Superintendent</li>
                                        </ol>
                                    </address>
                                    <address>
                                        <strong>13 September 2023 :</strong>
                                        <ol>
                                            <li>Score list activity di detail IT WO</li>
                                            <li>Progress per PIC di detail IT WO, sesuai jumlah score setiap PIC</li>
                                            <li>Tombol "Take This Job" muncul di detail IT WO jika belum ada yang ambil</li>
                                            <li>Keterangan "Finished By" di detail IT WO, tinggal arahkan cursor ke status Finish, nanti muncul keterangan "by: [nama]"</li>
                                        </ol>
                                    </address>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php $this->load->view('zoom/availability_widget', array(
                    'zoom_date' => isset($zoom_date) ? $zoom_date : date('Y-m-d'),
                    'zoom_availability' => isset($zoom_availability) ? $zoom_availability : array(),
                    'zoom_form_action' => isset($zoom_form_action) ? $zoom_form_action : site_url('welcome'),
                    'zoom_show_wo' => true,
                )); ?>
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-warning">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Waiting IT WO by Subcategory</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <th>Category</th>
                                    <th>Sub Category</th>
                                    <th>Qty</th>
                                </tr>
                                <?php if (empty($waitings)) : ?>
                                    <tr>
                                        <td colspan="3">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($waitings as $waiting) : ?>
                                    <tr>
                                        <td><?= $waiting->kategori ?></td>
                                        <td><?= $waiting->subkategori ?></td>
                                        <td><a href="<?= base_url('welcome/waiting_wo/' . $waiting->id_subkat) ?>"><?= $waiting->count ?></a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-success">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO by Subcategory</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <th>Category</th>
                                    <th>Sub Category</th>
                                    <th>Qty</th>
                                </tr>
                                <?php if (empty($processes)) : ?>
                                    <tr>
                                        <td colspan="3">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($processes as $process) : ?>
                                    <tr>
                                        <td><?= $process->kategori ?></td>
                                        <td><?= $process->subkategori ?></td>
                                        <td><a href="<?= base_url('welcome/process_wo/' . $process->id_subkat) ?>"><?= $process->count ?></a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>

            <div class="col-lg-6">
                <div class="chat-panel panel panel-primary">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO (<?= $count_eko ?>) - Eko</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <!-- <th width="5%">#</th> -->
                                    <th>WO No</th>
                                    <th>Requestor</th>
                                    <th>Issue</th>
                                    <th>Activity</th>
                                </tr>
                                <?php if (empty($act_eko)) : ?>
                                    <tr>
                                        <td colspan="4">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($act_eko as $row) : ?>
                                    <?php $i = 1; ?>
                                    <td>
                                        <a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a>
                                    </td>
                                    <td><?php echo $row->name; ?></td>
                                    <td><textarea cols="22" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                    <td><?php echo $row->last_act; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-green">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO (<?= $count_hendik ?>) - Hendik</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <!-- <th width="5%">#</th> -->
                                    <th>WO No</th>
                                    <th>Requestor</th>
                                    <th>Issue</th>
                                    <th>Activity</th>
                                </tr>
                                <tr>
                                    <?php if (empty($act_hendik)) : ?>
                                <tr>
                                    <td colspan="4">
                                        <div align="center">No Activity</div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($act_hendik as $row) : ?>
                                <?php $i = 1; ?>
                                <td>
                                    <a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a>
                                </td>
                                <td><?php echo $row->name; ?></td>
                                <td><textarea cols="22" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                <td><?php echo $row->last_act; ?></td>
                                </tr>
                            <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-yellow">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO (<?= $count_yanto ?>) - Suyanto</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <!-- <th width="5%">#</th> -->
                                    <th>WO No</th>
                                    <th>Requestor</th>
                                    <th>Issue</th>
                                    <th>Activity</th>
                                </tr>
                                <?php if (empty($act_yanto)) : ?>
                                    <tr>
                                        <td colspan="4">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($act_yanto as $row) : ?>
                                    <?php $i = 1; ?>
                                    <td>
                                        <a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a>
                                    </td>
                                    <td><?php echo $row->name; ?></td>
                                    <td><textarea cols="22" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                    <td><?php echo $row->last_act; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-red">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO (<?= $count_frizky ?>) - Frizky</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <!-- <th width="5%">#</th> -->
                                    <th>WO No</th>
                                    <th>Requestor</th>
                                    <th>Issue</th>
                                    <th>Activity</th>
                                </tr>
                                <?php if (empty($act_frizky)) : ?>
                                    <tr>
                                        <td colspan="4">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($act_frizky as $row) : ?>
                                    <?php $i = 1; ?>
                                    <td>
                                        <a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a>
                                    </td>
                                    <td><?php echo $row->name; ?></td>
                                    <td><textarea cols="22" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                    <td><?php echo $row->last_act; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-info">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO (<?= $count_fariz ?>) - Fariz</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <!-- <th width="5%">#</th> -->
                                    <th>WO No</th>
                                    <th>Requestor</th>
                                    <th>Issue</th>
                                    <th>Activity</th>
                                </tr>
                                <?php if (empty($act_fariz)) : ?>
                                    <tr>
                                        <td colspan="4">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($act_fariz as $row) : ?>
                                    <?php $i = 1; ?>
                                    <td>
                                        <a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a>
                                    </td>
                                    <td><?php echo $row->name; ?></td>
                                    <td><textarea cols="22" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                    <td><?php echo $row->last_act; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-success">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO (<?= $count_fadhlan ?>) - Fadhlan</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <!-- <th width="5%">#</th> -->
                                    <th>WO No</th>
                                    <th>Requestor</th>
                                    <th>Issue</th>
                                    <th>Activity</th>
                                </tr>
                                <?php if (empty($act_fadhlan)) : ?>
                                    <tr>
                                        <td colspan="4">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($act_fadhlan as $row) : ?>
                                    <?php $i = 1; ?>
                                    <td>
                                        <a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a>
                                    </td>
                                    <td><?php echo $row->name; ?></td>
                                    <td><textarea cols="22" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                    <td><?php echo $row->last_act; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-danger">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO (<?= $count_nabila ?>) - Nabila</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <!-- <th width="5%">#</th> -->
                                    <th>WO No</th>
                                    <th>Requestor</th>
                                    <th>Issue</th>
                                    <th>Activity</th>
                                </tr>
                                <?php if (empty($act_nabila)) : ?>
                                    <tr>
                                        <td colspan="4">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($act_nabila as $row) : ?>
                                    <?php $i = 1; ?>
                                    <td>
                                        <a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a>
                                    </td>
                                    <td><?php echo $row->name; ?></td>
                                    <td><textarea cols="22" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                    <td><?php echo $row->last_act; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <div class="col-lg-6">
                <div class="chat-panel panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i>
                        <b>Process IT WO (<?= $count_rachman ?>) - Rachman</b>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <ul class="chat">
                            <table class="table table-striped table-bordered table-compact table-hover">
                                <tr>
                                    <!-- <th width="5%">#</th> -->
                                    <th>WO No</th>
                                    <th>Requestor</th>
                                    <th>Issue</th>
                                    <th>Activity</th>
                                </tr>
                                <?php if (empty($act_rachman)) : ?>
                                    <tr>
                                        <td colspan="4">
                                            <div align="center">No Activity</div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <?php foreach ($act_rachman as $row) : ?>
                                    <?php $i = 1; ?>
                                    <td>
                                        <a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a>
                                    </td>
                                    <td><?php echo $row->name; ?></td>
                                    <td><textarea cols="22" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                                    <td><?php echo $row->last_act; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        </ul>
                    </div>
                    <!-- /.panel-body -->
                    <!-- /.panel-footer -->
                </div>
                <!-- /.panel .chat-panel -->
            </div>
            <!-- /.col-lg-12 -->
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i> IT Assignment
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>From</label>
                                    <input id="startDateIt" class="form-control" type="date" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>To</label>
                                    <input id="endDateIt" class="form-control" type="date" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <br>
                                    <button id="resetButtonIt" name="reset" class="btn btn-flat">Reset</button>
                                    <button id="filterButtonIt" name="filter" class="btn btn-primary btn-flat">
                                        <i class="fa fa-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="it_chart" style="width: 100%; height: 400px;"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>

            <div class="col-lg-7">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i> Categories
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>From</label>
                                    <input id="startDateCat" class="form-control" type="date" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>To</label>
                                    <input id="endDateCat" class="form-control" type="date" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <br>
                                    <button id="resetButtonCat" name="reset" class="btn btn-flat">Reset</button>
                                    <button id="filterButtonCat" name="filter" class="btn btn-primary btn-flat">
                                        <i class="fa fa-search"></i> Filter
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="cat_chart" style="height: 400px; width: 100%;"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i> Project
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>From</label>
                                    <input id="startDatePro" class="form-control" type="date" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>To</label>
                                    <input id="endDatePro" class="form-control" type="date" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <br>
                                    <button id="resetButtonPro" name="reset" class="btn btn-flat">Reset</button>
                                    <button id="filterButtonPro" name="filter" class="btn btn-primary btn-flat">
                                        <i class="fa fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div id="pro_chart" style="width: 100%; height: 400px;"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <i class="fa fa-bar-chart-o fa-fw"></i> Aging
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>From</label>
                                    <input id="startDateAgi" class="form-control" type="date" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label>To</label>
                                    <input id="endDateAgi" class="form-control" type="date" />
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <br>
                                    <button id="resetButtonAgi" name="reset" class="btn btn-flat">Reset</button>
                                    <button id="filterButtonAgi" name="filter" class="btn btn-primary btn-flat">
                                        <i class="fa fa-search"></i>
                                        Filter</button>
                                </div>
                            </div>
                        </div>
                        <div id="aging_chart" style="width: 100%; height: 400px;"></div>
                    </div>
                    <!-- /.panel-body -->
                </div>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /#page-wrapper -->
    <script type="text/javascript">
        $(document).ready(function() {
            // Fungsi untuk mengambil data berdasarkan tanggal yang dipilih
            function getData(startDate, endDate) {
                $.getJSON("welcome/it_chart", {
                    startDate: startDate,
                    endDate: endDate
                }, function(result) {
                    var chart = new CanvasJS.Chart("it_chart", {
                        animationEnabled: true,
                        exportEnabled: true,
                        theme: "light1",
                        data: [{
                            type: "bar",
                            dataPoints: result,
                            cursor: "pointer",
                            click: onClick,
                        }]
                    });
                    chart.render();
                });
            }

            // Event handler untuk tombol filter
            $("#filterButtonIt").click(function() {
                var startDate = $("#startDateIt").val();
                var endDate = $("#endDateIt").val();
                // Panggil fungsi getData dengan tanggal yang dipilih
                getData(startDate, endDate);
            });

            // Event handler untuk tombol reset
            $("#resetButtonIt").click(function() {
                // Panggil fungsi getData tanpa tanggal (mengembalikan ke keadaan awal)
                getData("", "");
                // Atur ulang input tanggal
                $("#startDateIt").val("");
                $("#endDateIt").val("");
            });

            function onClick(e) {
                window.open(e.dataPoint.link, '_blank');
            }
            // Panggil fungsi getData tanpa tanggal saat halaman dimuat pertama kali
            getData("", "");
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            function getData(startDate, endDate) {
                $.getJSON("welcome/cat_chart", {
                    startDate: startDate,
                    endDate: endDate
                }, function(result) {
                    var chart = new CanvasJS.Chart("cat_chart", {
                        animationEnabled: true,
                        exportEnabled: true,
                        theme: "light2",
                        axisX: {
                            interval: 1
                        },
                        data: [{
                            type: "bar",
                            dataPoints: result
                        }]
                    });
                    chart.render();
                });
            }
            // Event handler untuk tombol filter
            $("#filterButtonCat").click(function() {
                var startDate = $("#startDateCat").val();
                var endDate = $("#endDateCat").val();
                getData(startDate, endDate);
            })

            // Event handler untuk tombol reset
            $("#resetButtonCat").click(function() {
                getData("", "");
                $("#startDateCat").val("");
                $("#endDateCat").val("");
            })

            function onClick(e) {
                window.open(e.dataPoint.link, '_blank');
            };

            getData("", "");
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            function getData(startDate, endDate) {
                $.getJSON("welcome/pro_chart", {
                    startDate: startDate,
                    endDate: endDate
                }, function(result) {
                    var chart = new CanvasJS.Chart("pro_chart", {
                        animationEnabled: true,
                        exportEnabled: true,
                        showInLegend: true,
                        theme: "light1", // "light1", "light2", "dark1", "dark2"
                        data: [{
                            type: "pie",
                            dataPoints: result,
                            //cursor: "pointer",
                            //click: onClick,
                        }]
                    });
                    chart.render();
                });
            }

            // Event handler untuk tombol filter
            $("#filterButtonPro").click(function() {
                var startDate = $("#startDatePro").val();
                var endDate = $("#endDatePro").val();
                // Panggil fungsi getData dengan tanggal yang dipilih
                getData(startDate, endDate);
            });

            // Event handler untuk tombol reset
            $("#resetButtonPro").click(function() {
                // Panggil fungsi getData tanpa tanggal (mengembalikan ke keadaan awal)
                getData("", "");
                // Atur ulang input tanggal
                $("#startDatePro").val("");
                $("#endDatePro").val("");
            });

            function onClick(e) {
                window.open(e.dataPoint.link, '_blank');
            };

            getData("", "");
        });
    </script>
    <script type="text/javascript">
        $(document).ready(function() {
            function getData(startDate, endDate) {
                $.getJSON("welcome/aging_chart", {
                    startDate: startDate,
                    endDate: endDate
                }, function(result) {
                    var chart = new CanvasJS.Chart("aging_chart", {
                        animationEnabled: true,
                        exportEnabled: true,
                        theme: "light2", // "light1", "light2", "dark1", "dark2"
                        axisX: {
                            interval: 1
                        },
                        data: [{
                            type: "bar",
                            dataPoints: result,

                            cursor: "pointer",
                            click: onClick,
                        }]
                    });
                    chart.render();
                });
            }

            // Event handler untuk tombol filter
            $("#filterButtonAgi").click(function() {
                var startDate = $("#startDateAgi").val();
                var endDate = $("#endDateAgi").val();
                // Panggil fungsi getData dengan tanggal yang dipilih
                getData(startDate, endDate);
            });

            // Event handler untuk tombol reset
            $("#resetButtonAgi").click(function() {
                // Panggil fungsi getData tanpa tanggal (mengembalikan ke keadaan awal)
                getData("", "");
                // Atur ulang input tanggal
                $("#startDateAgi").val("");
                $("#endDateAgi").val("");
            });

            function onClick(e) {
                window.open(e.dataPoint.link, '_blank');
            };

            getData("", "");
        });
    </script>