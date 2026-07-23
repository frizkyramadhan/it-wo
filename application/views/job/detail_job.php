<script type="text/javascript">
  (function($) {
    $(function() {
      parent.jQuery.colorbox.close();
      return false;
    });
  })(jQuery);
</script>
<div id="page-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <h1 class="page-header"><?php echo $subtitle; ?></h1>
    </div>
    <!-- /.col-lg-12 -->
  </div>
  <!-- /.row -->
  <a href="<?= base_url('job') ?>" class="btn btn-primary"><i class="fa fa-arrow-circle-o-left"></i> Back</a>
  <br><br>
  <div class="row">
    <div class="col-lg-4">
      <div class="panel panel-default">
        <div class="panel-heading">
          Detail Job Activity Data
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-lg-12">
              <div class="form-group">
                <label>Job Code</label>
                <input name="job_code" class="form-control" placeholder="Job Code" value="<?php echo $job->job_code ?>" readonly />
              </div>
              <div class="form-group">
                <label>Job Name</label>
                <input name="job_name" class="form-control" placeholder="Job Name" value="<?php echo $job->job_name ?>" readonly />
              </div>
              <a href="<?= base_url('job/edit/' . $job->id_job) ?>" class="btn btn-success">Edit</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-8">
      <div class="panel panel-default">
        <div class="panel-heading">
          Detail KPI Score
        </div>
        <div class="panel-body">
          <div class="row">
            <div class="col-lg-12">
              <form role="form" action="" method="post">
                <div class="table-responsive">
                  <table id="kpi" class="table table-striped table-bordered table-hover">
                    <thead>
                      <tr>
                        <th>Sub Category</th>
                        <th>Score</th>
                        <th width="15%" class="text-center"><button id="add" type="button" class="btn btn-sm btn-primary"><i class="fa fa-plus"></i></button></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if ($kpis) : ?>
                        <?php foreach ($kpis as $kpi) : ?>
                          <tr>
                            <td>
                              <?= $kpi->kategori ?> - <?= $kpi->subkategori ?>
                            </td>
                            <td>
                              <?= $kpi->score ?>
                            </td>
                            <td class="text-center">
                              <a class="btn btn-sm btn-warning" data-toggle="modal" data-target="#myModal<?= $kpi->id_jobsub ?>"><i class="fa fa-pencil"></i></a>
                              <a href="<?= base_url('job/delete_score/' . $kpi->id_job . '/' . $kpi->id_jobsub) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete this score?')"><i class="fa fa-times"></i></a>
                            </td>
                          </tr>
                        <?php endforeach; ?>
                      <?php endif; ?>
                      <tr>
                        <td>
                          <select name="id_subkat[]" class="form-control" id="subcategory">
                            <option value="">- Choose -</option>
                            <?php
                            foreach ($subcategories as $data) {
                              echo "<option value='" . $data->id_subkat . "'>" . $data->kategori . " - " . $data->subkategori . "</option>";
                            }
                            ?>
                          </select>
                        </td>
                        <td>
                          <input name="score[]" class="form-control" type="text" value="" />
                        </td>
                        <td class="text-center"><button type="button" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button></td>
                      </tr>
                    </tbody>
                  </table>
                  <button type="submit" class="btn btn-default">Save</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?php foreach ($kpis as $kpi) : ?>
  <!-- Modal -->
  <div class="modal fade" id="myModal<?= $kpi->id_jobsub ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title" id="myModalLabel">Edit Score</h4>
        </div>
        <form action="<?= base_url('job/edit_score/' . $kpi->id_job . '/' . $kpi->id_jobsub) ?>" method="post">
          <div class="modal-body">
            <div class="row">
              <div class="col-lg-12">
                <div class="form-group">
                  <label>Category Name</label>
                  <input name="kategori" class="form-control" placeholder="Category Name" value="<?php echo $kpi->kategori ?>" readonly />
                </div>
                <div class="form-group">
                  <label>Sub Category Name</label>
                  <input name="subkategori" class="form-control" placeholder="Sub Category Name" value="<?php echo $kpi->subkategori ?>" readonly />
                </div>
                <div class="form-group">
                  <label>Score</label>
                  <input name="score" class="form-control" value="<?= $kpi->score ?>" required />
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>
      <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
  </div>
  <!-- /.modal -->
<?php endforeach; ?>

<!-- make script for table kpi for dynamic add row -->
<script type="text/javascript">
  $("#add").on('click', function() {
    addKpiDetail();
  });

  function addKpiDetail() {
    var tr = `<tr>
                <td>
                  <select name="id_subkat[]" class="form-control" id="subcategory">
                    <option value="">- Choose -</option>
                    <?php
                    foreach ($subcategories as $data) {
                      echo "<option value='" . $data->id_subkat . "'>" . $data->kategori . " - " . $data->subkategori . "</option>";
                    }
                    ?>
                  </select>
                </td>
                <td>
                  <input name="score[]" class="form-control" type="text" value="" />
                </td>
                <td class="text-center"><button type="button" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button></td>
              </tr>`;
    $("#kpi").append(tr);
  }

  $(document).on('click', '#kpi .btn-danger', function() {
    $(this).parents('tr').remove();
  });
</script>