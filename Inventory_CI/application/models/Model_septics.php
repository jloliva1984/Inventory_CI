<?php 

class Model_septics extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
		$this->load->database();
		$this->load->model('model_products');
	}

	/* get the orders data */
	// public function getOrdersData($id = null)
	// {
	// 	if($id) {
	// 		$sql = "SELECT * FROM orders WHERE id = ?";
	// 		$query = $this->db->query($sql, array($id));
	// 		return $query->row_array();
	// 	}

	// 	$sql = "SELECT * FROM orders ORDER BY id DESC";
	// 	$query = $this->db->query($sql);
	// 	return $query->result_array();
	// }
	public function getSepticsData($id = null)
	{
		if($id) {
			$sql = "SELECT  sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.phone,
                            sep_septic_task.email,sep_septic_task.warranty_date,sep_septic_task.descripcion,sep_septic_task.tank_serial,sep_septic_task.blower_serial,
							sep_septic_task.nsf,sep_septic_task.ecopod_serial
                            FROM
                            sep_septic_task
							WHERE
							sep_septic_task.septic_task_id=$id
";
						
			$query = $this->db->query($sql, array($id));
			return $query->row_array();
		}

		$sql = "SELECT sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.phone,sep_septic_task.email,
                sep_septic_task.warranty_date,sep_septic_task.tank_serial,sep_septic_task.blower_serial,sep_septic_task.nsf,sep_septic_task.ecopod_serial
                FROM
                sep_septic_task
                ";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function datesMaintenanceReport($start_date,$end_date)
	{
		
			$sql = "SELECT
					sep_septic_task.client,
					sep_septic_task.septic_type,
					sep_septic_task.septic_task_id,
					sep_septic_task.address,
					sep_septic_task_dates.name,
					sep_septic_task_dates.date_plan,
					sep_septic_task_dates.descripcion
					FROM
					sep_septic_task
					Inner Join sep_septic_task_dates ON sep_septic_task.septic_task_id = sep_septic_task_dates.septic_task_id
					WHERE
					sep_septic_task_dates.date_plan >=  '$start_date' AND
					sep_septic_task_dates.date_plan <=  '$end_date' AND
					sep_septic_task_dates.state!='FINISHED'
					ORDER By sep_septic_task_dates.date_plan ASC
";
	
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function septicMaintenanceCalendar()
	{
		
			$sql = "SELECT
			sep_septic_task.septic_task_id,
			sep_septic_task_dates.septic_task_dates_id,
			sep_septic_task_dates.name,
			sep_septic_task_dates.date_plan,
			sep_septic_task.address
			FROM
			sep_septic_task
			Inner Join sep_septic_task_dates ON sep_septic_task.septic_task_id = sep_septic_task_dates.septic_task_id
			where sep_septic_task_dates.state!='FINISHED'
";
	
		$query = $this->db->query($sql);
		return $query->result_array();
	}

     // Actualizar un evento
	 public function update_septic_event($septic_task_dates_id, $new_date_plan)
	 {
		 $data = ['date_plan' => $new_date_plan];
 
		 $this->db->where('septic_task_dates_id', $septic_task_dates_id);
		 return $this->db->update('sep_septic_task_dates', $data);
	 }

	 //buscar los mantenimientos posteriores y reeschedlarlo
	 public function adjust_following_maintenances($septic_task_dates_id, $old_date_plan,$new_date_plan,$septic_task_id)
    {//die($septic_task_id);
        // Obtener el mantenimiento reprogramado
        $this->db->where('septic_task_dates_id', $septic_task_dates_id);
        $current_event = $this->db->get('sep_septic_task_dates')->row();
		// var_dump($current_event->date_plan);die;

        if (!$current_event) {
            return false; // No existe el evento
        }



        // Obtener todos los mantenimientos posteriores
        // $this->db->where('septic_task_id =',$septic_task_id); 
        // $this->db->where('date_plan >', $current_event->date_plan); // Eventos después del anterior inicio
        // $this->db->order_by('date_plan', 'ASC');
        // $following_events = $this->db->get('sep_septic_task_dates')->result();
         // var_dump($following_events);die;

		$sql = "SELECT sep_septic_task_dates.septic_task_dates_id,sep_septic_task_dates.date_plan,sep_septic_task_dates.date_real,sep_septic_task_dates.descripcion,sep_septic_task_dates.state,sep_septic_task_dates.name,
				sep_septic_task_dates.septic_task_id
				FROM sep_septic_task_dates
				WHERE sep_septic_task_dates.septic_task_id =  $septic_task_id AND
                sep_septic_task_dates.date_plan > '$old_date_plan' AND  sep_septic_task_dates.septic_task_dates_id!=$septic_task_dates_id" ;
				//die($sql);
		$query = $this->db->query($sql);
		//var_dump($following_events);die;
		$following_events= $query->result();
		//var_dump($following_events);die;





        // Nueva fecha de inicio para los siguientes eventos
        $current_date = new DateTime($new_date_plan);

        foreach ($following_events as $event) {
            // Sumar 6 meses a la fecha actual
            $current_date->add(new DateInterval('P6M'));
            $new_start = $current_date->format('Y-m-d');

            // Calcular nueva fecha de finalización si existe
            // $new_end = null;
            // if ($event->end) {
            //     $event_duration = strtotime($event->end) - strtotime($event->start);
            //     $new_end = date('Y-m-d H:i:s', strtotime($new_start) + $event_duration);
            // }

            // Actualizar el evento en la base de datos
            $this->db->where('septic_task_dates_id', $event->septic_task_dates_id);
            $this->db->update('sep_septic_task_dates', ['date_plan' => $new_start    ]);
        }

        return true;
    }
	 //end buscar los mantenimientos posteriores y reeschedlarlo


	public function getNotesData($id = null)
	{
		if($id) {
			$sql = "SELECT sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.address,sep_septic_task.owner_name,sep_septic_task.phone,sep_septic_task.email,sep_septic_task.warranty_date,
			sep_septic_task.descripcion
			FROM
			sep_septic_task
			WHERE
			sep_septic_task.descripcion <>  '' and sep_septic_task.septic_task_id=$id
";
						
			$query = $this->db->query($sql, array($id));
			return $query->result_array();
		}

		$sql = "SELECT sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.address,sep_septic_task.owner_name,sep_septic_task.phone,sep_septic_task.email,sep_septic_task.warranty_date,
			sep_septic_task.descripcion
			FROM
			sep_septic_task
			WHERE
			sep_septic_task.descripcion <>  ''";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getMaintenanceNotesData($id = null)
	{
		if($id) {
			$sql = "SELECT sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.phone,
			sep_septic_task.email,sep_septic_task.warranty_date,sep_septic_task_dates.date_plan,sep_septic_task_dates.date_real,sep_septic_task_dates.descripcion,sep_septic_task_dates.septic_task_dates_id
			FROM
			sep_septic_task
			Inner Join sep_septic_task_dates ON sep_septic_task.septic_task_id = sep_septic_task_dates.septic_task_id
			WHERE
			sep_septic_task_dates.descripcion <>  ''  and sep_septic_task_dates.septic_task_dates_id=$id";
						
			$query = $this->db->query($sql, array($id));
			return $query->row_array();
		}

		$sql = "SELECT sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.phone,sep_septic_task.email,
sep_septic_task.warranty_date,sep_septic_task_dates.date_plan,sep_septic_task_dates.date_real,sep_septic_task_dates.descripcion,sep_septic_task_dates.septic_task_dates_id
		FROM
		sep_septic_task
		Inner Join sep_septic_task_dates ON sep_septic_task.septic_task_id = sep_septic_task_dates.septic_task_id
		WHERE
		sep_septic_task_dates.descripcion <>  ''";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getNotes($septic=null,$maintenance = null)
	{ //0,1 quiere decir que quiero las notas de los mantenimientos ,1,0 quiero las notas de los septicos
		if($septic=='1' && $maintenance=='0') {
			
			return $this->getNotesData();
		}
		if($septic=='0' && $maintenance=='1') {
			
			return $this->getMaintenanceNotesData();
		}
		
        
	
	}
// 	public function fetchSepticsDataMaintenanceReport($name,$days)
// 	{
// 		if($id) {
// 			$sql = "SELECT  sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.phone,
//                             sep_septic_task.email,sep_septic_task.warranty_date
//                             FROM
//                             sep_septic_task
// 							WHERE
// 							sep_septic_task.septic_task_id=$id
// ";
						
// 			$query = $this->db->query($sql, array($id));
// 			return $query->row_array();
// 		}

// 		$sql = "SELECT sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.phone,sep_septic_task.email,
//                 sep_septic_task.warranty_date
//                 FROM
//                 sep_septic_task
//                 ";
// 		$query = $this->db->query($sql);
// 		return $query->result_array();
// 	}

//------------------------reesquedaludando las fechas-------------------------------------------------------------
		public function rescheduleDate($septic_task_dates_id,$data) {

			//var_dump($data['date_plan']);die($septic_task_dates_id);
			//echo json_encode(['status' => $data['date_plan']]);die; 
            //return $data['date_plan'];
            // Construir la consulta SQL     MYSQL NO HACE LA MODIFICACXION SI EL CAMPO A MODIFICAR ES IGUAL 
            $sql = "UPDATE sep_septic_task_dates SET date_plan = ?,updated_at = ? WHERE septic_task_dates_id = ?";
              // Ejecutar la consulta
            $this->db->query($sql, array($data['date_plan'],date('Y-m-d'),$septic_task_dates_id));


			// $this->db->where('septic_task_dates_id', $septic_task_dates_id);
			// $this->db->update('sep_septic_task_dates', $data);

			//`echo json_encode(['status' => $this->db->affected_rows()]);die;
			// Verificar si la actualización fue exitosa
			if ($this->db->affected_rows() > 0) {
				// Obtener el registro actualizado
				//echo json_encode(['status' => $this->get_reschedule_date($septic_task_dates_id)->date_plan]);die; 
				 return $this->get_reschedule_date($septic_task_dates_id);
				// var_dump($this->get_reschedule_date($septic_task_dates_id));die;
			} else {
				// return false; // O manejar el error según sea necesario
				// return $data['date_plan']; // O manejar el error según sea necesario
				 return '2000-01-01'; // O manejar el error según sea necesario
			}
		}

		public function get_reschedule_date($septic_task_dates_id) {
			$query = $this->db->get_where('sep_septic_task_dates', array('septic_task_dates_id' => $septic_task_dates_id));
			 return $query->row(); // Devuelve un solo registro
			 //var_dump($query->row());die;
		}
//-------------------------------------------------------------------------------------


	public function getSepticsDatesData($septic_id = null)
	{
		if(!$septic_id) {
			return false;
		}

		$sql = "SELECT sep_septic_task_dates.septic_task_dates_id,sep_septic_task_dates.date_plan,sep_septic_task_dates.date_real,sep_septic_task_dates.descripcion,sep_septic_task_dates.state,sep_septic_task_dates.name,
				sep_septic_task_dates.septic_task_id
				FROM sep_septic_task_dates
				WHERE sep_septic_task_dates.septic_task_id =  $septic_id";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function getSepticsBiggerDatesData($septic_id = null,$target_date = null,$task_date_id=null)
	{
		if(!$septic_id) {
			return false;
		}

		$sql = "SELECT sep_septic_task_dates.septic_task_dates_id,sep_septic_task_dates.date_plan,sep_septic_task_dates.date_real,sep_septic_task_dates.descripcion,sep_septic_task_dates.state,sep_septic_task_dates.name,
				sep_septic_task_dates.septic_task_id
				FROM sep_septic_task_dates
				WHERE sep_septic_task_dates.septic_task_id =  $septic_id AND
                sep_septic_task_dates.date_plan >  '$target_date' AND 
				sep_septic_task_dates.septic_task_dates_id !=$task_date_id";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
	public function getDateData($septic_task_id,$septic_task_dates_id)
	{
		if(!$septic_task_id || !$septic_task_dates_id) {
			return false;
		}

		$sql = "SELECT 	sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.email,
			sep_septic_task.phone,sep_septic_task.warranty_date,sep_septic_task_dates.name,
			sep_septic_task_dates.date_plan,sep_septic_task_dates.date_real,sep_septic_task_dates.descripcion,sep_septic_task_dates.state,sep_septic_task.septic_task_id,sep_septic_task_dates.septic_task_dates_id
			FROM
			sep_septic_task
			Inner Join sep_septic_task_dates ON sep_septic_task.septic_task_id = sep_septic_task_dates.septic_task_id
			WHERE
			sep_septic_task.septic_task_id =  $septic_task_id AND
			sep_septic_task_dates.septic_task_dates_id =  $septic_task_dates_id
			";
		$query = $this->db->query($sql);
		return $query->result_array();
	}

	public function editTaskDate($data,$task_date_id)
	{
		$this->db->where('septic_task_dates_id', $task_date_id);
        return $this->db->update('sep_septic_task_dates', $data);
	}
	
	// get the orders item data
	public function getOrdersItemData($order_id = null)
	{
		if(!$order_id) {
			return false;
		}

		$sql = "SELECT * FROM orders_item WHERE order_id = ?";
		$query = $this->db->query($sql, array($order_id));
		return $query->result_array();
	}

	public function create()
	{
		//$user_id = $this->session->userdata('id');
		// $bill_no = 'INVOUT-'.strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, 4));
		// $date = explode("/",date('d/m/Y/h/i/s'));
		// list($day,$month,$year,$hour,$min,$sec) = $date;
		//echo $month.$day.$year.$hour.$min; 
		//$bill_no = 'INVOUT-'.$month.$day.$year.$hour.$min;

		 // Iniciar la transacción
		 $this->db->trans_start();

		 if($this->input->post('type')=='FUJI')
		 {

    	$data = array(
    		'client' => $this->input->post('client'),
    		'septic_type' => $this->input->post('type'),
    		'owner_name' => $this->input->post('ownerName'),
    		'address' => $this->input->post('address'),
    		'phone' => $this->input->post('phone'),
    		'email' => $this->input->post('email'),
    		'warranty_date' => $this->input->post('warrantyDate'),
    		'descripcion' => $this->input->post('descripcion'),
    		'tank_serial' => $this->input->post('tankSerial'),
    		'blower_serial' => $this->input->post('blowerSerial'),
    		'nsf' => $this->input->post('nsf')
		    	);
		}
		else if($this->input->post('type')=='ECOPOD' ||$this->input->post('type')=='ENVIRO AIRE')
		{
			$data = array(
				'client' => $this->input->post('client'),
				'septic_type' => $this->input->post('type'),
				'owner_name' => $this->input->post('ownerName'),
				'address' => $this->input->post('address'),
				'phone' => $this->input->post('phone'),
				'email' => $this->input->post('email'),
				'warranty_date' => $this->input->post('warrantyDate'),
				'descripcion' => $this->input->post('descripcion'),
				'ecopod_serial' => $this->input->post('ecopodSerial')//ECOPOD Y ENVIRO_AIRE SE RECOGE EL MISMO CAMPO SERIAL ,DEJO EL MISMO CON EL NOMBRE DEL ECOPODSERIAL
					);	
		}

		$insert = $this->db->insert('sep_septic_task', $data);
		$septic_id = $this->db->insert_id();

		
    	for($x = 1; $x <=4; $x++)
		 {
			//$maintenance= $this->input->post('maintenance1');echo($maintenance);die;
					$dates = array(
						'septic_task_id' => $septic_id,
						'name' => 'maintenance'.$x,
						'date_plan' => $this->input->post("maintenance$x"),
						'state' => 'PENDING'
					);
			

					$this->db->insert('sep_septic_task_dates', $dates);

    		
         }
		  // Completar la transacción
		  $this->db->trans_complete();

		   // Verificar si la transacción se completó correctamente
		   if ($this->db->trans_status() === FALSE) {
            // Hubo un error, revertir cambios
            echo 'Error en la transacción. Se revertieron los cambios.';
        } else {
            // Transacción exitosa
			return ($septic_id) ? $septic_id : false;
        }

		// return ($septic_id) ? $septic_id : false;
	}

	public function countOrderItem($order_id)
	{
		if($order_id) {
			$sql = "SELECT * FROM orders_item WHERE order_id = ?";
			$query = $this->db->query($sql, array($order_id));
			return $query->num_rows();
		}
	}

	public function update($id)
	{
		if($id) {
			$user_id = $this->session->userdata('id');
			// fetch the order data 

			$this->db->trans_start();
			$data = array(
				'client' => $this->input->post('client'),
				'septic_type' => $this->input->post('type'),
				'owner_name' => $this->input->post('ownerName'),
				'address' => $this->input->post('address'),
				'phone' => $this->input->post('phone'),
				'email' => $this->input->post('email'),
				'warranty_date' => $this->input->post('warrantyDate'),
				'descripcion' => $this->input->post('descripcion'),
				'tank_serial' => $this->input->post('tankSerial'),
				'blower_serial' => $this->input->post('blowerSerial'),
				'nsf' => $this->input->post('nsf'),
				'ecopod_serial' => $this->input->post('ecopodSerial')
	
			);

			
			$this->db->where('septic_task_id', $id);
			$update = $this->db->update('sep_septic_task', $data);

			//borrando las 4 fechas para insertarlas de nuevo
			//cuando elimino se pierden los date_real ,los voy a guardar en un arreglo para luego insertarlos de nuevo
				$this->db->select('date_real');
				$this->db->from('sep_septic_task_dates');
				$this->db->where('septic_task_id', $id); // usa el campo correcto

				$query = $this->db->get();
				$date_reals_array = $query->result();
//var_dump($date_reals_array[3]->date_real);die;
//var_dump($date_reals_array);die;

			$this->db->where('septic_task_id', $id);
			$this->db->delete('sep_septic_task_dates');
            
			//insertando de nuevo
			for($x = 1; $x <=4; $x++)
			{
				if($date_reals_array[$x-1]->date_real=='' || $date_reals_array[$x-1]->date_real=='NULL')
					{
			   //$maintenance= $this->input->post('maintenance1');echo($maintenance);die;
					   $dates = array(
						   'septic_task_id' => $id,
						   'name' => 'maintenance'.$x,
						   'date_plan' => $this->input->post("maintenance$x"),
						   'state' => 'PENDING'
					   );
			        }
				else
					{
                        $dates = array(
						   'septic_task_id' => $id,
						   'name' => 'maintenance'.$x,
						   'date_plan' => $this->input->post("maintenance$x"),
						   'date_real'=>$date_reals_array[$x-1]->date_real,
						   'state' => 'FINISHED'
					      );
					}
   
					   $this->db->insert('sep_septic_task_dates', $dates);
   
			   
			}
			 // Completar la transacción
			 $this->db->trans_complete();

			   // Verificar si la transacción se completó correctamente
			   if ($this->db->trans_status() === FALSE) {
				// Hubo un error, revertir cambios
				echo 'Error en la transacción. Se revertieron los cambios.';
			} else {
				// Transacción exitosa
				return true;
			}


		}
	}

	//reportes----------------------------------------------------------------------------------------
	// END reportes----------------------------------------------------------------------------------------

    public function delayedSepticMaintenance()
	{
		//sep_septic_task.septic_task_id
			$sql = "SELECT sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.phone,
				sep_septic_task.email,sep_septic_task.warranty_date,sep_septic_task_dates.date_plan,sep_septic_task_dates.date_real,sep_septic_task_dates.state,sep_septic_task_dates.septic_task_dates_id
				FROM
				sep_septic_task
				Inner Join sep_septic_task_dates ON sep_septic_task.septic_task_id = sep_septic_task_dates.septic_task_id
				where sep_septic_task_dates.date_plan<CURDATE() and sep_septic_task_dates.state!='FINISHED'
				GROUP BY sep_septic_task.septic_task_id";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
    public function delayedSepticMaintenanceByTaskId($task_id)
	{
		//sep_septic_task.septic_task_id
			$sql = "SELECT sep_septic_task.septic_task_id,sep_septic_task.client,sep_septic_task.septic_type,sep_septic_task.owner_name,sep_septic_task.address,sep_septic_task.phone,
					sep_septic_task.email,sep_septic_task.warranty_date,sep_septic_task_dates.date_plan,sep_septic_task_dates.date_real,sep_septic_task_dates.state,sep_septic_task_dates.septic_task_dates_id
					FROM
					sep_septic_task
					Inner Join sep_septic_task_dates ON sep_septic_task.septic_task_id = sep_septic_task_dates.septic_task_id
					where sep_septic_task_dates.date_plan<CURDATE() and sep_septic_task_dates.state!='FINISHED' and sep_septic_task.septic_task_id=$task_id";
		$query = $this->db->query($sql);
		return $query->result_array();
	}
    public function nextMaintenance($maintenanceName,$days)
	{
		//sep_septic_task.septic_task_id
			$sql = "SELECT * FROM 	sep_septic_task
					Inner Join sep_septic_task_dates ON sep_septic_task.septic_task_id = sep_septic_task_dates.septic_task_id
					WHERE sep_septic_task_dates.name='$maintenanceName' and sep_septic_task_dates.state<> 'FINISHED' 
					AND  sep_septic_task_dates.date_plan BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL $days DAY);
			";
		$query = $this->db->query($sql);
		return $query->result_array();
	}


	public function remove($id)
	{
		if($id) {
			$this->db->where('id', $id);
			$delete = $this->db->delete('orders');

			$this->db->where('order_id', $id);
			$delete_item = $this->db->delete('orders_item');
			return ($delete == true && $delete_item) ? true : false;
		}
	}

	public function countTotalPaidOrders()
	{
		$sql = "SELECT * FROM orders WHERE paid_status = ?";
		$query = $this->db->query($sql, array(1));
		return $query->num_rows();
	}

	public function delete_order_item($order_item_id,$product_id,$qty) {

		 // Inicia la transacción
		 $this->db->trans_start();

		 //eliminar el order_item
        $this->db->where('id', $order_item_id);
        // return $this->db->delete('orders_item');
         $this->db->delete('orders_item');
		
		 //modificar la existencia del producto
		        $product_data = $this->model_products->getProductData($product_id);
	    		$new_qty = (int) $product_data['qty'] + (int) $qty;

	    		$update_product = array('qty' => $new_qty);
	    		$this->model_products->update($update_product, $product_id);


		 // Completa la transacción
		 $this->db->trans_complete();
		   // Verifica si la transacción fue exitosa
		   if ($this->db->trans_status() === FALSE) {
            // Hubo un error en alguna de las operaciones, la transacción se deshace
            return FALSE;
        } else {
            // Todas las operaciones fueron exitosas
            return TRUE;
        }
    }

}