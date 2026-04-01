
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <!-- Incluye SweetAlert -->
<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
<script src="<?php echo base_url('assets/plugins/sweetalert/sweetalert.js')?>"></script>


  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <h1>
      Septic Dashboard <a id="send_mail" name="send_mail" class="button"><i class="fa fa-envelope"></i>
    
      </h1>
      <ol class="breadcrumb">
        <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
        <li class="active">Septic Dashboard</li>
        </a>
      </ol>
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <?php //if($is_admin == true): ?>

        <div class="row">
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-purple">
              <div class="inner">
                <h3><?php echo $total_next_maintenance1 ?></h3>

                <h4><b>Next 1st Maintenance</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-cogs"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/maintenanceReport/Maintenance1/7') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-teal">
              <div class="inner">
                <h3><?php echo $total_next_maintenance2//echo $total_category ?></h3>

                <h4><b>Next 2nd Maintenance</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-cogs"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/maintenanceReport/Maintenance2/7') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-yellow">
              <div class="inner">
                <h3><?php echo $total_next_maintenance3 ?></h3>

               <h4><b>Next 3rd Maintenance</h4></b>
              </div>
              <div class="icon">
                <i class="fa fa-cogs"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/maintenanceReport/Maintenance3/7') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-green">
              <div class="inner">
                <!-- <h3><?php //$query = $this->db->query('SELECT SUM( net_amount)as total FROM orders WHERE paid_status = 1')->row(); echo floatval($query->total);?></h3> -->
                <h3><?php echo $total_next_maintenance4 ?></h3>

                <h4><b>Next 4th Maintenance</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-cogs"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/maintenanceReport/Maintenance4/7') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
        </div>


        <div class="row">
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3><?php echo $total_septics ?></h3>

               <h4><b>Total Septics</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-cube"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-grey">
              <div class="inner">
                <h3><?php  echo $total_next_renewals ?></h3>

               <h4><b>Next Renewal(Within 90 days)</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-file-text"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/maintenanceReport/maintenance4/90') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-maroon">
              <div class="inner">
                <h3><?= $total_septic_notes;?></h3>

                <h4><b>Septic Notes</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-exclamation-triangle"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/septic_notes/1/0') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
              <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-maroon">
              <div class="inner">
                <h3><?php $query = $this->db->query('SELECT * FROM orders WHERE paid_status = 2'); echo $query->num_rows();?></h3>

                <h4><b>Maintenance Notes</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-exclamation-triangle"></i>
              </div>
              <a href="<?php echo base_url('Controller_Orders/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <!-- // -->
          <!-- ./col -->

                <!-- <div class="col-lg-3 col-xs-6">
                     small box 
                            <div class="small-box bg-red">
                                        <div class="inner">
                                            <h3>2<?php //echo $total_stores ?></h3>

                                        <h4><b>Total Warehouse</b></h4>
                                        </div>
                                        <div class="icon">
                                            <i class="fa fa-institution"></i>
                                        </div>
                            <a href="<?php // echo base_url('Controller_Warehouse/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                </div> -->
        </div>
        <!-- /.row -->
        <div class="row">
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3><?php echo $delayed_septic_maintenance ?></h3>

               <h4><b>Delayed Maintenance</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-cube"></i>
              </div>
              <!-- <a href="<?php //echo base_url('Controller_septic/delaysReport') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a> -->
              <a href="" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-grey">
              <div class="inner">
                <h3><?php  echo $total_next_renewals ?></h3>

               <h4><b>Next Renewal(Within 90 days)</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-file-text"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/maintenanceReport/maintenance4/90') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-maroon">
              <div class="inner">
                <h3><?= $total_septic_notes;?></h3>

                <h4><b>Septic Notes</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-exclamation-triangle"></i>
              </div>
              <a href="<?php echo base_url('Controller_septic/septic_notes/1/0') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
              <!-- ./col -->
          <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box bg-maroon">
              <div class="inner">
                <h3><?php $query = $this->db->query('SELECT * FROM orders WHERE paid_status = 2'); echo $query->num_rows();?></h3>

                <h4><b>Maintenance Notes</b></h4>
              </div>
              <div class="icon">
                <i class="fa fa-exclamation-triangle"></i>
              </div>
              <a href="<?php echo base_url('Controller_Orders/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
            </div>
          </div>
          <!-- ./col -->
          <!-- // -->
          <!-- ./col -->

                <!-- <div class="col-lg-3 col-xs-6">
                     small box 
                            <div class="small-box bg-red">
                                        <div class="inner">
                                            <h3>2<?php //echo $total_stores ?></h3>

                                        <h4><b>Total Warehouse</b></h4>
                                        </div>
                                        <div class="icon">
                                            <i class="fa fa-institution"></i>
                                        </div>
                            <a href="<?php // echo base_url('Controller_Warehouse/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
                            </div>
                </div> -->
        </div>


        
        <!-- /.row -->
      <?php //endif; ?>
      

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <script type="text/javascript">
    $(document).ready(function() {
      $("#dashboardMainMenu").addClass('active');
      $("#send_mail").on('click',function(){
       $.ajax({
        url: "<?php echo base_url('Controller_email/send_email');?>",
        type: 'post',
        // data: { order_id:id }, 
        dataType: 'json',
        success:function(response) {
          if (response.status === 'success') {
                        // Mostrar confirmación con SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: '¡Correo enviado!',
                            text: response.message,
                            confirmButtonText: 'Aceptar'
                        });
                    } else {
                        // Mostrar error con SweetAlert
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: response.message,
                            confirmButtonText: 'Aceptar'
                        });
                    }
         //  alert(response.message);
           //console.log(response);
      
        }
      }); 
      });



    }); 
  </script>
