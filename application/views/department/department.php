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
                    Department Table
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <?php echo anchor('department/add', '+ Add Department Data', 'class="btn btn-outline btn-primary"') ?>
                    <br><br>
                    <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Department Name</th>
                        <th>Action</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php $i = 1 ?>
                            <?php foreach ($departemen as $row): ?>
                            <td><?php echo $i++?></td>
                            <td><?php echo $row->nama_dept; ?></td>
                            <td><?php echo anchor('department/edit/'.$row->id_dept, 'Edit', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('department/delete/'.$row->id_dept, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs')); ?></td>
                        </tr>
                        <?php endforeach?>
                    </tbody>
                </table>
                        
    </div>
                          </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
      </div>
</div>
<script>
$(document).ready(function() {
    $('#dataTables-example').dataTable();
});
</script>