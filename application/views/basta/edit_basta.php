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
       <div class="row">
          <div class="col-lg-12">
             <div class="panel panel-default">
                <div class="panel-heading">
                   BAST Aplikasi No: <b><?php echo $basta->no_basta; ?></b> | Date: <b><?php echo $basta->tgl_basta; ?></b>
                </div>
                <div class="panel-body">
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
                                     <!-- <pre><?php print_r($wo) ?></pre> -->
                                     <div class="col-lg-12">
                                        <div class="form-group">
                                           <label>WO Number</label>
                                           <select name="id_wo" id="id_wo" class="form-control">
                                              <option value="">Choose Work Order</option>
                                              <?php
                                                foreach ($wo_list as $data) {
                                                   if ($data->id_wo == $wo->id_wo) {
                                                      echo "<option selected='selected' value='" . $data->id_wo . "'>" . $data->no_wo . "</option>";
                                                   } else {
                                                      echo "<option value='" . $data->id_wo . "'>" . $data->no_wo . "</option>";
                                                   }
                                                }
                                                ?>
                                           </select>
                                           <!-- <input id="no_wo" class="form-control" type="text" value="<?= $wo->no_wo ?>" readonly /> -->
                                        </div>
                                        <div class="form-group">
                                           <label>Date</label>
                                           <input id="wo_date" class="form-control" type="text" value="<?= $wo->date ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                           <label>Name</label>
                                           <input id="wo_name" class="form-control" type="text" value="<?= $wo->name ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                           <label>NIK</label>
                                           <input id="wo_nik" class="form-control" type="text" value="<?= $wo->nik ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                           <label>Position</label>
                                           <input id="wo_position" class="form-control" type="text" value="<?= $wo->nama_jabatan ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                           <label>Project</label>
                                           <input id="wo_project" class="form-control" type="text" value="<?= $wo->kode_project ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                           <label>Category</label>
                                           <input id="wo_subkat" class="form-control" type="text" value="<?= $wo->subkategori ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                           <label>Issue</label>
                                           <textarea class="form-control" rows="4" id="wo_issue" readonly><?= $wo->issue ?></textarea>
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
                                  <b>Detail BAST Aplikasi</b>
                               </div>
                               <div class="panel-body">
                                  <div class="row">
                                     <!-- <pre><?php print_r($basta) ?></pre> -->
                                     <div class="col-lg-12">
                                        <div class="form-group">
                                           <label>BAST No</label>
                                           <input name="no_basta" class="form-control" type="text" value="<?= $basta->no_basta ?>" readonly />
                                        </div>
                                        <div class="form-group">
                                           <label>Date</label>
                                           <input name="tgl_basta" class="form-control" type="date" value="<?= $basta->tgl_basta ?>" />
                                        </div>
                                        <div class="form-group">
                                           <label>Technician</label>
                                           <?= form_dropdown('id_karyawan', $it_name, $select_it, 'class="form-control"');
                                             ?>
                                           <!-- <input name="id_karyawan" class="form-control" type="text" value="<?= $basta->nama ?>" readonly /> -->
                                        </div>
                                        <div class="form-group">
                                           <label>Aplication Name</label>
                                           <input name="nama_aplikasi" class="form-control" type="text" value="<?= $basta->nama_aplikasi ?>" />
                                        </div>
                                        <div class="form-group">
                                           <label>Aplication Detail</label>
                                           <textarea class="form-control" rows="6" name="rincian_aplikasi"><?= $basta->rincian_aplikasi ?></textarea>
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
                </div>
             </div>
          </div>
       </div>

       <script>
          $(document).ready(function() { // Ketika halaman sudah siap (sudah selesai di load)
             $("#id_wo").change(function() { // Ketika user mengganti atau memilih data it-wo
                $.ajax({
                   type: "POST", // Method pengiriman data bisa dengan GET atau POST
                   url: "<?php echo base_url("basta/getWoDetail"); ?>", // Isi dengan url/path file php yang dituju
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