
<link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">
<style>
        /* Estilo personalizado para el header del modal */
        .modal-header-custom {
            background-color: #17a2b8; /* Color de fondo verde */
            color: white; /* Color del texto blanco */
        }
    </style>
     <style>
        /* Estilo personalizado para la cabecera amarilla */
        .modal-header-yellow {
            background-color: #ffc107; /* Color amarillo */
            color: white; /* Color de texto blanco */
        }
    </style>

<!--dates Modal -->
<!-- <div class="modal fade" id="addPacienteModal" tabindex="-1" aria-labelledby="addPacienteModal" aria-hidden="true"> -->
<div class="modal fade" id="editDateModal" tabindex="-1" aria-labelledby="editDateModal" aria-hidden="true">
  <div class="modal-dialog modal-lg" style="max-width: 100%;">
    <form action="<?//= base_url("Paciente/addPaciente")?>" method="post" class="" id="editDateForm">
      <!-- <input type="text" name="taskDateId" id="taskDateId" > -->
      <!-- <input type="text" name="FrecPago" id="FrecPago" hidden> -->
      <!-- <input type="text" name="taskDateId" id="taskDateId" value="" > -->
    <div class="modal-content">
          <div class="modal-header modal-header-yellow">
            <h5 class="modal-title "> Manage Septic Date </h5>
            
          </div>
      <div class="modal-body">
        <span class="float-right">(*) Campos requeridos</span><br>    

        <!--primera fila-->
        <div class="form-row">

        <div class="form-group col-md-3">
            <label for="client" class="mr-2 col-form-label-sm">Client:&nbsp;</label>
            <div class="input-group">
             
              <span class="client" name="client" id="client"></span>
              <span class="taskDateId" name="taskDateId" id="taskDateId" hidden></span>
              <span class="taskTaskId" name="taskTaskId" id="taskTaskId" hidden></span>
              <!-- <input type="text" class="form-control form-control-sm" autocomplete="off" name="nombres" id="nombres" placeholder="" required > -->
              <!-- <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Nombres es obligatorio</div> -->
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="client" class="mr-2 col-form-label-sm">Address:&nbsp;</label>
            <div class="input-group">
             
              <span class="address" name="address" id="address"></span>
              <!-- <input type="text" class="form-control form-control-sm" autocomplete="off" name="nombres" id="nombres" placeholder="" required > -->
              <!-- <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Nombres es obligatorio</div> -->
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="client" class="mr-2 col-form-label-sm">Owner:&nbsp;</label>
            <div class="input-group">
             
              <span class="owner" name="owner" id="owner"></span>
              <!-- <input type="text" class="form-control form-control-sm" autocomplete="off" name="nombres" id="nombres" placeholder="" required > -->
              <!-- <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Nombres es obligatorio</div> -->
            </div>
        </div>

        <div class="form-group col-md-3">
                        <label for="warranty_date" class="mr-2 col-form-label-sm">Warranty Date:&nbsp;</label>
                                <div class="input-group">
                                 <span class="warranty_date" name="warranty_date" id="warranty_date"></span>
                                <!-- <input type="date" class="form-control form-control-sm" autocomplete="off" name="warranty_date1" id="warranty_date1" placeholder="" required="" > -->
                                </div>
                    </div>
    
         

       
        </div>
        <!--end primera fila-->
        <!-- fila intermedia vacia -->
        <div class="form-row">

            <div class="form-group col-md-12">
            </div>
        </div>
         <!-- end fila intermedia vacia -->

         <!--segunda fila-->
         <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="action" class="mr-2 col-form-label-sm">Action:&nbsp;</label>
                                <div class="input-group">
                                 <span class="action" name="action" id="action"></span>
                                <!-- <input type="date" class="form-control form-control-sm" autocomplete="off" name="warranty_date1" id="warranty_date1" placeholder="" required="" > -->
                                </div>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="date_plan" class="mr-2 col-form-label-sm">Target Date:&nbsp;</label>
                                <div class="input-group">
                                <span class="date_plan" name="date_plan" id="date_plan"></span>
                                <!-- <input type="date" class="form-control form-control-sm" autocomplete="off" name="date_plan" id="date_plan" placeholder="" required="" > -->
                                </div>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="state" class="">(*)State:&nbsp;</label>
                                <div class="input-group">
                                        <select class="form-control w-100 select_group" id="state" name="state" required style="width: 100%" >
                                            <option value="-1" hidden disabled selected>Select state</option>
                                            <!-- <?php //foreach ($employees as $key => $value): ?> -->
                                            <option value="PENDING">PENDING</option>
                                            <option value="FINISHED">DONE</option>
                                            <option value="RESCHEDULED">RESCHEDULED</option>
                                            <!-- <?php //endforeach ?> -->
                                       </select>
                                       <!-- <div id="typeFeedback" class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i> El campo es obligatio</div> -->
                                </div>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="date_real" class="mr-6 col-form-label-sm" id="date_real_label">(*)Completion Date:&nbsp;</label>
                                <div class="input-group">
                                <input type="date" class="form-control form-control-sm" autocomplete="off" name="date_real" id="date_real" placeholder="" required>
                                </div>
                    </div>

         </div>
<!--end segunda fila-->
         <!--segunda fila-->
         <div class="form-row text-center">
                    <div class="form-group col-md-12 text-center">
                                <div class="input-group">
                                    <span class="text-info">
                                        <span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>
                                        Next maintenance dates will be reschedule from completion date
                                    </span>
                                </div>

                                
                    </div>
        </div>
<!--end segunda fila-->
        
        <!--4 fila-->
        <div class="form-row">
               <div class="form-group col-md-12">
                    <label for="descripcion">Notes</label>
                    <textarea class="form-control form-control-sm" name="descripcion" id="descripcion" rows="3"></textarea>
               </div>
       </div>
        <div class="form-row float-center">
               <div class="form-group col-md-12">
               <h4><span class="validationError" id="validationError"></span></h4>
               </div>
       </div>
 <!--end 4 fila-->

  
</div>
    <div class="modal-footer">
          
        <div class="form-row float-right ">    
          <div class="form-group btn-group">
            <button name="submit" type="submit" class="btn btn-primary float-right submitEditDateBtn"><i class="fa fa-save">&nbsp;Save&nbsp;</i></button>
            <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
    </div>

</div>
                    </form>
</div>
</div>
<!--End dates Modal -->
<!-- view date detail modal --------------------------------------------------------------------------------------------->

<!-- <div class="modal fade" id="addPacienteModal" tabindex="-1" aria-labelledby="addPacienteModal" aria-hidden="true"> -->
<div class="modal fade" id="viewDateDetailsModal" tabindex="-1" aria-labelledby="viewDateDetailsModal" aria-hidden="true">
  <div class="modal-dialog modal-lg" style="max-width: 100%;">
    <form action="<?//= base_url("Paciente/addPaciente")?>" method="post" class="" id="editDateForm">
      <!-- <input type="text" name="taskDateId" id="taskDateId" > -->
      <!-- <input type="text" name="FrecPago" id="FrecPago" hidden> -->
      <!-- <input type="text" name="taskDateId" id="taskDateId" value="" > -->
    <div class="modal-content">
          <div class="modal-header modal-header-custom">
            <h5 class="modal-title "> Details </h5>
            
          </div>
      <div class="modal-body">
        <span class="float-right"></span><br>    

        <!--primera fila-->
        <div class="form-row">

        <div class="form-group col-md-3">
            <label for="viewclient" class="mr-2 col-form-label-sm">Client:&nbsp;</label>
            <div class="input-group">
             
              <span class="viewclient" name="viewclient" id="viewclient"></span>
              <span class="taskDateId" name="taskDateId" id="taskDateId" hidden></span>
              <span class="taskTaskId" name="taskTaskId" id="taskTaskId" hidden></span>
              <!-- <input type="text" class="form-control form-control-sm" autocomplete="off" name="nombres" id="nombres" placeholder="" required > -->
              <!-- <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Nombres es obligatorio</div> -->
            </div>
        </div>

        <div class="form-group col-md-4">
            <label for="viewaddress" class="mr-2 col-form-label-sm">Address:&nbsp;</label>
            <div class="input-group">
             
              <span class="viewaddress" name="viewaddress" id="viewaddress"></span>
              <!-- <input type="text" class="form-control form-control-sm" autocomplete="off" name="nombres" id="nombres" placeholder="" required > -->
              <!-- <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Nombres es obligatorio</div> -->
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="viewowner" class="mr-2 col-form-label-sm">Owner:&nbsp;</label>
            <div class="input-group">
             
              <span class="viewowner" name="viewowner" id="viewowner"></span>
              <!-- <input type="text" class="form-control form-control-sm" autocomplete="off" name="nombres" id="nombres" placeholder="" required > -->
              <!-- <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Nombres es obligatorio</div> -->
            </div>
        </div>

        <div class="form-group col-md-2">
                        <label for="viewwarranty_date" class="mr-2 col-form-label-sm">Warranty Date:&nbsp;</label>
                                <div class="input-group">
                                 <span class="viewwarranty_date" name="viewwarranty_date" id="viewwarranty_date"></span>
                                <!-- <input type="date" class="form-control form-control-sm" autocomplete="off" name="warranty_date1" id="warranty_date1" placeholder="" required="" > -->
                                </div>
                    </div>

         

       
        </div>
        <!--end primera fila-->

         <!--segunda fila-->
         <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="viewaction" class="mr-2 col-form-label-sm">Action:&nbsp;</label>
                                <div class="input-group">
                                 <span class="viewaction" name="viewaction" id="viewaction"></span>
                                <!-- <input type="date" class="form-control form-control-sm" autocomplete="off" name="warranty_date1" id="warranty_date1" placeholder="" required="" > -->
                                </div>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="viewdate_plan" class="mr-2 col-form-label-sm">Target Date:&nbsp;</label>
                                <div class="input-group">
                                <span class="viewdate_plan" name="viewdate_plan" id="viewdate_plan"></span>
                                <!-- <input type="date" class="form-control form-control-sm" autocomplete="off" name="date_plan" id="date_plan" placeholder="" required="" > -->
                                </div>
                    </div>

                    <div class="form-group col-md-3">
                        <label for="viewstate" class="">(*)State:&nbsp;</label>
                                <div class="input-group">
                                <span class="viewstate" name="viewstate" id="viewstate"></span>
                                </div>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="viewdate_real" class="mr-6 col-form-label-sm">(*)Completion Date:&nbsp;</label>
                                <div class="input-group">
                                <span class="viewdate_real" name="viewdate_real" id="viewdate_real"></span>
                                </div>
                    </div>

         </div>
<!--end segunda fila-->
         <!--segunda fila-->
         <!-- <div class="form-row text-center">
                    <div class="form-group col-md-12 text-center">
                                <div class="input-group">
                                    <span class="text-info">
                                        <span class="glyphicon glyphicon-warning-sign" aria-hidden="true"></span>
                                        Next maintenance dates will be reschedule from new Target Date
                                    </span>
                                </div>

                                
                    </div>
        </div> -->
<!--end segunda fila-->
        
        <!--4 fila-->
        <div class="form-row">
               <div class="form-group col-md-12">
                    <label for="viewdescripcion">Notes</label>
                    <textarea class="form-control form-control-sm" name="viewdescripcion" id="viewdescripcion" rows="3"></textarea>
               </div>
       </div>
        <div class="form-row float-center">
               <div class="form-group col-md-12">
               <h4><span class="validationError" id="validationError"></span></h4>
               </div>
       </div>
 <!--end 4 fila-->

  
</div>
    <div class="modal-footer">
          
        <div class="form-row float-right ">    
          <div class="form-group btn-group">
            <!-- <button name="submit" type="submit" class="btn btn-primary float-right submitEditDateBtn"><i class="fa fa-save">&nbsp;Save&nbsp;</i></button> -->
            <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
    </div>

</div>
                    </form>
</div>
</div>

<!-- END view dates detail modal --------------------------------------------------------------------------------------------->


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      <!-- Add New Orders -->
      Manage Septic Dates <? //var_dump($septic_data['septic_dates'][0]['date_plan']);?>
      <small></small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Septic</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <!-- Small boxes (Stat box) -->
    <div class="row">
      <div class="col-md-12 col-xs-12">

        <div id="messages"></div>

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
          
          <!-- /.box-header -->
          <form role="form" action="<?php base_url('Controller_septics/create') ?>" id="septics_form" method="post" class="form-horizontal">
              <div class="box-body">

                <?php echo validation_errors(); ?>

                <!-- <div class="form-group">
                  <label for="gross_amount" class="col-sm-12 control-label">Date: <?php echo date('Y-m-d') ?></label>
                </div> -->
<!-- FORMULARIO -->


<div class="container mt-2 col-md-12 col-xs-12">
        <form class="form form-horizontal">
            <div class="form-row col-md-12">
                <div class="form-group col-md-4" style="margin-right: 10px;">
                    <label for="client" class="col-sm-2 control-label ">Client</label>
                    <!-- <input type="text" class="form-control" id="client" placeholder="Client"> -->
                    <select class="form-control select_group" id="client" name="client" disabled >
                    <option value="JHS" <?php if($septic_data['septic']['client']=="JHS"){ echo "selected='selected'"; }?>>JHS</option>
                              <option value="Lennar" <?php if($septic_data['septic']['client']=="Lennar"){ echo "selected='selected'"; }?>>Lennar</option>
                              <option value="White Stone" <?php if($septic_data['septic']['client']=="White Stone"){ echo "selected='selected'"; }?>>White Stone</option>
                              <option value="Henry" <?php if($septic_data['septic']['client']=="Henry"){ echo "selected='selected'"; }?>>Henry</option>
                              <option value="Tarpon" <?php if($septic_data['septic']['client']=="Tarpon"){ echo "selected='selected'"; }?>>Tarpon</option>
                              <option value="Coaston" <?php if($septic_data['septic']['client']=="Coaston"){ echo "selected='selected'"; }?>>Coaston</option>
                            <!-- <?php //endforeach ?> -->
                          </select>
                </div>
                
                <div class="form-group col-md-4" style="margin-right: 10px;">
                    <label for="type" class="col-sm-2 control-label ">Type</label>
                    <!-- <input type="text" class="form-control" id="type" placeholder="Septic Type"> -->
                    <select class="form-control select_group" id="type" name="type" disabled>
                            <option value="0" hidden disabled selected>Select Septic Type</option>
                            <!-- <?php //foreach ($employees as $key => $value): ?> -->
                              <option value="FUJI" <?php if($septic_data['septic']['septic_type']=="FUJI"){ echo "selected='selected'"; }?>>FUJI</option>
                              <option value="ECOPOD" <?php if($septic_data['septic']['septic_type']=="ECOPOD"){ echo "selected='selected'"; }?>>ECOPOD</option>
                              <option value="ENVIRO AIRE" <?php if($septic_data['septic']['septic_type']=="ENVIRO AIRE"){ echo "selected='selected'"; }?>>ENVIRO AIRE</option>
                              <!-- <?php //endforeach ?> -->
                          </select>
                </div>

                <div class="form-group col-md-4">
                    <label for="ownerName" class="col-sm-5 control-label ">Owner's name</label>
                    <input type="text" class="form-control" id="ownerName" name="ownerName" disabled value="<?= $septic_data['septic']['owner_name']?>" placeholder="Owner's name">
                </div>
            </div>
           <!-- 2 fila -->
           <div class="form-row col-md-12">
                <div class="form-group col-md-4" style="margin-right: 10px;">
                    <label for="address" class="col-sm-2 control-label ">Address</label>
                    <input type="text" class="form-control" id="address" name="address" disabled value="<?= $septic_data['septic']['address']?>" placeholder="Address">
                </div>
                
                <div class="form-group col-md-3" style="margin-right: 10px;">
                    <label for="phone" class="col-sm-2 control-label ">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone"  disabled value="<?= $septic_data['septic']['phone']?>" placeholder="Phone">
                </div>

                <div class="form-group col-md-3" style="margin-right: 10px;">
                    <label for="Email" class="col-sm-2 control-label ">Email</label>
                    <input type="text" class="form-control" id="Email" name="email"  disabled value="<?= $septic_data['septic']['email']?>"  placeholder="Email">
                </div>
                <div class="form-group col-md-2">
                    <label for="warrantyDate" class="col-sm-10 control-label ">Warranty Date</label>
                    <input type="date" class="form-control form-control-sm"  disabled autocomplete="off" name="warrantyDate" value="<?= $septic_data['septic']['warranty_date']?>" id="warrantyDate" placeholder="" required="" >
                </div>
            </div>
              <!--end 2 fila -->
              <?php if($septic_data['septic']['septic_type']=="FUJI"):?>
                      <!-- 3 fila datos de fuji -->
                <div class="form-row col-md-12">
                      <div class="form-group col-md-4" style="margin-right: 10px;">
                          <label for="tankSerial" class="col-sm-4 control-label ">Tank serial#</label>
                          <input type="text" class="form-control" id="tankSerial" name="tankSerial" disabled value="<?= $septic_data['septic']['tank_serial']?>" placeholder="TankS erial">
                      </div>
                      
                      <div class="form-group col-md-4" style="margin-right: 10px;">
                          <label for="blowerSerial" class="col-sm-5 control-label ">Blower serial#</label>
                          <input type="text" class="form-control" id="blowerSerial" name="blowerSerial"  disabled value="<?= $septic_data['septic']['blower_serial']?>" placeholder="Blower Serial">
                      </div>

                      <div class="form-group col-md-4" style="margin-right: 10px;">
                          <label for="nsf" class="col-sm-3 control-label ">NSF Tag#</label>
                          <input type="text" class="form-control" id="nsf" name="nsf"  disabled value="<?= $septic_data['septic']['nsf']?>"  placeholder="NSF ">
                      </div>
                    
                  </div>
                      <!-- 3 fila datos de fuji o ecopod -->
               <?php endif;?>
               <?php if($septic_data['septic']['septic_type']=="ECOPOD" || $septic_data['septic']['septic_type']=="ENVIRO AIRE"):?>
                        <!-- 3 fila datos de ecopod -->
                          <div class="form-row col-md-12">
                              <div class="form-group col-md-4" style="margin-right: 10px;">
                                  <label for="ecopodSerial" class="col-sm-5 control-label ">Serial #</label>
                                  <input type="text" class="form-control" id="text" name="text" disabled value="<?= $septic_data['septic']['ecopod_serial']?>" placeholder="">
                              </div>
                          </div>
                          <!-- 3 fila datos de  ecopod -->
                <?php endif;?>
            <!-- fila para la tabla de fechas -->
            <hr>
            <hr> 
            <div class="">
            <div id="button-container" class="float-left"></div>
             <table class="table table-hover table-stripped" id="dates" name="dates">
                <thead>
                    <th >Namessss</th>
                    <th>Target Date</th>
                    <th>Completion Date</th>
                    <th>Offset(Warranty Date)</th>
                    <th>State</th>
                    <th>Actions</th>
                </thead>
                <?php 
                foreach($septic_data['septic_dates'] as $date):?>
                    <tr>
                        <td> <?= $date['name'];?></td>
                        <td> <?= $date['date_plan'];?></td>
                        <td> <?php if(isset($date['date_real'])&& $date['date_real']!='0000-00-00'){echo $date['date_real'];}else{echo "";} ?></td>
                        <td> 
                          <?php 
                           $warrantyDate = new DateTime($septic_data['septic']['warranty_date']);
                          if(isset($date['date_real'])&& $date['date_real']!='0000-00-00')
                          {
                            // $warrantyDate = new DateTime($septic_data['septic']['warranty_date']);
                            $dateReal = new DateTime($date['date_real']);
                            $diferencia = $warrantyDate->diff($dateReal);

                            $diferenciaEnMeses = $diferencia->y * 12 + $diferencia->m;
                            $diasDiferencia = $diferencia->d;
                            // echo $diferencia->format('%y años, %m meses, %d días, %h horas, %i minutos y %s segundos');
                             echo $diferenciaEnMeses.' Month(s) + '.$diasDiferencia.' day(s)';
                           // echo $diferencia->months * ($warrantyDate < $dateReal ? 1 : -1).'dias';
                            } ?>
                        </td>
                        <td> <?= $date['state'];?></td>
                        <td>
                            <a class="btn btn-info btn-sm btn-xs viewDateDetailsBtn" data-task-id="<?= $date['septic_task_id'] ?>" data-task-date-id="<?= $date['septic_task_dates_id'] ?>"><i class="fa fa-search"></i></a>
                            <a class="btn btn-warning btn-sm btn-xs editDateBtn" data-task-id="<?= $date['septic_task_id'] ?>" data-task-date-id="<?= $date['septic_task_dates_id'] ?>" ><i class="fa fa-pencil"></i></a>
                            <a class="btn btn-danger btn-sm btn-xs"><i class="fa fa-trash"></i></a>
                            
                        </td>
                    </tr>
                <?php endforeach?>    
             </table>
             <hr>
             </div>
            <!-- end fila para la tabla de fechas -->
           <!-- end 2 fila -->
              <!-- 3 fila -->
     
           <!-- end 3 fila -->
            <div class="form-row">
                <div class="col-sm-10 offset-sm-2">
                <hr>
                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="<?php echo base_url('Controller_septic/') ?>" class="btn btn-danger">Back</a>
                </div>
            </div>
        </form>
    </div>
<!-- END FORMULARIO -->
 </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<script>
  //script para validacion de formularios
(() => {
  'use strict'

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  const forms = document.querySelectorAll('.needs-validation')

  // Loop over them and prevent submission
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }

      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
<!-- //end script para validacion de formularios -->

<script type="text/javascript">
  var base_url = "<?php echo base_url(); ?>";

  $(document).ready(function() {
   // validar_cantidades();//llamando a la funcion que valida que no se saquen mas de la existencia
    $(".select_group").select2();
    $("#display_error").html('');
    $('#dates').dataTable({
      initComplete: function () {
                  var api = this.api();
                  api.buttons().container().appendTo('#button-container');
              },
              dom: 'Blfrtip<"clear">',
              buttons: ['copy','excel','pdf','print'],
    });


    
    // $("#description").wysihtml5();

    $("#mainOrdersNav").addClass('active');
    $("#addOrderNav").addClass('active');
    


   //limpiando los valores del modal antes de mostrarlo
  
  $('#editDateModal').on('show.bs.modal', function() {
        $('#editDateForm')[0].reset();
    });
  //end limpiando los valores del modal antes de mostrarlo 

  $(document).on('change','#state', function () {
    
        if($(this).val()=="RESCHEDULED")
        {
            $('#date_real_label').text("(*)New Target Date:");
        }
        else{
            $('#date_real_label').text("(*)Completion Date:");
        }
        // Mostrar el valor en el párrafo
      //  $('#selectedValue').text('Valor seleccionado: ' + selectedValue);
    });

  });//ready function  

  


  // ----------mostrando modal para editar las completion dates----------edit date-------------------------------------------------------------------------------------
$(document).on('click','.editDateBtn', function () {
 
  var septic_task_id=$(this).attr('data-task-id');
  var septic_task_dates_id=$(this).attr('data-task-date-id');
                  $('#editDateForm')[0].reset(); // Limpiar el formulario
                     // Limpiar el contenido del span
                    $('#date_plan').text(''); // Limpiar mensaje anterior
  
    //llamada ajax para mostrar datos de la fecha
  $.ajax({
    method: "post",
    dataType: 'json', // Indica que esperas un JSON
    // url:'<?//= base_url('Paciente/getPacienteDetails')?>',
    url:'<?= base_url('Controller_septic/getDateData')?>',
    data: {'septic_task_id':septic_task_id,'septic_task_dates_id':septic_task_dates_id},
     success: function (response) {
   //  alert(response[0].client);exit;
    //   $('#taskDateId').val(response[0].septic_task_dates_id);
      $('#taskDateId').text(septic_task_dates_id);
      $('#taskTaskId').text(septic_task_id);
      $('#client').text(" "+response[0].client);
      $('#address').text(" "+response[0].address);
      $('#owner').text(" "+response[0].owner_name);
      if(response[0].descripcion!=null)
      {
      $('#descripcion').text(" "+response[0].descripcion);
      }
      else
      {
        $('#descripcion').text('');  
      }
//formateando la fecha  de garantia para mostrarla mm/dd/yyyy
      var warranty_date=response[0].warranty_date;
      var partes = warranty_date.split('-'); // ['2024', '10', '28']
      if (partes.length === 3) {
                        var año = partes[0];
                        var mes = partes[1];
                        var dia = partes[2];

                        // Formatear a mm/dd/yyyy
                        var fechaConvertida = mes + '/' + dia + '/' + año;
                        $('#warranty_date').text(fechaConvertida); // Mostrar el resultado
        } else {
                          $('#warranty_date').text('Formato de fecha inválido'); // Manejo de errores
        }

        var date_plan=response[0].date_plan;
      var partes = date_plan.split('-'); // ['2024', '10', '28']
      if (partes.length === 3) {
                        var año = partes[0];
                        var mes = partes[1];
                        var dia = partes[2];

                        // Formatear a mm/dd/yyyy
                        var fechaConvertida = mes + '/' + dia + '/' + año;
                        $('#date_plan').text(fechaConvertida); // Mostrar el resultado
        } else {
                          $('#date_plan').text('Formato de fecha inválido'); // Manejo de errores
        }
        $('#action').text(" "+response[0].name);
     
      $('#editDateModal').modal('show'); 

    }
  });
 // $('#editDateModal').modal('show');


});
  // ----------mostrando modal con los detalles de las fechas-------------------------------------------------------------------------------------
$(document).on('click','.viewDateDetailsBtn', function () {
 
  var septic_task_id=$(this).attr('data-task-id');
  var septic_task_dates_id=$(this).attr('data-task-date-id');
                //  $('#editDateForm')[0].reset(); // Limpiar el formulario
                     // Limpiar el contenido del span
                //    $('#date_plan').text(''); // Limpiar mensaje anterior
  
    //llamada ajax para mostrar datos de la fecha
  $.ajax({
    method: "post",
    dataType: 'json', // Indica que esperas un JSON
    // url:'<?//= base_url('Paciente/getPacienteDetails')?>',
    url:'<?= base_url('Controller_septic/getDateData')?>',
    data: {'septic_task_id':septic_task_id,'septic_task_dates_id':septic_task_dates_id},
     success: function (response) {
   //  alert(response[0].client);exit;
    //   $('#taskDateId').val(response[0].septic_task_dates_id);
      $('#taskDateId').text(septic_task_dates_id);
      $('#taskTaskId').text(septic_task_id);
      $('#viewclient').text(" "+response[0].client);
      $('#viewaddress').text(" "+response[0].address);
      $('#viewowner').text(" "+response[0].owner_name);
      $('#viewstate').text(" "+response[0].state);
      if(response[0].descripcion!=null)
      {
      $('#viewdescripcion').text(" "+response[0].descripcion);
      }
      else
      {
        $('#viewdescripcion').text('');  
      }
      var date_real=response[0].date_real;

      if(date_real!=null && date_real!='0000-00-00')
      {
      var parts = date_real.split('-'); // ['2024', '10', '28']
      if (parts.length === 3) {
                        var año = parts[0];
                        var mes = parts[1];
                        var dia = parts[2];

                        // Formatear a mm/dd/yyyy
                        var fechaConvertida = mes + '/' + dia + '/' + año;
                        $('#viewdate_real').text(fechaConvertida); // Mostrar el resultado
        } else {
                          $('#viewdate_real').text('Formato de fecha inválido'); // Manejo de errores
        }
    }else
    {
        $('#viewdate_real').text(''); // Manejo de errores   
    }

     // $('#viewdate_real').text(" "+response[0].date_real);
//formateando la fecha  de garantia para mostrarla mm/dd/yyyy
      var warranty_date=response[0].warranty_date;
      var partes = warranty_date.split('-'); // ['2024', '10', '28']
      if (partes.length === 3) {
                        var año = partes[0];
                        var mes = partes[1];
                        var dia = partes[2];

                        // Formatear a mm/dd/yyyy
                        var fechaConvertida = mes + '/' + dia + '/' + año;
                        $('#viewwarranty_date').text(fechaConvertida); // Mostrar el resultado
        } else {
                          $('#viewwarranty_date').text('Formato de fecha inválido'); // Manejo de errores
        }

        var date_plan=response[0].date_plan;
      var partes = date_plan.split('-'); // ['2024', '10', '28']
      if (partes.length === 3) {
                        var año = partes[0];
                        var mes = partes[1];
                        var dia = partes[2];

                        // Formatear a mm/dd/yyyy
                        var fechaConvertida = mes + '/' + dia + '/' + año;
                        $('#viewdate_plan').text(fechaConvertida); // Mostrar el resultado
        } else {
                          $('#viewdate_plan').text('Formato de fecha inválido'); // Manejo de errores
        }
        $('#viewaction').text(" "+response[0].name);
     
      $('#viewDateDetailsModal').modal('show'); 

    }
  });
 // $('#editDateModal').modal('show');


});

//EDITANDO LAS FECHAS AL ENVIAR EL MODAL-----------------------------------------------------
$(document).ready(function() {
    $('#editDateForm').on('submit', function(e) {
        e.preventDefault(); // Evitar el envío del formulario por defecto
         var septic_task_dates_id=$('#taskDateId').text();
         var taskTaskId=$('#taskTaskId').text();
         var state=$('#state').val();
         var date_real=$('#date_real').val();
         var target_date=$('#date_plan').text();
         var description=$('#descripcion').val();

         var base_url='<?= base_url("Controller_septic/dates/") ?>'+taskTaskId;//PARA REEDIRIGIR CUADNO TERMINE DE INSERTAR
        //  alert(base_url);exit;

        $.ajax({
            url: '<?= base_url("Controller_septic/editDate") ?>', // Cambia la URL según tu configuración
            method: 'post',
            //data: $(this).serialize(), // Serializa el formulario
             data: {'taskTaskId':taskTaskId,'descripcion':description,'septic_task_dates_id':septic_task_dates_id,'state':state,'target_date':target_date,'date_real':date_real},
            dataType: 'json',
            success: function(response) {//alert(response.status);
                if (response.status === 'error') {
                    // Mostrar errores
                    $('#validationError').html('<p style="color:red;">' + JSON.stringify(response.errors) + '</p>');
                } else {
                    // Mensaje de éxito
                    $('#validationError').html('<p style="color:green;">' + response.message + '</p>');
                    $('#editDateForm')[0].reset(); // Limpiar el formulario
                     // Limpiar el contenido del span
                    $('#date_plan').text(''); // Limpiar mensaje anterior
                    $(location).attr('href',base_url);
                }
            },
            error: function(xhr, status, error) {
                $('#validationError').html('<p style="color:red;">Error en la solicitud.'+error+'</p>');
            }
        });
    });
});
// -------------------END edit date--------------------------------------------------------------------------------------



</script>
<script type="text/javascript" src="//cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>


