<div id="page-wrapper">
   <div class="row">
      <div class="col-lg-12">
         <h1 class="page-header"><?php echo $subtitle ?></h1>
      </div>

      <div class="col-lg-12">
         <h3>User Approval</h3>
         <?php if ($pengguna->level == "Super User" || $pengguna->level == "Ultimate User" || $pengguna->level == "Admin") : ?>
            <?php if ($wo_ack == array()) : ?>
               <p>You don't have Work Order to be approved.</p>
               <hr>
            <?php else : ?>
               <div class="table-responsive">
                  <table class="table">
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
                     </tbody>
                  </table>
               </div>
            <?php endif; ?>
         <?php endif; ?>
      </div>

      <div class="col-lg-12">

         <h3>IT Superintendent Approval</h3>
         <?php if ($wo_approve == array()) : ?>
            <p>You don't have Work Order to be approved.</p>
            <hr>
         <?php else : ?>
            <div class="table-responsive">
               <table class="table">
                  <thead>
                     <tr>
                        <th width="5%">No</th>
                        <th width="10%">WO Number</th>
                        <th width="15%">Name</th>
                        <th width="40%">Issue</th>
                        <th width="5%" class="text-right">Duration</th>
                        <th width="5%">Status</th>
                        <?php if ($pengguna->nik == "10917") : ?>
                           <th width="15%">
                              <div align='center'>Action</div>
                           </th>
                        <?php endif; ?>
                     </tr>
                  </thead>
                  <tbody>
                     <tr>
                        <?php $i = 1; ?>
                        <?php foreach ($wo_approve as $row) : ?>
                           <td><?php echo $i++; ?></td>
                           <td><a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a></td>
                           <td><?php echo $row->name; ?></td>
                           <td><textarea cols="50" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                           <?php
                           $datel1 = new DateTime($row->date_app_l1);
                           $today = new DateTime("today");
                           $interval = $datel1->diff($today);
                           $title = $interval->y . " years, " . $interval->m . " months, " . $interval->d . " days ";
                           ?>
                           <td class="text-right 
                               <?php
                                 if ($interval->days < 4) {
                                    echo "text-success";
                                 } else {
                                    echo "text-danger";
                                 } ?>">
                              <p title="<?= $title ?>"><?= $interval->days . ' days'; ?></p>
                           </td>
                           <td><?php echo $row->app_status_l2; ?></td>
                           <?php if ($pengguna->nik == "10917") : ?>
                              <td>
                                 <div align='center'><?php echo anchor('wo/admin_approve/' . $row->id_wo, 'Approve', array('class' => 'btn btn-outline btn-success btn-xs', 'onclick' => "return confirm('Are you sure want to approve and process this WO?')")) . ' ' . anchor('wo/admin_disapprove/' . $row->id_wo, 'Disapprove', array('class' => 'btn btn-outline btn-danger btn-xs', 'onclick' => "return confirm('Are you sure want to disapprove this WO?')")); ?></div>
                              </td>
                           <?php endif; ?>
                     </tr>
                  <?php endforeach ?>
                  </tbody>
               </table>
            </div>
         <?php endif; ?>
      </div>

      <div class="col-lg-12">
         <h3>IT Assignment</h3>
         <?php if ($pengguna->level == "Admin") : ?>
            <?php if ($wo_process == array()) : ?>
               <p>You don't have Work Order to be done.</p>
               <hr>
            <?php else : ?>
               <div class="table-responsive">
                  <table class="table table-hover table-condensed">
                     <?php $i = 1; ?>
                     <?php foreach ($wo_process as $row) : ?>
                        <thead>
                           <tr class="info">
                              <th width="5%">No</th>
                              <th width="10%">WO Number</th>
                              <th width="15%">Name</th>
                              <th width="35%">Issue</th>
                              <th>
                                 <div align='center'>Duration</div>
                              </th>
                              <th width="15%" class="text-center">Troubleshooter</th>
                              <th width="5%">
                                 <div align='center'>Action</div>
                              </th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td><?php echo $i++; ?></td>
                              <td><a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a></td>
                              <td><?php echo $row->name; ?></td>
                              <td><textarea cols="50" rows="2" disabled><?php echo $row->issue; ?></textarea></td>
                              <?php
                              $datel2 = new DateTime($row->date_app_l2);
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
                                    <?php if ($pengguna->nik == "10917") : ?>
                                       <?php if ($row->nama == "Administrator") : ?>
                                          <select id="id_karyawan_<?= $row->id_wo ?>" name="id_karyawan" class="form-control text-center">
                                             <option value="">-- Choose --</option>
                                             <?php
                                             foreach ($tech as $t) {
                                                echo "<option data-name='" . $t->nama . "' value='" . $t->id_karyawan . "'>" . $t->nama . "</option>";
                                             }
                                             ?>
                                          </select>
                                          <div id="loading<?= $row->id_wo ?>" style="margin-top: 15px;">
                                             <img src="<?php echo base_url(); ?>assets/images/loading.gif" width="18"> <small>Loading...</small>
                                          </div>
                                       <?php else : ?>
                                          <?php echo $row->nama; ?>
                                       <?php endif; ?>
                                    <?php else : ?>
                                       <?php echo $row->nama; ?>
                                    <?php endif; ?>
                                 </div>
                              </td>
                              <td>
                                 <div align='center'>
                                    <?php if ($pengguna->id_karyawan == $row->id_karyawan) {
                                       echo anchor('wo/cancelJob/' . $row->id_wo, 'Cancel this Job', array('class' => 'btn btn-outline btn-danger', 'onclick' => "return confirm('Are you sure want to cancel this WO?')"));
                                    } elseif ($row->id_karyawan == 4) {
                                       echo anchor('wo/processBy/' . $row->id_wo, 'Take this Job', array('class' => 'btn btn-outline btn-success', 'onclick' => "return confirm('Are you sure want to process this WO?')"));
                                    } else {
                                       echo "<button type='button' class='btn btn-default disabled'>This job has been taken.</button>";
                                    } ?>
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
                           <?php $activity = $this->db->query('select activity.*, wo.no_wo, j1.job_code as code_job, j1.job_name as name_job, j2.job_code as code_jobsub, j2.job_name as name_jobsub, score, nama from activity 
                            join wo on activity.id_wo = wo.id_wo 
                            left join job j1 on activity.id_job = j1.id_job
                            left join job_subkategori on activity.id_jobsub = job_subkategori.id_jobsub
                            left join job j2 on job_subkategori.id_job = j2.id_job
                            join karyawan on activity.id_karyawan = karyawan.id_karyawan
                            where wo.id_wo = ' . $row->id_wo)->result(); ?>
                           <?php if ($activity) : ?>
                              <tr>
                                 <th></th>
                                 <th>PIC</th>
                                 <th>Job</th>
                                 <th colspan="2">Detail</th>
                                 <th class="text-center">Start</th>
                                 <th class="text-center">Finish</th>
                              </tr>
                              <?php foreach ($activity as $act) : ?>
                                 <?php if ($act->help == 1) : ?>
                                    <tr class="danger">
                                    <?php endif; ?>
                                    <td></td>
                                    <td><?php echo $act->nama; ?></td>
                                    <td>
                                       <?php if ($act->id_jobsub) : ?>
                                          <?php echo $act->code_jobsub; ?> - <?php echo $act->name_jobsub ?>
                                       <?php else : ?>
                                          <?php echo $act->code_job; ?> - <?php echo $act->name_job ?>
                                       <?php endif; ?>
                                    </td>
                                    <td colspan="2"><?php echo $act->detail; ?></td>
                                    <td class="text-center"><?php echo $act->start_date; ?> <?php echo $act->start_time; ?></td>
                                    <td class="text-center"><?php echo $act->finish_date; ?> <?php echo $act->finish_time; ?></td>
                                    </tr>
                                 <?php endforeach ?>
                              <?php endif; ?>
                           <?php endforeach ?>
                        </tbody>
                  </table>
               </div>
            <?php endif; ?>
         <?php endif; ?>
      </div>
      <!-- /.row -->
   </div>
   <!-- /#page-wrapper -->

   <script>
      $(document).ready(function() {
         // auto refresh page after 5 minutes
         setInterval('refreshPage()', 300000);
      });

      function refreshPage() {
         location.reload();
      }


      // id_karyawan onchange function set id_karyawan to database
      <?php foreach ($wo_process as $row) : ?>
         $("#loading<?= $row->id_wo ?>").hide();
         $(document).ready(function() {
            $('#id_karyawan_<?= $row->id_wo ?>').change(function() {
               var id_karyawan = $(this).val();
               var id_wo = <?php echo $row->id_wo; ?>;
               var selectedOption = $(this).find('option:selected');
               var karyawanName = selectedOption.data('name');

               var confirmation = confirm("Are you sure want to assign this job to " + karyawanName + " ?");
               if (confirmation) {
                  $("#loading<?= $row->id_wo ?>").show();
                  $.ajax({
                     url: "<?php echo base_url(); ?>wo/set_karyawan",
                     method: "POST",
                     data: {
                        id_karyawan: id_karyawan,
                        id_wo: id_wo
                     },
                     success: function(data) {
                        // alert(data);
                        location.reload();
                     }
                  });
               } else {
                  location.reload();
               }
            });
         });
      <?php endforeach; ?>
   </script>
