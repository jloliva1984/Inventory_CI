
<script type="text/javascript" src="https://code.jquery.com/jquery-1.12.4.js"></script>
<link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
      Reports | Future Availability Check
     
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Reports  </li>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-md-12 col-xs-12">
          
                        <?php if($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible" role="alert">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                            <?php echo $this->session->flashdata('success'); ?>
                            </div>
                    <?php elseif($this->session->flashdata('error')): ?>
                        <div class="alert alert-error alert-dismissible" role="alert">
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                        <?php echo $this->session->flashdata('error'); ?>
                        </div>
                    <?php endif; ?>

          <div class="box">
            
            <!-- <form role="form" action="<?php //base_url('company/update') ?>" method="post"> -->
              <div class="box-body">

              <div class="form-row form-inline">
                    <div class="form-group col-md-4">
                        <!-- <label for="task">Task(s)</label>
                        <select class="form-control" id="task" name="task">
                                <option value="">~~SELECT~~</option>
                                    <?php //foreach ($tasks as $k => $v): ?>
                                    <option value="<?php //echo trim($v['id']); ?>" ><?php //echo $v['value'] ?></option>
                                    <?php //endforeach ?>
                        </select> -->
                   </div>
                    <div class="form-group col-md-4">
                                    <label for="taskAmount">Future tasks amount</label>
                                    <input type="text" class="form-control" id="taskAmount" name="taskAmount" placeholder="Enter future tasks amount" value="" autocomplete="off">
                    </div>
                    <div class="form-group col-md-4">
                    <label for="company_name"></label>
                            <button type="submit" class="btn btn-primary searchBtn" id="searchBtn">Search</button>
                    </div>
              </div>
              <hr>
             <!-- </form> -->
              <div class="card card-info" style="padding-top:30px">
                <div class="card-header">
                    <h3 class="card-title"></h3>
                </div>
                <div class="card-body">
                 <div id="button-container" class="float-left"></div>
                        <table id="resultTable" class="table table-bordered table-hover table-striped table-responsive compact stripe">
                        <thead >
                        <tr>
                            <!-- <th>Image</th>para ver la imagen descomentaria la variable img en product controller -->
                            
                            <th>Product</th>
                            <th>Item Number</th>
                            <th>Measure Unit</th>
                            <!-- <th>Price</th> -->
                            <th>Current Existence</th>
                            <th>Low Qty</th>
                            <th>Minimun Required</th>
                            <th>Warehouse</th>
                            <th>Task(s)</th>
                            <!-- <th>Availability</th> -->
                            <!-- <?php //if(in_array('updateProduct', $user_permission) || in_array('deleteProduct', $user_permission)): ?>
                            <th>Action</th>
                            <?php //endif; ?> -->
                        </tr>
                        </thead>

                        </table>
                        <div id="button-container" class="float-left"></div>
                </div>
                
                <?php echo validation_errors(); ?>
               
             
               
               
               
              
              
                               
                
              </div>
              <!-- /.box-body -->

              <!-- <div class="box-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
              </div> -->
            <!-- </form> -->
          </div>
          <!-- /.box -->
        </div>
        <!-- col-md-12 -->
      </div>
      <!-- /.row -->
      

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

<script type="text/javascript">
  $(document).ready(function() {
    $('#resultTable').DataTable();
        //search result
        $(document).on('click','.searchBtn',function () {
          $('#resultTable').DataTable().destroy();
          // var table = new DataTable('#resultTable');
          // table.destroy();
         // var warehouseId=<?//= $warehouse['id']?>;
          var data={'task':$('#task').val(),'taskAmount':$('#taskAmount').val()}
       // initialize the datatable 
        manageTable = $('#resultTable').DataTable({
                initComplete: function () {
                  var api = this.api();
                  api.buttons().container().appendTo('#button-container');
              },
              dom: 'Blfrtip<"clear">',
              buttons: ['copy','excel','pdf','print'], 
              ajax: {
              url: '<?= base_url()?>Controller_Reports/fetchProductDataByFutureTasks/',
              type: 'POST',
              data:data,
             
          },

        });  
});
    // $("#companyNav").addClass('active');
    // $("#message").wysihtml5();
  });


</script>
<script type="text/javascript" src="//cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>

