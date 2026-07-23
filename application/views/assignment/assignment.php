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
                    IT Assignment - <b><?php echo $it['nama']; ?></b>
                </div>
                <!-- /.panel-heading -->
                <div class="panel-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover compact" id="dataTables-example">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>WO No.</th>
                                    <th>Name</th>
                                    <th>Date</th>
                                    <th>Place</th>
                                    <th>Category</th>
                                    <th>Status</th>
                                    <th>Process Date</th>
                                    <th>Finish Date</th>
                                    <th>Days</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <?php $i = 1 ?>
                                    <?php foreach ($assignment as $row) : ?>
                                        <td><?php echo $i++ ?></td>
                                        <td><a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a></td>
                                        <td><?php echo $row->name; ?></td>
                                        <td><?php echo $row->date; ?></td>
                                        <td><?php echo $row->place; ?></td>
                                        <td><?php echo $row->subkategori; ?></td>
                                        <td><?php echo $row->status; ?></td>
                                        <td><?php echo $row->date_process; ?></td>
                                        <td><?php echo $row->date_fin; ?></td>
                                        <td>
                                            <?php
                                            $fin = strtotime($row->date_fin);
                                            $pro = strtotime($row->date_process);
                                            $diff = $fin - $pro;
                                            if (empty($fin) | empty($pro)) {
                                                echo "";
                                            } else {
                                                echo round($diff / (60 * 60 * 24));
                                            }
                                            ?>
                                        </td>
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