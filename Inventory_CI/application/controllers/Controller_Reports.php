<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Controller_Reports extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();

		$this->not_logged_in();

		$this->data['page_title'] = 'Reports';

		$this->load->model('model_reports');
		$this->load->model('model_products');
		$this->load->model('model_stores');
		$this->load->model('model_measure_units');
	}

	/* 
	* It only redirects to the manage product page and
	*/
	public function index()
	{
		if(!in_array('viewBrand', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		$result = $this->model_brands->getBrandData();

		$this->data['results'] = $result;

		$this->render_template('items/index', $this->data);
	}

    //reports///////////////////////////////////////////
    public function fac()//Future Availability Check
    {
		// if(isset($_POST))
		// {
		// 	$taskAmount=$this->input->post('taskAmount');
		// 	$taskId=$this->input->post('task');
		// 	die($taskAmount);
		// }
		// else{

        $tasks = $this->model_reports->getTasksData();

		$this->data['tasks'] =$tasks;
        $this->render_template('reports/fac',$this->data); 
	//} 
    }
	public function fetchProductDataByFutureTasks()
	{
		 $taskAmount=$this->input->post('taskAmount');
		$a=$taskAmount*10;
				
		$result = array('data' => array());
		$excluded = array('excluded' => array());

		// $data = $this->model_products->getProductData();
		$data = $this->model_products->getProductReportByFutureTaks($taskAmount);

		$contador='';
		foreach ($data as $key => $value) {
			
			if($value['qty']==null){$value['qty']=0;}
			//echo $value['qty'];die;
			// $neededxHouse=$value['low_qty']/2;//echo($neededxHouse);die;
			// $neededxFutureTasks=$neededxHouse*$taskAmount;//echo($neededxFutureTasks);die;

            //  if(intval($neededxFutureTasks)>intval($value['qty'])){//echo('Producto ' .$value['name'] .'needed x future task-'.$neededxFutureTasks.'- existencia - '.$value['qty']);die;
			
			
            $store_data = $this->model_stores->getStoresData($value['store_id']);
          			

			//$availability = ($value['availability'] == 1) ? '<span class="label label-success">Active</span>' : '<span class="label label-warning">Inactive</span>';

            $prueba=array();
            $caracters=['[',']','"'];//para eliminar carateres especiales del $value['attribute_value_id']
           
            
            $qty_status = '';
            $low_qty = $value['low_qty'];
            $qty = $value['qty'];
            $measure_unit = $this->model_measure_units->getMeasureUnitsData($value['measure_units_id']);
            $mu=$measure_unit[0]['measure_units'];
           
            $task='';
            $prueba=str_replace( $caracters,"",$value['attribute_value_id']);//eliminando caracteres
                      
            $prueba=explode(',',$prueba);
            foreach($prueba as $p)
            {
                $task.=$this->model_products->TaskNameById($p)[0]['value'].'|';
                
            }
             

            ($qty<=$low_qty)? $qty_status=$qty.'  <span class="label label-warning">Low</span>': $qty_status=$qty;
            ($qty<=0)? $qty_status=$qty.'  <span class="label label-danger">Out of stock</span>':'';
             
            
           		$result['data'][$key] = array(
				$value['name'],
				$value['code'],
                $mu,
				//'$'.$value['price'],
                // $qty_status,
				$value['qty'],
                 $low_qty,
				((bcdiv($low_qty,2,10))*$taskAmount)-($value['qty']),
                $store_data['name'],
                $task
				//$availability
				// $buttons
			);
		
		} // /endforeach
	
       
		echo json_encode($result);
	}	
    public function prod_history()//report for checking product entries and output
    {
      if(!isset($_POST))
	  {

	  } 
	  else
	  {
        $products=$this->model_products->getProductData();
	    $this->data['products']=$products;
        $this->render_template('reports/product_history',$this->data);  
	  } 
    
    }

	/*
	* Fetches the brand data from the brand table 
	* this function is called from the datatable ajax function
	*/
	public function fetchBrandData()
	{
		$result = array('data' => array());

		$data = $this->model_brands->getBrandData();
		foreach ($data as $key => $value) {

			// button
			$buttons = '';

			if(in_array('viewBrand', $this->permission)) {
				$buttons .= '<button type="button" class="btn btn-warning btn-sm" onclick="editBrand('.$value['id'].')" data-toggle="modal" data-target="#editBrandModal"><i class="fa fa-pencil"></i></button>';	
			}
			
			if(in_array('deleteBrand', $this->permission)) {
				$buttons .= ' <button type="button" class="btn btn-danger btn-sm" onclick="removeBrand('.$value['id'].')" data-toggle="modal" data-target="#removeBrandModal"><i class="fa fa-trash"></i></button>
				';
			}				

			$status = ($value['active'] == 1) ? '<span class="label label-success">Active</span>' : '<span class="label label-warning">Inactive</span>';

			$result['data'][$key] = array(
				$value['name'],
				$status,
				$buttons
			);
		} // /foreach

		echo json_encode($result);
	}

	/*
	* It checks if it gets the brand id and retreives
	* the brand information from the brand model and 
	* returns the data into json format. 
	* This function is invoked from the view page.
	*/
	public function fetchBrandDataById($id)
	{
		if($id) {
			$data = $this->model_brands->getBrandData($id);
			echo json_encode($data);
		}

		return false;
	}

	/*
	* Its checks the brand form validation 
	* and if the validation is successfully then it inserts the data into the database 
	* and returns the json format operation messages
	*/
	public function create()
	{

		if(!in_array('createBrand', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		$response = array();

		$this->form_validation->set_rules('brand_name', 'Item name', 'trim|required');
		$this->form_validation->set_rules('active', 'Active', 'trim|required');

		$this->form_validation->set_error_delimiters('<p class="text-danger">','</p>');

        if ($this->form_validation->run() == TRUE) {
        	$data = array(
        		'name' => $this->input->post('brand_name'),
        		'active' => $this->input->post('active'),	
        	);

        	$create = $this->model_brands->create($data);
        	if($create == true) {
        		$response['success'] = true;
        		$response['messages'] = 'Succesfully created';
        	}
        	else {
        		$response['success'] = false;
        		$response['messages'] = 'Error in the database while creating the brand information';			
        	}
        }
        else {
        	$response['success'] = false;
        	foreach ($_POST as $key => $value) {
        		$response['messages'][$key] = form_error($key);
        	}
        }

        echo json_encode($response);

	}

	/*
	* Its checks the brand form validation 
	* and if the validation is successfully then it updates the data into the database 
	* and returns the json format operation messages
	*/
	public function update($id)
	{
		if(!in_array('updateBrand', $this->permission)) {
			redirect('dashboard', 'refresh');
		}

		$response = array();

		if($id) {
			$this->form_validation->set_rules('edit_brand_name', 'Item name', 'trim|required');
			$this->form_validation->set_rules('edit_active', 'Active', 'trim|required');

			$this->form_validation->set_error_delimiters('<p class="text-danger">','</p>');

	        if ($this->form_validation->run() == TRUE) {
	        	$data = array(
	        		'name' => $this->input->post('edit_brand_name'),
	        		'active' => $this->input->post('edit_active'),	
	        	);

	        	$update = $this->model_brands->update($data, $id);
	        	if($update == true) {
	        		$response['success'] = true;
	        		$response['messages'] = 'Succesfully updated';
	        	}
	        	else {
	        		$response['success'] = false;
	        		$response['messages'] = 'Error in the database while updated the brand information';			
	        	}
	        }
	        else {
	        	$response['success'] = false;
	        	foreach ($_POST as $key => $value) {
	        		$response['messages'][$key] = form_error($key);
	        	}
	        }
		}
		else {
			$response['success'] = false;
    		$response['messages'] = 'Error please refresh the page again!!';
		}

		echo json_encode($response);
	}

	/*
	* It removes the brand information from the database 
	* and returns the json format operation messages
	*/
	public function remove()
	{
		if(!in_array('deleteBrand', $this->permission)) {
			redirect('dashboard', 'refresh');
		}
		
		$brand_id = $this->input->post('brand_id');
		$response = array();
		if($brand_id) {
			$delete = $this->model_brands->remove($brand_id);

			if($delete == true) {
				$response['success'] = true;
				$response['messages'] = "Successfully removed";	
			}
			else {
				$response['success'] = false;
				$response['messages'] = "Error in the database while removing the brand information";
			}
		}
		else {
			$response['success'] = false;
			$response['messages'] = "Refersh the page again!!";
		}

		echo json_encode($response);
	}

}