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
                    User Table
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <?php echo anchor('user/add', '+ Add User Data', 'class="btn btn-outline btn-primary"') ?>
					<?php echo anchor('user/add_multiple', '+ Add Multiple User Data', 'class="btn btn-outline btn-primary"') ?>
                    <br><br>
                    <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                    <thead>
                        <tr>
                            <th>NIK</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Department</th>
                            <th>Project</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <?php foreach ($karyawan as $row): ?>
                            <td><?php echo $row->nik; ?></td>
                            <td><?php echo $row->nama; ?></td>
                            <td><?php echo $row->nama_jabatan; ?></td>
                            <td><?php echo $row->nama_dept; ?></td>
                            <td><?php echo $row->nama_project; ?></td>
                            <td><?php echo anchor('user/detail/'.$row->id_karyawan, 'Detail', array('class' => 'btn btn-outline btn-default btn-xs')) . ' ' . anchor('user/edit/'.$row->id_karyawan, 'Edit', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('user/delete/'.$row->id_karyawan, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs')) . ' ' . anchor('user/upload/'.$row->id_karyawan, 'Upload', array('class' => 'btn btn-outline btn-info btn-xs')); ?></td>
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