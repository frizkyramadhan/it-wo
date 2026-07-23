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
                    Table User Access
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    
                    <?php echo anchor('access/add', '+ Add User Access', 'class="btn btn-outline btn-primary"') ?>
					<?php echo anchor('access/add_multiple', '+ Add Multiple User Access', 'class="btn btn-outline btn-primary"') ?>
                    <br><?php // print_r($id_akses);?><br>
                    <div class="table-responsive">
                        
                    <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                <th>NIK</th>
                                <th>Name</th>
                                <th>Password</th>
                                <th>Level</th>
                                <th>Status</th>
                                <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                <?php $i = 1 ?>
                                <?php foreach ($akses as $row): ?>
                                <td><?php echo $i++?></td>
                                <td><?php echo $row->nik; ?></td>
                                <td><?php echo $row->nama; ?></td>
                                <td><?php echo $row->password; ?></td>
                                <td><?php echo $row->level; ?></td>
                                <td><?php echo $row->status; ?></td>
                                <td><?php echo anchor('access/edit/'.$row->id_akses, 'Edit', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('access/delete/'.$row->id_akses, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs', 'onclick'=>"return confirm('Are you sure want to delete this account?')")). ' ' . anchor('access/send_email/'.$row->id_akses, 'Send', array('class' => 'btn btn-outline btn-info btn-xs')); ?></td>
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