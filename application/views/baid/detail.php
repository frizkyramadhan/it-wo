    <!--<script src="<?php echo base_url(); ?>datepicker/js/jquery-1.10.2.js"></script>-->
    <script src="<?php echo base_url(); ?>datepicker/js/jquery-ui-1.10.4.custom.js"></script>
    <script>
        $(document).ready(function() {
            $('#tanggal').datepicker({
                dateFormat: "yy-mm-dd",
            });
        });
    </script>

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
                        BAST UserID & Password Data Detail <span style="float: right"><?php echo anchor('baid/report/' . $baid_detail->id_baid, 'Print', array('class' => 'btn btn-primary btn-xs', 'target' => '_blank')) . ' ' . anchor('baid/edit/' . $baid_detail->id_baid, 'Edit', array('class' => 'btn btn-success btn-xs')) . ' ' . anchor('baid/delete/' . $baid_detail->id_baid, 'Delete', array('class' => 'btn btn-danger btn-xs')); ?> </span>
                    </div>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="panel panel-primary">
                                    <div class="panel-heading">
                                        <b>Technician Detail (Pihak Pertama)</b>
                                    </div>

                                    <table class="table">

                                        <tr>
                                            <td>Name</td>
                                            <td>:</td>
                                            <td><?php echo $it_detail['nama']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>NIK</td>
                                            <td>:</td>
                                            <td><?php echo $it_detail['nik']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Department / Division</td>
                                            <td>:</td>
                                            <td><?php echo $it_detail['nama_dept']; ?></td>
                                        </tr>
                                        <tr>
                                            <td>Position</td>
                                            <td>:</td>
                                            <td><?php echo $it_detail['nama_jabatan']; ?></td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="panel panel-yellow">
                                    <div class="panel-heading">
                                        <b>Customer Detail (Pihak Kedua)</b>
                                    </div>
                                    <form role="form" action="" method="post">
                                        <div class="form-group">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tr>
                                                        <td>Name</td>
                                                        <td>:</td>
                                                        <td><?php echo $baid_detail->name; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>NIK</td>
                                                        <td>:</td>
                                                        <td><?php echo $baid_detail->nik; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Position</td>
                                                        <td>:</td>
                                                        <td><?php echo $baid_detail->nama_jabatan; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Department</td>
                                                        <td>:</td>
                                                        <td><?php echo $baid_detail->nama_dept; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Project</td>
                                                        <td>:</td>
                                                        <td><?php echo $baid_detail->kode_project; ?></td>
                                                    </tr>
                                                    <tr>
                                                        <td>Contact Person</td>
                                                        <td>:</td>
                                                        <td><?php echo $baid_detail->cp; ?></td>
                                                    </tr>

                                                </table>
                                            </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="panel panel-green">
                                <div class="panel-heading">
                                    <b>Detail Work Order</b>
                                </div>
                                <form role="form" action="" method="post">
                                    <div class="form-group">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tr>
                                                    <td>Customer Issues</td>
                                                    <td>:</td>
                                                    <td><?php echo $baid_detail->issue; ?></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="panel panel-red">
                                <div class="panel-heading">
                                    <b>Detail User ID</b>
                                </div>
                                <form role="form" action="" method="post">
                                    <div class="form-group">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <tr>
                                                    <td>User ID</td>
                                                    <td>:</td>
                                                    <td><?php echo $baid_detail->userid; ?></td>
                                                </tr>
                                                <tr>
                                                    <td>Password</td>
                                                    <td>:</td>
                                                    <td>######</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>