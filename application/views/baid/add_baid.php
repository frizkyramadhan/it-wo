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
                                            <label>Date</label>
                                            <input id="wo_date" class="form-control" type="text" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label>Name</label>
                                            <input id="wo_name" class="form-control" type="text" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label>NIK</label>
                                            <input id="wo_nik" class="form-control" type="text" readonly />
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
                                            <label>Category</label>
                                            <input id="wo_subkat" class="form-control" type="text" readonly />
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
                        <div class="panel panel-green">
                            <div class="panel-heading">
                                <i class="fa fa-edit fa-fw"></i>
                                <b>Detail BAST User ID & Password</b>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label>BAST No</label>
                                            <input name="no_baid" class="form-control" type="text" value="<?php echo $no_baid; ?>/BAID/ITY/<?php echo $bulan; ?>/<?php echo $years; ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                            <label>Date</label>
                                            <input name="date_baid" class="form-control" type="date" />
                                        </div>
                                        <div class="form-group">
                                            <label>Technician</label>
                                            <?= form_dropdown('id_karyawan', $it_options, '', 'class="form-control"'); ?>
                                        </div>
                                        <div class="form-group">
                                            <label>User ID</label>
                                            <input name="userid" class="form-control" type="text" />
                                        </div>
                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-primary">Submit Button</button>
                                            <button type="reset" class="btn btn-default">Reset Button</button>
                                        </div>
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
                            url: "<?php echo base_url("baid/getWoDetail"); ?>", // Isi dengan url/path file php yang dituju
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
                                $("#wo_nik").html(response.woDetail).val(response.woDetail.nik);
                                $("#wo_date").html(response.woDetail).val(response.woDetail.date);
                                $("#wo_position").html(response.woDetail).val(response.woDetail.nama_jabatan);
                                $("#wo_project").html(response.woDetail).val(response.woDetail.kode_project);
                                $("#wo_subkat").html(response.woDetail).val(response.woDetail.subkategori);
                                $("#wo_issue").html(response.woDetail).val(response.woDetail.issue);
                            },
                            error: function(xhr, ajaxOptions, thrownError) { // Ketika ada error
                                alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError); // Munculkan alert error
                            }
                        });
                    });
                });
            </script>
            <script src="<?php echo base_url(); ?>assets/js/script.js" type="text/javascript"></script>