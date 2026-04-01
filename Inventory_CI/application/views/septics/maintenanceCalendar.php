<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Septic Calendar</title>
     <!-- jQuery -->
     <!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->
     <script src="<?php echo base_url('assets/plugins/fullcalendar3.10.5/jquery.min.js')?>"></script>
 <!-- Bootstrap 3.3.7 -->  
 <link rel="stylesheet" href="<?php echo base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>">
      <!-- Bootstrap 3.3.7 -->
  <script src="<?php echo base_url('assets/bower_components/bootstrap/dist/js/bootstrap.min.js') ?>"></script>

  <!-- Incluye SweetAlert -->
<!-- <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> -->
<script src="<?php echo base_url('assets/plugins/sweetalert/sweetalert.js')?>"></script>

     <script src="<?php echo base_url('assets/plugins/fullcalendar3.10.5/moment.min.js')?>"></script>
    <!-- FullCalendar CSS -->
    <link rel="stylesheet" href="<?php echo base_url('assets/plugins/fullcalendar3.10.5/fullcalendar.min.css')?>">
   
    <!-- FullCalendar JS -->
    <script src="<?php echo base_url('assets/plugins/fullcalendar3.10.5/fullcalendar.min.js')?>"></script>

</head>
<body>
    <div class="container container-fluid">
        <!-- <fieldset>Leyenda</fieldset> -->
    <?php $colors = config_item('maintenance_color');
    foreach($colors as $key=>$color):?>
   <!-- <a href="#" class="btn" style="color:<?php //echo $color?>"><?php //echo $key?></a> -->
   <button type="button" class="btn" style="background-color:<?php echo $color?>"><span style="color:white"><?php echo $key?></span></button>
    <?php endforeach ?>
    </div>
    <hr>
    <div id="calendar"></div>

    <script>
        $(document).ready(function() {
            $('#calendar').fullCalendar({
                header: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'month,agendaWeek,agendaDay'
                },
                editable: true,
                events: function (start, end, timezone, callback) {
                    // Cargar eventos desde el backend
                    $.ajax({
                        url: '<?php echo site_url("Controller_septic/maintenanceCalendar"); ?>',
                        dataType: 'json',
                        success: function (data) {
                            callback(data); // Renderiza los eventos
                        }
                    });
                },

                eventDrop: function (event, delta, revertFunc) {
                    // Guardar la fecha original antes de actualizar paa poder buscar los mantenimientos mayoes a partir de la fechanoriginal
                    // var originalStart = event._start.clone(); // Fecha original antes de mover
                    var originalStart = event.start.clone().subtract(delta); // Fecha original antes de mover

                   // Usar SweetAlert para mostrar la confirmación
        Swal.fire({
            title: '¿Are you sure?',
            text: "¿Do yo want to reschedule this maintenance? Upconming maintenances will be automatically reschedule too",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, reschedule',
            cancelButtonText: 'cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, realiza la solicitud AJAX
                updateEvent(event,originalStart, revertFunc);
            } else {
                // Si el usuario cancela, revierte el cambio
                revertFunc();
            }
        });//END SWEET ALERT


                    // Cuando se mueve un evento a otra fecha/hora
                    // updateEvent(event,originalStart, revertFunc);
                },
            });


            function updateEvent(event,originalStart,revertFunc) {
                // Preparar los datos para enviar al servidor
                var data = {
                    id: event.id, // El ID de del mantenimiento
                    septic_task_id: event.septic_task_id, // El ID del septico
                    old_date_plan: originalStart.format(), // la fecha plan original antes del drag and drop
                    start: event.start.format(), // Nueva fecha de inicio
                    end: event.end ? event.end.format() : null // Nueva fecha de finalización
                };
                console.log(data);

                // Realizar la solicitud AJAX para actualizar en el servidor
                $.ajax({
                    url: "<?= base_url('Controller_septic/update_septic_event'); ?>", // Ruta a tu controlador
                    type: "POST",
                    data: data,
                    success: function (response) {
                        if (response === "success") {
                            Swal.fire(
                                'Updated!',
                                'Maintenances updated correctly.',
                                'success'
                            );
                        }
                        // if (response !== "success") {
                        else {
                            revertFunc(); // Revertir si falla
                            Swal.fire(
                                'Error!',
                                'Error occured while updating maintenances.',
                                'error'
                            );
                        }
                    },
                    error: function () {
                        revertFunc(); // Revertir si hay error de red
                        alert("No se pudo conectar al servidor.");
                    }
                });
            }
           


        });
    </script>
</body>
</html>