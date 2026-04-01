<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script>var $j = jQuery.noConflict(true);</script>
<link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
    Maintenance Report
     
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Maintenance Report</li>
    </ol>
  </section>

 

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
                                <div class="form-group col-md-5">
                                            <label for="start_date">Start Date</label>
                                            <input type="date" id="start_date" name="start_date" class="form-control" required>
                                </div>
                                <div class="form-group col-md-5">
                                            <label for="end_date">End Date</label>
                                            <input type="date" id="end_date" name="end_date" class="form-control" required>
                                </div>

                                <div class="form-group col-md-2">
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
                            
                            <th>Client</th>
                            <th>Address</th>
                            <th>Maintenance</th>
                            <!-- <th>Price</th> -->
                            <th>Target Date</th>
                           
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


<!-- <script>
    $(document).ready(function () {
      // Inicializar DataTable
      const table = $('#resultTable').DataTable();

      // Manejar clic en el botón de búsqueda
      $('#searchBtn').on('click', function () {
        const startDate = $('#start_date').val();
        const endDate = $('#end_date').val();
        

        // Validar que las fechas estén seleccionadas
        if (!startDate || !endDate) {
          alert('Por favor selecciona ambas fechas');
          return;
        }

        // Hacer la solicitud AJAX
        $.ajax({
          url: '<?//= base_url("Controller_septic/datesMaintenanceReport") ?>',
          method: 'POST',
          data: { start_date: startDate, end_date: endDate },
          dataType: 'json',
          success: function (response) {console.log(response);die;
            // Limpiar la tabla antes de actualizar
            table.clear();

            // Agregar las filas al DataTable
            if (response.data.length > 0) {
              response.data.forEach(item => {
                table.row.add([
                  item.id,
                  item.description,
                  item.date,
                  item.status
                ]).draw();
              });
            } else {
              alert('No se encontraron mantenimientos para las fechas seleccionadas.');
            }
          },
          error: function () {
            alert('Error al obtener los datos. Inténtalo nuevamente.');
          }
        });
      });
    });
  </script> -->

<script>
    function cambiarFormatoFecha(fecha) {
            // Divide la fecha en año, mes y día
            const [year, month, day] = fecha.split('-');
            // Devuelve la fecha en formato MM/DD/YYYY
            return `${month}/${day}/${year}`;
        }
    // $(document).ready(function () {
        $('#searchBtn').on('click', function () {

            var startDateConvertida=cambiarFormatoFecha($('#start_date').val());
            var endDateConvertida=cambiarFormatoFecha($('#end_date').val());
      // Inicializar DataTable
      const table = $('#resultTable').DataTable({
       // processing: true,
      //  serverSide: true,
        destroy: true, // Permite reinicializar la tabla
      //  responsive:true,
        columnDefs: [
            { responsivePriority: 1, targets: 0 }, // La columna 0 tiene la prioridad más alta (nunca se oculta)
            { responsivePriority: 2, targets: 1 }, // La columna 1 tiene la segunda prioridad
            { responsivePriority: 3, targets: 2 }  // La columna 2 se oculta si es necesario
        ],
        ajax: {
          url: '<?= base_url("Controller_septic/datesMaintenanceReport_ajax") ?>', // Ruta al controlador
          type: 'POST',
          data: function (d) {
            d.start_date = $('#start_date').val();
            d.end_date = $('#end_date').val();
          }
        },
        columns: [
          { data: 'client' },
          { data: 'address' },
          { data: 'descripcion' },
          { data: 'date_plan' }
        ],
        initComplete: function () {
                  var api = this.api();
                  api.buttons().container().appendTo('#button-container');
              },
              dom: 'Blfrtip<"clear">',
            //   buttons: ['copy','excel','pdf','print'],
            buttons: [
            // 'copy', 'csv', 'excel', 'pdf', 'print'
           
          {
					extend:'excel',
					footer:true,//para que imprima el foot
					text:'<i class="fa fa-file-excel"></i>Excel',
					titleAttr:'Export to excel',
					// className:'btn btn-success',
					exportOptions: {
						columns: [ 0,1,2,3 ]
									},
					excelStyles:{
						template:'header_blue' 
									},
					title:'Maintenances between '+startDateConvertida+' and '+endDateConvertida ,
					filename:'Maintenances between '+startDateConvertida+' and '+endDateConvertida,
				 
				 },
         
         {
						extend:'print',
						footer:true,
						text:'<i class="fa fa-print"></i> Print',
						titleAttr:'Print',
						//className:'btn btn-warning',
						exportOptions: {
							columns: [ 0,1,2,3 ]
						},
						title:'Maintenances between '+startDateConvertida+' and '+endDateConvertida ,
					filename:'Maintenances between '+startDateConvertida+' and '+endDateConvertida,
						
						
						customize: function ( win ) {
							$(win.document.body)
								.css( 'font-size', '10pt' );
							
		
							$(win.document.body).find( 'table' )
								.addClass( 'compact' ).css( 'font-size', 'inherit' );

							$(win.document.body).find( 'h1' ) .css( 'font-size', '10pt' ).css('text-align','center');
							
						}	


         }
        
        ]   ,
        
      });

      // Manejar clic en el botón de búsqueda
    //   $('#searchBtn').on('click', function () {
    //     table.ajax.reload(); // Recargar la tabla con los filtros
    //   });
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
