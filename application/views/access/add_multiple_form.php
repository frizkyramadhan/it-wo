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
                                            <th>Name</th>
                                            <th>Password</th>
                                            <th>Level</th>
                                            <th>Status</th>
                                        </tr>
                                        <?php $n=1;?>
                                        <?php for($i=1;$i<=$banyak_data;$i++): ?>
                                        <tr>
                                            <td><?php echo $n++; ?></td>
                                            <td><?=form_dropdown("data[$i][id_karyawan]",$options,'', 'class="form-control"');?></td>
                                            <td><input name="data[<?php echo $i ?>][password]" /></td>
                                            <td>
												<select name="data[<?php echo $i ?>][level]" class="form-control">
												<option value="Admin" selected="selected">Admin</option>
												<option value="User">User</option>
												<option value="Super User">Super User</option>
												<option value="Ultimate User">Ultimate User</option>
												</select>
											</td>
                                            <td>
												<select name="data[<?php echo $i ?>][status]" class="form-control">
												<option value="Enable" selected="selected">Enable</option>
												<option value="Disable">Disable</option>
												</select>
											</td>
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