
<link rel="stylesheet" type="text/css" href="//cdn.datatables.net/1.10.16/css/jquery.dataTables.min.css">


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Edit Outputs
      
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Orders</li>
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
          <!-- <form role="form" action="<?php // base_url('Controller_Orders/create') ?>" method="post" class="form-horizontal"> -->
          <form role="form" action="<?php base_url('Controller_Orders/update') ?>" id="outputs_form" method="post" class="form-horizontal">
              <div class="box-body">

                <?php echo validation_errors(); ?>

                <div class="form-group">
                  <label for="date" class="col-sm-12 control-label">Date: <?php echo date('Y-m-d') ?></label>
                </div>
                <!-- <div class="form-group">
                  <label for="time" class="col-sm-12 control-label">Date: <?php echo date('h:i a') ?></label>
                </div> -->

               

                <div class="form-row">
                    <div class="form-group col-md-4" >
                          <!-- <label for="groups">Employee(s)</label> -->
                          <label for="employee" class="col-sm-5 control-label" style="text-align:left;">Employee(s)</label>
                          <!-- <div class="col-sm-7" style="width:50%"> -->
                              <select class="form-control select_group" id="employee" name="employee" >
                                <option value="" hidden disabled>Select Employee(s)</option>
                                <?php foreach ($order_data['employees'] as $key => $value): ?>
                                  <option value="<?php echo $value['id'] ?>" <?php if($order_data['order']['employeeId'] == $value['id']) { echo "selected='selected'"; } ?>><?php echo $value['firstname'].' '.$value['lastname'] ?></option>
                                <?php endforeach ?>
                                
                              </select>
                          <!-- </div>  -->
                      </div>

                      <div class="form-group col-md-4" >
                          <!-- <label for="groups">Employee(s)</label> -->
                          <label for="work" class="col-sm-5 control-label" style="text-align:left;">Work</label>
                          <!-- <div class="col-sm-7" style="width:50%"> -->
                              <select class="form-control select_group" id="work" name="work">
                                <option value="" hidden disabled>Select Work</option>
                                <?php foreach ($order_data['works'] as $key => $value): ?>
                                  <option value="<?php echo $value['workId'] ?>" <?php if($order_data['order']['workId'] == $value['workId']) { echo "selected='selected'"; } ?>><?php echo $value['work'] ?></option>
                                <?php endforeach ?>
                                
                              </select>
                          <!-- </div>  -->
                      </div>

                      <div class="form-group col-md-4">
                        <label for="outputDate" class="mr-2 col-form-label-sm">Date:&nbsp;</label>
                       <input type="date" class="form-control form-control-sm" value="<?= $order_data['order']['date_time']?>" autocomplete="off" name="outputDate" id="outputDate" placeholder="" required="" >
                    </div>

                    <div class="form-row">
                  <div class="form-group col-md-12">
                  <label for="description" class="mr-2 col-form-label-sm">Description</label>
                  <!-- <input  class="form-control form-control-sm" autocomplete="off" name="description" id="description" placeholder="" required="" > -->
                  <textarea class="form-control form-control-sm" id="description" name="description" rows="3"><?php if($order_data['order']['description']!=null){echo $order_data['order']['description'];}?></textarea>
                  </div>
                </div>


                </div>      
              
                <br /> <br/>

              <table class="table table-bordered" id="product_info_table">
                  <thead>
                    <tr>
                      <th style="width:50%">Product</th>
                      <th style="width:10%">Qty</th>
                      <th style="width:10%">Rate</th>
                      <th style="width:20%">Amount</th>
                      <th style="width:10%"><button type="button" id="add_row" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i></button></th>
                    </tr>
                  </thead>

                   <tbody>
                    
                    <?php if(isset($order_data['order_item'])): ?>
                      <?php $x = 1; ?>
                      <?php $orderItemArrayIndex = 0; ?>
                      <?php foreach ($order_data['order_item'] as $key => $val): ?>
                        <?php //print_r('<pre>'.$order_data['order_item'][$orderItemArrayIndex]['id'].'</pre>'); ?>
                       <tr id="row_<?php echo $x; ?>" data-orderItemIdData="<?= $order_data['order_item'][$orderItemArrayIndex]['id']?>">
                         <td>
                          <select class="form-control select_group product" data-row-id="row_<?php echo $x; ?>" id="product_<?php echo $x; ?>" name="product[]" style="width:100%;" onchange="getProductData(<?php echo $x; ?>)" required>
                              <option value=""></option>
                              <?php foreach ($products as $k => $v): ?>
                                <option value="<?php echo $v['id'] ?>" <?php if($val['product_id'] == $v['id']) { echo "selected='selected'"; } ?>><?php echo $v['name'].'('.$v['qty'].')' ?></option>
                              <?php endforeach ?>
                            </select>
                          </td>
                          <td><input type="text" name="qty[]" id="qty_<?php echo $x; ?>" class="form-control qty" required onkeyup="getTotal(<?php echo $x; ?>)" value="<?php echo $val['qty'] ?>" autocomplete="off"></td>
                          <td>
                            <input type="text" name="rate[]" id="rate_<?php echo $x; ?>" class="form-control" disabled value="<?php echo $val['rate'] ?>" autocomplete="off">
                            <input type="hidden" name="rate_value[]" id="rate_value_<?php echo $x; ?>" class="form-control" value="<?php echo $val['rate'] ?>" autocomplete="off">
                          </td>
                          <td>
                            <input type="text" name="amount[]" id="amount_<?php echo $x; ?>" class="form-control" disabled value="<?php echo $val['amount'] ?>" autocomplete="off">
                            <input type="hidden" name="amount_value[]" id="amount_value_<?php echo $x; ?>" class="form-control" value="<?php echo $val['amount'] ?>" autocomplete="off">
                          </td>
                          <td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow('<?php echo $x; ?>')"><i class="fa fa-close"></i></button></td>
                       </tr>
                       <?php $x++; ?>
                       <?php $orderItemArrayIndex++; ?>
                     <?php endforeach; ?>
                   <?php endif; ?>
                   </tbody>
                </table>

                <br /> <br/>
                 <!-- ------------------------------------------------------------- -->
                 <div class="col-md-6 col-xs-12 pull pull-left">

                  <div class="form-group">
                    <label for="gross_amount" class="col-sm-5 control-label">Gross Amount</label>
                    <div class="col-sm-7">
                      <input type="text" class="form-control" id="gross_amount" name="gross_amount" disabled value="<?php echo $order_data['order']['gross_amount'] ?>" autocomplete="off">
                      <input type="hidden" class="form-control" id="gross_amount_value" name="gross_amount_value" value="<?php echo $order_data['order']['gross_amount'] ?>" autocomplete="off">
                    </div>
                  <!--</div>
                  
                 
                  -->
              </div>
              <!-- /.box-body -->

              <div class="box-footer">

                <!-- <input type="hidden" name="service_charge_rate" value="<?php //echo $company_data['service_charge_value'] ?>" autocomplete="off">
                <input type="hidden" name="vat_charge_rate" value="<?php //echo $company_data['vat_charge_value'] ?>" autocomplete="off"> -->

                <span id="display_error"></span>

                <a target="__blank" href="<?php echo base_url() . 'Controller_Orders/printDiv/'.$order_data['order']['id'] ?>" class="btn bg-blue" >Print</a>
                <button type="submit" class="btn btn-primary">Save Changes</button>
                <a href="<?php echo base_url('Controller_Orders/') ?>" class="btn btn-danger">Back</a>
              </div>
            </form>
          <!-- /.box-body -->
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
  var base_url = "<?php echo base_url(); ?>";

  // function printOrder(id)
  // {
  //   if(id) {
  //     $.ajax({
  //       url: base_url + 'orders/printDiv/' + id,
  //       type: 'post',
  //       success:function(response) {
  //         var mywindow = window.open('', 'new div', 'height=400,width=600');
  //         // mywindow.document.write('<html><head><title></title>');
  //         // mywindow.document.write('<link rel="stylesheet" href="<?php //echo base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>" type="text/css" />');
  //         // mywindow.document.write('</head><body >');
  //         mywindow.document.write(response);
  //         // mywindow.document.write('</body></html>');

  //         mywindow.print();
  //         mywindow.close();

  //         return true;
  //       }
  //     });
  //   }
  // }

  $(document).ready(function() {
    $(".select_group").select2();
    //$(".product").select2();
    // $("#employee").select2();
    // $("#work").select2();
    // $("#description").wysihtml5();

    $("#mainOrdersNav").addClass('active');
    $("#manageOrdersNav").addClass('active');
    
    
    // Add new row in the table 
    $("#add_row").unbind('click').bind('click', function() {console.log('agregando');
      var table = $("#product_info_table");
      var count_table_tbody_tr = $("#product_info_table tbody tr").length;
      var row_id = count_table_tbody_tr + 1;

      $.ajax({
          url: base_url + '/Controller_Orders/getTableProductRow/',
          type: 'post',
          dataType: 'json',
          success:function(response) {
            

              // console.log(reponse.x);
               var html = '<tr id="row_'+row_id+'">'+
                   '<td>'+ 
                    '<select class="form-control select_group product" data-row-id="'+row_id+'" id="product_'+row_id+'" name="product[]" style="width:100%;" onchange="getProductData('+row_id+')">'+
                        '<option value=""></option>';
                        $.each(response, function(index, value) {
                          html += '<option value="'+value.id+'">'+value.name+'('+value.qty+')'+'</option>';             
                        });
                        
                      html += '</select>'+
                    '</td>'+ 
                    '<td><input type="number" name="qty[]" id="qty_'+row_id+'" class="form-control" onkeyup="getTotal('+row_id+')"></td>'+
                    '<td><input type="text" name="rate[]" id="rate_'+row_id+'" class="form-control" disabled><input type="hidden" name="rate_value[]" id="rate_value_'+row_id+'" class="form-control"></td>'+
                    '<td><input type="text" name="amount[]" id="amount_'+row_id+'" class="form-control" disabled><input type="hidden" name="amount_value[]" id="amount_value_'+row_id+'" class="form-control"></td>'+
                    '<td><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(\''+row_id+'\')"><i class="fa fa-close"></i></button></td>'+
                    '</tr>';

                if(count_table_tbody_tr >= 1) {
                $("#product_info_table tbody tr:last").after(html);  
              }
              else {
                $("#product_info_table tbody").html(html);
              }

              $(".product").select2();

          }
        });

      return false;
    });

  }); // /document

  function getTotal(row = null) {
    if(row) {
      var total = Number($("#rate_value_"+row).val()) * Number($("#qty_"+row).val());
      total = total.toFixed(2);
      $("#amount_"+row).val(total);
      $("#amount_value_"+row).val(total);
      
      subAmount();

    } else {
      alert('no row !! please refresh the page');
    }
  }

  // get the product information from the server
  function getProductData(row_id)
  {
    var product_id = $("#product_"+row_id).val();    
    if(product_id == "") {
      $("#rate_"+row_id).val("");
      $("#rate_value_"+row_id).val("");

      $("#qty_"+row_id).val("");           

      $("#amount_"+row_id).val("");
      $("#amount_value_"+row_id).val("");

    } else {
      $.ajax({
        url: base_url + 'Controller_Orders/getProductValueById',
        type: 'post',
        data: {product_id : product_id},
        dataType: 'json',
        success:function(response) {
          // setting the rate value into the rate input field
          
          $("#rate_"+row_id).val(response.price);
          $("#rate_value_"+row_id).val(response.price);

          $("#qty_"+row_id).val(1);
          $("#qty_value_"+row_id).val(1);

          var total = Number(response.price) * 1;
          total = total.toFixed(2);
          $("#amount_"+row_id).val(total);
          $("#amount_value_"+row_id).val(total);
          
          subAmount();
        } // /success
      }); // /ajax function to fetch the product data 
    }
  }

  // calculate the total amount of the order
  function subAmount() {
   // var service_charge = <?php // echo ($company_data['service_charge_value'] > 0) ? $company_data['service_charge_value']:0; ?>;
    //var vat_charge = <?php //echo ($company_data['vat_charge_value'] > 0) ? $company_data['vat_charge_value']:0; ?>;
    var service_charge=1;
    var vat_charge=1;
    var tableProductLength = $("#product_info_table tbody tr").length;
    var totalSubAmount = 0;
    for(x = 0; x < tableProductLength; x++) {
      var tr = $("#product_info_table tbody tr")[x];
      var count = $(tr).attr('id');
      count = count.substring(4);

      totalSubAmount = Number(totalSubAmount) + Number($("#amount_"+count).val());
    } // /for

    totalSubAmount = totalSubAmount.toFixed(2);

    // sub total
    $("#gross_amount").val(totalSubAmount);
    $("#gross_amount_value").val(totalSubAmount);

    // vat
    var vat = (Number($("#gross_amount").val())/100) * vat_charge;
    vat = vat.toFixed(2);
    $("#vat_charge").val(vat);
    $("#vat_charge_value").val(vat);

    // service
    var service = (Number($("#gross_amount").val())/100) * service_charge;
    service = service.toFixed(2);
    $("#service_charge").val(service);
    $("#service_charge_value").val(service);
    
    // total amount
    var totalAmount = (Number(totalSubAmount) + Number(vat) + Number(service));
    totalAmount = totalAmount.toFixed(2);
    // $("#net_amount").val(totalAmount);
    // $("#totalAmountValue").val(totalAmount);

    var discount = $("#discount").val();
    if(discount) {
      var grandTotal = Number(totalAmount) - Number(discount);
      grandTotal = grandTotal.toFixed(2);
      $("#net_amount").val(grandTotal);
      $("#net_amount_value").val(grandTotal);
    } else {
      $("#net_amount").val(totalAmount);
      $("#net_amount_value").val(totalAmount);
      
    } // /else discount 

    var paid_amount = Number($("#paid_amount").val());
    if(paid_amount) {
      var net_amount_value = Number($("#net_amount_value").val());
      var remaning = net_amount_value - paid_amount;
      $("#remaining").val(remaning.toFixed(2));
      $("#remaining_value").val(remaning.toFixed(2));
    }

  } // /sub total amount

  function paidAmount() {
    var grandTotal = $("#net_amount_value").val();

    if(grandTotal) {
      var dueAmount = Number($("#net_amount_value").val()) - Number($("#paid_amount").val());
      dueAmount = dueAmount.toFixed(2);
      $("#remaining").val(dueAmount);
      $("#remaining_value").val(dueAmount);
    } // /if
  } // /paid amoutn function

  function removeRow(tr_id)
  {
    var product_id=$("#product_"+tr_id).val();console.log(product_id);
    var order_item_id=$('#row_'+tr_id).data('orderitemiddata');console.log(order_item_id);
    var product=$("#product_info_table tbody tr#row_"+tr_id+" td:first").find('.product option:selected').text();console.log(product);
    var qty=$("#product_info_table tbody tr#row_"+tr_id+" td:nth-child(2)").find('.qty').val();console.log(qty);

    if (confirm('¿Are you sure you want to delete the item '+product+' ?, cuantity will be back to the inventory')) {

      $.ajax({
                        url: '<?= base_url('Controller_Orders/delete_order_item') ?>',
                        type: 'POST',
                        data: { order_item_id: order_item_id ,product_id:product_id,qty:qty},
                        success: function(response) {
                            if (response === 'success') {
                                alert('Registro eliminado con éxito');
                                location.reload(); // Recargar la página para reflejar los cambios
                            } else {
                                alert('Error al eliminar el registro');
                            }
                        },
                        error: function() {
                            alert('Error en la solicitud AJAX');
                        }
                    });

                    $("#product_info_table tbody tr#row_"+tr_id).remove();
                    subAmount();
    }

    // $("#product_info_table tbody tr#row_"+tr_id).remove();
    // subAmount();
   
  }

  //validando que la salida de los productos no sea mayor que la existencia
     
  function validar_cantidades() {
  $('#outputs_form').on('submit', function (event) {
    event.preventDefault();
    $("#display_error").html("");
    var error = '';

    $('.product').each(function () {
      var count = 1;
      if ($(this).val() == '') {
        error += "<p>Product required in row " + count + "</p>";
        return false;
      }
      count = count + 1;
    });


    $('.qty').each(function () {
     
      var count = 1;
      if ($(this).val() == '') {
        error += "<p>Quantity required in row " + count + "</p>";
        return false;
      }
  
      count = count + 1;
    });

    $('.qty').each(function () {console.log('entro<hr>');
     
     var count = 1;

     if ($(this).val() > $(this).closest("td").prev().find('.product option:selected').data('attr')){
      //  error += "<p>Quantity can not be bigger than existence in row " + count + "</p>";
       error += "<p>Quantity can not be bigger than existence </p>";
       $(this).css({'background-color':'#F05636'});
       return false;
     }
     count = count + 1;
   });

    if (error == '') {

       $('#outputs_form').unbind('submit').submit();
  
    }
    else {
      console.log(error);
       $('#display_error').html('<div class="alert alert-danger alert-dismissible" role="alert">  <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' + error + '</div>');
       
       //alert(error);
    }


  });
}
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