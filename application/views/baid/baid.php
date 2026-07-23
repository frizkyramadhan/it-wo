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
            <div class="panel panel-primary">
                <div class="panel-heading">
                    BA User ID & Password Table
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">

                    <a href="<?php echo site_url('baid/add'); ?>" class="btn btn-outline btn-primary">+ Add BAST</a>
                    <br><br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>BAID Number</th>
                                    <th>WO Number</th>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php $i = 1; ?>
                                    <?php foreach ($baid as $row) : ?>
                                        <td><?php echo $i++; ?></td>
                                        <td><?php echo $row->no_baid; ?></td>
                                        <td><a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a></td>
                                        <td><?php echo $row->name; ?></td>
                                        <td><?php echo $row->date_baid; ?></td>
                                        <td><?php echo anchor('baid/detail/' . $row->id_baid, 'Detail', array('class' => 'btn btn-outline btn-primary btn-xs')) . ' ' . anchor('baid/edit/' . $row->id_baid, 'Edit', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('baid/delete/' . $row->id_baid, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs')); ?></td>
                                </tr>
                            <?php endforeach ?>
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