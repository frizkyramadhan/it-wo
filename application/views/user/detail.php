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
                            Detail User Data
                        </div>
                        <?php //print_r($detail); ?>
                        <div class="panel-body">
                            <form role="form" action="" method="post">
                            <div class="row">
                                <div class="col-lg-8">
                                    <table class="table">
                                    <tr>
                                        <td><label>NIK</label></td>
                                        <td><label>:</label></td>
                                        <td><label><?php echo $detail['nik']; ?></label></td>
                                    </tr>    
                                    <tr>
                                        <td><label>Name</label></td>
                                        <td><label>:</label></td>
                                        <td><label><?php echo $detail['nama']; ?></label></td>
                                    </tr>    
                                    <tr>
                                        <td><label>Position</label></td>
                                        <td><label>:</label></td>
                                        <td><label><?php echo $detail['nama_jabatan']; ?></label></td>
                                    </tr>    
                                    <tr>
                                        <td><label>Department</label></td>
                                        <td><label>:</label></td>
                                        <td><label><?php echo $detail['nama_dept']; ?></label></td>
                                    </tr>    
                                    <tr>
                                        <td><label>Project</label></td>
                                        <td><label>:</label></td>
                                        <td><label><?php echo $detail['kode_project']; ?> - <?php echo $detail['nama_project']; ?></label></td>
                                    </tr>   
									<tr>
                                        <td><label>Email</label></td>
                                        <td><label>:</label></td>
                                        <td><label><?php echo $detail['email']; ?></label></td>
                                    </tr>  
                                    <tr>
                                        <td><label>Signature</label></td>
                                        <td><label>:</label></td>
                                        <td>
                                            <?php if ($detail_sign == array()):?>
                                            <?php echo "-"; ?>
                                            <?php else:?>
                                            <img src="<?php echo base_url();?>images/signature/<?php echo $detail_sign['name_file']?>" width="225" height="85" /> 
                                            <?php echo anchor('user/delete_file/'.$detail_sign['id_karyawan'], 'X', array('class' => 'btn btn-danger btn-xs', 'onclick'=>"return confirm('Are you sure want to delete this signature?')"))?>    
                                            <?php endif;?>
                                        </td>
                                    </tr>    
                                    </table>                                        
                                </div>
                            </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
</div>