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
                    Edit Sub Category Data Form
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-lg-6">
                            <form role="form" action="" method="post">
                                <div class="form-group">
                                    <label>Category Name</label>
                                    <input name="kategori" class="form-control" placeholder="Category Name" value="<?php echo $category->kategori ?>" disabled />
                                    <input type="hidden" name="id_kategori" class="form-control" placeholder="Category Name" value="<?php echo $category->id_kategori ?>" />
                                </div>
                                <div class="form-group">
                                    <label>Sub Category Name</label>
                                    <input name="subkategori" class="form-control" placeholder="Sub Category Name" value="<?php echo $subcategory->subkategori ?>" />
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