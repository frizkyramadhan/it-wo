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
    <?php
    $years = date("Y");
    $month = date("m");
    $day = date("d");
    if ($month == "01") $bulan = "I";
    else if ($month == "02") $bulan = "II";
    else if ($month == "03") $bulan = "III";
    else if ($month == "04") $bulan = "IV";
    else if ($month == "05") $bulan = "V";
    else if ($month == "06") $bulan = "VI";
    else if ($month == "07") $bulan = "VII";
    else if ($month == "08") $bulan = "VIII";
    else if ($month == "09") $bulan = "IX";
    else if ($month == "10") $bulan = "X";
    else if ($month == "11") $bulan = "XI";
    else if ($month == "12") $bulan = "XII";

    $nik = $this->session->userdata('nik');
    $pengguna = $this->login_m->dataPengguna($nik);
    ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo $subtitle; ?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <!-- /.row -->
        <form role="form" action="" method="post">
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
                                        <select name="id_wo" id="id_wo" class="form-control">
                                            <option value="">Choose Work Order</option>
                                            <?php
                                            foreach ($wo as $data) { // Lakukan looping pada variabel siswa dari controller
                                                echo "<option value='" . $data->id_wo . "'>" . $data->no_wo . "</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input id="wo_name" class="form-control" type="text" readonly />
                                    </div>
                                    <div class="form-group">
                                        <label>Position</label>
                                        <input id="wo_position" class="form-control" type="text" readonly />
                                    </div>
                                    <div class="form-group">
                                        <label>Project</label>
                                        <input id="wo_project" class="form-control" type="text" readonly />
                                    </div>
                                    <div class="form-group">
                                        <label>Issue</label>
                                        <textarea class="form-control" rows="2" id="wo_issue" readonly></textarea>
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
                <div class="col-lg-12"></div>
                <div class="col-lg-6">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <i class="fa fa-cog fa-file"></i>
                            <b>Repair Form</b>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <input name="no_repair" class="form-control" type="hidden" value="<?php echo $rep_no ?>/SPK/ARKA-IT/<?php echo $day; ?>.<?php echo $month; ?>.<?php echo $years; ?>" />
                                    <div class="form-group">
                                        <label>Received Date</label>
                                        <input name="date_received" class="form-control" placeholder="Received Date" type="date" />
                                    </div>
                                    <div class="form-group">
                                        <label>Ref No.</label>
                                        <input name="ref_no" class="form-control" placeholder="SPB / TA No." type="text" />
                                    </div>
                                    <div class="form-group">
                                        <label>Item Repair</label>
                                        <input name="item" class="form-control" placeholder="PC, Printer, Hand Radio, ..." type="text" />
                                    </div>
                                    <div class="form-group">
                                        <label>Serial No / Part No</label>
                                        <input name="sn" class="form-control" placeholder="SN / PN" type="text" />
                                    </div>
                                    <!-- <div class="form-group">
                                        <label>Damage</label>
                                        <input name="damage" class="form-control" placeholder="Damage" type="text" />
                                    </div> -->
                                    <div class="form-group">
                                        <label>PIC</label>
                                        <input name="pic" class="form-control" placeholder="Person In Charge" type="text" />
                                    </div>
                                    <div class="form-group">
                                        <label>Department</label>
                                        <?= form_dropdown('id_dept', $dept_options, '', 'class="form-control"'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Project</label>
                                        <?= form_dropdown('id_project', $project_options, '', 'class="form-control"'); ?>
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
                                    <?php if ($pengguna->level == "Admin") : ?>
                                        <div class="form-group">
                                            <label>Vendor</label>
                                            <?= form_dropdown('id_vendor', $vendor_options, '', 'class="form-control"'); ?>
                                        </div>
                                        <div class="form-group">
                                            <label>Date Repair</label>
                                            <input name="date_repair" class="form-control" placeholder="Date Repair" type="date" />
                                        </div>
                                        <div class="form-group">
                                            <label>Status</label>
                                            <input name="status" class="form-control" placeholder="Status Repair" type="text" />
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-lg-6">
                                    <?php if ($pengguna->level == "Admin") : ?>
                                        <div class="form-group">
                                            <label>Handled By</label>
                                            <?= form_dropdown('id_karyawan', $name_options, '', 'class="form-control"'); ?>
                                        </div>
                                    <?php endif; ?>
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea class="form-control" rows="4" name="description" placeholder=""></textarea>
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <button type="submit" class="btn btn-default">Submit Button</button>
                                    <button type="reset" class="btn btn-default">Reset Button</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>

        <script>
            $(document).ready(function() { // Ketika halaman sudah siap (sudah selesai di load)
                $("#id_wo").change(function() { // Ketika user mengganti atau memilih data it-wo
                    $.ajax({
                        type: "POST", // Method pengiriman data bisa dengan GET atau POST
                        url: "<?php echo base_url("repair/getWoDetail"); ?>", // Isi dengan url/path file php yang dituju
                        data: {
                            id_wo: $("#id_wo").val()
                        }, // data yang akan dikirim ke file yang dituju
                        dataType: "json",
                        beforeSend: function(e) {
                            if (e && e.overrideMimeType) {
                                e.overrideMimeType("application/json;charset=UTF-8");
                            }
                        },
                        success: function(response) { // Ketika proses pengiriman berhasil
                            // console.log(response);
                            $("#wo_name").html(response.woDetail).val(response.woDetail.name);
                            $("#wo_position").html(response.woDetail).val(response.woDetail.nama_jabatan);
                            $("#wo_project").html(response.woDetail).val(response.woDetail.kode_project);
                            $("#wo_issue").html(response.woDetail).val(response.woDetail.issue);

                            var id_perbekalan = response.woDetail.id_perbekalan;
                            console.log(id_perbekalan);
                            $.ajax({
                                url: 'http://192.168.32.37/arka-rest-server/api/araimv2',
                                type: 'get',
                                datatype: 'json',
                                data: {
                                    'arka-key': 'arka123',
                                    'id': id_perbekalan
                                },
                                success: function(result) {
                                    // console.log(result);
                                    if (id_perbekalan != 0 && id_perbekalan != null) {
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
                                        let spec = spesifikasi.data;
                                        console.log(spec);
                                        var trHTML = "";
                                        trHTML += `<table class="table table-hover">
                                        <tr>
                                            <th width="5%"></th>
                                            <th width="25%">Component</th>
                                            <th width="25%">Damage</th>
                                            <th width="25%">Cost</th>
                                            <th width="25%">Remarks</th>
                                        </tr>`;
                                        $.each(spec, function(i, data) {
                                            trHTML +=
                                                `<tr>
                                                    <td><input type="checkbox" id="check` + i + `" name="check" onclick="checkSpec(` + id_perbekalan + `)"></td>
                                                    <td>` + data.component_name + ` ` + data.specification + `
                                                    <input id="id_spesifikasi_` + i + `" name="id_spesifikasi_` + i + `" class="form-control" type="hidden" value="` + data.id + `" disabled/>
                                                    <input id="rows_` + i + `" name="rows[]" value="` + i + `" type="hidden" disabled>
                                                    </td>
                                                    <td><textarea class="form-control" rows="1" name="damage_` + i + `" id="damage_` + i + `" disabled></textarea></td>
                                                    <td><textarea class="form-control" rows="1" name="cost_` + i + `" id="cost_` + i + `" disabled></textarea></td>
                                                    <td><textarea class="form-control" rows="1" name="remarks_` + i + `" id="remarks_` + i + `" disabled></textarea></td>
                                                </tr>`;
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
                        },
                        error: function(xhr, ajaxOptions, thrownError) { // Ketika ada error
                            alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError); // Munculkan alert error
                        }
                    });
                });
            });
        </script>
        <script src="<?php echo base_url(); ?>assets/js/script-new.js" type="text/javascript"></script>
        <!-- <script src="<?php echo base_url(); ?>assets/js/script.js" type="text/javascript"></script> -->