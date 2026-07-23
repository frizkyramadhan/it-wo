    <!--<script src="<?php echo base_url(); ?>datepicker/js/jquery-1.10.2.js"></script>-->
    <!-- <script src="<?php echo base_url(); ?>datepicker/js/jquery-ui-1.10.4.custom.js"></script>
    <script>
        $(document).ready(function() {
            $('#date_received').datepicker({
                dateFormat: "yy-mm-dd",
            });
        });
    </script>
    <script>
        $(document).ready(function() {
            $('#date_repair').datepicker({
                dateFormat: "yy-mm-dd",
            });
        });
    </script> -->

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
                <div class="panel panel-default">
                    <div class="panel-heading">
                        IT Repair No. <b><?php echo $repair->no_repair; ?></b> | Date: <b><?php echo $repair->date_received; ?></b>
                        <span style="float: right">
                            <?php echo anchor('repair/edit/' . $repair->id_repair, '&nbsp;&nbsp;Edit&nbsp;&nbsp;', array('class' => 'btn btn-success btn-xs')) ?> <?php echo anchor('repair/report/' . $repair->id_repair, '&nbsp;&nbsp;Print&nbsp;&nbsp;', array('class' => 'btn btn-primary btn-xs', 'target' => '_blank')) ?>
                        </span>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <i class="fa fa-cog fa-fw"></i>
                                        <b>Work Order Detail</b>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>WO Number</label>
                                                    <input id="wo_no" class="form-control" type="text" value="<?php echo $repair->no_wo; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Name</label>
                                                    <input id="wo_name" class="form-control" type="text" value="<?php echo $repair->name; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Position</label>
                                                    <input id="wo_position" class="form-control" type="text" value="<?php echo $repair->nama_jabatan; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Project</label>
                                                    <input id="wo_project" class="form-control" type="text" value="<?php echo $repair->kode_project; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Issue</label>
                                                    <textarea class="form-control" rows="2" id="wo_issue" readonly><?php echo $repair->issue; ?></textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="panel panel-yellow">
                                    <div class="panel-heading">
                                        <i class="fa fa-cog fa-dropbox"></i>
                                        <b>Asset Detail</b>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Inventory No.</label>
                                                    <input id="no_inv" class="form-control" type="text" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Asset</label>
                                                    <input id="nama_aset" class="form-control" type="text" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Model</label>
                                                    <input id="model" class="form-control" type="text" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Merk</label>
                                                    <input id="merk" class="form-control" type="text" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>SN</label>
                                                    <input id="sn" class="form-control" type="text" readonly />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                            </div>
                            <div class="col-lg-6">
                                <div class="panel panel-green">
                                    <div class="panel-heading">
                                        <i class="fa fa-cog fa-file"></i>
                                        <b>Repair Form</b>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div class="form-group">
                                                    <label>Received Date</label>
                                                    <input name="date_received" class="form-control" placeholder="Received Date" type="date" value="<?php echo $repair->date_received; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Ref No.</label>
                                                    <input name="ref_no" class="form-control" placeholder="SPB / TA No." type="text" value="<?php echo $repair->ref_no; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Item Repair</label>
                                                    <input name="item" class="form-control" placeholder="PC, Printer, Hand Radio, ..." type="text" value="<?php echo $repair->item; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Serial No / Part No</label>
                                                    <input name="sn" class="form-control" placeholder="SN / PN" type="text" value="<?php echo $repair->sn; ?>" readonly />
                                                </div>
                                                <!-- <div class="form-group">
                                        <label>Damage</label>
                                        <input name="damage" class="form-control" placeholder="Damage" type="text" />
                                    </div> -->
                                                <div class="form-group">
                                                    <label>PIC</label>
                                                    <input name="pic" class="form-control" placeholder="Person In Charge" type="text" value="<?php echo $repair->pic; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Department</label>
                                                    <input name="departemen" class="form-control" placeholder="Department" type="text" value="<?php echo $repair->nama_dept; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Project</label>
                                                    <input name="kode_project" class="form-control" placeholder="Project Code" type="text" value="<?php echo $repair->kode_project; ?>" readonly />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="panel panel-red">
                                    <div class="panel-heading">
                                        <i class="fa fa-cog fa-file"></i>
                                        <b>Repair Detail</b>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-12">
                                                <div id="spec-list">

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading">
                                        <i class="fa fa-user"></i>
                                        <b>Troubleshooter Detail</b>
                                    </div>
                                    <div class="panel-body">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Vendor</label>
                                                    <input name="nama_vendor" class="form-control" placeholder="Vendor Name" type="text" value="<?php echo $repair->nama_vendor; ?> " readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Date Repair</label>
                                                    <input name="date_repair" class="form-control" placeholder="Date Repair" type="date" value="<?php echo $repair->date_repair; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Status</label>
                                                    <input name="status" class="form-control" placeholder="Status Repair" type="text" value="<?php echo $repair->status; ?>" readonly />
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="form-group">
                                                    <label>Handled By</label>
                                                    <input name="id_karyawan" class="form-control" placeholder="Handled By" type="text" value="<?php echo $repair->nama; ?>" readonly />
                                                </div>
                                                <div class="form-group">
                                                    <label>Description</label>
                                                    <textarea class="form-control" rows="4" name="description" placeholder="" readonly><?php echo $repair->description; ?></textarea>
                                                </div>
                                            </div>
                                            <!-- <div class="col-lg-12">
                                                <?php // echo anchor('repair/edit/' . $repair->id_repair, '&nbsp;&nbsp;Edit&nbsp;&nbsp;', array('class' => 'btn btn-success')) 
                                                ?> <?php // echo anchor('repair/report/' . $repair->id_repair, '&nbsp;&nbsp;Print&nbsp;&nbsp;', array('class' => 'btn btn-primary', 'target' => '_blank')) 
                                                    ?>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            $(document).ready(function() { // Ketika halaman sudah siap (sudah selesai di load)
                var id_perbekalan = <?php echo $repair->id_perbekalan ?>;
                // console.log(id_perbekalan);
                $.ajax({
                    url: 'http://192.168.32.37/arka-rest-server/api/araimv2',
                    type: 'get',
                    datatype: 'json',
                    data: {
                        'arka-key': 'arka123',
                        'id': id_perbekalan
                    },
                    success: function(result) {
                        if (id_perbekalan) {
                            let asset = result.data;
                            $("#no_inv").val(asset[0].inventory_no);
                            $("#nama_aset").val(asset[0].asset_name);
                            $("#model").val(asset[0].model_asset);
                            $("#merk").val(asset[0].brand_name);
                            $("#sn").val(asset[0].serial_no);
                        } else {
                            $("#no_inv").val('');
                            $("#nama_aset").val('');
                            $("#model").val('');
                            $("#merk").val('');
                            $("#sn").val('');
                        }
                    }
                });
                $("#spec-list").html("");
                $.ajax({
                    url: 'http://192.168.32.37/arka-rest-server/api/araimv2/assetWithSpec',
                    type: 'get',
                    datatype: 'json',
                    data: {
                        'arka-key': 'arka123',
                        'id': id_perbekalan
                    },
                    success: function(spesifikasi) {
                        if (spesifikasi.status == true) {
                            var spec = spesifikasi.data;
                            var damage = <?php echo $d; ?>;
                            console.log(spec);
                            console.log(damage);
                            var trHTML = "";
                            trHTML += `<table class="table table-hover">
                                        <tr>
                                            <th width="25%">Component</th>
                                            <th width="25%">Damage</th>
                                            <th width="25%">Cost</th>
                                            <th width="25%">Remarks</th>
                                        </tr>`;
                            $.each(spec, function(x, s) {
                                $.each(damage, function(y, d) {
                                    if (s.id == d.id_spesifikasi) {
                                        trHTML +=
                                            `<tr>
                                            <td>` + s.component_name + ` ` + s.specification + `</td>
                                            <td>` + d.damage + `</td>
                                            <td>` + d.cost + `</td>
                                            <td>` + d.remarks + `</td>
                                        </tr>`;
                                    }
                                });
                            });
                            trHTML += "</table>";
                            $("#spec-list").append(trHTML);
                        } else {
                            $("#spec-list").html(
                                `<div class="form-group alert alert-danger">
                                <h4 class="text-center">` + spesifikasi.message + `</h4>
                            </div>`
                            );
                        }
                    },
                });
            });
        </script>