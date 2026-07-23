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
                            Edit Vendor Data Form
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <form role="form" action="" method="post">
                                        <div class="form-group">
                                            <label>Vendor Name</label>
                                            <input name="nama_vendor" class="form-control" placeholder="Vendor Name" value="<?php echo $vendor->nama_vendor;?>"/>
                                        </div>
                                        <div class="form-group">
                                            <label>Vendor Address</label>
                                                <input name="alamat" class="form-control" placeholder="Vendor Address" value="<?php echo $vendor->alamat;?>"/>
                                        </div>
                                        <div class="form-group">
                                            <label>Phone</label>
                                                <input name="telp" class="form-control" placeholder="Phone" value="<?php echo $vendor->telp;?>"/>
                                        </div>
                                        <button type="submit" class="btn btn-default">Submit Button</button>
                                        <button type="reset" class="btn btn-default">Reset Button</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
</div>