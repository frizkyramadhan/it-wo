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
                            Add Multiple User Access Form
                        </div>
                        <div class="panel-body">
                            <form role="form" action="" method="post">
                            <div class="row">
                                <div class="col-lg-6">
                                    Banyak user yang ingin dimasukkan:
                                    <div class="form-group">
                                        <input name="banyak_data" size="3" /> User<br />
                                        <input type="submit" value="Lanjut" />
                                    </div>
                                </div>                               
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
</div>