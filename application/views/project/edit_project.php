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
                            Edit Project Data Form
                        </div>
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-6">
                                    <form role="form" action="" method="post">
                                                <div class="form-group">
                                    <label>Project Code</label>
                                    <input name="kode_project" class="form-control" placeholder="Project Code" value="<?php echo $project->kode_project ?>"/>
                                        </div>
                                        <div class="form-group">
                                    <label>Project Name</label>
                                    <input name="nama_project" class="form-control" placeholder="Project Name" value="<?php echo $project->nama_project ?>"/>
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