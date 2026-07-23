<?php
$nik = $this->session->userdata('nik');
$data_pengguna = $this->login_m->dataPengguna($nik);
?>
<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><?= $subtitle; ?> </h1>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <a href="<?= base_url('wo') ?>" class="btn btn-primary"><i class="fa fa-arrow-circle-o-left"></i> Back</a>
    <span style="float: right">
        <a href="<?= base_url('wo/spk/' . $cust_detail->id_wo) ?>" class="btn btn-warning" target="_blank"><i class="fa fa-file-text"></i> SPK</a>
        <a href="<?= base_url('wo/report/' . $cust_detail->id_wo) ?>" class="btn btn-primary" target="_blank"><i class="fa fa-print"></i> Print</a>
        <?php if ($cust_detail->status == "Process") : ?>
            &nbsp; | &nbsp;
            <a href="<?= base_url('wo/finished/' . $cust_detail->id_wo) ?>" class="btn btn-success" onclick="return checkAndFinishWO()"><i class="fa fa-check-circle"></i> Finish</a>
        <?php endif; ?>
        <?php if ($level == "Admin") : ?>
            <?php if ($cust_detail->status != "Finished" and $cust_detail->status != "Canceled") : ?>
                &nbsp; | &nbsp;
                <a href="<?= base_url('wo/canceled/' . $cust_detail->id_wo) ?>" class="btn btn-danger" onclick="return confirm('Are you sure want to cancel and close this WO?')"><i class="fa fa-times-circle"></i> Cancel</a>
            <?php endif; ?>
        <?php endif; ?>
        <?php if ($cust_detail->app_status_l2 == "Waiting") : ?>
            &nbsp; | &nbsp;
            <a href="<?= base_url('wo/edit/' . $cust_detail->id_wo) ?>" class="btn btn-info"><i class="fa fa-edit"></i> Edit</a>
        <?php endif; ?>
    </span>
    <br><br>
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div id="ratingStars" class="panel-heading">
                    Work Order No. <b><?= $cust_detail->no_wo; ?></b> | Date: <b><?= $cust_detail->date; ?> <?= $cust_detail->time; ?></b> |
                    <?php if ($cust_detail->rate == 0) {
                        echo $cust_detail->rate_status;
                    } else {
                    ?>
                        <?php
                        for ($i = 1; $i <= 5; $i++) {
                            if ($i <= $cust_detail->rate) {
                                echo '<i class="fa fa-star rated"></i>';
                            } else {
                                echo '<i class="fa fa-star"></i>';
                            }
                        }
                        ?>
                        <span>
                            <?php if ($cust_detail->rate == 1) {
                                echo 'Very Poor';
                            } else if ($cust_detail->rate == 2) {
                                echo 'Below Average';
                            } else if ($cust_detail->rate == 3) {
                                echo 'Average';
                            } else if ($cust_detail->rate == 4) {
                                echo 'Good';
                            } else if ($cust_detail->rate == 5) {
                                echo 'Excellent';
                            }
                            ?>
                        </span>
                    <?php
                    }
                    ?>
                </div>
                <?php //print_r($cust_detail); 
                ?>
                <?php //print_r($id_karyawan); 
                ?>
                <?php //print_r($ack_detail); 
                ?>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="panel panel-info">
                                <div class="panel-heading">
                                    <b>Status</b>
                                </div>
                                <div class="table-responsive">
                                    <table class="table">
                                        <tr>
                                            <td>Acknowledge Status</td>
                                            <td>:</td>
                                            <td>
                                                <div align="center">
                                                    <?php if ($cust_detail->app_status_l1 == "Waiting") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/waiting.png" width="125" height="60" />
                                                        <?php if ($data_pengguna->id_karyawan == $cust_detail->acknowledge) : ?>
                                                            <div align='center'><?= anchor('wo/approve/' . $cust_detail->id_wo, 'Approve', array('class' => 'btn btn-outline btn-success btn-xs', 'onclick' => "return confirm('Are you sure want to approve this WO?')")) . ' ' . anchor('wo/disapprove/' . $cust_detail->id_wo, 'Disapprove', array('class' => 'btn btn-outline btn-danger btn-xs', 'onclick' => "return confirm('Are you sure want to disapprove this WO?')")); ?></div>
                                                        <?php endif; ?>
                                                    <?php elseif ($cust_detail->app_status_l1 == "Approved") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/approved.png" width="125" height="60" />
                                                    <?php elseif ($cust_detail->app_status_l1 == "Disapproved") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/disapproved.png" width="125" height="60" />
                                                    <?php endif; ?>
                                                    <br>
                                                    <b><?= $cust_detail->date_app_l1; ?></b>
                                                </div>
                                            </td>
                                            <td>Approve Status</td>
                                            <td>:</td>
                                            <td>
                                                <div align="center">
                                                    <?php if ($cust_detail->app_status_l2 == "Waiting") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/waiting.png" width="125" height="60" />
                                                        <?php if ($data_pengguna->nik == "10917") : ?>
                                                            <div align='center'><?= anchor('wo/admin_approve/' . $cust_detail->id_wo, 'Approve', array('class' => 'btn btn-outline btn-success btn-xs', 'onclick' => "return confirm('Are you sure want to approve and process this WO?')")) . ' ' . anchor('wo/admin_disapprove/' . $cust_detail->id_wo, 'Disapprove', array('class' => 'btn btn-outline btn-danger btn-xs', 'onclick' => "return confirm('Are you sure want to disapprove this WO?')")); ?></div>
                                                        <?php endif; ?>
                                                    <?php elseif ($cust_detail->app_status_l2 == "Approved") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/approved.png" width="125" height="60" />
                                                    <?php elseif ($cust_detail->app_status_l2 == "Disapproved") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/disapproved.png" width="125" height="60" />
                                                    <?php endif; ?>
                                                    <br>
                                                    <b><?= $cust_detail->date_app_l2; ?></b>
                                                </div>
                                            </td>
                                            <td>WO Status</td>
                                            <td>:</td>
                                            <td>
                                                <div align="center">
                                                    <?php if ($cust_detail->status == "Waiting") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/waiting.png" width="125" height="60" />
                                                    <?php elseif ($cust_detail->status == "Process") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/process.png" width="125" height="60" />
                                                    <?php elseif ($cust_detail->status == "Finished") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/finished.png" width="125" height="60" title="by: <?= $cust_detail->finished_by; ?>" />
                                                    <?php elseif ($cust_detail->status == "Canceled") : ?>
                                                        <img src="<?= base_url(); ?>assets/images/canceled.png" width="125" height="60" />
                                                    <?php endif; ?>
                                                    <br>
                                                    <b><?php if ($cust_detail->status == "Process") {
                                                            echo $cust_detail->date_process;
                                                        } else {
                                                            echo $cust_detail->date_fin;
                                                        }
                                                        ?></b>
                                                </div>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="panel panel-primary">
                                <div class="panel-heading">
                                    <i class="fa fa-user fa-fw"></i>
                                    <b>Customer Detail</b>
                                </div>
                                <div class="form-group">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tr>
                                                <td width="25%">NIK</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->nik; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Name</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->name; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Position</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->nama_jabatan; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Department</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->nama_dept; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Project</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->kode_project; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Email</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->cp; ?></td>
                                            </tr>
                                            <tr>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                                <td>&nbsp;</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="panel panel-yellow">
                                <div class="panel-heading">
                                    <i class="fa fa-cog fa-fw"></i>
                                    <b>Work Order Detail</b>
                                </div>
                                <div class="form-group">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <tr>
                                                <td>WO Project</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->place; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Asset</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->asset; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Category</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->kategori; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Sub Category</td>
                                                <td>:</td>
                                                <td>
                                                    <?= $cust_detail->subkategori; ?>
                                                    <span style="float: right">
                                                        <?php if ($cust_detail->id_perbekalan) : ?>
                                                            <button id="asset-button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#assetDetail" onclick="getAssetByID(<?= $cust_detail->id_perbekalan ?>)">
                                                                <b>Asset Detail</b>
                                                            </button>
                                                        <?php endif; ?>
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>Issues</td>
                                                <td>:</td>
                                                <td><textarea cols="45" rows="3" disabled><?= $cust_detail->issue; ?></textarea></td>
                                            </tr>
                                            <tr>
                                                <td>Acknowledge by</td>
                                                <td>:</td>
                                                <td><?= $ack_detail['nama']; ?></td>
                                            </tr>
                                            <tr>
                                                <td>Email Reference</td>
                                                <td>:</td>
                                                <td><?= $cust_detail->email_ref; ?></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- modal asset detail -->
                        <div class="modal fade" id="assetDetail" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                        <h4 class="modal-title" id="myModalLabel">Asset Detail</h4>
                                    </div>
                                    <div class="modal-body">
                                        <div id="asset-detail" class="row">

                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- /.modal-content -->

                        <div class="col-lg-12"></div>
                        <div class="col-lg-6">
                            <div class="panel panel-green">
                                <div class="panel-heading">
                                    <i class="fa fa-user fa-fw"></i>
                                    <b>Troubleshooter Detail</b>
                                </div>
                                <table class="table">
                                    <tr>
                                        <td>Name</td>
                                        <td>:</td>
                                        <td><?php if ($data_pengguna->level == 'Admin') : ?>
                                                <?php if ($trob_detail['nama'] == 'Administrator') : ?>
                                                    <?= anchor('wo/processBy/' . $cust_detail->id_wo, 'Take this Job', array('class' => 'btn btn-outline btn-success', 'onclick' => "return confirm('Are you sure want to process this WO?')")); ?>
                                                <?php else : ?>
                                                    <?= $trob_detail['nama']; ?>
                                                <?php endif; ?>
                                            <?php else : ?>
                                                <?= $trob_detail['nama']; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Position</td>
                                        <td>:</td>
                                        <td>
                                            <?php if ($data_pengguna->level == 'Admin') : ?>
                                                <?php if ($trob_detail['nama'] != 'Administrator') : ?>
                                                    <?= $trob_detail['nama_jabatan']; ?>
                                                <?php endif; ?>
                                            <?php else : ?>
                                                <?= $trob_detail['nama_jabatan']; ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <!-- <tr>
                                            <td>Description</td>
                                            <td>:</td>
                                            <td><?php //echo $cust_detail->desc; 
                                                ?></td>
                                        </tr> -->
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="panel panel-red">
                                <div class="panel-heading">
                                    <i class="fa fa-file fa-fw"></i>
                                    <b>Supporting Document</b>
                                </div>
                                <table class="table">
                                    <tr>
                                        <td rowspan="1">
                                            <?php if (empty($cust_detail->ba_kerusakan)) : ?>
                                                <div align="center">No Data Available</div>
                                            <?php else : ?>
                                                <div align="left">
                                                    <ul>
                                                        <li>
                                                            <a href="<?= base_url(); ?>assets/images/upload/<?= $cust_detail->ba_kerusakan ?>" target="_blank"><?= $cust_detail->ba_kerusakan ?></a> <?= anchor('wo/delete_file/' . $cust_detail->id_wo, 'Delete', array('class' => 'btn btn-danger btn-outline btn-xs', 'onclick' => "return confirm('Are you sure want to delete this damage report?')")); ?>
                                                        </li>
                                                    </ul>
                                                </div>
                                            <?php endif; ?>
                                            <br>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-lg-12"></div>
                        <div class="col-lg-7">
                            <div class="chat-panel panel panel-default">
                                <div class="panel-heading">
                                    <i class="fa fa-check fa-fw"></i>
                                    <b>Activity</b>
                                    <?php if ($data_pengguna->level == "Admin") : ?>
                                        <span style="float: right">
                                            <button class="btn btn-primary btn-xs" data-toggle="modal" data-target="#myModal">
                                                + Add
                                            </button>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <ul class="chat">
                                        Progress:
                                        <!-- <div class="progress">
                                            <?php if ($total_score->total_score >= 70) {
                                                $progress = "progress-bar-primary";
                                            } elseif ($total_score->total_score >= 50) {
                                                $progress = "progress-bar-success";
                                            } elseif ($total_score->total_score >= 20) {
                                                $progress = "progress-bar-warning";
                                            } else {
                                                $progress = "progress-bar-danger";
                                            }
                                            ?>
                                            <div class="progress-bar <?= $progress ?>" role="progressbar" aria-valuenow="<?= $total_score->total_score ?>" aria-valuemin="0" aria-valuemax="100" style="min-width: 2em; width: <?= ($total_score->total_score > 100) ? 100 : $total_score->total_score ?>%;">
                                                <?= ($total_score->total_score) ? $total_score->total_score : 0 ?>%
                                            </div>
                                        </div> -->
                                        <div class="progress">
                                            <?php foreach ($total_score_per_pic as $pic_score) : ?>
                                                <?php if ($pic_score->total_score >= 70) {
                                                    $progress = "progress-bar-primary";
                                                } elseif ($pic_score->total_score >= 50) {
                                                    $progress = "progress-bar-success";
                                                } elseif ($pic_score->total_score >= 20) {
                                                    $progress = "progress-bar-warning";
                                                } else {
                                                    $progress = "progress-bar-danger";
                                                }
                                                ?>
                                                <div class="progress-bar <?= $progress ?>" style="width: <?= $pic_score->total_score ?>%" title="<?= $pic_score->total_score ?> % <?= $pic_score->nama ?>">
                                                    <span><?= $pic_score->total_score ?>% <?= $pic_score->nama ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                        <table class="table table-striped table-bordered table-compact table-hover">
                                            <tr>
                                                <!-- <th width="5%">#</th> -->
                                                <th width="17%">Start</th>
                                                <th width="17%">Finish</th>
                                                <th>Job</th>
                                                <th>PIC</th>
                                                <th class="text-center">Score</th>
                                                <?php if ($data_pengguna->level == "Admin") : ?>
                                                    <th width="27%">
                                                        <div align="center">Action</div>
                                                    </th>
                                                <?php endif; ?>
                                            </tr>
                                            <?php if (empty($activity)) : ?>
                                                <tr>
                                                    <td colspan="6">
                                                        <div align="center">No Data Available</div>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php foreach ($activity as $row) : ?>
                                                <?php if ($row->help == 1) {
                                                    echo "<tr class='danger'>";
                                                }
                                                ?>
                                                <?php $i = 1; ?>
                                                <!-- <td><?php //echo $i++; 
                                                            ?></td> -->
                                                <td><?= $row->start_date; ?> <?= $row->start_time; ?></td>
                                                <td><?= $row->finish_date; ?> <?= $row->finish_time; ?></td>
                                                <td>
                                                    <?php if ($row->id_jobsub) : ?>
                                                        <?= $row->code_jobsub; ?> - <?= $row->name_jobsub ?>
                                                    <?php else : ?>
                                                        <?= $row->code_job; ?> - <?= $row->name_job ?>
                                                    <?php endif; ?>

                                                </td>
                                                <td><?= $row->nama; ?></td>
                                                <td class="text-center"><?= $row->score; ?></td>
                                                <?php if ($data_pengguna->level == "Admin") : ?>
                                                    <td>
                                                        <div align="center">
                                                            <button class="btn btn-primary fa fa-check" data-toggle="modal" data-target="#myModalDetail<?= $row->id_act ?>"></button>
                                                            <?= anchor('activity/delete/' . $cust_detail->id_wo . '/' . $row->id_act, ' ', array('class' => 'btn btn-danger fa fa-trash-o', 'onclick' => "return confirm('Are you sure want to delete this activity?')")); ?>
                                                            <?php if ($row->help == 0) {
                                                                echo anchor('activity/help/' . $cust_detail->id_wo . '/' . $row->id_act, ' ', array('class' => 'btn btn-warning fa fa-exclamation'));
                                                            } else {
                                                                echo anchor('activity/helped/' . $cust_detail->id_wo . '/' . $row->id_act, ' ', array('class' => 'btn btn-success fa fa-thumbs-up'));
                                                            } ?>
                                                        </div>
                                                    </td>
                                                <?php endif; ?>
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
                        <!-- modal add activity -->
                        <?php if ($data_pengguna->level == "Admin") : ?>
                            <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                            <h4 class="modal-title" id="myModalLabel">Add Activity</h4>
                                        </div>
                                        <form role="form" action="<?= base_url(); ?>activity/add/<?= $cust_detail->id_wo; ?>" method="post">
                                            <div class="modal-body">
                                                <div class="row">
                                                    <input name="id_wo" class="form-control" type="hidden" value="<?= $cust_detail->id_wo; ?>" />
                                                    <!-- <div class="col-lg-12">
                                                        <label>Start Time</label>
                                                        <input name="start" class="form-control" type="datetime-local" />
                                                    </div> -->
                                                    <div class="col-lg-8">
                                                        <div class="form-group">
                                                            <label>Start Date</label>
                                                            <input name="start_date" class="form-control" type="date" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <label>Start Time</label>
                                                        <input name="start_time" class="form-control" type="time" />
                                                    </div>
                                                    <!-- <div class="col-lg-12">
                                                        <label>Finish Time</label>
                                                        <input name="finish" class="form-control" type="datetime-local" />
                                                    </div> -->
                                                    <div class="col-lg-8">
                                                        <div class="form-group">
                                                            <label>Finish Time</label>
                                                            <input name="finish_date" class="form-control" type="date" />
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <label>Finish Time</label>
                                                        <input name="finish_time" class="form-control" type="time" />
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label>Job Activity</label>
                                                            <select name="id_jobsub" id="job" class="form-control">
                                                                <option value="">-- Choose Job Activity --</option>
                                                                <?php foreach ($jobsub as $data) : ?>
                                                                    <option value='<?= $data->id_jobsub ?>'>[SCORE: <?= $data->score ?>] <?= $data->job_code ?> - <?= $data->job_name ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                            <!-- <select name="id_job" id="job" class="form-control">
                                                                <option value="">-- Choose Job Activity --</option>
                                                                <?php //foreach ($job as $data) : 
                                                                ?>
                                                                    <option value='<?= $data->id_job ?>'><?= $data->job_code ?> - <?= $data->job_name ?>
                                                                    </option>
                                                                <?php //endforeach; 
                                                                ?>
                                                            </select> -->
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Detail Activity</label>
                                                            <textarea class="form-control" rows="3" name="detail" placeholder=""></textarea>
                                                        </div>
                                                        <div class="form-group">
                                                            <label>Technician</label>
                                                            <select name="id_karyawan" id="karyawan" class="form-control">
                                                                <option value="">-- Choose Technician --</option>
                                                                <?php
                                                                foreach ($tech as $t) {
                                                                    echo "<option value='" . $t->id_karyawan . "'>" . $t->nama . "</option>";
                                                                }
                                                                ?>
                                                            </select>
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

                            <!-- modal edit activity-->
                            <?php foreach ($activity as $row) : ?>
                                <div class="modal fade" id="myModalDetail<?= $row->id_act ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                <h4 class="modal-title" id="myModalLabelEdit<?= $row->id_act ?>">Detail Activity</h4>
                                            </div>
                                            <form role="form" action="<?= base_url(); ?>activity/edit/<?= $row->id_wo; ?>/<?= $row->id_act; ?>" method="post">
                                                <div class="modal-body">
                                                    <div class="row">
                                                        <input name="id_wo" class="form-control" type="hidden" value="<?= $row->id_wo; ?>" />
                                                        <input name="id_act" class="form-control" type="hidden" value="<?= $row->id_act; ?>" />
                                                        <!-- <div class="col-lg-12">
                                                            <label>Start Time</label>
                                                            <input name="start" class="form-control" type="datetime-local" value="<?= date("Y-m-d\TH:i", strtotime($row->start)); ?>" />
                                                        </div> -->
                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label>Start Date</label>
                                                                <input id="start_date<?= $row->id_act ?>" name="start_date" class="form-control" type="date" value="<?= $row->start_date; ?>" readonly />
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <label>Start Time</label>
                                                            <input id="start_time<?= $row->id_act ?>" name="start_time" class="form-control" type="time" value="<?= $row->start_time; ?>" readonly />
                                                        </div>
                                                        <!-- <div class="col-lg-12">
                                                            <label>Finish Time</label>
                                                            <input name="finish" class="form-control" type="datetime-local" value="<?= date("Y-m-d\TH:i", strtotime($row->finish)); ?>" />
                                                        </div> -->
                                                        <div class="col-lg-8">
                                                            <div class="form-group">
                                                                <label>Finish Date</label>
                                                                <input id="finish_date<?= $row->id_act ?>" name="finish_date" class="form-control" type="date" value="<?= $row->finish_date; ?>" readonly />
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            <label>Finish Time</label>
                                                            <input id="finish_time<?= $row->id_act ?>" name="finish_time" class="form-control" type="time" value="<?= $row->finish_time; ?>" readonly />
                                                        </div>
                                                        <div class="col-lg-12">
                                                            <div class="form-group">
                                                                <label>Job Activity</label>
                                                                <select name="id_jobsub" id="id_jobsub<?= $row->id_act ?>" class="form-control" disabled>
                                                                    <option value="">-- Choose Job Activity --</option>
                                                                    <?php
                                                                    foreach ($jobsub as $data) {
                                                                        if ($data->id_jobsub == $row->id_jobsub) {
                                                                            echo "<option selected='selected' value='" . $data->id_jobsub . "'>[SCORE: " . $data->score . "] " . $data->job_code . " - " . $data->job_name . "</option>";
                                                                        } else {
                                                                            echo "<option value='" . $data->id_jobsub . "'>[SCORE: " . $data->score . "] " . $data->job_code . " - " . $data->job_name . "</option>";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <!-- <select name="id_job" id="id_job<?= $row->id_act ?>" class="form-control" disabled>
                                                                    <option value="">-- Choose Job Activity --</option>
                                                                    <?php
                                                                    foreach ($job as $data) {
                                                                        if ($data->id_job == $row->id_job) {
                                                                            echo "<option selected='selected' value='" . $data->id_job . "'>" . $data->job_code . " - " . $data->job_name . "</option>";
                                                                        } else {
                                                                            echo "<option value='" . $data->id_job . "'>" . $data->job_code . " - " . $data->job_name . "</option>";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select> -->
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Detail Activity</label>
                                                                <textarea id="detail<?= $row->id_act ?>" class="form-control" rows="3" name="detail" placeholder="" readonly><?= $row->detail; ?></textarea>
                                                            </div>
                                                            <div class="form-group">
                                                                <label>Technician</label>
                                                                <select name="id_karyawan" id="id_karyawan<?= $row->id_act ?>" class="form-control" disabled>
                                                                    <option value="">-- Choose Technician --</option>
                                                                    <?php
                                                                    foreach ($tech as $t) {
                                                                        if ($t->id_karyawan == $row->id_karyawan) {
                                                                            echo "<option selected='selected' value='" . $t->id_karyawan . "'>" . $t->nama . "</option>";
                                                                        } else {
                                                                            echo "<option value='" . $t->id_karyawan . "'>" . $t->nama . "</option>";
                                                                        }
                                                                    }
                                                                    ?>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-primary" id="save<?= $row->id_act ?>">Save</button>
                                                        <?php if ($data_pengguna->level == "Admin") : ?>
                                                            <a class="btn btn-primary" id="edit<?= $row->id_act ?>">Edit</a>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    <!-- /.modal-content -->
                                </div>

                                <script>
                                    $(document).ready(function() { // Ketika halaman sudah siap (sudah selesai di load)
                                        // Kita sembunyikan dulu untuk loadingnya
                                        $("#save<?= $row->id_act ?>").hide();

                                        $("#edit<?= $row->id_act ?>").click(function() {
                                            $("#myModalLabelEdit<?= $row->id_act ?>").text('Edit Activity');
                                            $("#start_date<?= $row->id_act ?>").prop('readonly', false);
                                            $("#start_time<?= $row->id_act ?>").prop('readonly', false);
                                            $("#finish_date<?= $row->id_act ?>").prop('readonly', false);
                                            $("#finish_time<?= $row->id_act ?>").prop('readonly', false);
                                            $("#id_jobsub<?= $row->id_act ?>").prop('disabled', false);
                                            $("#id_job<?= $row->id_act ?>").prop('disabled', false);
                                            $("#detail<?= $row->id_act ?>").prop('readonly', false);
                                            $("#id_karyawan<?= $row->id_act ?>").prop('disabled', false);
                                            $("#edit<?= $row->id_act ?>").hide();
                                            $("#save<?= $row->id_act ?>").show();
                                        });
                                    });
                                </script>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <!-- /.modal-dialog -->
                        <!-- /.col-lg-8 -->
                        <div class="col-lg-5">
                            <div class="chat-panel panel panel-primary">
                                <div class="panel-heading">
                                    <i class="fa fa-comments fa-fw"></i>
                                    <b>Comments</b>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <ul class="chat">
                                        <?php foreach ($komentar as $row) : ?>
                                            <?php if ($row->id_dept == 5) : ?>
                                                <li class="right clearfix">
                                                    <span class="chat-img pull-right">
                                                        <img src="<?= base_url(); ?>assets/images/it.png" alt="User Avatar" class="img-circle" />
                                                    </span>
                                                    <div class="chat-body clearfix">
                                                        <div class="header">
                                                            <small class=" text-muted">
                                                                <i class="fa fa-clock-o fa-fw"></i> <?= $row->datetime; ?></small>
                                                            <strong class="pull-right primary-font"><?= $row->nama; ?></strong>
                                                        </div>
                                                        <p>
                                                            <?php if ($row->image_comment) : ?>
                                                                <a href="javascript:void(0);" data-toggle="modal" data-target="#commentImage<?= $row->id_komentar; ?>">
                                                                    <img src="<?= base_url(); ?>assets/images/comment/<?= $row->image_comment; ?>" width="300" class="img-thumbnail" />
                                                                </a>
                                                                <br>
                                                            <?php endif; ?>
                                                            <?= $row->message; ?>
                                                        </p>
                                                    </div>
                                                </li>
                                            <?php else : ?>
                                                <li class="left clearfix">
                                                    <span class="chat-img pull-left">
                                                        <img src="<?= base_url(); ?>assets/images/user.png" alt="User Avatar" class="img-circle" />
                                                    </span>
                                                    <div class="chat-body clearfix">
                                                        <div class="header">
                                                            <strong class="primary-font"><?= $row->nama; ?></strong>
                                                            <small class="pull-right text-muted">
                                                                <i class="fa fa-clock-o fa-fw"></i> <?= $row->datetime; ?>
                                                            </small>
                                                        </div>
                                                        <p>
                                                            <?php if ($row->image_comment) : ?>
                                                                <a href="javascript:void(0);" data-toggle="modal" data-target="#commentImage<?= $row->id_komentar; ?>">
                                                                    <img src="<?= base_url(); ?>assets/images/comment/<?= $row->image_comment; ?>" width="300" class="img-thumbnail" />
                                                                </a>
                                                                <br>
                                                            <?php endif; ?>
                                                            <?= $row->message; ?>
                                                        </p>
                                                    </div>
                                                </li>
                                            <?php endif; ?>
                                            <div class="modal fade" id="commentImage<?= $row->id_komentar; ?>" tabindex="-1" role="dialog" aria-labelledby="commentImageLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                            <h4 class="modal-title" id="commentImageLabel">Image</h4>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-lg-12">
                                                                    <div class="text-center">
                                                                        <img src="<?= base_url(); ?>assets/images/comment/<?= $row->image_comment; ?>" class="img-thumbnail" />
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-12">
                                                                    <div class="form-group">
                                                                        <?= $row->message; ?>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- /.modal-content -->
                                            </div>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                                <div class="panel-footer">
                                    <!-- <?php if ($cust_detail->status == "Waiting" || $cust_detail->status == "Process") : ?>
                                            <button type="button" class="btn btn-xs btn-success">Hello</button>
                                            <button type="button" class="btn btn-xs btn-success">Terima kasih</button>
                                            <?php endif; ?> -->
                                    <div class="input-group">
                                        <?php if ($cust_detail->status == "Finished") : ?>
                                            <textarea cols="45" rows="1" class="form-control input-sm" name="message" disabled></textarea>
                                            <?= form_error('message', '<small class="text-danger">', '</small>'); ?>
                                            <span class="input-group-btn">
                                                <button class="btn btn-warning btn-sm" id="btn-chat" type="submit" disabled>
                                                    Send
                                                </button>
                                            </span>
                                        <?php else : ?>
                                            <form role="form" action="" method="post">
                                                <input type="hidden" class="form-control input-sm" name="id_wo" value="<?= $cust_detail->id_wo; ?>" />
                                                <input type="hidden" class="form-control input-sm" name="id_sender" value="<?= $pengguna->id_karyawan; ?>" />
                                                <input type="hidden" class="form-control input-sm" name="is_finished" id="is_finished" />
                                                <table>
                                                    <tr>
                                                        <td colspan="3">
                                                            <button type="button" id="btn1" class="btn btn-xs btn-success" onclick="change()">Please Approve. </button>
                                                            <button type="button" id="btn2" class="btn btn-xs btn-success">Please Process. </button>
                                                            <button type="button" id="btn3" class="btn btn-xs btn-success">Please Feedback this Comment. </button>
                                                            <button type="button" id="btn4" class="btn btn-xs btn-success">The Work has been Complete. </button>
                                                            <button type="button" id="btn6" class="btn btn-xs btn-success">Please Rate this Work Order. </button>
                                                            <button type="button" id="btn5" class="btn btn-xs btn-success">Thank You. </button>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <a class="btn btn-default btn-sm" data-toggle="modal" data-target="#uploadImage">
                                                                <i class="glyphicon glyphicon-paperclip"></i>
                                                            </a>
                                                        </td>
                                                        <td>
                                                            <textarea id="message" cols="65" rows="1" class="form-control input-sm" name="message"></textarea>
                                                            <?= form_error('message', '<small class="text-danger">', '</small>'); ?>
                                                        </td>
                                                        <td>
                                                            <button class="btn btn-warning btn-sm" id="btn-chat" type="submit">
                                                                Send
                                                            </button>
                                                        </td>
                                                    </tr>
                                                </table>
                                            </form>
                                        <?php endif; ?>
                                        <?= $this->session->flashdata('pesan'); ?>
                                    </div>
                                </div>
                            </div>
                            <!-- /.panel-footer -->
                        </div>
                        <!-- modal upload image -->
                        <div class="modal fade" id="uploadImage" tabindex="-1" role="dialog" aria-labelledby="uploadImageLabel" aria-hidden="true">
                            <div class="modal-dialog modal-sm">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                        <h4 class="modal-title" id="uploadImageLabel">Comment with images</h4>
                                    </div>
                                    <form role="form" action="<?= base_url(); ?>wo/do_upload/<?= $cust_detail->id_wo; ?>" method="post" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <div class="row">
                                                <input type="hidden" class="form-control input-sm" name="id_wo" value="<?= $cust_detail->id_wo; ?>" />
                                                <input type="hidden" class="form-control input-sm" name="id_sender" value="<?= $pengguna->id_karyawan; ?>" />
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label>Upload</label>
                                                        <input type="file" class="form-control input-sm" name="image_comment" />
                                                        <small class="text-danger">*image only (jpg/png/jpeg)</small>
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="form-group">
                                                        <label>Message</label>
                                                        <textarea id="message" cols="65" rows="3" class="form-control input-sm" name="message"></textarea>
                                                        <?= form_error('message', '<small class="text-danger">', '</small>'); ?>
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
                        <!-- /.panel .chat-panel -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="rateDetail" tabindex="-1" role="dialog" aria-labelledby="rateLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    <h4 class="modal-title">Your Rating</h4>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <input name="id_wo" class="form-control" type="hidden" value="<?= $cust_detail->id_wo; ?>" />
                        <div class="col-lg-8">
                            <p class="lead text-success"><?= $cust_detail->no_wo ?></p>
                            <div class="well well-sm">
                                <p><?= $cust_detail->issue; ?></p>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <label>Posting Date</label>
                            <p><?= $cust_detail->date ?> <?= $cust_detail->time ?></p>
                            <label>Finish Date</label>
                            <p><?= $cust_detail->date_fin ?></p>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Troubleshooter</label>
                                <p><?= $trob_detail['nama'] ?> - <?= $trob_detail['nama_jabatan'] ?></p>
                                <?php
                                $score = $this->db->query('select sum(score) as total_score
                                                    from activity
                                                    join wo on activity.id_wo = wo.id_wo
                                                    left join job_subkategori on activity.id_jobsub = job_subkategori.id_jobsub
                                                    join karyawan on activity.id_karyawan = karyawan.id_karyawan
                                                    where wo.id_wo = "' . $cust_detail->id_wo . '"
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
                        </div>
                        <div class="col-lg-8">
                            <div class="form-group">
                                <div class="rating-container">
                                    <div id="ratingStars" class="rating-stars">
                                        <?php
                                        for ($i = 1; $i <= 5; $i++) {
                                            if ($i <= $cust_detail->rate) {
                                                echo '<i class="fa fa-star rated" style="font-size: 38px"></i>';
                                            } else {
                                                echo '<i class="fa fa-star" style="font-size: 38px"></i>';
                                            }
                                        }
                                        ?>
                                        <span>
                                            <?php if ($cust_detail->rate == 1) {
                                                echo 'Very Poor';
                                            } else if ($cust_detail->rate == 2) {
                                                echo 'Below Average';
                                            } else if ($cust_detail->rate == 3) {
                                                echo 'Average';
                                            } else if ($cust_detail->rate == 4) {
                                                echo 'Good';
                                            } else if ($cust_detail->rate == 5) {
                                                echo 'Excellent';
                                            }
                                            ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <label>Rate Date</label>
                            <p><?= $cust_detail->rate_date ?></p>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-group">
                                <label>Your Review</label>
                                <div class="well">
                                    <p><?= $cust_detail->rate_review; ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
</div>
<script src="<?= base_url(); ?>assets/js/script-new.js" type="text/javascript"></script>
<script>
    $(document).ready(function() {
        // auto refresh page after 10 minutes
        setInterval('refreshPage()', 600000);
    });

    function refreshPage() {
        location.reload();
    }

    $("#btn1, #btn2, #btn3, #btn4, #btn5, #btn6").click(function() {
        $("#message").val($('#message').val() + $(this).html());
    });
    // if btn4 clicked, set $_POST['is_finished'] = Y
    $("#btn1, #btn2, #btn3").click(function() {
        $("#is_finished").val('N');
    });
    $("#btn4").click(function() {
        $("#is_finished").val('Y');
    });

    $('#ratingStars i').click(function() {
        // Show the modal when a star is clicked
        $('#rateDetail').modal('show');
    });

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
</script>
<script>
    function checkAndFinishWO() {
        var id_wo = <?= $cust_detail->id_wo ?>;

        // Fungsi untuk memeriksa aktivitas
        function checkActivity(id_wo) {
            // Lakukan AJAX request untuk memeriksa aktivitas
            // Gantilah URL AJAX dengan URL Anda yang sesuai
            $.ajax({
                url: '<?= base_url('wo/checkActivity/') ?>' + id_wo, // Sesuaikan dengan URL controller Anda
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    console.log(response.status)
                    if (response.status === 'activity_exists') {
                        // Jika ada aktivitas, lanjutkan dengan memeriksa skor
                        // alert('Activity sudah diisi.');
                        checkScore(id_wo);
                    } else {
                        // Jika tidak ada aktivitas, tampilkan pesan alert
                        alert('Activity belum diisi.');
                    }
                },
                error: function() {
                    alert('Error dalam memeriksa aktivitas.');
                }
            });
        }

        // Fungsi untuk memeriksa skor
        function checkScore(id_wo) {
            // Lakukan AJAX request untuk memeriksa skor
            // Gantilah URL AJAX dengan URL Anda yang sesuai
            $.ajax({
                url: '<?= base_url('wo/checkScore/') ?>' + id_wo, // Sesuaikan dengan URL controller Anda
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'score_sufficient') {
                        // Jika skor mencukupi, izinkan untuk menyelesaikan WO
                        alert('Score ' + response.data + ' mencukupi untuk menyelesaikan WO.');
                        window.location.href = '<?= base_url('wo/finished/') ?>' + id_wo;
                    } else {
                        // Jika skor tidak mencukupi, tampilkan pesan alert
                        alert('Score belum mencukupi untuk menyelesaikan WO.');
                    }
                },
                error: function() {
                    alert('Error dalam memeriksa skor.');
                }
            });
        }

        // Mulai dengan memeriksa aktivitas
        checkActivity(id_wo);

        return false; // Menghentikan tindakan default hyperlink
    }
</script>

<style>
    .fa-star {
        font-size: 28px;
        color: #ccc;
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
