<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// class Controller_email extends CI_Controller {

//     public function __construct() {
//         parent::__construct();
//         $this->load->library('email'); // Carga la librería de correo
//     }

//     public function send_email() {
//         $config['protocol'] = 'smtp'; // Usar el protocolo SMTP
//         $config['smtp_host'] = 'smtp.hostinger.com'; // Servidor SMTP de Hostinger
//         // $config['smtp_host'] = 'smtp.titan.email'; // Servidor SMTP de Hostinger
//         $config['smtp_user'] = 'admin@ampprorentals.com'; // Tu dirección de correo
//         $config['smtp_pass'] = 'Capecoral*2024'; // Contraseña de tu correo
//         // $config['smtp_port'] = 587; // Puerto SMTP (usa 465 si configuras SSL)
//         // $config['smtp_crypto'] = 'tls'; // Usa 'ssl' si estás en el puerto 465
//         $config['smtp_port'] = 465; // Puerto SMTP (usa 465 si configuras SSL)
//         $config['smtp_crypto'] = 'ssl'; // Usa 'ssl' si estás en el puerto 465
//         $config['mailtype'] = 'html'; // Formato del correo (html o text)
//         $config['charset']  = 'utf-8'; // Juego de caracteres
//         $config['newline']  = "\r\n"; // Salto de línea


//         $this->email->initialize($config);
//         // Configura los datos del correo
//         $this->email->from('admin@ampprorentals.com', 'Linda Trucking Septic Maintenance Tracker'); // Remitente
//         $this->email->to('jloliva1984@gmail.com'); // Destinatario
//         $this->email->subject('Correo de prrueba'); // Asunto del correo
//         $this->email->message('<p>Este es un correo automático enviado desde CodeIgniter.</p>'); // Contenido del mensaje (HTML permitido)

//         // Intenta enviar el correo
//         if ($this->email->send()) {
//             echo "Correo enviado correctamente.";
//         } else {
//             // Si falla, muestra los errores
//             // echo $this->email->print_debugger();
//             echo $this->email->print_debugger(['headers']);
//         }
//     }
// }



// class Controller_email extends CI_Controller
class Controller_email extends Admin_Controller
{
    public function __construct()
	{
		parent::__construct();

		$this->not_logged_in();

		$this->data['page_title'] = 'Septic';
		$this->load->model('model_septics');
		$this->load->model('model_company');
		$this->load->model('model_users');

	}
    public function send_email()
    {
        // Cargar la librería
        $this->load->library('My_PHPMailer');

        // Datos del correo
        // $to = 'jloliva1984@gmail.com';
        // $to = 'lindatruckinginc@hotmail.com';
        $to = 'irobles.lindatruckinginc@hotmail.com';
        // $to = 'ivetterobles.irm@gmail.com';
        //  $to = 'titincu1987@gmail.com';
        $subject = 'This is an automatic e-mail - Do not reply';
        // $message = '<p>Este es un mensaje enviado desde CodeIgniter con PHPMailer.</p>';
        $message = '<!DOCTYPE html>
			<html>
			<head>
			  <meta charset="utf-8">
			  <meta http-equiv="X-UA-Compatible" content="IE=edge">
			  <title>This is an automatic e-mail - Do not respond</title>
			  <!-- Tell the browser to be responsive to screen width -->
			  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
			  <!-- Bootstrap 3.3.7 -->
			  <link rel="stylesheet" href="'.base_url('assets/bower_components/bootstrap/dist/css/bootstrap.min.css').'">
			  <!-- Font Awesome -->
			  <link rel="stylesheet" href="'.base_url('assets/bower_components/font-awesome/css/font-awesome.min.css').'">
			  <link rel="stylesheet" href="'.base_url('assets/dist/css/AdminLTE.min.css').'">
			</head>
            <body><div class="container container-fluid">
            <div class="row">
			     <div class="col-xs-12">
						<h2 class="page-header" align="right">
						Linda Trucking -  Septic Maintenances Automatic Report
						  <img src="'.base_url('assets/images/huellas.avif').'" width="100" height="100" align="right">

						</h2>
			      </div>
            </div>
            <br> <br>';

        $delayedMaintenances=$this->model_septics->delayedSepticMaintenance();
        $nextFirstMaintenance=$this->model_septics->nextMaintenance("Maintenance1",7);
        $nextSecondMaintenance=$this->model_septics->nextMaintenance("Maintenance2",7);
        $septicNotes=$this->model_septics->getNotesData();
        // echo '<pre>';
        // var_dump($delayedMaintenances);
        // echo '</pre>';die;
        $this->data['total_septics'] = count($this->model_septics->getSepticsData());
		$this->data['total_septic_notes'] = count($this->model_septics->getNotesData());
		$this->data['delayed_septic_maintenance'] = count($this->model_septics->delayedSepticMaintenance());
		$this->data['total_next_maintenance1'] = count($this->model_septics->nextMaintenance("Maintenance1",7));
		$this->data['total_next_maintenance2'] = count($this->model_septics->nextMaintenance("Maintenance2",7));
		$this->data['total_next_maintenance3'] = count($this->model_septics->nextMaintenance("Maintenance3",7));
		$this->data['total_next_maintenance4'] = count($this->model_septics->nextMaintenance("Maintenance4",7));
		$this->data['total_next_renewals']     = count($this->model_septics->nextMaintenance("Maintenance4",90));
        // $message.='<hr>';
        // $message .= '<h3><span class="success">Delayed Maintenances -'.$this->data['delayed_septic_maintenance'].'</span></h3>';
        // $message.='<hr>';
        $message.='<br>';

        // 1st CONTAINER TABLE
        $message .= '<table class="table table-stripped table-bordered" border="2" style="width: 100%; border: 1px solid black;" >';
        $message .= '<thead style="background-color: lightblue;">';
        $message .= '<th>Delayed Maintenances- '.$this->data['delayed_septic_maintenance'].'</th>';
        $message .= '<th>Septic Notes- '.$this->data['total_septic_notes'].'</th>';
        $message .= '</thead>';
        $message .= '<tr><td>';
        
        if($this->data['delayed_septic_maintenance']>0)
        {
                $message .= '<table class="table table-stripped table-bordered" border="1">';//DELAYS TABLE
                $message .= '<thead style="background-color: lightblue;">';
                $message .= '<th>Client</th>';
                $message .= '<th>Adress</th>';
                $message .= '<th>Warranty Date</th>';
                $message .= '</thead>';
                foreach($delayedMaintenances as $key=>$value )
                {
                    $message .= '<tr>';  
                    $message .= '<td>'.$value['client'].'</td>';  
                    $message .= '<td>'.$value['address'].'</td>';  
                    $message .= '<td>'.$this->cambiarFormatoFecha($value['warranty_date']).'</td>';  
                    $message .= '</tr>';  
                }
                //$message .= '<tr>';
            
                $message .= '</table>';//END DELAY TABLE
                $message .= '<hr>';
        }
        else{ $message .= '<span>No results</span>';}
        
        $message .= '</td>';
        $message .= '<td>';
        if($this->data['total_septic_notes']>0)
        {
                $message .= '<table class="table table-stripped table-bordered" border="1">';
                $message .= '<thead style="background-color: lightblue;">';
                $message .= '<th>Client</th>';
                $message .= '<th>Adress</th>';
                $message .= '<th>Warranty Date</th>';
                $message .= '<th>Note</th>';
                $message .= '</thead>';
                foreach($septicNotes as $key=>$value )
                {
                    $message .= '<tr>';  
                    $message .= '<td>'.$value['client'].'</td>';  
                    $message .= '<td>'.$value['address'].'</td>';  
                    $message .= '<td>'.$this->cambiarFormatoFecha($value['warranty_date']).'</td>';  
                    $message .= '<td>'.$value['descripcion'].'</td>';
                    $message .= '</tr>';  
                }
                //$message .= '<tr>';
            
                $message .= '</table>';//EN SEPTIC NOTES TABLE
                $message .= '<hr>';
        }
        else{ $message .= '<span>No results</span>';}
        $message .= '</td>';
        $message .= '</tr>';
        $message .= '</table>';
        //END 1ST CONTAINER TABLE

        // 2ND CONTAINER TABLE
        $message .= '<table class="table table-stripped table-bordered" border="2" style="width: 100%; border: 1px solid black;" >';
        $message .= '<thead style="background-color: lightblue;">';
        $message .= '<th>Next 1st Maintenances(Within 7 days)- '.$this->data['total_next_maintenance1'].'</th>';
        $message .= '<th>Next 2ND Maintenances(Within 7 days)- '.$this->data['total_next_maintenance2'].'</th>';
        $message .= '</thead>';
        $message .= '<tr><td>';

         
        //   $message.='<hr>';
        //   $message .= '<h3><span class="success">Next 1st Maintenances(Within 7 days) -'.$this->data['total_next_maintenance1'].'</span></h3>';
        //   $message.='<hr>';
          if($this->data['total_next_maintenance1']>0)
          {
                    $message .= '<table class="table table-stripped table-bordered" border="1" style="width: 100%; border: 1px solid black;">'; //NEXT FIRST MAINTENANCE TABLE
                    $message .= '<thead style="background-color: lightblue;">';
                    $message .= '<th>Client</th>';
                    $message .= '<th>Adress</th>';
                    $message .= '<th>Target Date</th>';
                    $message .= '<th>Warranty Date</th>';
                    $message .= '</thead>';
                    foreach($nextFirstMaintenance as $key=>$value )
                    {
                        $message .= '<tr>';  
                        $message .= '<td>'.$value['client'].'</td>';  
                        $message .= '<td>'.$value['address'].'</td>';  
                        $message .= '<td>'.$this->cambiarFormatoFecha($value['date_plan']).'</td>';  
                        $message .= '<td>'.$this->cambiarFormatoFecha($value['warranty_date']).'</td>';  
                        $message .= '</tr>';  
                    }
                    //$message .= '<tr>';
                    $message .= '</table>';//END NEXT FIRST MAINTENANCE TABLE
        }
        else{ $message .= '<span>No results</span>';}
        $message .= '</td>';
        $message .= '<td>';
          //END NEXT FIRST MAINTENANCE TABLE

                  
                //    $message.='<hr>';
                //    $message .= '<h3><span class="success">Next 2ND Maintenances(Within 7 days) -'.$this->data['total_next_maintenance2'].'</span></h3>';
                //    $message.='<hr>';
                   if($this->data['total_next_maintenance2']>0)
                   {
                             $message .= '<table class="table table-stripped table-bordered" border="1" style="width: 100%; border: 1px solid black;">'; //NEXT SECOND MAINTENANCE TABLE
                             $message .= '<thead style="background-color: lightblue;">';
                             $message .= '<th>Client</th>';
                             $message .= '<th>Adress</th>';
                             $message .= '<th>Target Date</th>';
                             $message .= '<th>Warranty Date</th>';
                             $message .= '</thead>';
                             foreach($nextSecondMaintenance as $key=>$value )
                             {
                                 $message .= '<tr>';  
                                 $message .= '<td>'.$value['client'].'</td>';  
                                 $message .= '<td>'.$value['address'].'</td>';  
                                 $message .= '<td>'.$this->cambiarFormatoFecha($value['date_plan']).'</td>';  
                                 $message .= '<td>'.$this->cambiarFormatoFecha($value['warranty_date']).'</td>';  
                                 $message .= '</tr>';  
                             }
                             //$message .= '<tr>';
                             $message .= '</table>'; //END NEXT SECOND MAINTENANCE TABLE
                 }
                 else{ $message .= '<span>No results</span>';}
                 $message .= '</td></tr></table>';
                 //END SECOND CONTAINER TABLE
                 // THIRD CONTAINER TABLE
                
        $message .= '<table class="table table-stripped table-bordered" border="2" style="width: 100%; border: 1px solid black;" >';
        $message .= '<thead style="background-color: lightblue;">';
        $message .= '<th>Next 3RD Maintenances(Within 7 days)- '.$this->data['total_next_maintenance3'].'</th>';
        $message .= '<th>Next 4TH Maintenances(Within 7 days)- '.$this->data['total_next_maintenance4'].'</th>';
        $message .= '</thead>';
        $message .= '<tr><td>';

         
        //   $message.='<hr>';
        //   $message .= '<h3><span class="success">Next 1st Maintenances(Within 7 days) -'.$this->data['total_next_maintenance1'].'</span></h3>';
        //   $message.='<hr>';
          if($this->data['total_next_maintenance3']>0)
          {
                    $message .= '<table class="table table-stripped table-bordered" border="1" style="width: 100%; border: 1px solid black;">'; //NEXT 3 MAINTENANCE TABLE
                    $message .= '<thead style="background-color: lightblue;">';
                    $message .= '<th>Client</th>';
                    $message .= '<th>Adress</th>';
                    $message .= '<th>Target Date</th>';
                    $message .= '<th>Warranty Date</th>';
                    $message .= '</thead>';
                    foreach($nextFirstMaintenance as $key=>$value )
                    {
                        $message .= '<tr>';  
                        $message .= '<td>'.$value['client'].'</td>';  
                        $message .= '<td>'.$value['address'].'</td>';  
                        $message .= '<td>'.$this->cambiarFormatoFecha($value['date_plan']).'</td>';  
                        $message .= '<td>'.$this->cambiarFormatoFecha($value['warranty_date']).'</td>';  
                        $message .= '</tr>';  
                    }
                    //$message .= '<tr>';
                    $message .= '</table>';//END NEXT 3 MAINTENANCE TABLE
        }
        else{ $message .= '<span>No results</span>';}
        $message .= '</td>';
        $message .= '<td>';
          //END NEXT FIRST MAINTENANCE TABLE

                  
                //    $message.='<hr>';
                //    $message .= '<h3><span class="success">Next 2ND Maintenances(Within 7 days) -'.$this->data['total_next_maintenance2'].'</span></h3>';
                //    $message.='<hr>';
                   if($this->data['total_next_maintenance4']>0)
                   {
                             $message .= '<table class="table table-stripped table-bordered" border="1" style="width: 100%; border: 1px solid black;">'; //NEXT 4 MAINTENANCE TABLE
                             $message .= '<thead style="background-color: lightblue;">';
                             $message .= '<th>Client</th>';
                             $message .= '<th>Adress</th>';
                             $message .= '<th>Target Date</th>';
                             $message .= '<th>Warranty Date</th>';
                             $message .= '</thead>';
                             foreach($nextSecondMaintenance as $key=>$value )
                             {
                                 $message .= '<tr>';  
                                 $message .= '<td>'.$value['client'].'</td>';  
                                 $message .= '<td>'.$value['address'].'</td>';  
                                 $message .= '<td>'.$this->cambiarFormatoFecha($value['date_plan']).'</td>';  
                                 $message .= '<td>'.$this->cambiarFormatoFecha($value['warranty_date']).'</td>';  
                                 $message .= '</tr>';  
                             }
                             //$message .= '<tr>';
                             $message .= '</table>'; //END NEXT 4 MAINTENANCE TABLE
                 }
                 else{ $message .= '<span>No results</span>';}
                 $message .= '</td></tr></table>';
                 // END THIRD CONTAINER TABLE
                   
                 $message .= '<table><tfoot align="left"><tr><td>Designed & Developed :Eng. Jorge Luis Oliva Matos - 7868312963 </td></tr></tfoot>';
        $message .= '</div></body>';
        $message .= '</html>';

        //echo $message;die;

        // Llamar a la función de envío
        $result = $this->my_phpmailer->send_mail($to, $subject, $message);
        // $result = $this->my_phpmailer->send_mail($to, $subject, $this->data);

        if ($result === true) {
            // echo json_encode(['status' => 'success', 'message' => 'Email send successfully']);
            echo json_encode(array('status' => 'success', 'message' => 'Email with septic information sent successfully!'));
            // echo 'Correo enviado con éxito.';
        } else {
            // echo $result; // Muestra el error si falla
            echo json_encode(['status' => 'error', 'message' => $result]);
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
}