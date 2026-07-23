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
                    Category Table
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <?php echo anchor('category/add', '+ Add Category Data', 'class="btn btn-outline btn-primary"') ?>
                    <br><br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                            <thead>
                                <tr>
                                    <th width="10%">No</th>
                                    <th>Category</th>
                                    <th width="12%">is company?</th>
                                    <th width="12%">is personal?</th>
                                    <th width="20%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php $i = 1 ?>
                                    <?php foreach ($category as $row) : ?>
                                        <td><?php echo $i++ ?></td>
                                        <td><?php echo $row->kategori; ?></td>
                                        <td>
                                            <?php if ($row->is_company == '1') {
                                                echo anchor('category/c_nonactive/' . $row->id_kategori, 'YES', array('class' => 'btn btn-success btn-xs'));
                                            } else {
                                                echo anchor('category/c_active/' . $row->id_kategori, 'NO', array('class' => 'btn btn-danger btn-xs'));
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($row->is_personal == '1') {
                                                echo anchor('category/p_nonactive/' . $row->id_kategori, 'YES', array('class' => 'btn btn-success btn-xs'));
                                            } else {
                                                echo anchor('category/p_active/' . $row->id_kategori, 'NO', array('class' => 'btn btn-danger btn-xs'));
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo anchor('category/subcategory/' . $row->id_kategori, 'Sub Category', array('class' => 'btn btn-outline btn-warning btn-xs')) . ' ' . anchor('category/edit/' . $row->id_kategori, 'Edit', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('category/delete/' . $row->id_kategori, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs')); ?></td>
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