
<link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">



<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      <!-- Add New Orders -->
      Edit Septic <? //var_dump($septic_data['septic_dates'][0]['date_plan']);?>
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

               <!-- <div class="alert alert-danger" style="text-align: center;"><?php //echo validation_errors(); ?></div> -->
               <?php echo validation_errors(); ?>

                <div style="text-align: right;">
                  <!-- <label for="gross_amount" class="col-sm-12 control-label">Date: <?php //echo date('Y-m-d') ?></label> -->
                  <a href="<?php echo base_url('Controller_septic/dates/'.$septic_data['septic']['septic_task_id'])?>" class="btn btn-info btn-sm"><i class="fa fa-calendar"></i></a>
                </div>
<!-- FORMULARIO -->


<div class="container mt-2 col-md-12 col-xs-12">
        <form class="form form-horizontal">
            <div class="form-row col-md-12">
                <div class="form-group col-md-4" style="margin-right: 10px;">
                    <label for="client" class="col-sm-2 control-label ">Client</label>
                    <!-- <input type="text" class="form-control" id="client" placeholder="Client"> -->
                    <select class="form-control select_group" id="client" name="client" >
                            <option value="0" hidden disabled selected>Select Client</option>
                            <!-- <?php //foreach ($employees as $key => $value): ?> -->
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
                    <select class="form-control select_group" id="type" name="type" >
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
                    <input type="text" class="form-control" id="ownerName" name="ownerName" value="<?= $septic_data['septic']['owner_name']?>" placeholder="Owner's name">
                </div>
            </div>
           <!-- 2 fila -->
           <div class="form-row col-md-12">
                <div class="form-group col-md-4" style="margin-right: 10px;">
                    <label for="address" class="col-sm-2 control-label ">Address</label>
                    <input type="text" class="form-control" id="address" name="address" value="<?= $septic_data['septic']['address']?>" placeholder="Address">
                </div>
                
                <div class="form-group col-md-3" style="margin-right: 10px;">
                    <label for="phone" class="col-sm-2 control-label ">Phone</label>
                    <input type="text" class="form-control" id="phone" name="phone" value="<?= $septic_data['septic']['phone']?>" placeholder="Phone">
                </div>

                <div class="form-group col-md-3" style="margin-right: 10px;">
                    <label for="Email" class="col-sm-2 control-label ">Email</label>
                    <input type="text" class="form-control" id="Email" name="email" value="<?= $septic_data['septic']['email']?>"  placeholder="Email">
                </div>
                <div class="form-group col-md-2">
                    <label for="warrantyDate" class="col-sm-10 control-label ">Warranty Date</label>
                    <input type="date" class="form-control form-control-sm" autocomplete="off" name="warrantyDate" value="<?= $septic_data['septic']['warranty_date']?>" id="warrantyDate" placeholder="" required="" >
                </div>
            </div>
           <!-- end 2 fila -->
              <!-- 3 fila -->
           <div class="form-row col-md-12">
                <div class="form-group col-md-3" style="margin-right: 10px;">
                    <label for="maintenance1" class="col-sm-8 control-label ">1st Maintenance </label>
                    <input type="date"  class="form-control form-control-sm" value="<?php if(isset($septic_data['septic_dates'][0]['date_plan'])&& $septic_data['septic_dates'][0]['date_plan'] !='') {echo $septic_data['septic_dates'][0]['date_plan'];}?>" autocomplete="off" name="maintenance1" id="maintenance1" placeholder="" required="" >
                </div>
                
                <div class="form-group col-md-3" style="margin-right: 10px;">
                    <label for="maintenance2" class="col-sm-8 control-label ">2nd Maintenance</label>
                    <input type="date"   class="form-control form-control-sm" value="<?php if(isset($septic_data['septic_dates'][1]['date_plan'])&& $septic_data['septic_dates'][1]['date_plan'] !='') {echo $septic_data['septic_dates'][1]['date_plan'];}?>" autocomplete="off" name="maintenance2" id="maintenance2" placeholder="" required="" >
                </div>

                <div class="form-group col-md-3" style="margin-right: 10px;">
                    <label for="maintenance3" class="col-sm-8 control-label ">3rd Maintenance</label>
                    <input type="date"   class="form-control form-control-sm" value="<?php if(isset($septic_data['septic_dates'][2]['date_plan'])&& $septic_data['septic_dates'][2]['date_plan'] !='') {echo $septic_data['septic_dates'][2]['date_plan'];}?>" autocomplete="off" name="maintenance3" id="maintenance3" placeholder="" required="" >
                </div>
                <div class="form-group col-md-3">
                    <label for="maintenance4" class="col-sm-8 control-label ">4th Maintenance</label>
                    <input type="date"   class="form-control form-control-sm" value="<?php if(isset($septic_data['septic_dates'][3]['date_plan'])&& $septic_data['septic_dates'][3]['date_plan'] !='') {echo $septic_data['septic_dates'][3]['date_plan'];}?>" autocomplete="off" name="maintenance4" id="maintenance4" placeholder="" required="" >
                </div>
            </div>
           <!-- end 3 fila -->
            <?php //if($septic_data['septic']['septic_type']=="FUJI"):?>
                    <!-- 5 fila fuji -->
                    <div class="form-row col-md-12" id="fujiData" >
                      <div class="form-group col-md-4" style="margin-right: 10px;">
                          <label for="tankSerial" class="col-sm-8 control-label ">Tank serial # </label>
                          <input type="text"  class="form-control form-control-sm" autocomplete="off" value="<?php if(isset($septic_data['septic']['tank_serial'])&& $septic_data['septic']['tank_serial'] !='') {echo $septic_data['septic']['tank_serial'];}?>" name="tankSerial" id="tankSerial" placeholder="" >
                      </div>
                      
                      <div class="form-group col-md-4" style="margin-right: 10px;">
                          <label for="blowerSerial" class="col-sm-8 control-label ">Blower serial #</label>
                          <input type="text"   class="form-control form-control-sm" autocomplete="off" name="blowerSerial" id="blowerSerial" value="<?php if(isset($septic_data['septic']['blower_serial'])&& $septic_data['septic']['blower_serial'] !='') {echo $septic_data['septic']['blower_serial'];}?>" >
                      </div>

                      <div class="form-group col-md-4" style="margin-right: 10px;">
                          <label for="nsf" class="col-sm-8 control-label ">NSF Tag #</label>
                          <input type="text"   class="form-control form-control-sm" autocomplete="off" name="nsf" id="nsf" value="<?php if(isset($septic_data['septic']['nsf'])&& $septic_data['septic']['nsf'] !='') {echo $septic_data['septic']['nsf'];}?>" >
                      </div>
                    
                  </div>
                <!-- end 5 fila fuji -->
            <?php //endif?>
            <?php //if($septic_data['septic']['septic_type']=="ECOPOD"):?>
            <!-- 5 fila ecopod -->
            <div class="form-row col-md-12" id="ecopodData" >
                <div class="form-group col-md-4" style="margin-right: 10px;">
                    <label for="ecopodSerial" class="col-sm-8 control-label ">Serial # </label>
                    <input type="text"  class="form-control form-control-sm" autocomplete="off" name="ecopodSerial" id="ecopodSerial" value="<?php if(isset($septic_data['septic']['ecopod_serial'])&& $septic_data['septic']['ecopod_serial'] !='') {echo $septic_data['septic']['ecopod_serial'];}?>" >
                </div>
            </div>
           <!-- end 5 fila ecopod -->
            <?php //endif ?>
              <!-- end 4 fila -->
           <div class="form-row col-md-12">
                <div class="form-group col-md-12">
                    <label for="descripcion">Notes</label>
                    <textarea class="form-control form-control-sm" name="descripcion" id="descripcion" rows="3" text=""><?php if($septic_data['septic']['descripcion']!=null) { echo $septic_data['septic']['descripcion'];}?></textarea>
               </div>
           </div>
           <!-- end 4 fila -->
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

<script type="text/javascript">
  var base_url = "<?php echo base_url(); ?>";

  $(document).ready(function() {
   // validar_cantidades();//llamando a la funcion que valida que no se saquen mas de la existencia
    $(".select_group").select2();
    $("#display_error").html('');

    //tomando la fecha sumandole 6 meses y pasandolo a los 4 inputs
    $('#warrantyDate').on('change', function() {
                const fechaSeleccionada = new Date($(this).val());
                const fechaSeleccionada2 = new Date($(this).val());
                const fechaSeleccionada3 = new Date($(this).val());
                const fechaSeleccionada4 = new Date($(this).val());
                fechaSeleccionada.setMonth(fechaSeleccionada.getMonth() + 6);
                fechaSeleccionada2.setMonth(fechaSeleccionada2.getMonth() + 12);
                fechaSeleccionada3.setMonth(fechaSeleccionada3.getMonth() + 18);
                fechaSeleccionada4.setMonth(fechaSeleccionada4.getMonth() + 24);
              
                const resultado = fechaSeleccionada.toISOString().split('T')[0];
                const resultado2 = fechaSeleccionada2.toISOString().split('T')[0];
                const resultado3 = fechaSeleccionada3.toISOString().split('T')[0];
                const resultado4 = fechaSeleccionada4.toISOString().split('T')[0];
                $('#maintenance1').val(resultado);
                $('#maintenance2').val(resultado2);
                $('#maintenance3').val(resultado3);
                $('#maintenance4').val(resultado4);
              
            });
    //end tomando la fecha sumandole 6 meses y pasandolo a los 4 inputs
    
   var septic_type_selected='<?php echo $septic_data['septic']['septic_type'] ?>';
   if(septic_type_selected=="FUJI")
   {
    $('#fujiData').show();
    $('#ecopodData').hide();
   }
   else if(septic_type_selected=="ECOPOD" || septic_type_selected=="ENVIRO AIRE")
   {
    $('#fujiData').hide();
    $('#ecopodData').show();
   }
 
   //mostrando filas para fuji o ecopod
   $('#type').on('change', function() {
      var selectedValue = $(this).val(); // Obtiene el valor seleccionado
      $('#fujiData').hide();
        $('#ecopodData').hide();
      if (selectedValue == 'FUJI') {
        // Si se selecciona opción 1, 2 o 3, muestra la fila
        $('#fujiData').show();
       // $('#ecopodData').hide();
       
        
        //$('#ecopodSerial').val("");

      } else if(selectedValue=='ECOPOD' || selectedValue=='ENVIRO AIRE' ){
        // Si se selecciona "Ninguna", oculta la fila
        $('#ecopodData').show();
       // $('#fujiData').hide();
      }
              
            });

    // $("#description").wysihtml5();

    $("#mainOrdersNav").addClass('active');
    $("#addOrderNav").addClass('active');
    
    // var btnCust = '<button type="button" class="btn btn-secondary" title="Add picture tags" ' + 
    //     'onclick="alert(\'Call your custom code here.\')">' +
    //     '<i class="glyphicon glyphicon-tag"></i>' +
    //     '</button>'; 
  
    // Add new row in the table 
    // $("#add_row").unbind('click').bind('click', function() {
    //   var table = $("#product_info_table");
    //   var count_table_tbody_tr = $("#product_info_table tbody tr").length;
    //   var row_id = count_table_tbody_tr + 1;

    //   $.ajax({
    //       url: base_url + '/Controller_Orders/getTableProductRow/',
    //       type: 'post',
    //       dataType: 'json',
    //       success:function(response) {
            
    //           // console.log(reponse.x);
    //            var html = '<tr id="row_'+row_id+'">'+
    //                '<td>'+ 
    //                 '<select class="form-control select_group product" data-row-id="'+row_id+'" id="product_'+row_id+'" name="product[]" style="width:100%;" onchange="getProductData('+row_id+')">'+
    //                     '<option value=""></option>';
    //                     $.each(response, function(index, value) {
    //                       if(value.qty>0){
    //                            html += '<option value="'+value.id+'" data-attr="'+value.qty+'">'+value.name+'('+value.qty+')</option>'; 
    //                           }            
    //                     });
                        
    //                   html += '</select>'+
    //                 '</td>'+ 
    //                 '<td><input type="number" name="qty[]" id="qty_'+row_id+'" class="form-control qty" onkeyup="getTotal('+row_id+')"></td>'+
    //                 '<td><input type="text" name="rate[]" id="rate_'+row_id+'" class="form-control" disabled><input type="hidden" name="rate_value[]" id="rate_value_'+row_id+'" class="form-control"></td>'+
    //                 '<td><input type="text" name="amount[]" id="amount_'+row_id+'" class="form-control" disabled><input type="hidden" name="amount_value[]" id="amount_value_'+row_id+'" class="form-control"></td>'+
    //                 '<td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(\''+row_id+'\')"><i class="fa fa-close"></i></button></td>'+
    //                 '</tr>';

    //             if(count_table_tbody_tr >= 1) {
    //             $("#product_info_table tbody tr:last").after(html);  
    //           }
    //           else {
    //             $("#product_info_table tbody").html(html);
    //           }

    //           $(".product").select2();

    //       }
    //     });

    //   return false;
    // });

    

  }); // /document

//   function getTotal(row = null) {
//     if(row) {
//       var total = Number($("#rate_value_"+row).val()) * Number($("#qty_"+row).val());
//       total = total.toFixed(2);
//       $("#amount_"+row).val(total);
//       $("#amount_value_"+row).val(total);
      
//       subAmount();

//     } else {
//       alert('no row !! please refresh the page');
//     }
//   }



  // get the product information from the server
//   function getProductData(row_id)
//   {
//     var product_id = $("#product_"+row_id).val();    
//     if(product_id == "") {
//       $("#rate_"+row_id).val("");
//       $("#rate_value_"+row_id).val("");

//       $("#qty_"+row_id).val("");           

//       $("#amount_"+row_id).val("");
//       $("#amount_value_"+row_id).val("");

//     } else {
//       $.ajax({
//         url: base_url + 'Controller_Orders/getProductValueById',
//         type: 'post',
//         data: {product_id : product_id},
//         dataType: 'json',
//         success:function(response) {
//           // setting the rate value into the rate input field
          
//           $("#rate_"+row_id).val(response.price);
//           $("#rate_value_"+row_id).val(response.price);

//           $("#qty_"+row_id).val(1);
//           $("#qty_value_"+row_id).val(1);

//           var total = Number(response.price) * 1;
//           total = total.toFixed(2);
//           $("#amount_"+row_id).val(total);
//           $("#amount_value_"+row_id).val(total);
          
//           subAmount();
//         } // /success
//       }); // /ajax function to fetch the product data 
//     }
//   }

  // calculate the total amount of the order
//   function subAmount() {
//     var service_charge = <?php //echo ($company_data['service_charge_value'] > 0) ? $company_data['service_charge_value']:0; ?>;
//     var vat_charge = <?php //echo ($company_data['vat_charge_value'] > 0) ? $company_data['vat_charge_value']:0; ?>;

//     var tableProductLength = $("#product_info_table tbody tr").length;
//     var totalSubAmount = 0;
//     for(x = 0; x < tableProductLength; x++) {
//       var tr = $("#product_info_table tbody tr")[x];
//       var count = $(tr).attr('id');
//       count = count.substring(4);

//       totalSubAmount = Number(totalSubAmount) + Number($("#amount_"+count).val());
//     } // /for

//     totalSubAmount = totalSubAmount.toFixed(2);

//     // sub total
//     $("#gross_amount").val(totalSubAmount);
//     $("#gross_amount_value").val(totalSubAmount);

//     // vat
//     var vat = (Number($("#gross_amount").val())/100) * vat_charge;
//     vat = vat.toFixed(2);
//     $("#vat_charge").val(vat);
//     $("#vat_charge_value").val(vat);

//     // service
//     var service = (Number($("#gross_amount").val())/100) * service_charge;
//     service = service.toFixed(2);
//     $("#service_charge").val(service);
//     $("#service_charge_value").val(service);
    
//     // total amount
//     var totalAmount = (Number(totalSubAmount) + Number(vat) + Number(service));
//     totalAmount = totalAmount.toFixed(2);
//     // $("#net_amount").val(totalAmount);
//     // $("#totalAmountValue").val(totalAmount);

//     var discount = $("#discount").val();
//     if(discount) {
//       var grandTotal = Number(totalAmount) - Number(discount);
//       grandTotal = grandTotal.toFixed(2);
//       $("#net_amount").val(grandTotal);
//       $("#net_amount_value").val(grandTotal);
//     } else {
//       $("#net_amount").val(totalAmount);
//       $("#net_amount_value").val(totalAmount);
      
//     } // /else discount 

//   } // /sub total amount

//   function removeRow(tr_id)
//   {
//     $("#product_info_table tbody tr#row_"+tr_id).remove();
//     subAmount();
//   }

  //validando que la salida de los productos no sea mayor que la existencia
     
// function validar_cantidades() {
//   $('#outputs_form').on('submit', function (event) {
//     event.preventDefault();
//     $("#display_error").html("");
//     var error = '';

//     $('.product').each(function () {
//       var count = 1;
//       if ($(this).val() == '') {
//         error += "<p>Product required in row " + count + "</p>";
//         return false;
//       }
//       count = count + 1;
//     });


//     $('.qty').each(function () {
     
//       var count = 1;
//       if ($(this).val() == '') {
//         error += "<p>Quantity required in row " + count + "</p>";
//         return false;
//       }
//       // if ($(this).val() > $(this).closest("td").prev().find('.product option:selected').data('attr')){
//       //   error += "<p>Quantity can not be bigger than existence in row " + count + "</p>";
//       //   $(this).css({'background-color':'#f0f0f'});
//       //   return false;
//       // }
//       count = count + 1;
//     });

//     $('.qty').each(function () {console.log('entro<hr>');
     
//      var count = 1;
//     //  if ($(this).val() == '') {
//     //    error += "<p>Quantity required in row " + count + "</p>";
//     //    return false;
//     //  }
//      if ($(this).val() > $(this).closest("td").prev().find('.product option:selected').data('attr')){
//       //  error += "<p>Quantity can not be bigger than existence in row " + count + "</p>";
//        error += "<p>Quantity can not be bigger than existence </p>";
//        $(this).css({'background-color':'#F05636'});
//        return false;
//      }
//      count = count + 1;
//    });

//     // $('#valor').each(function () {
//     //   var count = 1;
//     //   if ($(this).val() == '') {
//     //     error += "<p>Debe especificar el valor en la fila " + count + "</p>";
//     //     return false;
//     //   }
//     //   count = count + 1;
//     // });


//     // $('.fecha').each(function () {
//     //   var count = 1;
//     //   if ($(this).val() == '') {
//     //     error += "<p>Debe seleccionar la fecha en la fila " + count + "</p>";
//     //     return false;
//     //   }
//     //   count = count + 1;
//     // });

//     // var form_data = $(this).serialize();
//     // var base_url = '<?php //echo base_url() ?>';

//     if (error == '') {

//       //return true;
//       // $("#outputs_form" ).submit();


//        $('#outputs_form').unbind('submit').submit();




//       // var id_proyecto = $('#id_proyecto').attr('data-id_proyecto');
      
//       // $.ajax({
//       //   url: base_url + '/Proyectos/insertar_descarga/' + id_proyecto,
//       //   method: "POST",
//       //   data: form_data,
//       //   //dataType : 'json',
//       //   success: function (response) {
//       //     $('#descargas').append(response);
//       //     window.location.assign("<?php //echo base_url()?>/Proyectos/descarga_show/" + id_proyecto);
//       //     getValorTotal();
//       //     limpiarformulario("#descargas_form");
//       //   }
//       // });
//     }
//     else {
//       console.log(error);
//        $('#display_error').html('<div class="alert alert-danger alert-dismissible" role="alert">  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' + error + '</div>');
       
//        //alert(error);
//     }


//   });
// }
  //end validando que la salida de los productos no sea mayor que la existencia



</script>
<script type="text/javascript" src="//cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.flash.min.js"></script>

<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.html5.min.js"></script>
<script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.1/js/buttons.print.min.js"></script>


