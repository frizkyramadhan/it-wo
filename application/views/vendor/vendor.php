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
                    Vendor Table
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <?php echo anchor('vendordata/add', '+ Add Vendor Data', 'class="btn btn-outline btn-primary"') ?>
                    <br><br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Vendor Name</th>
                                    <th>Vendor Address</th>
                                    <th>Phone</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php $i = 1 ?>
                                    <?php foreach ($vendor as $row): ?>
                                    <td><?php echo $i++?></td>
                                    <td><?php echo $row->nama_vendor; ?></td>
                                    <td><?php echo $row->alamat; ?></td>
                                    <td><?php echo $row->telp; ?></td>
                                    <td><?php echo anchor('vendordata/edit/'.$row->id_vendor, 'Edit', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('vendordata/delete/'.$row->id_vendor, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs')); ?></td>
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