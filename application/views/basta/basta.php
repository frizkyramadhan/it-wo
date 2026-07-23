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
         <div class="panel panel-primary">
            <div class="panel-heading">
               BAST Aplikasi Table
            </div>
            <!-- /.panel-heading -->
            <div class="panel-body">

               <a href="<?php echo site_url('basta/add'); ?>" class="btn btn-outline btn-primary">+ Add BAST</a>
               <br><br>
               <div class="table-responsive">
                  <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                     <thead>
                        <tr>
                           <th>No.</th>
                           <th>BAST No</th>
                           <th>WO No</th>
                           <th>Application Name</th>
                           <th>To</th>
                           <th>Date</th>
                           <th>Action</th>
                        </tr>
                     </thead>
                     <tbody>
                        <tr>
                           <?php $i = 1; ?>
                           <?php foreach ($basta as $row) : ?>
                              <td><?php echo $i++; ?></td>
                              <td><?php echo $row->no_basta; ?></td>
                              <td><a href="<?php echo site_url('wo/detail/' . $row->id_wo); ?>"><?php echo $row->no_wo; ?></a></td>
                              <td><?php echo $row->nama_aplikasi; ?></td>
                              <td><?php echo $row->name; ?></td>
                              <td><?php echo $row->tgl_basta; ?></td>
                              <td><?php echo anchor('basta/detail/' . $row->id_basta, 'Detail', array('class' => 'btn btn-outline btn-primary btn-xs')) . ' ' . anchor('basta/edit/' . $row->id_basta, 'Edit', array('class' => 'btn btn-outline btn-success btn-xs')) . ' ' . anchor('basta/delete/' . $row->id_basta, 'Delete', array('class' => 'btn btn-outline btn-danger btn-xs', 'onclick' => 'return confirm("Are you sure want to delete this handover?")')); ?></td>
                        </tr>
                     <?php endforeach ?>
                     </tbody>
                  </table>

               </div>
            </div>
            <!-- /.panel-body -->
         </div>
         <!-- /.panel -->
      </div>
      <!-- /.col-lg-12 -->
   </div>
</div>
<script>
   $(document).ready(function() {
      $('#dataTables-example').dataTable();
   });
</script>