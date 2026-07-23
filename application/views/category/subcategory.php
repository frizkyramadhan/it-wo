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
                    Sub Category Table
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    Category : <b><?php echo $category->kategori; ?></b>
                    <br><br>
                    <a href="<?= base_url('category') ?>" class="btn btn-primary"><i class="fa fa-arrow-circle-o-left"></i> Back</a>
                    <?php echo anchor('category/add_subcategory/' . $category->id_kategori, '+ Add Sub Category Data', 'class="btn btn-outline btn-primary"') ?>
                    <br><br>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                            <thead>
                                <tr>
                                    <th width="10%">No</th>
                                    <th>Sub Category</th>
                                    <th width="12%">is company?</th>
                                    <th width="12%">is personal?</th>
                                    <th width="20%">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php $i = 1 ?>
                                    <?php foreach ($subcategory as $row) : ?>
                                        <td><?php echo $i++ ?></td>
                                        <td><?php echo $row->subkategori; ?></td>
                                        <td>
                                            <?php if ($row->is_company == '1') {
                                                echo anchor('category/sc_nonactive/' . $row->id_kategori . '/' . $row->id_subkat, 'YES', array('class' => 'btn btn-success btn-xs'));
                                            } else {
                                                echo anchor('category/sc_active/' . $row->id_kategori . '/' . $row->id_subkat, 'NO', array('class' => 'btn btn-danger btn-xs'));
                                            }
                                            ?>
                                        </td>
                                        <td>
                                            <?php if ($row->is_personal == '1') {
                                                echo anchor('category/sp_nonactive/' . $row->id_kategori . '/' . $row->id_subkat, 'YES', array('class' => 'btn btn-success btn-xs'));
                                            } else {
                                                echo anchor('category/sp_active/' . $row->id_kategori . '/' . $row->id_subkat, 'NO', array('class' => 'btn btn-danger btn-xs'));
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo anchor('category/detail_subcategory/' . $row->id_kategori . '/' . $row->id_subkat, 'Detail', array('class' => 'btn btn-outline btn-warning btn-xs')) . ' ' . anchor('category/edit_subcategory/' . $row->id_kategori . '/' . $row->id_subkat, 'Edit', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('category/delete_subcategory/' . $row->id_kategori . '/' . $row->id_subkat, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs')); ?></td>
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