    <!-- <script src="<?php echo base_url(); ?>datepicker/js/jquery-1.10.2.js"></script>
    <script src="<?php echo base_url(); ?>datepicker/js/jquery-ui-1.10.4.custom.js"></script>
    <script>
        $(document).ready(function() {
            $('#tanggal').datepicker({
                dateFormat: "yy-mm-dd",
            });
        });
    </script> -->
    <?php
    $options_unit = array('PC' => 'PC', 'Network' => 'Network', 'Application' => 'Application', 'Email/ID & Password' => 'Email/ID & Password', 'Peripheral' => 'Peripheral', 'Administration' => 'Administration');
    ?>
    <div id="page-wrapper">
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header"><?php echo $subtitle; ?></h1>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <form role="form" action="" method="post" enctype="multipart/form-data">
            <div class="row">
                <!-- <pre><?php print_r($wo); ?></pre> -->
                <div class="col-lg-6">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <i class="fa fa-edit fa-fw"></i>
                            <b>Detail IT Work Order</b>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <div class="form-group">
                                        <label>WO Number</label>
                                        <input name="no_wo" class="form-control" placeholder="WO Number" type="text" value="<?php echo $wo->no_wo; ?>" readonly />
                                        <?= form_error('no_wo', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Date</label>
                                        <input name="date" class="form-control" placeholder="Date Request" type="date" value="<?php echo $wo->date; ?>" />
                                        <?= form_error('date', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>WO Project</label>
                                        <?= form_dropdown('place', $project_options, $select_project, 'class="form-control"'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Asset</label>
                                        <select class="form-control" id="asset" name="asset">
                                            <option value="">-- Choose Asset --</option>
                                            <option value="Company" <?= $wo->asset == 'Company' ? ' selected="selected"' : ''; ?>>COMPANY ASSET</option>
                                            <option value="Personal" <?= $wo->asset == 'Personal' ? ' selected="selected"' : ''; ?>>PERSONAL ASSET</option>
                                        </select>
                                        <?= form_error('asset', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="id_kategori" id="category" class="form-control">
                                            <option value="">-- Choose Category --</option>
                                            <?php
                                            foreach ($category as $data) {
                                                if ($data->id_kategori == $wo->id_kategori) {
                                                    echo "<option selected='selected' value='" . $data->id_kategori . "'>" . $data->kategori . "</option>";
                                                } else {
                                                    echo "<option value='" . $data->id_kategori . "'>" . $data->kategori . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <?= form_error('id_kategori', '<small class="text-danger">', '</small>'); ?>
                                        <div id="loading1" style="margin-top: 15px;">
                                            <img src="<?php echo base_url(); ?>assets/images/loading.gif" width="18"> <small>Loading...</small>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Sub Category</label>
                                        <select name="id_subkat" id="subcategory" class="form-control">
                                            <option value="">-- Choose Sub Category --</option>
                                            <?php
                                            foreach ($subcategory as $data) {
                                                if ($data->id_subkat == $wo->id_subkat) {
                                                    echo "<option selected='selected' value='" . $data->id_subkat . "'>" . $data->subkategori . "</option>";
                                                } else {
                                                    echo "<option value='" . $data->id_subkat . "'>" . $data->subkategori . "</option>";
                                                }
                                            }
                                            ?>
                                        </select>
                                        <?= form_error('id_subkat', '<small class="text-danger">', '</small>'); ?>
                                        <div id="loading" style="margin-top: 15px;">
                                            <img src="<?php echo base_url(); ?>assets/images/loading.gif" width="18"> <small>Loading...</small>
                                        </div>
                                    </div>
                                    <?php $this->load->view('zoom/availability_form_panel'); ?>
                                    <div class="form-group alert alert-danger" id="araim">
                                        <label>Select Asset</label><br>
                                        <input class="btn btn-default btn-flat" type="button" value="Click here!" data-toggle="modal" data-target="#myModal" />
                                        <div id="getAsset">

                                        </div>
                                        <input id="asset_id" name="id_perbekalan" class="form-control" type="hidden" value="<?= $wo->id_perbekalan ?>" readonly />
                                    </div>
                                    <div class="form-group">
                                        <?= form_error('id_perbekalan', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Issues</label>
                                        <textarea class="form-control" rows="4" name="issue" placeholder=""><?php echo $wo->issue; ?></textarea>
                                    </div>
                                    <div class="form-group">
                                        <label>Acknowledge by</label>
                                        <?= form_dropdown('acknowledge', $ack_options, $select_ack, 'class="form-control"'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Email Reference </label>
                                        <small class="text-danger">*optional</small>
                                        <input name="email_ref" class="form-control" placeholder="Email tambahan untuk diketahui" type="text" value="<?= $wo->email_ref ?>" />
                                        <?= form_error('email_ref', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Supporting Document (.pdf, .jpg, .rar, .zip)</label>
                                        <input name="ba_kerusakan" type="file" value="<?php echo $wo->ba_kerusakan ?>" id="kerusakan">
                                        <?php echo $wo->ba_kerusakan ?>
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-primary">Submit</button>
                                        <button type="reset" class="btn btn-default">Reset</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="panel panel-green">
                        <div class="panel-heading">
                            <i class="fa fa-user fa-fw"></i>
                            <b>Customer Detail</b>
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <input name="id_wo" class="form-control" type="hidden" value="<?php echo $wo->id_wo ?>" />
                                    <input name="id_karyawan" class="form-control" type="hidden" value="4" />
                                    <!-- <input name="created_by" class="form-control" type="hidden" value="<?php echo $pengguna->id_karyawan ?>" /> -->
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input name="name" class="form-control" type="text" value="<?= $wo->name ?>" readonly />
                                        <?= form_error('name', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>NIK</label>
                                        <input name="nik" class="form-control" type="text" value="<?= $wo->nik ?>" readonly />
                                        <?= form_error('nik', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Position</label>
                                        <input name="" class="form-control" type="text" value="<?= $wo->nama_jabatan ?>" readonly />
                                        <input name="id_jabatan" class="form-control" type="hidden" value="<?= $wo->id_jabatan ?>" readonly />
                                        <? //= form_dropdown('id_jabatan', $position_options, '', 'class="form-control"'); 
                                        ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Project</label>
                                        <input name="" class="form-control" type="text" value="<?= $wo->kode_project ?>" readonly />
                                        <input name="id_project" class="form-control" type="hidden" value="<?= $wo->id_project ?>" readonly />
                                        <? //= form_dropdown('id_project', $project_options, '', 'class="form-control"'); 
                                        ?>
                                    </div>
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input name="cp" class="form-control" type="text" value="<?= $wo->cp ?>" readonly />
                                        <?= form_error('cp', '<small class="text-danger">', '</small>'); ?>
                                    </div>
                                    <!-- <small class="text-danger">Please contact IT if your data does not match</small> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- /.row -->
    </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="myModal" role="dialog">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                    <div align="center">
                        <h4 class="modal-title">Search Asset</h4>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Asset No</label>
                                <input id="no-inv" name="no_inv" class="form-control" type="text" value="<?= @$post['no_inv'] ?>" />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Asset</label>
                                <input id="nama-aset" name="nama_aset" class="form-control" type="text" value="<?= @$post['nama_aset'] ?>" />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Merk</label>
                                <input id="merk" name="merk" class="form-control" type="text" value="<?= @$post['merk'] ?>" />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Model</label>
                                <input id="model" name="model" class="form-control" type="text" value="<?= @$post['model'] ?>" />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>S/N</label>
                                <input id="sn" name="sn" class="form-control" type="text" value="<?= @$post['sn'] ?>" />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>PIC</label>
                                <input id="nama" name="nama" class="form-control" type="text" value="<?= @$post['nama'] ?>" />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group">
                                <label>Project</label>
                                <input id="kode-project" name="kode_project" class="form-control" type="text" value="<?= @$post['kode_project'] ?>" />
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <div class="form-group" align="right">
                                <label>&nbsp;</label>
                                <br>
                                <button id="search-button" type="button" class="btn btn-primary btn-flat">
                                    <i class="fa fa-search"></i> Filter
                                </button>
                                <button id="reset-button" type="reset" name="reset" class="btn btn-flat">Reset</button>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="asset-list" class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() { // Ketika halaman sudah siap (sudah selesai di load)
            // Kita sembunyikan dulu untuk loadingnya
            $("#loading").hide();
            $("#loading1").hide();
            var id_perbekalan = "<?php echo $wo->id_perbekalan ?>";
            var asset = $("#asset").val();
            var kategori = $("#category").val();
            var subkategori = $("#subcategory").val();
            console.log("id_perbekalan : ", id_perbekalan);
            if (asset == "Company" &&
                (subkategori == 1 || subkategori == 2 || subkategori == 21 || subkategori == 12 || subkategori == 13)) {
                $("#araim").show();
            } else {
                $("#araim").hide();
                $("#asset_id").val("");
            }
            $('#getAsset').html('');
            $.ajax({
                url: 'http://192.168.32.37/arka-rest-server/api/araimv2',
                type: 'get',
                datatype: 'json',
                data: {
                    'arka-key': 'arka123',
                    'id': id_perbekalan
                },
                success: function(result) {
                    let asset = result.data;
                    console.log(asset);
                    if (id_perbekalan != 0) {
                        var trHTML = '';
                        trHTML +=
                            `<table class="table" style="border:0">
                    <tr>
                        <td>Asset</td>
                        <td>:</td>
                        <td><b>` + asset[0].asset_name + `</b></td>
                    </tr>
                    <tr>
                        <td>Merk</td>
                        <td>:</td>
                        <td><b>` + asset[0].brand_name + `</b></td>
                    </tr>
                    <tr>
                        <td>Model</td>
                        <td>:</td>
                        <td><b>` + asset[0].model_asset + `</b></td>
                    </tr>
                    <tr>
                        <td>S/N</td>
                        <td>:</td>
                        <td><b>` + asset[0].serial_no + `</b></td>
                    </tr>
                    <tr>
                        <td>PIC</td>
                        <td>:</td>
                        <td><b>` + asset[0].fullname + `</b></td>
                    </tr>
                    <tr>
                        <td>Project</td>
                        <td>:</td>
                        <td><b>` + asset[0].project_code + `</b></td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>:</td>
                        <td><b>` + asset[0].inventory_status + `</b></td>
                    </tr>`
                        '</table>';
                        $('#getAsset').append(trHTML);
                        $('#asset_id').val(id_perbekalan);
                    }
                    //  else {
                    //     $('#getAsset').html(`
                    //     <div class="form-group alert alert-danger">
                    //         <h4 class="text-center">` + result.message + `</h4>
                    //     </div>`);
                    // }
                }
            });

            $("#asset").change(function() { // Ketika user mengganti atau memilih data provinsi
                $("#category").hide(); // Sembunyikan dulu combobox kota nya
                $("#loading1").show(); // Tampilkan loadingnya

                $.ajax({
                    type: "POST", // Method pengiriman data bisa dengan GET atau POST
                    url: "<?php echo base_url("wo/editListCategory/$wo->id_wo"); ?>", // Isi dengan url/path file php yang dituju
                    data: {
                        asset: $("#asset").val()
                    }, // data yang akan dikirim ke file yang dituju
                    dataType: "json",
                    beforeSend: function(e) {
                        if (e && e.overrideMimeType) {
                            e.overrideMimeType("application/json;charset=UTF-8");
                        }
                    },
                    success: function(response) { // Ketika proses pengiriman berhasil
                        $("#loading1").hide(); // Sembunyikan loadingnya
                        // set isi dari combobox kota
                        // lalu munculkan kembali combobox kotanya
                        $("#category").html(response.list_category).show();
                    },
                    error: function(xhr, ajaxOptions, thrownError) { // Ketika ada error
                        alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError); // Munculkan alert error
                    }
                });
            });
            $("#category").change(function() { // Ketika user mengganti atau memilih data provinsi
                $("#subcategory").hide(); // Sembunyikan dulu combobox kota nya
                $("#loading").show(); // Tampilkan loadingnya

                $.ajax({
                    type: "POST", // Method pengiriman data bisa dengan GET atau POST
                    url: "<?php echo base_url("wo/editListSubCategory/$wo->id_wo"); ?>", // Isi dengan url/path file php yang dituju
                    data: {
                        id_kategori: $("#category").val(),
                        asset: $("#asset").val()
                    }, // data yang akan dikirim ke file yang dituju
                    dataType: "json",
                    beforeSend: function(e) {
                        if (e && e.overrideMimeType) {
                            e.overrideMimeType("application/json;charset=UTF-8");
                        }
                    },
                    success: function(response) { // Ketika proses pengiriman berhasil
                        $("#loading").hide(); // Sembunyikan loadingnya
                        // set isi dari combobox kota
                        // lalu munculkan kembali combobox kotanya
                        $("#subcategory").html(response.list_subcategory).show();
                    },
                    error: function(xhr, ajaxOptions, thrownError) { // Ketika ada error
                        alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError); // Munculkan alert error
                    }
                });
            });
            $("#subcategory").change(function() {
                var asset = $("#asset").val();
                var kategori = $("#category").val();
                var subkategori = $("#subcategory").val();
                // console.log(asset);
                // console.log(kategori);
                // console.log(subkategori);
                if (asset == "Company" &&
                    (subkategori == 1 || subkategori == 2 || subkategori == 21 || subkategori == 12 || subkategori == 13)) {
                    $("#araim").show();
                } else {
                    $("#araim").hide();
                    $("#asset_id").val("");
                }
            });
        });
    </script>
    <script src="<?php echo base_url(); ?>assets/js/script-new.js" type="text/javascript"></script>