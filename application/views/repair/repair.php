<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="page-header"><?php echo $subtitle; ?></h1>
        </div>
        <!-- /.col-lg-12 -->
    </div>
    <!-- /.row -->
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default" id="accordion">
                <div class="panel-heading" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                        <i class="fa fa-search"></i> <b>Filter</b>
                    </a>
                </div>
                <div id="collapseOne" class="panel-collapse collapse">
                    <div class="panel-body">
                        <form action="" method="post">
                            <!-- <pre><?php //print_r($post) 
                                        ?></pre> -->
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Date Received - From</label>
                                        <input name="date1" class="form-control" type="date" value="<?= @$post['date1'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>To</label>
                                        <input name="date2" class="form-control" type="date" value="<?= @$post['date2'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Repair No.</label>
                                        <input name="no_repair" class="form-control" type="text" value="<?= @$post['no_repair'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>WO No.</label>
                                        <input name="no_wo" class="form-control" type="text" value="<?= @$post['no_wo'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Project</label>
                                        <select name="project" class="form-control">
                                            <option value="">- All -</option>
                                            <?php foreach ($project as $pro => $data) { ?>
                                                <option value="<?= $data->id_project ?>" <?= @$post['project'] == $data->id_project ? 'selected' : '' ?>><?= $data->kode_project ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>PIC</label>
                                        <input name="pic" class="form-control" type="text" value="<?= @$post['pic'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Item</label>
                                        <input name="item" class="form-control" type="text" value="<?= @$post['item'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Damage</label>
                                        <input name="damage" class="form-control" type="text" value="<?= @$post['damage'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Vendor</label>
                                        <select name="vendor" class="form-control" id="vendor">
                                            <option value="">- All -</option>
                                            <?php
                                            foreach ($vendor as $data) {
                                                if ($data->id_vendor == @$post['vendor']) {
                                                    echo "<option selected='selected' value='" . $data->id_vendor . "'>" . $data->nama_vendor . "</option>";
                                                } else {
                                                    echo "<option value='" . $data->id_vendor . "'>" . $data->nama_vendor . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <input name="status" class="form-control" type="text" value="<?= @$post['status'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Handled By</label>
                                        <select name="technician" class="form-control">
                                            <option value="">- All -</option>
                                            <?php foreach ($technician as $tech => $data) { ?>
                                                <option value="<?= $data->id_karyawan ?>" <?= @$post['technician'] == $data->id_karyawan ? 'selected' : '' ?>><?= $data->nama ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group" align="right">
                                        <br>
                                        <button type="submit" name="reset" class="btn btn-flat">Reset</button>
                                        <button type="submit" name="filter" class="btn btn-primary btn-flat">
                                            <i class="fa fa-search"></i> Filter
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <b>IT Repair Table</b>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <a href="<?php echo site_url('repair/add'); ?>" class="btn btn-outline btn-primary">+ Add Data</a>
                            <?php
                            $nik = $this->session->userdata('nik');
                            $data_pengguna = $this->login_m->dataPengguna($nik);
                            ?>
                            <?php if ($data_pengguna->level == "Admin") : ?>
                                <a href="<?php echo base_url('repair/export'); ?>" class="btn btn-outline btn-primary" onclick="return confirm('Do you want to export this repair data?')">Export Data</a>
                            <?php endif; ?>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group" align="right">
                                <span class="text-right"><?= $pagination ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Repair No</th>
                                            <th>WO No</th>
                                            <th>Site</th>
                                            <th>Item</th>
                                            <th>Damage</th>
                                            <th>Vendor</th>
                                            <th>Status</th>
                                            <th>Handled By</th>
                                            <th>
                                                <div align="center">Action</div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($row->result())) : ?>
                                            <td colspan="10">
                                                <div align="center">No Data Available</div>
                                            </td>
                                        <?php else : ?>
                                            <?php $no = $this->uri->segment(3) ? $this->uri->segment(3) + 1 : 1; ?>
                                            <?php foreach ($row->result() as $key => $data) : ?>
                                                <tr>
                                                    <td style="width:5%;"><?= $no++ ?>.</td>
                                                    <td><?= $data->no_repair ?></td>
                                                    <td><?= $data->no_wo ?></td>
                                                    <td><?= $data->kode_project ?></td>
                                                    <td><?= $data->item ?></td>
                                                    <td><?= $data->issue ?></td>
                                                    <td><?= $data->nama_vendor ?></td>
                                                    <td><?= $data->status ?></td>
                                                    <td><?= $data->nama ?></td>
                                                    <td>
                                                        <div align="center"><?php echo anchor('repair/detail/' . $data->id_repair, 'Detail', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('repair/delete/' . $data->id_repair, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs', 'onclick' => "return confirm('Are you sure want to delete this data?')")); ?></div>
                                                    </td>
                                                </tr>
                                            <?php endforeach ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                                <!-- <pre>
                                    <?php //print_r($row->result()); 
                                    ?>
                                </pre> -->
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.panel-body -->
            </div>
            <!-- /.panel -->
        </div>
        <!-- /.col-lg-12 -->
    </div>
</div>
<!-- <script>
    $(document).ready(function() {
        $('#dataTables-example').dataTable();
    });
</script> -->