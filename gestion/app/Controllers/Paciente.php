<?php namespace App\Controllers;

use App\Models\enfermedadesModel;
use App\Models\pacientesModel;
use App\Models\pacientesEnfermadesModel;

use App\Models\userModel;
use App\Models\servicioModel;
use App\Models\aptoModel;
use App\Models\inquilinoModel;
use App\Models\rentaModel;
use App\Models\serviciosRentaModel;
use App\Models\FormasPagosModel;
use App\Models\pagosModel;
use App\Models\penalizacionesModel;
use App\Models\auxiliarModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;
use CodeIgniter\HTTP\IncomingRequest;

use CodeIgniter\I18n\Time;
use App\Controllers\DateTime;




class Paciente extends BaseController
{

  protected $helpers = ['form'];

  

  public function pacientesShow()
  {
    $enfermedades= new enfermedadesModel();
    $enfermedades=$enfermedades->findAll();
    $pacientes= new pacientesModel();
    $pacientes=$pacientes->findAll();

    $data=['enfermedades'=>$enfermedades,'pacientes'=>$pacientes];
    return view('pacientes/pacientesView',$data);
  } 

  public function addPaciente()
  {
    if($this->request->is('post')){

      $rules = [
        'nombres' => 'required',
        'apellidos' => 'required',
        'telefono' => 'required',
        'direccion' => 'required',
        'edad' => 'required'
       
                ]; 

       if (! $this->validate($rules)) 
       {
        // \Config\Services::validation()->listErrors()    //para obtener la lista de errores
          $data=['status'=> 0,'errors'=>\Config\Services::validation()->listErrors()];
          return $this->response->setJSON($data);  
        } 
        else
        {        

            //starting transactions
            $db      = \Config\Database::connect();
            $db->transStart();

            $pacientes=new pacientesModel();

            // $fumador=$this->request->getPost('fumador');die($fumador);

            $fecha = $this->request->getPost('fecha');
            $fecha= date("Y-m-d", strtotime($fecha) );

            $fechaNacimiento = $this->request->getPost('fechaNacimiento');
            $fechaNacimiento= date("Y-m-d", strtotime($fechaNacimiento) );

            $data=[
                  'Nombres'=>$this->request->getPost('nombres'),
                  'Apellidos'=>$this->request->getPost('apellidos'),
                  'Correo'=>$this->request->getPost('correo'),
                  'direccion'=>$this->request->getPost('direccion'),
                  'telefono'=>$this->request->getPost('telefono'),
                  'etnia'=>$this->request->getPost('etnia'),
                  'raza'=>$this->request->getPost('raza'),
                  'sexo'=>$this->request->getPost('sexo'),
                  'edad'=>$this->request->getPost('edad'),
                  'referidoPor'=>$this->request->getPost('referidoPor'),
                  'fechaRegistro'=>$fecha,
                  'fechaNacimiento'=>$fechaNacimiento,
                  'estado'=>'Activo',
                  'descripcion'=>$this->request->getPost('descripcion'),
                  'fumador'=>$this->request->getPost('fumador')
                  ];
                 
            $pacientes->save($data);

            $pacientesEnfermedades=new pacientesEnfermadesModel();

            $pacienteInsertedId=$pacientes->getInsertID();
            $enfermedades=$this->request->getPost('enfermedades');
            
             //insertadno en la tabla de * a * entre pacientes y enfermedades
             if($enfermedades!=NULL)
             {
               foreach($enfermedades as $e)
               {
                 $data=['pacienteId'=>$pacienteInsertedId,'enfermedadesId'=>$e];
                 
                 $pacientesEnfermedades->save($data);
                // var_dump($a);
               }
              
           }
             //end insertadno en la tabla de * a * entre pacientes y enfermedades


            // $data=['status'=>'1','msg'=>'Paciente insertado correctamente'];
            // return $this->response->setJSON($data); 
            
            $db->transComplete();

            return redirect()->to(base_url('Paciente/pacientes'))->with('mensaje','Paciente insertado correctamente');
       }    
  }
  else
  {
  //return view('login/login');
  }
  }

  public function getPacienteDetails()
  {
    $pacienteId=$this->request->getPost('pacienteId');
    $paciente=new pacientesModel();
    $pacienteDetails=$paciente->getPacienteDetails($pacienteId);
    $pacienteEnfermedades=$paciente->getPacienteEnfermedades($pacienteId);

    //formateando la fecha
    $fecha =  $pacienteDetails[0]['fechaRegistro'];
    $fecha= date("m/d/Y", strtotime($fecha) );
    $pacienteDetails[0]['fechaRegistro']=$fecha;
    
    // $inquilinoId=$rentDetails[0]['inquilinoId'];

    // $ultimoPago= $renta->getUltimaFechaPago($inquilinoId,$rentaId);



   
    $data=['pacienteDetails'=>$pacienteDetails,'pacientesEnfermedades'=>$pacienteEnfermedades];
    return $this->response->setJSON($data);
  }

   public function buscador()
   {
    if($this->request->is('post')){
      // buscar

    $edadMin=$this->request->getPost('edadMin');
    $edadMax=$this->request->getPost('edadMax');
    $sexo=$this->request->getPost('sexo');
    $enfermedades=$this->request->getPost('enfermedades');

       
    $paciente=new pacientesModel();
    $resultDetails=$paciente->buscar($edadMin,$edadMax,$sexo,$enfermedades);
    $data=['resultDetails'=> $resultDetails];
    
    return $this->response->setJSON($data);
  
    
   
    }
    else if($this->request->is('get')){
     
      $enfermedades= new enfermedadesModel();
      $enfermedades=$enfermedades->findAll();
      $data=['enfermedades'=>$enfermedades];
     return view('buscador/buscadorView',$data);
    }
   }
   
   public function buscar()
   {
    $edadMin=$this->request->getPost('edadMin');
    $edadMax=$this->request->getPost('edadMax');
    $sexo=$this->request->getPost('sexo');
    $enfermedades=$this->request->getPost('enfermedades');

       
    $paciente=new pacientesModel();
    $resultDetails=$paciente->buscar($edadMin,$edadMax,$sexo,$enfermedades);
    $data=['resultDetails'=> $resultDetails];
    //  echo json_encode($data);
    return $this->response->setJSON($data);
    


   }









  public function rentaShow($inquilinoId)
  {
    
     $aptos=new aptoModel();
     $aptos=$aptos->loadAptosDisponiblesData();
     $servicios=new servicioModel();
     $servicios=$servicios->findAll();
     $inquilino=new inquilinoModel();
     $inquilino=$inquilino->find($inquilinoId);

     $formasPagos=new FormasPagosModel();
     $formasPagos=$formasPagos->findAll();
    
     $data=['aptos'=>$aptos,'servicios'=>$servicios,'inquilino'=>$inquilino,'formasPagos'=>$formasPagos];
    return view('renta/addRentaView',$data);
    
  }

  

  public function doRent()
  {
    if($this->request->is('post'))
      {

        $rules = [
                  'inquilino' => 'required',
                  'fechaPago' => 'required',
                  'depositoInicial' => 'required',
                  'mensualidad' => 'required',
                  'tipoRenta' => 'required',
                  'frecuenciaPago' => 'required',
                  'apto' => 'required'
                  ]; 

         if (! $this->validate($rules)) 
         {
          echo view('renta/addRentaView', ['validation' => $this->validator]);
          } 
          else
          {  

            //debo insertar la renta
            //poner el apto como rentado
            //insertar en la tabla de * a * que se genera entre rentas y serv asociados
            //insertar el primer pago

           //starting transactions
           $db      = \Config\Database::connect();
           $db->transStart();

            $edificio= new aptoModel();       
            $edificio= $edificio->getEdificioId($this->request->getPost('apto'));  
            
            
              $renta=new rentaModel();

              if ($documentoFile=$this->request->getFile('documento')) {
                if ($documentoFile->isValid() && !$documentoFile->hasMoved()) {
                  $newName = $documentoFile->getRandomName();
                  $documentoFile->move(ROOTPATH.'public/contratos_renta', $newName);
                }
              };

              $data=[
                    'inquilinoId'=>$this->request->getPost('inquilinoId'),
                    'fechaPago'=>$this->request->getPost('fechaPago'),
                    'depositoInicial'=>$this->request->getPost('depositoInicial'),
                    'mensualidad'=>$this->request->getPost('mensualidad'),
                    'tipoRenta'=>$this->request->getPost('tipoRenta'),
                    'frecuencia'=>$this->request->getPost('frecuenciaPago'),
                    'aptoId'=>$this->request->getPost('apto'),
                    'edificioId'=>$edificio[0]->edificioId,
                    'documento' => $newName
                    ];
              
            $renta->save($data);

              //poniendo el apartamente como rentado estado= 1 (rentado)
              $apto=new aptoModel();
              $apto=$apto->setEstado($this->request->getPost('apto'),1);
              
              //poniendo el inquilino como rentado estado= 1 (rentado)
              $inquilino=new inquilinoModel();
              $inquilino=$inquilino->setEstado($this->request->getPost('inquilinoId'),1);

              //getting the last inserted renta Id
              $rentaId =  $renta->getInsertID();
              //insertar en la tabla de mucho a mucho serviciorenta
              $servAsoc=new serviciosRentaModel();
              $serviciosRentaTotalAmount=0;
              $serviciosAsociados=$this->request->getPost('serviciosAsociados');
             
              if($serviciosAsociados!=NULL)
              {
                foreach($serviciosAsociados as $servicioAsociado)
                {
                  
                  $serviciosRentaTotalAmount+=$servAsoc->precioServicioxId($servicioAsociado)[0]['precio'];
                  
                  $data=[
                    'servicioId'=>$servicioAsociado,
                    'rentaId'=>$rentaId,
                    'aptoId'=>$this->request->getPost('apto'),
                    'edificioId'=>$edificio[0]->edificioId,
                    'inquilinoId'=>$this->request->getPost('inquilinoId')
                    
                    ];

                   
                    $servAsoc->save($data);
                }
               // dd($serviciosRentaTotalAmount);die;
            }


            
            //hallando monto real = monto + la sema de los precios de cada servicio asociado que tenga el inquilino
            $montoReal=$this->request->getPost('mensualidad');
            $montoReal=$montoReal+$serviciosRentaTotalAmount;
            
            //insertnado la proxima fecha de pago
            $fechaPago=$this->request->getPost('fechaPago');
            $frecuencia=$this->request->getPost('frecuenciaPago');
            $proximaFechaPago='';
            if($frecuencia==0){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 week"));}
            if($frecuencia==1){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 month"));}
            if($frecuencia==2){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 day"));}
           
            
            //insertando primer pago automatico
            $dataPago=[
                      'rentaId'=>$rentaId,
                      'codFormasPagosId'=>$this->request->getPost('formaPago'),
                      'fechaPagoReal'=>$this->request->getPost('fechaPago'),
                      'monto'=>$this->request->getPost('mensualidad'),
                      'codPealizacionesId'=>'',
                      'montoReal'=>$montoReal,
                      'fechaPago'=>$this->request->getPost('fechaPago'),
                      'proximaFechaPago'=> $proximaFechaPago,
                      ];
             //     dd($dataPago);
              $pago=new pagosModel();
              $pago->save($dataPago);
            //end insertando primer pago automatico
              //ending transactions

              $pagoId = $pago->ultimoId();
              
              $pagoId = $pagoId[0]['LAST_INSERT_ID()'];

            $db->transComplete();

              return redirect()->to(base_url('Renta/rentasList'))->with('mensaje',$pagoId);
         }    
    }
    else
    {
    return view('login/login');
    }
  }

   public function pdfpaymentreceipt($rentaId)
   {
    
    $renta=new rentaModel();
    $rentDetails=$renta->getRentsDetails($rentaId);

    $rentServices=$renta->getRentsServices($rentaId);
    $data=['rentDetails'=>$rentDetails,'rentServices'=>$rentServices];
       //comprobante para impresion
       $dompdf = new \Dompdf\Dompdf(); 
       //$a=['a'=>'jorge'];
       $dompdf->loadHtml(view('receipts/paymentReceiptPdfView',$data));
       $dompdf->setPaper('A4', 'landscape');
       $dompdf->render();
       $dompdf->stream();
       //end comprobante para impresion
   }
  
   public function rentasList()
   {
    //buscar penalizaciones y medios de pagosss
    $mensaje = session('mensaje');
    $penalizaciones=new penalizacionesModel();
    $penalizaciones=$penalizaciones->findAll();
    $formasPagos=new FormasPagosModel();
    $formasPagos=$formasPagos->findAll();
    $auxiliarModel = new auxiliarModel();
    $renta_datos = $auxiliarModel->listarRentas();
    

    $data=['rentas'=>$renta_datos,'penalizaciones'=>$penalizaciones,'formasPagos'=>$formasPagos,'mensaje'=>$mensaje];
    return view('renta/rentasView',$data);
   }

   public function getDatatablesRents()
   {
     
    

   }

   public function getRentsDetails()
   {
    $rentaId=$this->request->getPost('rentaId');
    $renta=new rentaModel();
    $rentDetails=$renta->getRentsDetails($rentaId);
    $inquilinoId=$rentDetails[0]['inquilinoId'];

    $ultimoPago= $renta->getUltimaFechaPago($inquilinoId,$rentaId);



    $rentServices=$renta->getRentsServices($rentaId);
    $data=['rentDetails'=>$rentDetails,'rentServices'=>$rentServices,'fechaUltimoPago'=>$ultimoPago];
    return $this->response->setJSON($data);
    
   }








  public function loadUserData()
  {
    $users=new userModel();
    $data['users']=$users->loadUserData();
    return $this->response->setJSON($data);

  }
  public function editUser()
  {
    $users=new userModel();
    $userId=$this->request->getPost('userId');
    $data['userData']=$users->find($userId);
    return $this->response->setJSON($data);
      
  }
  public function doEditUser()
  {
    $users=new userModel();
    $userId=$this->request->getPost('id_usuario');
  
    $data=[
          'id_rol'=>$this->request->getPost('id_rol'),
          'user'=>$this->request->getPost('user'),
          'password'=>$this->request->getPost('password')
          ];
    $users->update($userId,$data);
    $data=['status'=>'Usuario modificado correctamente'];
    return $this->response->setJSON($data); 
      
  }

  public function deleteUser()
  {
    $users=new userModel();
    $userId=$this->request->getPost('userId');

  $data = ['estado' => '1'];//desactivando el usuario poniendolo en 1
  $users->update($userId,$data);
  $data=['status'=> 'Usuario desactivado correctamente'];
  return $this->response->setJSON($data);
  }










  //IVANIS
  public function rentasAgregarPago()
  {
    // var_dump($this->request->getPost());

    $fechaPago=$this->request->getPost('fechaPagoReal');
    $frecuencia=$this->request->getPost('FrecPago');
    $proximaFechaPago='';
    if($frecuencia==0){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 week"));}
    if($frecuencia==1){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 month"));}
    if($frecuencia==2){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 day"));}

    $dataPago=[
                'rentaId'=>$this->request->getPost('rentaId'),
                'codFormasPagosId'=>$this->request->getPost('codFormasPagosId'),
                'fechaPagoReal'=>$this->request->getPost('fechaPagoReal'),
                'monto'=>$this->request->getPost('monto'),
                'codPealizacionesId'=>$this->request->getPost('codPenalizacionesId'),
                'montoReal'=>$this->request->getPost('montoRealTotal'),
                'fechaPago'=>$this->request->getPost('fechaPago'),
                'proximaFechaPago'=> $proximaFechaPago,
                'descripcion'=> $this->request->getPost('descripcion')
              ];
    //     dd($dataPago);
    $pago=new pagosModel();  
    $pago->save($dataPago);  
    //end insertando pago

    $pagoId = $pago->ultimoId();
            
    $pagoId = $pagoId[0]['LAST_INSERT_ID()'];
    return redirect()->to(base_url('Renta/rentasListPagos/'.$this->request->getPost('rentaId')))->with('mensaje',$pagoId);

  }

  public function rentasActualizarPago()
  {
    // var_dump($this->request->getPost());

    $id=$this->request->getPost('pagoId');
    $fechaPago=$this->request->getPost('fechaPagoReal');
    $frecuencia=$this->request->getPost('FrecPago');
    $proximaFechaPago='';
    if($frecuencia==0){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 week"));}
    if($frecuencia==1){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 month"));}
    if($frecuencia==2){ $proximaFechaPago=date("Y-m-d",strtotime($fechaPago."+ 1 day"));}

    $dataPago=[
                'rentaId'=>$this->request->getPost('rentaId'),
                'codFormasPagosId'=>$this->request->getPost('codFormasPagosId'),
                'fechaPagoReal'=>$this->request->getPost('fechaPagoReal'),
                'monto'=>$this->request->getPost('monto'),
                'codPealizacionesId'=>$this->request->getPost('codPenalizacionesId'),
                'montoReal'=>$this->request->getPost('montoRealTotal'),
                'fechaPago'=>$this->request->getPost('fechaPago'),
                'proximaFechaPago'=> $proximaFechaPago,
              ];
    //     dd($dataPago);
    $pago=new pagosModel();  
    $pago->update($id,$dataPago);  
    //end insertando pago

    $pagoId = $id;

    return redirect()->to(base_url('Renta/rentasListPagos/'.$this->request->getPost('rentaId')))->with('mensaje',$pagoId);

  }

  public function rentasListPagos($rentaId)
  {
    $rentas=new pagosModel();
    $rentas = $rentas->where('rentaId', $rentaId)->findAll();
    $penalizaciones=new penalizacionesModel();
    $penalizaciones=$penalizaciones->findAll();
    $formasPagos=new FormasPagosModel();
    $formasPagos=$formasPagos->findAll();
    $mensaje = session('mensaje');

    $data=['datos'=>$rentas,'rentaId'=>$rentaId,'penalizaciones'=>$penalizaciones,'formasPagos'=>$formasPagos,'mensaje'=>$mensaje];
    return view('renta/pagosRentaView',$data);
    
  }

  public function getDatatablesHistorialPago($rentaId)
   {
    $rentas=new pagosModel();
    //$rentas = $rentas->loadInfoPago($rentaId);
    $rentas = $rentas->where('rentaId', $rentaId)->findAll();
    //echo json_encode($rentas);
    return $this->response->setJSON($rentas);
   }

  public function postRentaEliminarPago()
  {
    $pago=new pagosModel();
    $pagoId=$this->request->getPost('pagoId');

    $res = $pago->delete($pagoId);//devuelve true si elimina ,false si no
    var_dump($res);die;
    if ($res) {
      echo 1;
    }else{
      echo 0;
    }
  }
  public function descripcionPago()
  {
    $pago=new pagosModel();
    $pagoId=$this->request->getPost('pagoId');

    $res = $pago->descripcionPago($pagoId);
    echo $res[0]['descripcion'];
  }

  public function getRentasInfo($rentaId)
  {
    $renta=new rentaModel();
    $renta=$renta->loadInfoRenta($rentaId); 
    return $this->response->setJSON($renta);   
    //echo json_encode($renta);
  }

  public function getPagoDetails()
  {
    $pago=new pagosModel();
    $pagoId=$this->request->getPost('pagoId');
    $datos = $pago->getPagoDetails($pagoId);
    //var_dump($datos);die;
    echo json_encode($datos);
  }

  public function rentaEditView($rentaId)
  {
    $aptos=new aptoModel();
    $aptos=$aptos->loadAptosDisponiblesData();
    $servicios=new servicioModel();
    $servicios=$servicios->findAll();

    $renta=new rentaModel();
    $renta=$renta->find($rentaId);

    $inquilinoId = $renta['inquilinoId'];
    $aptoId = $renta['aptoId'];

    $a=new aptoModel();
    $apto_select=$a->aptoSeleccionado($aptoId);

    $inquilino=new inquilinoModel();
    $inquilino=$inquilino->find($inquilinoId);

    $formasPagos=new FormasPagosModel();
    $formasPagos=$formasPagos->findAll();

    $data=['aptos'=>$aptos,'servicios'=>$servicios,'inquilino'=>$inquilino,'formasPagos'=>$formasPagos, 'renta' => $renta, 'apto_select'=>$apto_select];
    return view('renta/editRentaView',$data);
  }

  public function editRent()
  {
    $rentaId= $this->request->getPost('rentaId');
    
    $edificio= new aptoModel();       
    $edificio= $edificio->getEdificioId($this->request->getPost('apto'));  
    
      $renta=new rentaModel();

      $data=[
            'inquilinoId'=>$this->request->getPost('inquilinoId'),
            'fechaPago'=>$this->request->getPost('fechaPago'),
            'depositoInicial'=>$this->request->getPost('depositoInicial'),
            'mensualidad'=>$this->request->getPost('mensualidad'),
            'tipoRenta'=>$this->request->getPost('tipoRenta'),
            'frecuencia'=>$this->request->getPost('frecuenciaPago'),
            'aptoId'=>$this->request->getPost('apto'),
            'edificioId'=>$edificio[0]->edificioId
            ];

      
      $renta->update($rentaId,$data);

      //poniendo el apartamente como disponible estado= 0 (disponible)
      //poniendo el apartamente como rentado estado= 1 (rentado)
      $apto=new aptoModel();
      $apto=$apto->setEstado($this->request->getPost('apto_viejo'),0);
      $apto=$apto->setEstado($this->request->getPost('apto'),1);

    return redirect()->to(base_url('Renta/rentasList'));
  }

  public function terminarRenta()
  {
    $rentaId= $this->request->getPost('rentaId');
    
    $renta=new rentaModel();  
    $datos = $renta->find($rentaId);
    
    

    $apto=new aptoModel();  
    $aptoId = $datos['aptoId'];
    
    $res_a = $apto->update($aptoId,['estado'=>0]);
    
    $inquilino=new inquilinoModel();  
    $inquilinoId = $datos['inquilinoId'];
    
    $res_i = $inquilino->update($inquilinoId,['estado'=>0]);
    
    
    $res_r = $renta->update($rentaId,['estado'=>1]);//poniendo la renta como terminada
    
    if($res_a==1 && $res_i==1 && $res_r==1)
    {
    $message=['status'=>'Renta terminada correctamente'];
    return $this->response->setJSON($message);
    }
    else
    {
      $message=['status'=>'Error al terminar la renta'];
      return $this->response->setJSON($message);  
    }
  }

  public function getReportePago($pagoId)
  {
    $pago=new pagosModel();
    $renta=new rentaModel();

    $datos = $pago->infoReporteDePago($pagoId);//var_dump($datos);die;
    $serviciosAsoc=$renta->getRentsServices($datos[0]['rentaId']);
    $data = ['datos'=>$datos,'servicios'=>$serviciosAsoc];
    $dompdf = new \Dompdf\Dompdf(); 
    $dompdf->loadHtml(view('receipts/paymentReceiptPdfView',$data));
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream('Pago de '.$datos[0]['nombreCompleto'].'.pdf');
  }
 


}