<script type="text/javascript">
(function ($){
    $(function (){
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
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-heading">
                            Add Multiple User Data Form
                        </div>
                        <div class="panel-body">
                            <form role="form" action="" method="post">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>NIK</th>
                                            <th>Name</th>
                                            <th>Position</th>
                                            <th>Project</th>
                                            <th>Email</th>
                                        </tr>
                                        <?php $n=1;?>
                                        <?php for($i=1;$i<=$banyak_data;$i++): ?>
                                        <tr>
                                            <td><?php echo $n++; ?></td>
                                            <td><input name="data[<?php echo $i ?>][nik]" /></td>
                                            <td><input name="data[<?php echo $i ?>][nama]" /></td>
                                            <td><?=form_dropdown("data[$i][id_jabatan]",$jabatan,'','class="form-control"');?></td>
                                            <td><?=form_dropdown("data[$i][id_project]",$project,'','class="form-control"');?></td>
                                            <td><input name="data[<?php echo $i ?>][email]" /></td>
                                        </tr>
                                        <?php endfor ?>
                                    </table>
                                    <input type="submit" value="Save" />
                                </div>                               
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
</div>