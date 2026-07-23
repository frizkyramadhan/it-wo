<script type="text/javascript">
    (function($) {
        $(function() {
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
                    Edit Job Activity Data
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <form role="form" action="" method="post">
                                <div class="form-group">
                                    <label>Job Code</label>
                                    <input name="job_code" class="form-control" placeholder="Job Code" value="<?php echo $job->job_code ?>" />
                                </div>
                                <div class="form-group">
                                    <label>Job Name</label>
                                    <input name="job_name" class="form-control" placeholder="Job Name" value="<?php echo $job->job_name ?>" />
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