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
                            Edit User Data Form
                        </div>
                        <?//php print_r($karyawan); ?>
                        <div class="panel-body">
                            <form role="form" action="" method="post">
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                        <label>NIK</label>
                                        <input name="nik" class="form-control" placeholder="NIK" value="<?php echo $karyawan['nik']; ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input name="nama" class="form-control" placeholder="Name" value="<?php echo $karyawan['nama']; ?>" />
                                    </div>
                                    <div class="form-group">
                                        <label>Position</label>
                                        <?=form_dropdown('id_jabatan',$jabatan,$select_jabatan,'class="form-control"');?>
                                    </div>
                                    <div class="form-group">
                                        <label>Project</label>
                                        <?=form_dropdown('id_project',$project,$select_project,'class="form-control"');?>
                                    </div>
									<div class="form-group">
                                        <label>Email</label>
                                        <input name="email" class="form-control" placeholder="Email" value="<?php echo $karyawan['email']; ?>" />
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    
                                </div>
                            </div>
                                <button type="submit" class="btn btn-default">Submit Button</button>
                                <button type="reset" class="btn btn-default">Reset Button</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
</div>