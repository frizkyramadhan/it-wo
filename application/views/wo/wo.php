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
            <!-- <pre><?php print_r($query) ?></pre> -->
            <div class="panel panel-default" id="accordion">
                <div class="panel-heading" data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                    <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                        <i class="fa fa-search"></i> <b>Filter</b>
                    </a>
                </div>
                <div id="collapseOne" class="panel-collapse collapse">
                    <div class="panel-body">
                        <form action="" method="post">
                            <div class="row">
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>From</label>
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
                                        <label>WO No.</label>
                                        <input name="no_wo" class="form-control" type="text" value="<?= @$post['no_wo'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>NIK</label>
                                        <input name="nik" class="form-control" type="text" value="<?= @$post['nik'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input name="name" class="form-control" type="text" value="<?= @$post['name'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>WO Project</label>
                                        <select name="place" class="form-control">
                                            <option value="">- All -</option>
                                            <?php foreach ($project as $pro => $data) { ?>
                                                <option value="<?= $data->kode_project ?>" <?= @$post['place'] == $data->kode_project ? 'selected' : '' ?>><?= $data->kode_project ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Asset</label>
                                        <select name="asset" class="form-control" id="asset">
                                            <option value="">- All -</option>
                                            <option value="Company" <?= @$post['asset'] == 'Company' ? 'selected' : '' ?>>Company Asset</option>
                                            <option value="Personal" <?= @$post['asset'] == 'Personal' ? 'selected' : '' ?>>Personal Asset</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Category</label>
                                        <select name="category" class="form-control" id="category">
                                            <option value="">- All -</option>
                                            <?php
                                            foreach ($category as $data) {
                                                if ($data->id_kategori == @$post['category']) {
                                                    echo "<option selected='selected' value='" . $data->id_kategori . "'>" . $data->kategori . "</option>";
                                                } else {
                                                    echo "<option value='" . $data->id_kategori . "'>" . $data->kategori . "</option>";
                                                }
                                            }
                                            ?>
                                            <?php //foreach ($category as $cat => $data) { 
                                            ?>
                                            <!-- <option value="<?= $data->id_kategori ?>" <?= @$post['category'] == $data->id_kategori ? 'selected' : '' ?>><?= $data->kategori ?></option> -->
                                            <?php //} 
                                            ?>
                                        </select>
                                        <div id="loading" style="margin-top: 15px;">
                                            <img src="<?php echo base_url(); ?>assets/images/loading.gif" width="18"> <small>Loading...</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Sub Category</label>
                                        <select name="subcategory" class="form-control" id="subcategory">
                                            <option value="">- All -</option>
                                            <?php
                                            foreach ($subcategory as $data) {
                                                if ($data->id_subkat == @$post['subcategory']) {
                                                    echo "<option selected='selected' value='" . $data->id_subkat . "'>" . $data->subkategori . "</option>";
                                                } else {
                                                    echo "<option value='" . $data->id_subkat . "'>" . $data->subkategori . "</option>";
                                                }
                                            }
                                            ?>
                                            <?php //foreach ($subcategory as $scat => $data) { 
                                            ?>
                                            <!-- <option value="<?= $data->id_subkat ?>" <?= @$post['subcategory'] == $data->id_subkat ? 'selected' : '' ?>><?= $data->subkategori ?></option> -->
                                            <?php //} 
                                            ?>
                                        </select>
                                        <div id="loading1" style="margin-top: 15px;">
                                            <img src="<?php echo base_url(); ?>assets/images/loading.gif" width="18"> <small>Loading...</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="">- All -</option>
                                            <option value="Waiting" <?= @$post['status'] == 'Waiting' ? 'selected' : '' ?>>Waiting</option>
                                            <option value="Process" <?= @$post['status'] == 'Process' ? 'selected' : '' ?>>Process</option>
                                            <option value="Finished" <?= @$post['status'] == 'Finished' ? 'selected' : '' ?>>Finished</option>
                                            <option value="Canceled" <?= @$post['status'] == 'Canceled' ? 'selected' : '' ?>>Canceled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Technician</label>
                                        <select name="technician" class="form-control">
                                            <option value="">- All -</option>
                                            <?php foreach ($technician as $tech => $data) { ?>
                                                <option value="<?= $data->id_karyawan ?>" <?= @$post['technician'] == $data->id_karyawan ? 'selected' : '' ?>><?= $data->nama ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3">
                                    <div class="form-group">
                                        <label>Issue</label>
                                        <input name="issue" class="form-control" type="text" value="<?= @$post['issue'] ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-12">
                                    <div class="form-group" align="right">
                                        <br>
                                        <button type="submit" name="filter" class="btn btn-primary btn-flat">
                                            <i class="fa fa-search"></i> Filter
                                        </button>
                                        <button type="submit" name="reset" class="btn btn-flat">Reset</button>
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
                    <b>Work Order Table</b>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="row">
                        <div class="col-mb-3">
                            <div class="col-lg-6">
                                <a href="<?php echo site_url('wo/add'); ?>" class="btn btn-outline btn-primary">+ Add Work Order</a>
                                <?php
                                $nik = $this->session->userdata('nik');
                                $data_pengguna = $this->login_m->dataPengguna($nik);
                                ?>
                                <?php if ($data_pengguna->level == "Admin") : ?>
                                    <a href="<?php echo base_url('wo/export'); ?>" class="btn btn-outline btn-primary" onclick="return confirm('Do you want to export this WO?')">Export WO</a>
                                <?php endif; ?>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group" align="right">
                                    <span class="text-right"><?= $pagination ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th width="5%">No</th>
                                            <th width="10%">WO Number</th>
                                            <th>NIK</th>
                                            <th>Name</th>
                                            <th>Date</th>
                                            <th>WO Project</th>
                                            <th width="10%">Category</th>
                                            <th>Issue</th>
                                            <th>Status</th>
                                            <th>
                                                <div align="center">Action</div>
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($row->result())) : ?>
                                            <td colspan="9">
                                                <div align="center">No Data Available</div>
                                            </td>
                                        <?php else : ?>
                                            <?php $no = $this->uri->segment(3) ? $this->uri->segment(3) + 1 : 1; ?>
                                            <?php foreach ($row->result() as $key => $data) : ?>
                                                <tr>
                                                    <td style="width:5%;"><?= $no++ ?>.</td>
                                                    <td>
                                                        <?= $data->no_wo ?><br>
                                                        <?php if ($data->rate == 0) {
                                                            echo $data->rate_status;
                                                        } else {
                                                            for ($i = 1; $i <= 5; $i++) {
                                                                if ($i <= $data->rate) {
                                                                    echo '<i class="fa fa-star rated"></i>';
                                                                } else {
                                                                    echo '<i class="fa fa-star"></i>';
                                                                }
                                                            }
                                                        } ?>
                                                    </td>
                                                    <td><?= $data->nik ?></td>
                                                    <td><?= $data->name ?></td>
                                                    <td><?= $data->date ?></td>
                                                    <td><?= $data->place ?></td>
                                                    <td><?= $data->subkategori ?></td>
                                                    <td><textarea cols="30" rows="2" disabled><?php echo $data->issue; ?></textarea></td>
                                                    <td><?= $data->status ?></td>
                                                    <td>
                                                        <div align="center">
                                                            <?php echo anchor('wo/detail/' . $data->id_wo, 'Detail', array('class' => 'btn btn-outline btn-success btn-xs')) ?>
                                                            <?php if ($data_pengguna->level == "Admin") : ?>
                                                                <?php echo anchor('wo/delete/' . $data->id_wo, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs', 'onclick' => "return confirm('Are you sure want to delete this WO?')")); ?>
                                                            <?php endif; ?>
                                                        </div>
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
        $('#mytable').dataTable();
    });
</script> -->
<!-- <script type="text/javascript">
    $(document).ready(function() {
        $.fn.dataTableExt.oApi.fnPagingInfo = function(oSettings) {
            return {
                "iStart": oSettings._iDisplayStart,
                "iEnd": oSettings.fnDisplayEnd(),
                "iLength": oSettings._iDisplayLength,
                "iTotal": oSettings.fnRecordsTotal(),
                "iFilteredTotal": oSettings.fnRecordsDisplay(),
                "iPage": Math.ceil(oSettings._iDisplayStart / oSettings._iDisplayLength),
                "iTotalPages": Math.ceil(oSettings.fnRecordsDisplay() / oSettings._iDisplayLength)
            };
        };
        var t = $("#mytable").dataTable({
            initComplete: function() {
                var api = this.api();
                $('#mytable_filter input')
                    .off('.DT')
                    .on('keyup.DT', function(e) {
                        if (e.keyCode == 13) {
                            api.search(this.value).draw();
                        }
                    });
            },
            // oLanguage: {
            //     sProcessing: "loading..."
            // },
            processing: true,
            serverSide: true,
            ajax: {
                "url": "wo/json",
                "type": "POST"
            },
            columns: [{
                    "data": "id_wo",
                    "orderable": false
                },
                {
                    "data": "no_wo"
                },
                {
                    "data": "nik"
                },
                {
                    "data": "name"
                },
                {
                    "data": "date"
                },
                {
                    "data": "place"
                },
                {
                    "data": "subkategori"
                },
                {
                    "data": "status"
                },
                {
                    "data": "action",
                    "orderable": false
                }
            ],
            order: [
                [1, 'desc']
            ],
            rowCallback: function(row, data, iDisplayIndex) {
                var info = this.fnPagingInfo();
                var page = info.iPage;
                var length = info.iLength;
                var index = page * length + (iDisplayIndex + 1);
                $('td:eq(0)', row).html(index);
            }
        });
    });
</script> -->

<script>
    $(document).ready(function() { // Ketika halaman sudah siap (sudah selesai di load)
        // Kita sembunyikan dulu untuk loadingnya
        $("#loading").hide();
        $("#loading1").hide();

        $("#asset").change(function() { // Ketika user mengganti atau memilih data provinsi
            $("#category").hide(); // Sembunyikan dulu combobox kota nya
            $("#loading").show(); // Tampilkan loadingnya

            $.ajax({
                type: "POST", // Method pengiriman data bisa dengan GET atau POST
                url: "<?php echo base_url("wo/listCategory"); ?>", // Isi dengan url/path file php yang dituju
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
                    $("#loading").hide(); // Sembunyikan loadingnya
                    // set isi dari combobox kota
                    // lalu munculkan kembali combobox kotanya
                    $("#category").html(response.list_category).show();
                    console.log(asset);
                },
                error: function(xhr, ajaxOptions, thrownError) { // Ketika ada error
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError); // Munculkan alert error
                }
            });
        });
        $("#category").change(function() { // Ketika user mengganti atau memilih data provinsi
            $("#subcategory").hide(); // Sembunyikan dulu combobox kota nya
            $("#loading1").show(); // Tampilkan loadingnya

            $.ajax({
                type: "POST", // Method pengiriman data bisa dengan GET atau POST
                url: "<?php echo base_url("wo/listSubCategory"); ?>", // Isi dengan url/path file php yang dituju
                data: {
                    asset: $("#asset").val(),
                    id_kategori: $("#category").val()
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
                    $("#subcategory").html(response.list_subcategory).show();
                },
                error: function(xhr, ajaxOptions, thrownError) { // Ketika ada error
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError); // Munculkan alert error
                }
            });
        });
    });
</script>

<style>
    .fa-star {
        font-size: 20px;
        color: #ccc;
    }

    .fa-star.rated {
        color: #ffcc00;
        /* Highlighted star color */
    }
</style>