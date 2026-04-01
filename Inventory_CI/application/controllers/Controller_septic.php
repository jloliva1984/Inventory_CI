<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Controller_septic extends Admin_Controller 
{
	public function __construct()
	{
		parent::__construct();

		$this->not_logged_in();

		$this->data['page_title'] = 'Septic';

	//	$this->load->model('model_orders');
		$this->load->model('model_septics');
	//	$this->load->model('model_products');
		$this->load->model('model_company');
		$this->load->model('model_users');
	//	$this->load->model('model_works');

		$this->load->library('form_validation');
	}

	/* 
	* It only redirects to the manage order page
	*/
	public function index()
	{
		if(!in_array('viewOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$this->data['page_title'] = 'Manage Septics';
		$this->render_template('septics/index', $this->data);//el metodo rendr templante est aen el main controller		
	}

	public function dashboard()
	{
		$this->data['total_septics'] = count($this->model_septics->getSepticsData());
		$this->data['total_septic_notes'] = count($this->model_septics->getNotesData());
		$this->data['delayed_septic_maintenance'] = count($this->model_septics->delayedSepticMaintenance());
		$this->data['total_next_maintenance1'] = count($this->model_septics->nextMaintenance("Maintenance1",7));
		$this->data['total_next_maintenance2'] = count($this->model_septics->nextMaintenance("Maintenance2",7));
		$this->data['total_next_maintenance3'] = count($this->model_septics->nextMaintenance("Maintenance3",7));
		$this->data['total_next_maintenance4'] = count($this->model_septics->nextMaintenance("Maintenance4",7));
		$this->data['total_next_renewals']     = count($this->model_septics->nextMaintenance("Maintenance4",90));
		//var_dump($this->data['total_next_maintenance1']);exit;
		// $this->data['maintenace1'] = $this->model_septics->countTotalPaidOrders();
		// $this->data['maintenace2'] = $this->model_septics->countTotalUsers();
		// $this->data['maintenace3'] = $this->model_septics->countTotalStores();
		// $this->data['maintenace4'] = $this->model_septics->countTotalStores();

		// $this->data['total_brands'] = $this->model_products->countTotalbrands();
		// $this->data['total_category'] = $this->model_products->countTotalcategory();
		// $this->data['total_attribures'] = $this->model_products->countTotalattribures();


		// $this->data['total_stores'] = $this->model_stores->countTotalStores();

		$user_id = $this->session->userdata('id');
		$is_admin = ($user_id == 1) ? true :false;

		$this->data['is_admin'] = $is_admin;
		$this->render_template('septics/dashboard', $this->data);
	}

	public function maintenanceReport($name,$days)
	{
		$this->data['name']=$name;
		$this->data['days']=$days;
		$this->render_template('septics/maintenance_report', $this->data);
	}
	public function datesMaintenanceReport()
	{
		 if ($this->input->is_ajax_request())
		{
			echo json_encode(['status' => 'es ajax']);die();
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');
		if (!$start_date || !$end_date) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid dates']);
            return;
        }
		//$result = array('data' => array());
		$maintenances  = $this->model_septics->datesMaintenanceReport($start_date,$end_date);
		$data = [];
        foreach ($maintenances as $maintenance) {
            $data[] = [
                'client' => $maintenance->client,
                'address' => $maintenance->address,
                'descripcion' => $maintenance->descripcion,
                'date_plan' => $maintenance->date_plan
            ];
		
        }

        echo json_encode(['data' => $data]);
		}
		else
		{
			$this->render_template('septics/datesMaintenanceReport', $this->data);
		}
	
	}
	function cambiarFormatoFecha($fecha) {
		// Verifica si la fecha tiene el formato correcto
		$timestamp = strtotime($fecha);
		if ($timestamp) {
			// Convierte la fecha al nuevo formato
			return date('m/d/Y', $timestamp);
		} else {
			return "Formato de fecha inválido";
		}
	}

	public function datesMaintenanceReport_ajax()
	{
		$start_date = $this->input->post('start_date');
		$end_date = $this->input->post('end_date');
		if (!$start_date || !$end_date) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid dates']);
            return;
        }
		//$result = array('data' => array());
		$maintenances  = $this->model_septics->datesMaintenanceReport($start_date,$end_date);
		$data = [];
        foreach ($maintenances as $maintenance) {
            $data[] = [
                'client' => $maintenance['client'],
                'address' => $maintenance['address'],
                'descripcion' => $maintenance['name'],
                'date_plan' => $this->cambiarFormatoFecha($maintenance['date_plan'])
            ];
        }

        echo json_encode(['data' => $data,'recordsTotal' => count($maintenances)]);	
	}

	public function delaysReport()
	{
		//$data1=$this->model_septics->delayedSepticMaintenanceByTaskId(45);var_dump($data1);die;
		$result = array('data' => array());

		$data = $this->model_septics->delayedSepticMaintenance();

		//var_dump($data);die;

		foreach ($data as $key => $value) {

		//$count_total_item = $this->model_orders->countOrderItem($value['id']);
			// $date = date('d-m-Y', $value['date_time']);
			// $time = date('h:i a', $value['date_time']);

			// $date_time = $date . ' ' . $time;

			// button
			$buttons = '';

			if(in_array('viewOrder', $this->permission)) {
				$buttons .= '<a target="__blank" href="'.base_url('Controller_septic/dates/'.$value['septic_task_id']).'" class="btn btn-info btn-sm"><i class="fa fa-calendar"></i></a>';
			}
			if(in_array('viewOrder', $this->permission)) {
				$buttons .= '<a target="__blank" href="'.base_url('Controller_septic/printDiv/'.$value['septic_task_id']).'" class="btn btn-primary btn-sm"><i class="fa fa-print"></i></a>';
			}

			if(in_array('updateOrder', $this->permission)) {
				$buttons .= ' <a href="'.base_url('Controller_septic/update/'.$value['septic_task_id']).'" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>';
			}

			if(in_array('deleteOrder', $this->permission)) {
				$buttons .= ' <button type="button" class="btn btn-danger btn-sm" onclick="removeFunc('.$value['septic_task_id'].')" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button>';
			}

			$fecha=$value['warranty_date'];
			$fechaConvertida = DateTime::createFromFormat('Y-m-d', $fecha);
			if ($fechaConvertida) {
				$fechaConvertida = $fechaConvertida->format('m/d/Y');
				} else {
				$fechaConvertida=$fecha;
			    }


          //  $employee=$value['firstname'].' '.$value['lastname'];
			$result['data'][$key] = array(
				$value['client'],
				$value['septic_type'],
				$value['owner_name'],
				$value['address'],
				$value['phone'],
				$value['email'],
				$fechaConvertida,
				//$value['warranty_date'],

				$buttons
			);
		} // /foreach
//var_dump($result);die;
		echo json_encode($result);
		
	}
	public function septic_notes($septic,$maintenance)
		{
			$this->data['septic_notes']=$this->model_septics->getNotes(1,0);
			
			foreach($this->data['septic_notes'] as $key=>$value)
			{
			
				$this->data['septic_notes'][$key]['warranty_date']=$this->cambiarFormatoFecha($value['warranty_date']);

			}
		$this->render_template('septics/septic_notes', $this->data);
	}

	// public function importDates()//funcion para leer los septicos importados desde excel ya insertados en bd y crear las fechas de mantenimientos a partir de la fecha de garantia
	// {
	// 	$septics = $this->model_septics->getSepticsData();	
	// 	$meses_a_sumar = [6, 12, 18, 24];

	// 	$this->db->trans_start();
	// 	foreach ($septics as $key=>$septic)
	// 	{
	// 		$referenceDate=new DateTime($septic['warranty_date']);
	// 		//echo $septic['septic_task_id'].'<hr>';die;
	// 		for($x = 1; $x <=4; $x++)
	// 			{
	// 				$referenceDate=new DateTime($septic['warranty_date']);
	// 				$modifyString="+".$meses_a_sumar[$x-1]." months";//die($modifyString);
	// 				$referenceDate->modify($modifyString);
	// 				$referenceDate = $referenceDate->format('Y-m-d');
					
	// 				//$maintenance= $this->input->post('maintenance1');echo($maintenance);die;
	// 						$dates = array(
	// 							'septic_task_id' => $septic['septic_task_id'],
	// 							'name' => 'maintenance'.$x,
	// 							'date_plan' => $referenceDate,
	// 							'state' => 'PENDING'
	// 						);
					

	// 						$this->db->insert('sep_septic_task_dates', $dates);
	// 						//$id_insertado = $this->db->insert_id();
					
	// 			}
	// 	}
	
	//    $this->db->trans_complete();

	// 			// Verificar si la transacción fue exitosa
	// 			if ($this->db->trans_status() === FALSE) {
	// 				// Ocurrió un error; puedes manejarlo aquí
	// 				$this->db->trans_rollback();  // Revertir cambios
	// 				 echo ("Error la crear las fechas de mantenimiento importadass");
					
					
	// 			} else {
	// 				// Transacción exitosa
	// 				$this->db->trans_commit();
	// 				 echo ("Fechas de mantenimitno creadas correctamente");
	// 			}
		
	// }

	/*
	* Fetches the orders data from the orders table 
	* this function is called from the datatable ajax function
	*/
	public function maintenanceCalendar_show()
	{
		// $this->render_template('septics/maintenanceCalendar', $this->data);
		$this->load->view('septics/maintenanceCalendar');
	}
    public function maintenanceCalendar() {
        $this->load->database();

		$colors = config_item('maintenance_color');
        //var_dump($colors['maintenance1']);die;
        // Consultar la tabla de mantenimientos
        //$query = $this->db->get('sep_septic_task_dates');
        $mantenimientos = $this->model_septics->septicMaintenanceCalendar();

        // Formatear los datos para FullCalendar
        $eventos = array();
        foreach ($mantenimientos as $key=>$mantenimiento) {
            $eventos[] = array(
                'id' => $mantenimiento['septic_task_dates_id'],
                'septic_task_id' => $mantenimiento['septic_task_id'],
                'title' => $mantenimiento['address'],
                'start' => $mantenimiento['date_plan'],
                'backgroundColor' => $colors[$mantenimiento['name']],
                'borderColor' => $colors[$mantenimiento['name']]
            );
        }

        // Devolver los datos como JSON
        echo json_encode($eventos);
    }
	  // Método para actualizar eventos
	  public function update_septic_event()
	  {
		  
		  // Obtener datos enviados por AJAX
		  $septic_task_dates_id = $this->input->post('id');
		  $septic_task_id = $this->input->post('septic_task_id');
		  $new_date_plan = $this->input->post('start');
		  $old_date_plan = $this->input->post('old_date_plan');
		  //$end = $this->input->post('end');
          
		  // Actualizar evento en la base de datos
		//   $result = $this->model_septics->update_septic_event($event_id, $start, $end);
		  $result = $this->model_septics->update_septic_event($septic_task_dates_id, $new_date_plan);

		  if ($result) {
            // Ajustar mantenimientos posteriores
            $this->model_septics->adjust_following_maintenances($septic_task_dates_id, $old_date_plan,$new_date_plan,$septic_task_id);


			
			
			// //buscar las fechas del septico mayores a una fecha dada
			// $septic_dates=$this->model_septics->getSepticsBiggerDatesData($septic_task_id,$new_date_plan);
			// //var_dump($septic_dates);die;
			
			
			
			// foreach($septic_dates as $key=>$value)
			// {
			// 	//  echo json_encode(['status' => $reference_date]);die;
				
			// 	// Crear un objeto DateTime a partir de la fecha original
			// 		$dateTime = new DateTime($new_date_plan);
					
			// 		// Sumar 6 meses
			// 		$dateTime->modify('+6 months');

			// 		// Obtener la fecha resultante en formato YYYY-MM-DD
			// 		$rescheduleDate = $dateTime->format('Y-m-d');
					
			// 	//	echo json_encode(['status' => $value['septic_task_dates_id']]);die;
			// 		$datos = ['date_plan' => $rescheduleDate];
			// 		//$a.=$rescheduleDate.'|';
			// 		//$a.=$this->model_septics->rescheduleDate($value['septic_task_dates_id'],$datos).'|';
			// 		$new_target_date=$this->model_septics->rescheduleDate($value['septic_task_dates_id'],$datos);
					
			// 		$new_target_date=$new_target_date->date_plan;

			// 		//echo json_encode(['status' => $reference_date]);
					
			// 		// echo json_encode(['status' => $reference_date]);die;
			// }


            echo "success";
        } else {
            echo "error";
        }
		  
  
		//   if ($result) {
		// 	  echo "success";
		//   } else {
		// 	  echo "error";
		//   }
	  }


	public function fetchSepticsData()
	{
		$result = array('data' => array());

		$data = $this->model_septics->getSepticsData();

		//var_dump($data);die;

		foreach ($data as $key => $value) {

		//$count_total_item = $this->model_orders->countOrderItem($value['id']);
			// $date = date('d-m-Y', $value['date_time']);
			// $time = date('h:i a', $value['date_time']);

			// $date_time = $date . ' ' . $time;

			// button
			$buttons = '';

			if(in_array('viewOrder', $this->permission)) {
				$buttons .= '<a target="__blank" href="'.base_url('Controller_septic/dates/'.$value['septic_task_id']).'" class="btn btn-info btn-sm"><i class="fa fa-calendar"></i></a>';
			}
			if(in_array('viewOrder', $this->permission)) {
				$buttons .= '<a target="__blank" href="'.base_url('Controller_septic/printDiv/'.$value['septic_task_id']).'" class="btn btn-primary btn-sm"><i class="fa fa-print"></i></a>';
			}

			if(in_array('updateOrder', $this->permission)) {
				$buttons .= ' <a href="'.base_url('Controller_septic/update/'.$value['septic_task_id']).'" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>';
			}

			if(in_array('deleteOrder', $this->permission)) {
				$buttons .= ' <button type="button" class="btn btn-danger btn-sm" onclick="removeFunc('.$value['septic_task_id'].')" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button>';
			}

			$fecha=$value['warranty_date'];
			$fechaConvertida = DateTime::createFromFormat('Y-m-d', $fecha);
			if ($fechaConvertida) {
				$fechaConvertida = $fechaConvertida->format('m/d/Y');
				} else {
				$fechaConvertida=$fecha;
			    }

				$cantDelays=$this->model_septics->delayedSepticMaintenanceByTaskId($value['septic_task_id']);
				if(count($cantDelays)>0)
				{
					$result['data'][$key] = array(
						$value['client'],
						$value['septic_type'],
						$value['owner_name'],
						$value['address']."<span style='color: red;'> !!DELAYED</span>",
						$value['phone'],
						$value['email'],
						$fechaConvertida,
						//$value['warranty_date'],
		
						$buttons
					);
				}
				else
				{

				//  $employee=$value['firstname'].' '.$value['lastname'];
					$result['data'][$key] = array(
						$value['client'],
						$value['septic_type'],
						$value['owner_name'],
						$value['address'],
						$value['phone'],
						$value['email'],
						$fechaConvertida,
						//$value['warranty_date'],

						$buttons
					);
				}
		} // /foreach

		echo json_encode($result);
	}

	public function fetchSepticsDataMaintenanceReport()
	{
		$name=$this->input->post('name');
		$days=$this->input->post('days');
		$result = array('data' => array());

		
		// $data = $this->model_septics->fetchSepticsDataMaintenanceReport($name,$days);
		$data = $this->model_septics->nextMaintenance($name,$days);
		//var_dump($data);die;

		foreach ($data as $key => $value) {

		//$count_total_item = $this->model_orders->countOrderItem($value['id']);
			// $date = date('d-m-Y', $value['date_time']);
			// $time = date('h:i a', $value['date_time']);

			// $date_time = $date . ' ' . $time;

			// button
			$buttons = '';

			if(in_array('viewOrder', $this->permission)) {
				$buttons .= '<a target="__blank" href="'.base_url('Controller_septic/dates/'.$value['septic_task_id']).'" class="btn btn-info btn-sm"><i class="fa fa-calendar"></i></a>';
			}
			if(in_array('viewOrder', $this->permission)) {
				$buttons .= '<a target="__blank" href="'.base_url('Controller_septic/printDiv/'.$value['septic_task_id']).'" class="btn btn-primary btn-sm"><i class="fa fa-print"></i></a>';
			}

			if(in_array('updateOrder', $this->permission)) {
				$buttons .= ' <a href="'.base_url('Controller_septic/update/'.$value['septic_task_id']).'" class="btn btn-warning btn-xs"><i class="fa fa-pencil"></i></a>';
			}

			if(in_array('deleteOrder', $this->permission)) {
				$buttons .= ' <button type="button" class="btn btn-danger btn-sm" onclick="removeFunc('.$value['septic_task_id'].')" data-toggle="modal" data-target="#removeModal"><i class="fa fa-trash"></i></button>';
			}

			$fecha=$value['warranty_date'];
			$fechaConvertida = DateTime::createFromFormat('Y-m-d', $fecha);
			if ($fechaConvertida) {
				$fechaConvertida = $fechaConvertida->format('m/d/Y');
				} else {
				$fechaConvertida=$fecha;
			    }

				$fecha=$value['date_plan'];
				$fechaConvertidaTargetDate = DateTime::createFromFormat('Y-m-d', $fecha);
				if ($fechaConvertidaTargetDate) {
					$fechaConvertidaTargetDate = $fechaConvertidaTargetDate->format('m/d/Y');
					} else {
					$fechaConvertidaTargetDate=$fecha;
					}	

					$daysLeft = $this->diasEntreFechas($value['date_plan']);		


          //  $employee=$value['firstname'].' '.$value['lastname'];
			$result['data'][$key] = array(
				$value['client'],
				$value['septic_type'],
				$value['owner_name'],
				$value['address'],
				// $value['date_plan'],
				$fechaConvertidaTargetDate,
				$daysLeft,
				$fechaConvertida,
				//$value['warranty_date'],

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
	public function diasEntreFechas($fecha) {
		// Crear un objeto DateTime para la fecha dada
		$fechaDada = new DateTime($fecha,new DateTimeZone('America/New_York'));
		// Crear un objeto DateTime para la fecha actual
		$fechaActual = new DateTime();
	
		// Calcular la diferencia
		$diferencia = $fechaDada->diff($fechaActual);
	//var_dump($diferencia);die;
		// Retornar la cantidad de días ,le sumo 1 pues entre el 4y 4l 8 me da 3 ,asi pasa siempre ,le sumo uno para que me de el resultado que quiero mostrar
		return $diferencia->days+1; // También puedes usar ->invert para saber si es en el pasado o futuro
	}

	public function dates($septic_task_id)
	{
		$result = array();
        	$septic_data = $this->model_septics->getSepticsData($septic_task_id);
        	$septic_dates_data = $this->model_septics->getSepticsDatesData($septic_task_id);

			foreach($septic_dates_data as $key=>$value)//canviandole el formato   las fechas
			{
				//target date
			$fecha=$value['date_plan'];
			$fechaConvertida = DateTime::createFromFormat('Y-m-d', $fecha);
			$fechaConvertida = $fechaConvertida->format('m/d/Y');
			$septic_dates_data[$key]['date_plan']=$fechaConvertida;

			//completarion date
			$date=$value['date_real'];
					if($date!=null && $date!='0000-00-00')
					{
						$completionDateConverted= DateTime::createFromFormat('Y-m-d', $date);
						$completionDateConverted = $completionDateConverted->format('m/d/Y');
						$septic_dates_data[$key]['date_real']=$completionDateConverted;
				     }	
			}
            //var_dump($septic_dates_data);die;
    		$result['septic'] = $septic_data;
    		$result['septic_dates'] = $septic_dates_data;
		
    		$this->data['septic_data'] = $result;

        	
            $this->render_template('septics/dates', $this->data);
	}

	public function create()
	{
		if(!in_array('createOrder', $this->permission)) {
            redirect('dashboard', 'refresh');
        }

		$this->data['page_title'] = 'New septic';

		$this->form_validation->set_rules('client', 'Client', 'trim|required');
		$this->form_validation->set_rules('type', 'Septic Type', 'trim|required');
		// $this->form_validation->set_rules('ownerName', 'Owner name', 'trim|required');
		$this->form_validation->set_rules('address', 'Address', 'trim|required');
		$this->form_validation->set_rules('warrantyDate', 'Warranty Date', 'trim|required');
		
	
        if ($this->form_validation->run() == TRUE) {        	
        	
        	$septic_id = $this->model_septics->create();
        	
        	if($septic_id) {
        		$this->session->set_flashdata('success', 'Successfully created');
        		// redirect('Controller_Orders/update/'.$order_id, 'refresh');
        		 redirect('Controller_septic/create/', 'refresh');
        	}
        	else {
        		$this->session->set_flashdata('errors', 'Error occurred!!');
        		redirect('Controller_septics/create/', 'refresh');
        	}
        }
        else {
            // false case
        	$company = $this->model_company->getCompanyData(1);
        	$this->data['company_data'] = $company;
        	
            $this->render_template('septics/create', $this->data);
        }	
	}

	public function getDateData()
	{
		$septic_task_id = $this->input->post('septic_task_id');
		$septic_task_dates_id = $this->input->post('septic_task_dates_id');
		

		if($septic_task_id && $septic_task_dates_id) {
			$date_data = $this->model_septics->getDateData($septic_task_id,$septic_task_dates_id);
			//var_dump($dates_data);die;
			echo json_encode($date_data);
		}
	}

	public function editDate()
	{	
		// $task_date_id=$this->input->post('septic_task_dates_id');
		    $taskTaskId=$this->input->post('taskTaskId');//necesito el id del septico para buscar las proximas fechas y reesquedularlas a partir del completion date
			// echo json_encode(['status' => $task_date_id]);die;
			//$rules = ['state' => 'required', 'date_real' => 'required' ]; 
			$this->form_validation->set_rules('state', 'State', 'trim|required');
			$this->form_validation->set_rules('date_real', 'Date Real', 'trim|required');
	  
			if ($this->form_validation->run() == FALSE) {
				// echo json_encode(['status' => 'error de valicion']);die;
				// Validación fallida, devolver los errores
				$errors = $this->form_validation->error_array();
				echo json_encode(['status' => 'error', 'errors' => $errors]);
			} else {
				
				$target_date_convertida = DateTime::createFromFormat('m/d/Y', $this->input->post('target_date'));
    			// Convertir a formato yyyy-mm-dd
				$target_date_convertida = $target_date_convertida->format('Y-m-d'); 
				//echo ($target_date_convertida);die;
                 if( $this->input->post('date_real')< $target_date_convertida)
				 { 
					//echo ($this->input->post('date_real'));die;
				//	echo json_encode(['status' => 'error', 'errors' => "Completion date must be bigger than Target date"]);die;	
				 }



                if($this->input->post('state')=="RESCHEDULED")
				{  
				//cojo el id del septic task date id y con el valor de la nueva fecha edito el registro poniendo como target date la nueva fecha
					$new_target_date=$this->input->post('date_real');//en el modal la nueva fecha e reeschedular viene en el edit date real ,solo depenede del valor del select sea reeschedule
					$old_target_date=$this->input->post('target_date');
					//die($old_target_date);
					$dateTime = DateTime::createFromFormat('m/d/Y', $new_target_date);
					// Convertir a formato yyyy-mm-dd
				//	$new_target_date = $dateTime->format('Y-m-d'); 

					$this->db->trans_start();

					//modificando la fecha que estoy reeschedulando(la que vieene desde el modal)
					$data = ['state' => $this->input->post('state'),'date_plan' => $this->input->post('date_real'),'descripcion'=>$this->input->post('descripcion')];
					$task_date_id=$this->input->post('septic_task_dates_id');
					$this->model_septics->editTaskDate($data,$task_date_id);

					//buscar las fechas del septico mayores a una fecha dada
					$septic_dates=$this->model_septics->getSepticsBiggerDatesData($taskTaskId,$old_target_date,$task_date_id);

					//var_dump($septic_dates);die;
						foreach($septic_dates as $key=>$value)
						{
							//  echo json_encode(['status' => $reference_date]);die;
							
							// Crear un objeto DateTime a partir de la fecha original
								$dateTime = new DateTime($new_target_date);
								
								// Sumar 6 meses
								$dateTime->modify('+6 months');

								// Obtener la fecha resultante en formato YYYY-MM-DD
								$rescheduleDate = $dateTime->format('Y-m-d');
								
							//	echo json_encode(['status' => $value['septic_task_dates_id']]);die;
								$datos = ['date_plan' => $rescheduleDate];
								//$a.=$rescheduleDate.'|';
								//$a.=$this->model_septics->rescheduleDate($value['septic_task_dates_id'],$datos).'|';
								$new_target_date=$this->model_septics->rescheduleDate($value['septic_task_dates_id'],$datos);
								
								$new_target_date=$new_target_date->date_plan;

								//echo json_encode(['status' => $reference_date]);
								
								// echo json_encode(['status' => $reference_date]);die;
						}
						$this->db->trans_complete();

						// Verificar si la transacción fue exitosa
						if ($this->db->trans_status() === FALSE) {
							// Ocurrió un error; puedes manejarlo aquí
							echo json_encode(['status' => 'error', 'message' => 'Error ocurred rescheduling dates .']);
						} else {
							// Transacción exitosa
							echo json_encode(['status' => 'success', 'message' => 'Dates rescheduled correctly.']);
						}

				}  
				else
				   {
							// Validación exitosa, insertar en la base de datos
							$this->db->trans_start();
							//insertando el completion date
							$data = [
								'state' => $this->input->post('state'),
								'date_real' => $this->input->post('date_real'),
								'descripcion'=>$this->input->post('descripcion')
							];
						
							$task_date_id=$this->input->post('septic_task_dates_id');
							$this->model_septics->editTaskDate($data,$task_date_id);
							// END insertando el completion date


							//debo reprogramar las fechas de los proximos mantenimientos a partir de la completion date
							$reference_date=$this->input->post('date_real');//tomando como referencia la completiojn date
							$target_date=$this->input->post('target_date');
							//convertir una fecha de formato mm/dd/yyyy a yyyy-mm-dd para poder conpararlas
							// Crear un objeto DateTime a partir de la fecha original
							$dateTime = DateTime::createFromFormat('m/d/Y', $target_date);

							// Convertir a formato yyyy-mm-dd
							$target_date = $dateTime->format('Y-m-d'); 

							//buscar las fechas del septico
							$septic_dates=$this->model_septics->getSepticsBiggerDatesData($taskTaskId,$target_date,$task_date_id);
							//var_dump($septic_dates);die;
							$contadorFechasMayores=0;
						$a='';
							//rescheduando los target dates del resto de los mantenimientos
							foreach($septic_dates as $key=>$value)
							{
								//  echo json_encode(['status' => $reference_date]);die;
								
								// Crear un objeto DateTime a partir de la fecha original
									$dateTime = new DateTime($reference_date);
									
									// Sumar 6 meses
									$dateTime->modify('+6 months');

									// Obtener la fecha resultante en formato YYYY-MM-DD
									$rescheduleDate = $dateTime->format('Y-m-d');
									
								//	echo json_encode(['status' => $value['septic_task_dates_id']]);die;
									$datos = ['date_plan' => $rescheduleDate];
									//$a.=$rescheduleDate.'|';
									//$a.=$this->model_septics->rescheduleDate($value['septic_task_dates_id'],$datos).'|';
									$reference_date=$this->model_septics->rescheduleDate($value['septic_task_dates_id'],$datos);
									//var_dump($reference_date);die; 
									$reference_date=$reference_date->date_plan;
									//echo($reference_date.'<hr>');
									//echo json_encode(['status' => $reference_date]);
									
									// echo json_encode(['status' => $reference_date]);die;
							}
							//echo json_encode(['status' => $a]);die;
							//END rescheduando los target dates del resto de los mantenimientos
							// Completar la transacción
							$this->db->trans_complete();

							// Verificar si la transacción fue exitosa
							if ($this->db->trans_status() === FALSE) {
								// Ocurrió un error; puedes manejarlo aquí
								echo json_encode(['status' => 'error', 'message' => 'Error ocurred inserting data .']);
							} else {
								// Transacción exitosa
								echo json_encode(['status' => 'success', 'message' => 'Datos insertados correctamente.']);
							}

							// echo json_encode(['status' => 'success', 'message' => 'Datos insertados correctamente.']);
			         }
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

		$this->data['page_title'] = 'Update Septic';

		$this->form_validation->set_rules('client', 'Client', 'trim|required');
		$this->form_validation->set_rules('type', 'Septic Type', 'trim|required');
		//$this->form_validation->set_rules('ownerName', 'Owner name', 'trim|required');
		$this->form_validation->set_rules('address', 'Address', 'trim|required');
		$this->form_validation->set_rules('warrantyDate', 'Warranty Date', 'trim|required');
		$this->form_validation->set_rules('maintenance1', '1st Maintenance', 'trim|required');
		$this->form_validation->set_rules('maintenance2', '2nd Maintenance', 'trim|required');
		$this->form_validation->set_rules('maintenance3', '3rd Maintenance', 'trim|required');
		$this->form_validation->set_rules('maintenance4', '4th Maintenance', 'trim|required');

		$this->form_validation->set_error_delimiters('<div class="alert alert-danger text-center">', '</div>');
		
	
        if ($this->form_validation->run() == TRUE) {        	
        	
        	$update = $this->model_septics->update($id);
        	
        	if($update == true) {
        		$this->session->set_flashdata('success', 'Successfully updated');
        		redirect('Controller_septic/update/'.$id, 'refresh');
        	}
        	else {
        		$this->session->set_flashdata('errors', 'Error occurred!!');
        		redirect('Controller_Orders/update/'.$id, 'refresh');
        	}
        }
        else {
                 
        	$result = array();
        	$septic_data = $this->model_septics->getSepticsData($id);//var_dump($septic_data);
        	$septic_dates_data = $this->model_septics->getSepticsDatesData($id);
            //var_dump($septic_dates_data);die;
    		$result['septic'] = $septic_data;
    		$result['septic_dates'] = $septic_dates_data;
		
    		$this->data['septic_data'] = $result;

        	
            $this->render_template('septics/edit', $this->data);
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
			$septic_data = $this->model_septics->getSepticsData($id);//var_dump($septic_data);die;
			$septic_dates_data = $this->model_septics->getSepticsDatesData($id);//var_dump($septic_dates_data);die;

		//	var_dump($septic_dates_data);die;
			// $orders_items = $this->model_orders->getOrdersItemData($id);
			 $company_info = $this->model_company->getCompanyData(1);

			// $order_date = date('d/m/Y', $order_data['date_time']);
		//	$paid_status = ($order_data['paid_status'] == 1) ? "Paid" : "Unpaid";

		foreach($septic_dates_data as $key=>$date)
		{
			if(!isset($date['date_real']) || $date['date_real']=='0000-00-00')
			{
				$septic_dates_data[$key]['date_real']="";
			}
		}

		
			$html = '<!-- Main content -->
			<!DOCTYPE html>
			<html>
			<head>
			  <meta charset="utf-8">
			  <meta http-equiv="X-UA-Compatible" content="IE=edge">
			  <title>Septic Print</title>
			  <!-- Tell the browser to be responsive to screen width -->
			  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
			  <!-- Bootstrap 3.3.7 -->
			  <link rel="stylesheet" href="'.base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css').'">
			  <!-- Font Awesome -->
			  <link rel="stylesheet" href="'.base_url('assets/bower_components/font-awesome/css/font-awesome.min.css').'">
			  <link rel="stylesheet" href="'.base_url('assets/dist/css/AdminLTE.min.css').'">
			</head>
			<body onload="window.print();">
  

			<div class="row">
			     <div class="col-xs-12">
						<h2 class="page-header">
						'.$company_info['company_name'].'
						  <img src="'.base_url('assets/images/huellas.avif').'" width="100" height="100" align="right">

						</h2>
			      </div>
            </div>
            <br> <br>
			
			<div class="form-row col-md-12">
			   
			      <div class="col-xs-4">
					<label for="client" class="col-sm-4 control-label ">Client</label>
					<span>'.$septic_data['client'].'</span>
				 </div>
                 <div class="col-xs-4">
					<label for="client" class="col-sm-4 control-label ">Septic Type</label>
					<span>'.$septic_data['septic_type'].'</span>
				 </div>
				  <div class="col-xs-4">
					<label for="client" class="col-sm-4 control-label ">Owner</label>
					<span>'.$septic_data['owner_name'].'</span>
				 </div>
				 
				
            </div>
            <br> <br> <br>
			<div class="row">
			   
			      <div class="col-xs-5">
					<label for="client" class="col-sm-4 control-label ">Address</label>
					<span>'.$septic_data['address'].'</span>
				 </div>
                 <div class="col-xs-3">
					<label for="client" class="col-sm-4 control-label ">Phone</label>
					<span>'.$septic_data['phone'].'</span>
				 </div>
				  <div class="col-xs-4">
					<label for="client" class="col-sm-4 control-label ">Email</label>
					<span>'.$septic_data['email'].'</span>
				 </div>
				 
				
            </div>
			<br> <br> 
			<div class="row">
			   
			      <div class="col-xs-5">
					<label for="client" class="col-sm-4 control-label ">Warranty Date</label>
					<span>'.$septic_data['warranty_date'].'</span>
				 </div>
				   <div class="col-xs-7">
					<label for="client" class="col-sm-4 control-label ">Notes:</label>
					<span>'.$septic_data['descripcion'].'</span>
				 </div>
                 
				
            </div>
			<br> <br>';
			
			if($septic_data['septic_type']=="FUJI")
			{
				$html.='<div class="row">
			   				<div class="col-xs-4">
								<label for="client" class="col-sm-4 control-label ">Tank Serial</label>
								<span>'.$septic_data['tank_serial'].'</span>
							</div>
							<div class="col-xs-4">
								<label for="client" class="col-sm-4 control-label ">Blower Serial</label>
								<span>'.$septic_data['blower_serial'].'</span>
							</div>
								<div class="col-xs-4">
								<label for="client" class="col-sm-4 control-label ">NSF Tag #</label>
								<span>'.$septic_data['nsf'].'</span>
							</div>
			           </div>';
			}
			if($septic_data['septic_type']=="ECOPOD")
			{
				$html.='<div class="row">
							<div class="col-xs-5">
							<label for="client" class="col-sm-4 control-label ">Ecopod Serial</label>
							<span>'.$septic_data['ecopod_serial'].'</span>
						    </div>
    		           </div>';
			}

            $html.='<br> <br> <br>
           
			<div class="container">
			<div class="row">
			   
			    <table class="table table-stripped">
				<thead>
				<th>Description</th>
				<th>Target Date</th>
				<th>Completion Date</th>
				<th>State</th>
				</thead>
				<tr>
				  <td>'.$septic_dates_data[0]['name'].'</td>
				  <td>'.$septic_dates_data[0]['date_plan'].'</td>
				  <td>'.$septic_dates_data[0]['date_real'].'</td>
				  <td>'.$septic_dates_data[0]['state'].'</td>
				</tr>
				<tr>
				  <td>'.$septic_dates_data[1]['name'].'</td>
				  <td>'.$septic_dates_data[1]['date_plan'].'</td>
				   <td>'.$septic_dates_data[1]['date_real'].'</td>
				  <td>'.$septic_dates_data[1]['state'].'</td>
				</tr>
				<tr>
				  <td>'.$septic_dates_data[2]['name'].'</td>
				  <td>'.$septic_dates_data[2]['date_plan'].'</td>
				   <td>'.$septic_dates_data[2]['date_real'].'</td>
				  <td>'.$septic_dates_data[2]['state'].'</td>
				</tr>
				<tr>
				  <td>'.$septic_dates_data[3]['name'].'</td>
				  <td>'.$septic_dates_data[3]['date_plan'].'</td>
				   <td>'.$septic_dates_data[3]['date_real'].'</td>
				  <td>'.$septic_dates_data[3]['state'].'</td>
				</tr>
				</table>
                 
				
            </div>
			</div>
		

		</body>
	</html>';

			  echo $html;
		}
	}

	public function delete_order_item() {
        $order_item_id = $this->input->post('order_item_id');
        $product_id = $this->input->post('product_id');
        $qty = $this->input->post('qty');
        
		
		if ($this->model_orders->delete_order_item($order_item_id,$product_id,$qty)) {
            echo 'success';
        } else {
            echo 'error';
        }
    }

}