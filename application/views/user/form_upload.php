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
                            Upload User Signature
                        </div>
                        <?php //print_r($id); ?>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12">
                                    <p>Please Upload signature based on following user:</p>
                                    <p><b><?php echo $id['nama'];?></b></p>
                                    <?php echo form_open_multipart('user/do_upload'); ?>
                                    <div class="form-group">
                                        <input type="hidden" name="id_karyawan" value="<?php echo $id['id_karyawan']; ?>">
                                        <input type="file" name="name_file" /><br>
                                        <input type="submit" name="upload" value="Upload" />
                                    </div>
                                    <?php echo form_close(); ?>				
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</div>