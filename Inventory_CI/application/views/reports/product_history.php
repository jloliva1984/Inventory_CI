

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
            
            <form role="form" action="<?php base_url('company/update') ?>" method="post">
              <div class="box-body">

              <div class="form-row form-inline">
                    <div class="form-group col-md-8 form-inline">
                        
                    <label for="product" class="inline">Product</label>
                        <select class="form-control" id="product" name="product">
                                <option value="">~~SELECT~~</option>
                                    <?php foreach ($products as $k => $v): ?>
                                    <option value="<?php echo trim($v['id']); ?>" ><?php echo $v['name'] ?></option>
                                    <?php endforeach ?>
                        </select>
                   </div>
                   
                    <div class="form-group col-md-4">
                    <label for="company_name"></label>
                            <button type="submit" class="btn btn-primary">Search</button>
                    </div>
              </div>
              <hr>
              <hr>

              <div class="card card-info" style="padding-top:30px">
                <div class="card-header">
                    <h3 class="card-title"></h3>
                </div>
                <div class="card-body" style="padding-top:30px">
                    <div class="row">
                        <div class="col-md-6">
                            <h3>Entries(Product name)</h3>
                                <table id="manageTable" class="table table-bordered table-hover table-striped table-responsive">
                                    <thead class="btn-danger" >
                                    <tr>
                                        <!-- <th>Image</th>para ver la imagen descomentaria la variable img en product controller  -->
                                        
                                        <th>Invoice #</th>
                                        <th>Employee</th>
                                        <th>Date</th>
                                        <th>Amount</th>
                                        <th>Current Existence</th>
                                    </tr>
                                    </thead> 
                               </table>
                        </div>
                        <div class="vr"></div>
                        <div class="col-md-6">
                            <h3>Outputs(product name)</h3>
                                <table id="manageTable" class="table table-bordered table-hover table-striped table-responsive">
                                    <thead class="btn-success" >
                                    <tr>
                                        <!-- <th>Image</th>para ver la imagen descomentaria la variable img en product controller  -->
                                        
                                        <th>Product</th>
                                        <th>Item Number</th>
                                        <th>Measure Unit</th>
                                        <th>Price</th>
                                        <th>Current Existence</th>
                                    </tr>
                                    </thead> 
                               </table>
                        </div>
                    </div>
                        <!-- <table id="manageTable" class="table table-bordered table-hover table-striped table-responsive">
                        <thead >
                        <tr>
                             <th>Image</th>para ver la imagen descomentaria la variable img en product controller 
                            
                            <!-- <th>Product</th>
                            <th>Item Number</th>
                            <th>Measure Unit</th>
                            <th>Price</th>
                            <th>Current Existence</th>
                            <th>Low Qty</th>
                            <th>Warehouse</th>
                            <th>Task(s)</th>
                            <th>Availability</th>
                            <?php //if(in_array('updateProduct', $user_permission) || in_array('deleteProduct', $user_permission)): ?>
                            <th>Action</th>
                            <?php //endif; ?>
                        </tr>
                        </thead> 

                        </table> -->
                </div>
                
                <?php echo validation_errors(); ?>
               
             
               
               
               
              
              
                               
                
              </div>
              <!-- /.box-body -->

              <!-- <div class="box-footer">
                <button type="submit" class="btn btn-primary">Save Changes</button>
              </div> -->
            </form>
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

<!-- <script type="text/javascript">
  $(document).ready(function() {
    $("#companyNav").addClass('active');
    $("#message").wysihtml5();
  }); -->
</script>

