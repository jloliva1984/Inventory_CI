<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Controller_Entries extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();

		$this->not_logged_in();

		$this->data['page_title'] = 'Entries';

		$this->load->model('model_orders');
		$this->load->model('model_products');
		$this->load->model('model_company');
		$this->load->model('model_users');
		$this->load->model('model_vendors');
		$this->load->model('model_entries');
	}

	/* 
	* It only redirects to the manage order page
	*/
	public function index()
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$this->data['page_title'] = 'Manage Entries';
		$this->render_template('entries/index', $this->data);		
	}

	/*
	* Fetches the orders data from the orders table 
	* this function is called from the datatable ajax function
	*/

	public function upload_invoice($id=null)
    {
    	// assets/images/product_image
        $config['upload_path'] = 'assets/invoices_documents';
        $config['file_name'] =  uniqid();
        $config['allowed_types'] = 'gif|jpg|png|pdf';
        $config['max_size'] = '1000';

        // $config['max_width']  = '1024';
        // $config['max_height']  = '768';
        //var_dump($config);die;
        $this->load->library('upload', $config);
		
        if ( ! $this->upload->do_upload('invoice_image_edit'))
        {
            $error = $this->upload->display_errors();
            return $error;
        }
        else
        {
            $data = array('upload_data' => $this->upload->data());
            $type = explode('.', $_FILES['invoice_image_edit']['name']);
            $type = $type[count($type) - 1];
            
            $path = $config['upload_path'].'/'.$config['file_name'].'.'.$type;
            return ($data == true) ? $path : false;            
        }
    }
	public function fetchEntriesData()
	{
		$result = array('data' => array());

		$data = $this->model_entries->getEntriesData();

		//var_dump($data);die;

		foreach ($data as $key => $value) {

			$count_total_item = $this->model_entries->countEntryItem($value['id']);
			// $date = date('d-m-Y', $value['date_time']);
			// $time = date('h:i a', $value['date_time']);

			//$date_time = $date . ' ' . $time;

			// button
			$buttons = '';

			if(in_array('viewOrder', $this->permission)) {
				$buttons .= '<a target="__blank" href="'.base_url('Controller_entries/printDiv/'.$value['id']).'" class="btn btn-primary btn-sm"><i class="fa fa-print"></i></a>';
			}

			if(in_array('updateOrder', $this->permission)) {
				$buttons .= ' <a href="'.base_url('Controller_entries/update/'.$value['id']).'" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i></a>';
			}

			if(in_array('deleteOrder', $this->permission)) {
				$buttons .= ' <button type="button" class="btn btn-danger btn-sm" onclick="removeFunc('.$value['id'].')" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button>';
			}

			// if($value['paid_status'] == 1) {
			// 	$paid_status = '<span class="label label-success">Paid</span>';	
			// }
			// else {
			// 	$paid_status = '<span class="label label-warning">Not Paid</span>';
			// }
            //$employee=$value['firstname'].' '.$value['lastname'];
			$result['data'][$key] = array(
				$value['invoiceNumber'],
				$value['name'],
				$value['invoiceDate'],
				$count_total_item,
				$value['totalAmount'],
				// $paid_status,
				$buttons
			);
		} // /foreach

		echo json_encode($result);
	}

	/*
	* If the validation is not valid, then it redirects to the create page.
	* If the validation for each input field is valid then it inserts the data into the database 
	* and it stores the operation message into the session flashdata and display on the manage group page
	*/
	public function create()
	{
		if(!in_array('createOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$this->data['page_title'] = 'New Inventory Input';

		$this->form_validation->set_rules('product[]', 'Product name', 'trim|required');
		$this->form_validation->set_rules('vendor', 'Vendor', 'trim|required');
		$this->form_validation->set_rules('invoiceNumber', 'Invoice Number', 'trim|required');
		$this->form_validation->set_rules('invoiceDate', 'Invoice Date', 'trim|required');
		$this->form_validation->set_rules('qty[]', 'Quantity', 'trim|required');
		
		
        if ($this->form_validation->run() == TRUE) {        	
        	

			
			$upload_invoice = $this->upload_invoice();
			$_POST['invoice_image']=$upload_invoice;
			//var_dump($_POST);die;
        	$order_id = $this->model_entries->create();
			
        	
        	if($order_id) {
        		$this->session->set_flashdata('success', 'Successfully created');
        		redirect('Controller_entries/update/'.$order_id, 'refresh');
        	}
        	else {
        		$this->session->set_flashdata('errors', 'Error occurred!!');
        		redirect('Controller_Entries/create/', 'refresh');
        	}
        }
        else {
            // false case
        	$company = $this->model_company->getCompanyData(1);
        	$this->data['company_data'] = $company;
        	$this->data['is_vat_enabled'] = ($company['vat_charge_value'] > 0) ? true : false;
        	$this->data['is_service_enabled'] = ($company['service_charge_value'] > 0) ? true : false;

        	$this->data['products'] = $this->model_products->getActiveProductData();      	
        	$this->data['employees'] = $this->model_users->getUserData();      	
        	$this->data['vendors'] = $this->model_vendors->getVendorsData();  
			
			

            $this->render_template('entries/create', $this->data);
        }	
	}

	/*
	* It gets the product id passed from the ajax method.
	* It checks retrieves the particular product data from the product id 
	* and return the data into the json format.
	*/
	public function getProductValueById()
	{
		$product_id = $this->input->post('product_id');
		if($product_id) {
			$product_data = $this->model_products->getProductData($product_id);
			echo json_encode($product_data);
		}
	}

	/*
	* It gets the all the active product inforamtion from the product table 
	* This function is used in the order page, for the product selection in the table
	* The response is return on the json format.
	*/
	public function getTableProductRow()
	{
		$products = $this->model_products->getActiveProductData();
		echo json_encode($products);
	}

	/*
	* If the validation is not valid, then it redirects to the edit orders page 
	* If the validation is successfully then it updates the data into the database 
	* and it stores the operation message into the session flashdata and display on the manage group page
	*/
	public function update($id)
	{
		if(!in_array('updateOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		if(!$id) {
			redirect('dashboard', 'refresh');
		}

		$this->data['page_title'] = 'Update Entry';

		// $this->form_validation->set_rules('product[]', 'Product name', 'trim|required');
		$this->form_validation->set_rules('product[]', 'Product name', 'trim|required');
		$this->form_validation->set_rules('vendor', 'Vendor', 'trim|required');
		$this->form_validation->set_rules('invoiceNumber', 'Invoice Number', 'trim|required');
		$this->form_validation->set_rules('invoiceDate', 'Invoice Date', 'trim|required');
		$this->form_validation->set_rules('qty[]', 'Quantity', 'trim|required');
		
	
        if ($this->form_validation->run() == TRUE) {    
			
			$upload_invoice = $this->upload_invoice();
			
			$_POST['invoice_image_edit']=$upload_invoice;
		   //	$order_id = $this->model_entries->create();
		   
        	$update = $this->model_entries->update($id);
        	
        	if($update == true) {
        		$this->session->set_flashdata('success', 'Successfully updated');
        		redirect('Controller_entries/update/'.$id, 'refresh');
        	}
        	else {
        		$this->session->set_flashdata('errors', 'Error occurred!!');
        		redirect('Controller_entries/update/'.$id, 'refresh');
        	}
        }
        else {
            // false case
        	$company = $this->model_company->getCompanyData(1);
        	$this->data['company_data'] = $company;
        	$this->data['is_vat_enabled'] = ($company['vat_charge_value'] > 0) ? true : false;
        	$this->data['is_service_enabled'] = ($company['service_charge_value'] > 0) ? true : false;
			$this->data['vendors'] = $this->model_vendors->getVendorsData(); 

        	$result = array();
        	$orders_data = $this->model_entries->getEntriesData($id);
           // var_dump($orders_data['invoiceNumber']);die;
    		$result['order'] = $orders_data;
    		$orders_item = $this->model_entries->getEntriesItemData($orders_data['id']);
            //var_dump($orders_item);die;
    		foreach($orders_item as $k => $v) {
    			$result['order_item'][] = $v;
    		}

    		$this->data['order_data'] = $result;

        	$this->data['products'] = $this->model_products->getActiveProductData();      	

            $this->render_template('entries/edit', $this->data);
        }
	}

	/*
	* It removes the data from the database
	* and it returns the response into the json format
	*/
	public function remove()
	{
		if(!in_array('deleteOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$order_id = $this->input->post('order_id');

        $response = array();
        if($order_id) {
            $delete = $this->model_orders->remove($order_id);
            if($delete == true) {
                $response['success'] = true;
                $response['messages'] = "Successfully removed"; 
            }
            else {
                $response['success'] = false;
                $response['messages'] = "Error in the database while removing the product information";
            }
        }
        else {
            $response['success'] = false;
            $response['messages'] = "Refersh the page again!!";
        }

        echo json_encode($response); 
	}

	/*
	* It gets the product id and fetch the order data. 
	* The order print logic is done here 
	*/
	public function printDiv($id)
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }
        
		if($id) {
			$order_data = $this->model_entries->getEntriesData($id);

			//var_dump($order_data);die;
			// $orders_items = $this->model_orders->getOrdersItemData($id);
			$entry_items = $this->model_entries->getEntriesItemData($id);
			//var_dump($orders_items);die;
			$company_info = $this->model_company->getCompanyData(1);

			// $order_date = date('d/m/Y', $order_data['invoiceDate']);
			$order_date = $order_data['invoiceDate'];
			//$paid_status = ($order_data['paid_status'] == 1) ? "Paid" : "Unpaid";

			$html = '<!-- Main content -->
			<!DOCTYPE html>
			<html>
			<head>
			  <meta charset="utf-8">
			  <meta http-equiv="X-UA-Compatible" content="IE=edge">
			  <title>Invoice</title>
			  <!-- Tell the browser to be responsive to screen width -->
			  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
			  <!-- Bootstrap 3.3.7 -->
			  <link rel="stylesheet" href="'.base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css').'">
			  <!-- Font Awesome -->
			  <link rel="stylesheet" href="'.base_url('assets/bower_components/font-awesome/css/font-awesome.min.css').'">
			  <link rel="stylesheet" href="'.base_url('assets/dist/css/AdminLTE.min.css').'">
			</head>
			<body onload="window.print();">
			
			<div class="wrapper">
			  <section class="invoice">
			    <!-- title row -->
			    <div class="row">
			      <div class="col-xs-12">
			        <h2 class="page-header">
			          '.$company_info['company_name'].'
					 
			          <small class="pull-right">Date: '.$order_date.'</small>
			        </h2>
			      </div>
			      <!-- /.col -->
			    </div>
			    <!-- info row -->
			    <div class="row invoice-info">
			      
			      <div class="col-sm-4 invoice-col">
			        
			        <b>Invoice Number:</b> '.$order_data['invoiceNumber'].'<br>
			        <b>Vendor:</b> '.$order_data['vendor'].'<br>
			        <b>Invoice Date:</b> '.$order_data['phone'].' <br /><br />
			       
			      </div>
				   <div class="col-sm-4 invoice-col">
				   
				  </div>
				  <div class="col-sm-4 invoice-col">
				   <img src="'.base_url('assets/images/huellas.avif').'" width="100" height="100" align="right">
				  </div>
			      <!-- /.col -->
			    </div>
			    <!-- /.row -->

			    <!-- table row -->
			    <div class="row">
			      <div class="col-xs-12 table-responsive">
			        <table class="table table-striped table-bordered">
			          <thead>
			          <tr style="background-color:#2581d7">
			            <th>Product</th>
			            <th>Price</th>
			            <th>Qty</th>
			            <th>Amount</th>
			          </tr>
			          </thead>
			          <tbody>'; 
					  $gross_amount=0;
			          foreach ($entry_items as $k => $v) {

			          	$product_data = $this->model_products->getProductData($v['product_id']);
						//var_dump($product_data);die; 
						  $gross_amount+=$v['amount'];
			          	$html .= '<tr>
				            <td>'.$product_data['name'].'</td>
				            <td>$'.$v['price'].'</td>
				            <td>'.$v['qty'].'</td>
				            <td>$'.$v['amount'].'</td>
			          	</tr>';
			          }
			          
			          $html .= '</tbody>
			        </table>
			      </div>
			      <!-- /.col -->
			    </div>
			    <!-- /.row -->

			    <div class="row">
			      
			      <div class="col-xs-6 pull pull-right">

			        <div class="table-responsive">
			          <table class="table table-striped">
			            <tr>
			              <th style="width:50%">Gross Amount:</th>
			              <td>$'.$gross_amount.'</td>
			            </tr>';

			            // if($order_data['service_charge'] > 0) {
			            // 	$html .= '<tr>
				        //       <th>Service Charge ('.$order_data['service_charge_rate'].'%)</th>
				        //       <td>$'.$order_data['service_charge'].'</td>
				        //     </tr>';
			            // }

			            // if($order_data['vat_charge'] > 0) {
			            // 	$html .= '<tr>
				        //       <th>Vat Charge ('.$order_data['vat_charge_rate'].'%)</th>
				        //       <td>$'.$order_data['vat_charge'].'</td>
				        //     </tr>';
			            // }
			            
			            
			            // $html .=' <tr>
			            //   <th>Discount:</th>
			            //   <td>$'.$order_data['discount'].'</td>
			            // </tr>
			            // <tr>
			            //   <th>Net Amount:</th>
			            //   <td>$'.$order_data['net_amount'].'</td>
			            // </tr>
			            // <tr>
			            //   <th>Bill Status:</th>
			            //   <td>'.$paid_status.'</td>
			            // </tr>
			          '</table>
			        </div>
			      </div>
			      <!-- /.col -->
			    </div>
			    <!-- /.row -->
			  </section>
			  <!-- /.content -->
			</div>
		</body>
	</html>';

			  echo $html;
		}
	}

}