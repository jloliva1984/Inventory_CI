<?= $this->extend('templates/admin_template')?>

<?= $this->section('contenido')?>

<style type="text/css">
  .modal-dialog{
    /* font-family: cursive;
    font-size: 13px; */
  }
  .table{
   /* font-family: cursive;*/
    font-size: 13px;
  }

  .dataTables_wrapper .dt-buttons {
  float:none;  
  text-align:center;
}
</style>


<!--Pacientes Modal -->
<div class="modal fade" id="addPacienteModal" tabindex="-1" aria-labelledby="addPacienteModal" aria-hidden="true">
  <div class="modal-dialog" style="max-width: 85%;">
    <form action="<?= base_url("Paciente/addPaciente")?>" method="post" class="needs-validation" novalidate id="addPAcienteForm">
      <input type="text" name="rentaId" id="rentaId" hidden>
      <input type="text" name="FrecPago" id="FrecPago" hidden>
    <div class="modal-content">
          <div class="modal-header bg-success payHeader">
            <h5 class="modal-title payViewModalHeader"> <i class="fa fa-user"></i>  Nuevo Paciente </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
      <div class="modal-body">
        <span class="float-right">(*) Campos requeridos</span><br>    

        <!--primera fila-->
        <div class="form-row">

        <div class="form-group col-md-3">
            <label for="monto" class="mr-2 col-form-label-sm">Nombres(*):&nbsp;</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                  <i class="fa fa-user"></i>
                </div>
              </div>
              <input type="text" class="form-control form-control-sm" autocomplete="off" name="nombres" id="nombres" placeholder="" required >
              <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Nombres es obligatorio</div>
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="monto" class="mr-2 col-form-label-sm">Apellidos(*):&nbsp;</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                  <i class="fa fa-user"></i>
                </div>
              </div>
              <input type="text" class="form-control form-control-sm" autocomplete="off" name="apellidos" id="apellidos" placeholder="" required="" >
              <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Apellidos es obligatorio</div>
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="monto" class="mr-2 col-form-label-sm">Correo(*):&nbsp;</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                <i class="fa fa-envelope" aria-hidden="true"></i>
             
                </div>
              </div>
              <input type="email" class="form-control form-control-sm" autocomplete="off" name="correo" id="correo" placeholder="" required="" >
              <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Correo no tiene un formato válido</div>
            </div>
          </div>

          <div class="form-group col-md-3">
            <label for="monto" class="mr-2 col-form-label-sm">Dirección(*):&nbsp;</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                </div>
              </div>
              <input type="text" class="form-control form-control-sm" autocomplete="off" name="direccion" id="direccion" placeholder="" required="" >
            </div>
          </div>

       
        </div>
        <!--end primera fila-->

       <!--segunda fila-->
       <div class="form-row">

          <div class="form-group col-md-3">
              <label for="monto" class="mr-2 col-form-label-sm">Telefono(*):&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-phone"></i>
                  </div>
                </div>
                <input type="tel" class="form-control form-control-sm" autocomplete="off" name="telefono" id="telefono" placeholder="" required="" >
                <div class="valid-feedback"><i class="fas fa-check"></i></div>
                <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   El campo Telefono es obligatorio</div>
              </div>
          </div>

          <div class="form-group col-md-2">
              <label for="monto" class="mr-2 col-form-label-sm">Etnia(*):&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-users"></i>
                  </div>
                </div>
                <select class="form-control dropdown form-control-sm" id="etnia" name="etnia" required>
              <option value="" selected="selected" disabled="disabled">-- Seleccione --</option>
              <optgroup label="White">
                <option value="White English">English</option>
                <option value="White Welsh">Welsh</option>
                <option value="White Scottish">Scottish</option>
                <option value="White Northern Irish">Northern Irish</option>
                <option value="White Irish">Irish</option>
                <option value="White Gypsy or Irish Traveller">Gypsy or Irish Traveller</option>
                <option value="White Other">Any other White background</option>
              </optgroup>
              <optgroup label="Mixed or Multiple ethnic groups">
                <option value="Mixed White and Black Caribbean">White and Black Caribbean</option>
                <option value="Mixed White and Black African">White and Black African</option>
                <option value="Mixed White Other">Any other Mixed or Multiple background</option>
              </optgroup>
              <optgroup label="Asian">
                <option value="Asian Indian">Indian</option>
                <option value="Asian Pakistani">Pakistani</option>
                <option value="Asian Bangladeshi">Bangladeshi</option>
                <option value="Asian Chinese">Chinese</option>
                <option value="Asian Other">Any other Asian background</option>
              </optgroup>
              <optgroup label="Black">
                <option value="Black African">African</option>
                <option value="Black African American">African American</option>
                <option value="Black Caribbean">Caribbean</option>
                <option value="Black Other">Any other Black background</option>
              </optgroup>
              <optgroup label="Other ethnic groups">
                <option value="Arab">Arab</option>
                <option value="Hispanic">Hispanic</option>
                <option value="Latino">Latino</option>
                <option value="Native American">Native American</option>
                <option value="Pacific Islander">Pacific Islander</option>
                <option value="Other">Any other ethnic group</option>
              </optgroup>
            </select>

            <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i> El campo es obligatio</div>


              </div>
          </div>

            <div class="form-group col-md-2">
                <label for="monto" class="mr-2 col-form-label-sm">Raza(*):&nbsp;</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <div class="input-group-text">
                    <i class="fa fa-users"></i>
                
                    </div>
                  </div>
                  <select name="raza" id="raza" class="form-control form-control-sm" required>
                  <option value="">Seleccione la raza…</option>
                    <option value="American Indian or Alaska Native">American Indian or Alaska Native</option>
                    <option value="Asian">Asian</option>
                    <option value="Black or African American">Black or African American</option>
                    <option value="Middle Eastern or North African">Middle Eastern or North African</option>
                    <option value="Native Hawaiian or other Pacific Islander">Native Hawaiian or other Pacific Islander</option>
                    <option value="White">White</option>
                    <option value="Some other race">Some other race</option> 

                  </select>
                  <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i> El campo es obligatio</div>
                </div>
              </div>

                <div class="form-group col-md-3">
                  <label for="monto" class="mr-2 col-form-label-sm">Sexo(*):&nbsp;</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">
                      <i class="fa fa-gender"></i>
                      <i class="fa fa-venus-mars"></i>
                      
                    </div>
                    </div>
                    
                    <select name="sexo" id="sexo" class="form-control form-control-sm" required>
                    <option value="">Seleccione el género…</option>
                      <option value="f">Femenino</option>
                      <option value="m">Masculino</option>
                      <option value="n">No-Binario</option>
                      <option value="o">Otro</option>
                    </select>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i> El campo es obligatio</div>
                  </div>
                </div>

                <div class="form-group col-md-2">
                  <label for="edad" class="mr-2 col-form-label-sm">Edad(*):&nbsp;</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">
                      <i class="fa fa-calendar" aria-hidden="true"></i>
                    </div>
                    </div>
                    <input type="number" class="form-control form-control-sm" autocomplete="off" name="edad" id="edad" placeholder="" required="" >
                    <div class="valid-feedback"><i class="fas fa-check"></i></div>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   El campo Edad no tiene un formtato valido</div>
                  </div>
                </div>


</div>
<!-- </div> -->
<!--end segunda fila-->

      <!--tercera fila enfermedades-->
    <div class="form-row">
      
        <div class="form-group col-md-8">
            <label for="enfermedades" class="mr-2 col-form-label-sm">Diagnosticos(*):&nbsp;</label>
              <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">
                        <i class="fas fa-comment-medical"></i>
                    </div>
                  </div>
                <select class="form-select form-select-sm enfermedades" id="enfermedades" name="enfermedades[]" multiple="multiple" style="width: 75%">
                    <option value="-1" selected="selected" disabled="disabled">-- Seleccione --</option>
                    <?php foreach($enfermedades as $e):?>
                    <option value="<?= $e['enfermedadesId'];?>"><?php echo $e['diagnostico'];?></option>
                    <?php endforeach ?>
                </select>
                
                <div id="enfermedadesFeedback" class="invalid-feedback">
                  El Campo Enfermedades es obligatorio
                </div>

              </div>
         </div> 


         
     

      <div class="form-group col-md-4">
              <label for="referidoPor" class="mr-2 col-form-label-sm">Referido por:&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-folder-open"></i>
                </div>
               </div>
               <input type="text" class="form-control form-control-sm" autocomplete="off" name="referidoPor" id="referidoPor" placeholder="" required="" >
              </div>
         </div> 

      </div>
      <!-- end tercera fila -->
      <!-- 4ta fila -->
     <div class="form-row">
      
      <div class="form-group col-md-4">
              <label for="fechaNacimiento" class="mr-2 col-form-label-sm">Fecha Nacimiento(*):&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-calendar"></i>
                </div>
              </div>
              <input type="date" class="form-control form-control-sm" autocomplete="off" name="fecha" id="fechaNacimiento" placeholder="" required="">
              <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   El campo es requirido</div>
            </div>
        </div> 

        <div class="form-group col-md-4">
              <label for="fecha" class="mr-2 col-form-label-sm">Fecha Registro(*):&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-calendar"></i>
                </div>
              </div>
              <input type="date" class="form-control form-control-sm" autocomplete="off" name="fecha" id="fecha" placeholder="" required="">
              <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   El campo es requirido</div>
              </div>
        </div> 


                             
         <div class="form-group col-md-1">
        </div> 

              <!-- campo para fumadores -->
            <div class="form-group col-md-3">
            <label for="flexSwitchCheckChecked" class="mr-2 col-form-label-sm">Fumador?(*):&nbsp;</label>
              <div class="input-group">
                  
              <div class="form-check">
                  <input class="form-check-input" type="radio" name="fumador" id="flexRadioDefault1" value="1">
                  <label class="form-check-label" for="flexRadioDefault1">
                    SI 
                  </label>
              </div>
              <div class="form-check">
                  <input class="form-check-input" type="radio" name="fumador" id="flexRadioDefault2" checked value="0">
                  <label class="form-check-label" for="flexRadioDefault2">
                    NO
                  </label>
              </div>
                
                <div id="flexSwitchCheckCheckedFeedback" class="invalid-feedback">
                  El Campo es obligatorio
                </div>

              </div>
         </div> 

         <!-- end campo para fumadores -->

    </div>
      <!-- end4ta fila -->

        <!--5 fila-->
        <div class="form-row">
   
          <div class="form-group col-md-12">
          <label for="descripcion">Descripción</label>
          <textarea class="form-control form-control-sm" name="descripcion" id="descripcion" rows="3"></textarea>
          </div>

       </div>
       
       <!--end 5 fila-->

  
</div>
    <div class="modal-footer">
          
        <div class="form-row float-right ">    
          <div class="form-group btn-group">
            <button name="submit" type="submit" class="btn btn-primary float-right submitAddPacienteBtn"><i class="fas fa-save">&nbsp;Guardar&nbsp;</i></button>
            <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
    </div>

</div>
                    </form>
</div>
</div>
<!--End Pacientes Modal -->

<!-- --------------------------------------------------------------------------------------------------------------------------------------- -->
<!--Edit Pacientes Modal -->
<div class="modal fade" id="editPacienteModal" tabindex="-1" aria-labelledby="editPacienteModal" aria-hidden="true">
  <div class="modal-dialog" style="max-width: 85%;">
    <form action="<?= base_url("Paciente/editPaciente")?>" method="post" class="needs-validation" novalidate id="editPacienteForm">
      <input type="text" name="rentaId" id="rentaId" hidden>
      <input type="text" name="FrecPago" id="FrecPago" hidden>
    <div class="modal-content">
          <div class="modal-header bg-warning payHeader">
            <h5 class="modal-title payViewModalHeader"> <i class="fa fa-user"></i>  Editar Paciente </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
      <div class="modal-body">
        <span class="float-right">(*) Campos requeridos</span><br>    

        <!--primera fila-->
        <div class="form-row">

        <div class="form-group col-md-3">
            <label for="editNombres" class="mr-2 col-form-label-sm">Nombres(*):&nbsp;</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                  <i class="fa fa-user"></i>
                </div>
              </div>
              <input type="text" class="form-control form-control-sm" autocomplete="off" name="editNombres" id="editNombres" placeholder="" required >
              <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Nombres es obligatorio</div>
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="editApellidos" class="mr-2 col-form-label-sm">Apellidos(*):&nbsp;</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                  <i class="fa fa-user"></i>
                </div>
              </div>
              <input type="text" class="form-control form-control-sm" autocomplete="off" name="editApellidos" id="editApellidos" placeholder="" required="" >
              <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Apellidos es obligatorio</div>
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="editCorreo" class="mr-2 col-form-label-sm">Correo(*):&nbsp;</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                <i class="fa fa-envelope" aria-hidden="true"></i>
             
                </div>
              </div>
              <input type="email" class="form-control form-control-sm" autocomplete="off" name="editCorreo" id="editCorreo" placeholder="" required="" >
              <div class="valid-feedback"><i class="fas fa-check"></i></div>
              <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   Elcampo Correo no tiene un formato válido</div>
            </div>
          </div>

          <div class="form-group col-md-3">
            <label for="editDireccion" class="mr-2 col-form-label-sm">Dirección(*):&nbsp;</label>
            <div class="input-group">
              <div class="input-group-prepend">
                <div class="input-group-text">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                </div>
              </div>
              <input type="text" class="form-control form-control-sm" autocomplete="off" name="editDireccion" id="editDireccion" placeholder="" required="" >
            </div>
          </div>

       
        </div>
        <!--end primera fila-->

       <!--segunda fila-->
       <div class="form-row">

          <div class="form-group col-md-3">
              <label for="editTelefono" class="mr-2 col-form-label-sm">Telefono(*):&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-phone"></i>
                  </div>
                </div>
                <input type="tel" class="form-control form-control-sm" autocomplete="off" name="editTelefono" id="editTelefono" placeholder="" required="" >
                <div class="valid-feedback"><i class="fas fa-check"></i></div>
                <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   El campo Telefono es obligatorio</div>
              </div>
          </div>

          <div class="form-group col-md-2">
              <label for="editEtnia" class="mr-2 col-form-label-sm">Etnia(*):&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-users"></i>
                  </div>
                </div>
                <select class="form-control dropdown form-control-sm" id="editEtnia" name="editEtnia">
              <option value="" selected="selected" disabled="disabled">-- Seleccione --</option>
              <optgroup label="White">
                <option value="White English">English</option>
                <option value="White Welsh">Welsh</option>
                <option value="White Scottish">Scottish</option>
                <option value="White Northern Irish">Northern Irish</option>
                <option value="White Irish">Irish</option>
                <option value="White Gypsy or Irish Traveller">Gypsy or Irish Traveller</option>
                <option value="White Other">Any other White background</option>
              </optgroup>
              <optgroup label="Mixed or Multiple ethnic groups">
                <option value="Mixed White and Black Caribbean">White and Black Caribbean</option>
                <option value="Mixed White and Black African">White and Black African</option>
                <option value="Mixed White Other">Any other Mixed or Multiple background</option>
              </optgroup>
              <optgroup label="Asian">
                <option value="Asian Indian">Indian</option>
                <option value="Asian Pakistani">Pakistani</option>
                <option value="Asian Bangladeshi">Bangladeshi</option>
                <option value="Asian Chinese">Chinese</option>
                <option value="Asian Other">Any other Asian background</option>
              </optgroup>
              <optgroup label="Black">
                <option value="Black African">African</option>
                <option value="Black African American">African American</option>
                <option value="Black Caribbean">Caribbean</option>
                <option value="Black Other">Any other Black background</option>
              </optgroup>
              <optgroup label="Other ethnic groups">
                <option value="Arab">Arab</option>
                <option value="Hispanic">Hispanic</option>
                <option value="Latino">Latino</option>
                <option value="Native American">Native American</option>
                <option value="Pacific Islander">Pacific Islander</option>
                <option value="Other">Any other ethnic group</option>
              </optgroup>
            </select>

               <div id="etniaFeedback" class="invalid-feedback">
                  El Campo Etnia es obligatorio
                </div>


              </div>
          </div>

            <div class="form-group col-md-2">
                <label for="editRaza" class="mr-2 col-form-label-sm">Raza(*):&nbsp;</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <div class="input-group-text">
                    <i class="fa fa-users"></i>
                
                    </div>
                  </div>
                  <select name="editRaza" id="editRaza" class="form-control form-control-sm">
                  <option value="">Seleccione la raza…</option>
                    <option value="American Indian or Alaska Native">American Indian or Alaska Native</option>
                    <option value="Asian">Asian</option>
                    <option value="Black or African American">Black or African American</option>
                    <option value="Middle Eastern or North African">Middle Eastern or North African</option>
                    <option value="Native Hawaiian or other Pacific Islander">Native Hawaiian or other Pacific Islander</option>
                    <option value="White">White</option>
                    <option value="Some other race">Some other race</option> 

                  </select>
                </div>
              </div>

                <div class="form-group col-md-3">
                  <label for="Editsexo" class="mr-2 col-form-label-sm">Sexo(*):&nbsp;</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">
                      <i class="fa fa-gender"></i>
                      <i class="fa fa-venus-mars"></i>
                      
                    </div>
                    </div>
                    
                    <select name="Editsexo" id="Editsexo" class="form-control form-control-sm">
                    <option value="">Seleccione el género…</option>
                      <option value="f">Femenino</option>
                      <option value="m">Masculino</option>
                      <option value="n">No-Binario</option>
                      <option value="o">Otro</option>
                    </select>
                  </div>
                </div>

                <div class="form-group col-md-2">
                  <label for="editEdad" class="mr-2 col-form-label-sm">Edad(*):&nbsp;</label>
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">
                      <i class="fa fa-calendar" aria-hidden="true"></i>
                    </div>
                    </div>
                    <input type="number" class="form-control form-control-sm" autocomplete="off" name="editEdad" id="editEdad" placeholder="" required="" >
                    <div class="valid-feedback"><i class="fas fa-check"></i></div>
                    <div class="invalid-feedback"><i class="fas fa-exclamation-triangle"></i>   El campo Edad no tiene un formtato valido</div>
                  </div>
                </div>


</div>
<!-- </div> -->
<!--end segunda fila-->

      <!--tercera fila enfermedades-->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="editEnfermedades" class="mr-2 col-form-label-sm">Diagnosticos(*):&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                 <i class="fas fa-comment-medical"></i>
                </div>
               </div>
                <select class="form-select form-select-sm editEnfermedades" id="editEnfermedades" name="editEnfermedades[]" multiple="multiple" style="width: 75%">
                    <option value="" selected="selected" disabled="disabled">-- Seleccione --</option>
                    <?php foreach($enfermedades as $e):?>
                    <option value="<?= $e['enfermedadesId'];?>"><?php echo $e['diagnostico'];?></option>
                    <?php endforeach ?>
                </select>
                
                <div id="editEnfermedadesFeedback" class="invalid-feedback">
                  El Campo Enfermedades es obligatorio
                </div>

              </div>
         </div> 
         
     

      <div class="form-group col-md-4">
              <label for="editReferidoPor" class="mr-2 col-form-label-sm">Referido por:&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-folder-open"></i>
                </div>
               </div>
               <input type="text" class="form-control form-control-sm" autocomplete="off" name="editReferidoPor" id="editReferidoPor" placeholder="" required="" >
              </div>
         </div> 

         <div class="form-group col-md-4">
              <label for="editFecha" class="mr-2 col-form-label-sm">Fecha(*):&nbsp;</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <div class="input-group-text">
                  <i class="fa fa-calendar"></i>
                </div>
               </div>
               <input type="date" class="form-control form-control-sm" autocomplete="off" name="editFecha" id="editFecha" placeholder="" required="">
              </div>
         </div> 
      </div>
      

        <!--cuarta fila-->
        <div class="form-row">
   
          <div class="form-group col-md-12">
          <label for="editDescripcion">Descripción</label>
          <textarea class="form-control form-control-sm" name="v" id="editDescripcion" rows="3"></textarea>
          </div>

       </div>
       
       <!--end cuarta fila-->

  
</div>
    <div class="modal-footer">
          
        <div class="form-row float-right ">    
          <div class="form-group btn-group">
            <button name="submit" type="submit" class="btn btn-primary float-right editPacienteBtn"><i class="fas fa-save">&nbsp;Guardar&nbsp;</i></button>
            <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
    </div>

</div>
                    </form>
</div>
</div>
<!-- --------------------------------------------------------------------------------------------------------------------------------------- -->




<!--Show Pacientes  Modal -->
<div class="modal fade" id="showPacienteModal" tabindex="-1" aria-labelledby="showPacienteModal" aria-hidden="true">
  <div class="modal-dialog" style="max-width: 85%;">
    <!-- <form action="<?//= base_url("Paciente/showPaciente")?>" method="post" class="needs-validation" novalidate id="showPAcienteForm"> -->
      <input type="text" name="rentaId" id="rentaId" hidden>
      <input type="text" name="FrecPago" id="FrecPago" hidden>
    <div class="modal-content">
          <div class="modal-header bg-primary payHeader">
            <h5 class="modal-title payViewModalHeader"> <i class="fa fa-user"></i>  Datos del Paciente </h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
      <div class="modal-body">
        <!-- <span class="float-right">(*) Campos requeridos</span><br>     -->

        <!--primera fila-->
        <div class="form-row">

        <div class="form-group col-md-3">
            <label for="nombres" class="mr-2 col-form-label-sm">Nombres(*):&nbsp;</label>
            <div class="input-group">
              
              <span id="nombresSpan"></span> 
              
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="apellidos" class="mr-2 col-form-label-sm">Apellidos(*):&nbsp;</label>
            <div class="input-group">
            
              <span id="apellidosSpan"></span> 
            </div>
        </div>

        <div class="form-group col-md-3">
            <label for="correo" class="mr-2 col-form-label-sm">Correo(*):&nbsp;</label>
            <div class="input-group">
              
              <span id="correoSpan"></span> 
            </div>
          </div>

          <div class="form-group col-md-3">
            <label for="direccion" class="mr-2 col-form-label-sm">Dirección(*):&nbsp;</label>
            <div class="input-group">
              <span id="direccionSpan"></span> 
            </div>
          </div>

       
        </div>
        <!--end primera fila-->

       <!--segunda fila-->
       <div class="form-row">

          <div class="form-group col-md-3">
              <label for="telefono" class="mr-2 col-form-label-sm">Telefono(*):&nbsp;</label>
              <div class="input-group">
                <span id="telefonoSpan"></span> 
              </div>
          </div>

          <div class="form-group col-md-2">
              <label for="etnia" class="mr-2 col-form-label-sm">Etnia(*):&nbsp;</label>
              <div class="input-group">
                 <span id="etniaSpan"></span> 
                </div>
               </div>

            <div class="form-group col-md-2">
                <label for="raza" class="mr-2 col-form-label-sm">Raza(*):&nbsp;</label>
                <div class="input-group">
                   <span id="razaSpan"></span> 
                </div>
              </div>

                <div class="form-group col-md-3">
                  <label for="sexo" class="mr-2 col-form-label-sm">Sexo(*):&nbsp;</label>
                  <div class="input-group">
                    <span id="sexoSpan"></span> 
                  </div>
                </div>

                <div class="form-group col-md-2">
                  <label for="edad" class="mr-2 col-form-label-sm">Edad(*):&nbsp;</label>
                  <div class="input-group">
                    <span id="edadSpan"></span> 
                  </div>
                </div>


</div>
<!-- </div> -->
<!--end segunda fila-->

      <!--tercera fila enfermedades-->
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="diagnosticosSpan" class="mr-2 col-form-label-sm">Diagnosticos(*):&nbsp;</label>
              <div class="input-group">
                   <span id="diagnosticosSpan"></span>
              </div>
         </div> 

         <div class="form-group col-md-3">
            <label for="diagnosticosSpan" class="mr-2 col-form-label-sm">Fumador:&nbsp;</label>
              <div class="input-group">
                   <span id="fumadorSpan"></span>
              </div>
         </div> 
     

      <div class="form-group col-md-3">
              <label for="referidoPor" class="mr-2 col-form-label-sm">Referido por:&nbsp;</label>
              <div class="input-group">
                 <span id="referidoPorSpan"></span> 
              </div>
         </div> 

         <div class="form-group col-md-2">
              <label for="fecha" class="mr-2 col-form-label-sm">Fecha(*):&nbsp;</label>
              <div class="input-group">
              <span id="fechaSpan"></span> 
              </div>
         </div> 
      </div>
      

        <!--cuarta fila-->
        <div class="form-row">
   
          <div class="form-group col-md-12">
               <label for="descripcion">Descripción</label>
               <div class="input-group">
                <span id="descripcionSpan"></span> 
                </div>

       </div>
       
       <!--end cuarta fila-->

  
</div>
    <div class="modal-footer">
          
        <div class="form-row float-right ">    
          <div class="form-group btn-group">
           <button type="button" class="btn btn-outline-danger" data-dismiss="modal">Cerrar</button>
          </div>
        </div>
    </div>

</div>
</div>
<!-- end Show Pacientes  Modal -->


<!-- pay view Modal -->


<!-- /.modal-content -->
</div>
<!-- /.modal-dialog -->
</div>
<!-- end pay view Modal -->

<div class="content-wrapper">

  <section class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">

      
        <div class="col-sm-4">
        
        </div>
        <div class="col-sm-4">
         
        <!-- <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>¡Santo guacamole!</strong> Debes verificar algunos de los campos a continuación.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div> -->


      
        </div>

        
        <div class="col-sm-4">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item active">Pacientes</li>
          </ol>
        </div>
      </div>
    </div><!-- /.container-fluid -->
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Pacientes</h3>
              <!-- <div class="btn btn-success me-2" id="addPacienteBtn"><i class="fa fa-user"></i>  Nuevo Paciente</div> -->
              <!-- <div class="btn btn-primary float-right addUserBtn" title="Agregar Usuario" data-toggle="modal" data-target="#addUserModal"><i class="fas fa-plus"></i>Nuevo Usuario</div> -->
            </div>
            <!-- /.card-header -->
            <div class="card-body">
            <!-- <div class="btn btn-success me-2" id="addPacienteBtn"><i class="fa fa-user"></i>  Nuevo Paciente</div> -->
              <table id="prueba" class="nowrap display table table-striped table-hover table-sm float-rigth rentas" cellspacing="0" width="100%">
               <thead>
                <tr>
                  <th>Nombres</th>
                  <th>Apellidos</th>
                  <th>Correo</th>
                  <th>Telefono</th>
                  <th>Direccion</th>
                  <!-- <th>fechaPago</th>-->
                  <th>Opciones</th> 
                </tr>
              </thead> 
              <tbody>
                <?php foreach ($pacientes as $p): ?>
                  <tr>
                    <td><?= $p['Nombres'] ?></td>
                    <td><?= $p['Apellidos'] ?></td>
                    <td><?= $p['Correo'] ?></td>
                    <td><?= $p['telefono'] ?></td>
                    <td><?= $p['direccion'] ?></td>
                   
                    <td>
                      <div class="btn-group pacienteId" role="group" aria-label="" data-attr="<?= $p['pacienteId'] ?>" data-paciente="<?= $p['Nombres'] ?>">
                                          
                      <button type="button" title="Detalles del paciente" class="btn btn-primary viewPacienteDataBtn btn-sm"><i class="fas fa-search"></i></button>
                      <!-- <a class="btn btn-warning" href="<?//= base_url('Renta/rentaEdit/'.$p['pacienteId']) ?>"><i class="fas fa-edit"></i></a> -->
                      <button id="editPacienteDataBtn" type="button" name="editPacienteDataBtn" title="Modificar datos del paciente" class="btn btn-warning"><i class="fas fa-edit"></i></button>
                      <button type="button" onclick="terminarRenta(<?= $p['pacienteId'] ?>,'<?= $p['pacienteId'] ?>')" title="Eliminar PAciente" class="btn btn-danger btn-sm deleteUserDataBtn "><i class="fas fa-trash"></i></button></div>
                    </td>
                  </tr>
                <?php endforeach ?>
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->

        
        <!-- /.card -->
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container-fluid -->
  
</section>

</div>

<!-- <script src="<?php echo base_url()?>plugins/jquery/jquery.min.js"></script> 
 <script src="<?php echo base_url()?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script> -->
 <script src="<?php echo base_url()?>plugins/jquery/jquery.min.js"></script>
 <script src="<?php echo base_url()?>plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.10/jquery.mask.js"></script>

 <!-- datatables -->
 <!-- <link rel="stylesheet" href="<?//= base_url()?>datatables/DataTables-1.10.25/css/jquery.dataTables.min.css" />
 <link rel="stylesheet" href="<?//= base_url()?>datatables/DataTables-1.10.25/css/buttons.dataTables.min.css"/>  -->
<!--
<script src="<?//= base_url()?>/datatables/JSZip-2.5.0/jszip.min.js"></script>
<script src="<?//= base_url()?>/datatables/pdfmake-0.1.36/pdfmake.min.js"></script>
<script src="<?//= base_url()?>/datatables/pdfmake-0.1.36/vfs_fonts.js"></script>
<script src="<?//= base_url()?>/datatables/DataTables-1.10.25/js/jquery.dataTables.min.js"></script>
<script src="<?//= base_url()?>/datatables/Buttons-1.7.1/js/dataTables.buttons.min.js"></script>
<script src="<?//= base_url()?>/datatables/Buttons-1.7.1/js/buttons.html5.min.js"></script>
<script src="<?//= base_url()?>/datatables/Buttons-1.7.1/js/buttons.print.min.js"></script>
<script src="<?//= base_url()?>/datatables/DataTables-1.10.25/js/dataTables.colVis.min.js"></script> -->
<!-- //end datatables -->
<!--nuevo datatable-->
<link href="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.13.4/b-2.3.6/b-colvis-2.3.6/b-html5-2.3.6/b-print-2.3.6/r-2.4.1/sb-1.4.2/datatables.min.css" rel="stylesheet"/>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/v/bs4/jszip-2.5.0/dt-1.13.4/b-2.3.6/b-colvis-2.3.6/b-html5-2.3.6/b-print-2.3.6/r-2.4.1/sb-1.4.2/datatables.min.js"></script>
<!--end nuevo datatable-->
<!-- ALERTIFY -->
<!-- JavaScript -->
<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>

<!-- CSS -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/alertify.min.css"/>
<!-- Default theme -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/default.min.css"/>
<!-- Semantic UI theme -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/semantic.min.css"/>
<!-- Bootstrap theme -->
<link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/css/themes/bootstrap.min.css"/>
<!-- END ALERTIFY -->

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>




<script>
  //script para validacion de formularios
(() => {
  'use strict'

  // Fetch all the forms we want to apply custom Bootstrap validation styles to
  const forms = document.querySelectorAll('.needs-validation')

  // Loop over them and prevent submission
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }

      form.classList.add('was-validated')
    }, false)
  })
})()
</script>
<!-- //end script para validacion de formularios -->

<script language="javascript">

  function obtenerInfoRenta(rentaId){
    $('#payViewModal').modal('show');
    $('#serviciosAsociadosPayModal').html('');
   // $('#monto').val(mensualidad).attr('readOnly',true);

    var historialPago = document.getElementById("btnHistorialPagos");
    historialPago.href = '<?= base_url('Renta/rentasListPagos/')?>'+rentaId;
    var frecuenciaPago = 0;
    
    var totalServiciosAsociados=0;
    $.ajax({
      type:"POST",
      data:{'rentaId':rentaId},
      url:'<?= base_url('Renta/getRentsDetails')?>',
      success:function(response){
        $.each(response.rentServices, function (key, value) {
            // $('#serviciosAsociados').html('');
          $('#serviciosAsociadosPayModal').append(value.servicio+'(+ $'+value.precio+'),');
          totalServiciosAsociados=parseFloat(totalServiciosAsociados)+parseFloat(value.precio) ;
        }); 
        $.each(response.rentDetails, function (key, value) {
          $('#monto').val(value.mensualidad);
          $('#codFormasPagosId').val(value.mensualidad);
          // $('#fechaPago_PayViewModal').val(value.fechaPago);
          // $('#fechaPago_PayViewModal').val(response.fechaUltimoPago);
          var motoRentaMasServicios=parseFloat(value.mensualidad)+parseFloat(totalServiciosAsociados);
          $('#montoRealTotal').val(motoRentaMasServicios);
          
          $('#rentaId').val(rentaId);
          $('#FrecPago').val(value.FrecPago);

          if(value.FrecPago==0){
            frecuenciaPago = 'Semanal';
          }
          if(value.FrecPago==1){
            frecuenciaPago = 'Mensual';
          }
          if(value.FrecPago==2){
            frecuenciaPago = 'Diario';
          }
          
          $('.payViewModalHeader').html('<h4>+Agregar pago ||Edificio:'+value.edificio+'||Apto:'+value.apto+'||Inquilino:'+value.inquilino+'|| Pago:'+frecuenciaPago+'</h4>');

        }); 

        $.each(response.fechaUltimoPago, function (key, value) {
          $('#fechaPago_PayViewModal').val(value.fechaPagoReal);
        });
      }
    });
  }
  
  function obtenerActualizarRenta(rentaId){
    $('#editRentaModal').modal('show');
    //$('#monto').val(mensualidad).attr('readOnly',true);

    var frecuenciaPago = 0;
    var totalServiciosAsociados=0;

    $.ajax({
      type:"POST",
      data:{'rentaId':rentaId},
      url:'<?= base_url('Renta/getRentsDetails')?>',
      success:function(response){
        alertify.success("OK");
      }
    });
  }

  function terminarRenta(id) {
    alertify.confirm('Terminar Renta', 'Esta de acuerdo en terminar esta renta ?,se guardará un histórico de los pagos realizados y el apartamento volverá a estar disponible',
     function(){ 
          $.ajax({
            method:"POST",
            url:'<?= base_url('Renta/terminarRenta')?>',
            data:{'rentaId':id},
            success:function(response){ 
              alertify.success(response.status);
              $(location).attr('href',"<?= base_url('Renta/rentasList')?>");
                         }
          });
      }, 
      function(){ alertify.error('Cancelado')});
  }
  

  $(document).ready(function () {
    // if ('<?//= $mensaje ?>' != "") {
    //   window.open("<?//= base_url('Renta/getReportePago/'.$mensaje)?>", "_blank");
    //   window.focus();
    //   alertify.success("Renta Agregada con Éxito");
    // }

$('#telefono').mask('(000) 000-0000');
$('#enfermedades').select2({
  dropdownParent: $('#addPacienteModal')
  //width: 'resolve' // need to override the changed default
});
$('#editEnfermedades').select2({
  dropdownParent: $('#editPacienteModal')
 // width: 'resolve' // need to override the changed default
});

 $(document).on('click','#addPacienteBtn',function(){
  	
  $("#addPAcienteForm")[0].reset();//reseteando los campos del form antes de abrir el modal
  $('#addPacienteModal').modal('show');
 });

 

  $('#prueba').DataTable({
    "responsive":true,
    // dom: 'Bfrtip',
    // dom: 'Blrtip',
    dom: '<"top"Bf>rt<"bottom"lpi><"clear">',
        buttons: [
            // 'copy', 'csv', 'excel', 'pdf', 'print'
            {
            className:'btn btn-success mx-auto',
            text: '<i class="fas fa-plus"></i>Nuevo',
            action: function ( e, dt, node, config ) {
              $('#addPacienteModal').modal('show');
              $('#addPacienteModal').find('span').text('');//limpiando los carteles de erroes al levantar el modal
              $('#enfermedades').select2();//haciendo esto para quepinte el select de las enfermedades sino no lo muestra ,incompatibilidad datatable y select2
            }
          }
            ,
          {
					extend:'excelHtml5',
					footer:true,//para que imprima el foot
					text:'<i class="fas fa-file-excel"></i>Excel',
					titleAttr:'Exportar a Excel',
					// className:'btn btn-success',
					exportOptions: {
						columns: [ 0,1,2,3,4 ]
									},
					excelStyles:{
						template:'header_blue' 
									},
					title:'Usuarios' ,
					filename:'Usuarios',
				 
				 },
         
         {
						extend:'print',
						footer:true,
						text:'<i class="fas fa-print"></i>Imprimir',
						titleAttr:'Imprimir',
						className:'btn btn-warning',
						exportOptions: {
							columns: [ 0, 1 ]
						},
						title:'Usuarios del Sistema' ,
						
						
						customize: function ( win ) {
							$(win.document.body)
								.css( 'font-size', '10pt' );
							
		
							$(win.document.body).find( 'table' )
								.addClass( 'compact' ).css( 'font-size', 'inherit' );

							$(win.document.body).find( 'h1' ) .css( 'font-size', '10pt' ).css('text-align','center');
							
						}	


         }
        
        ]   
  
  });


$("#addPAcienteForm").on('submit','.submitAddPacienteBtn',function (event ) {
event.preventDefault();
$.ajax({
  url:"<?php echo base_url("Paciente/addPaciente")?>",
  method:"POST",
  data:$(this).serialize(),
  dataType:"JSON",
  beforeSend:function(){
    $('addPacienteBtn').val('Espere..');
    $('addPacienteBtn').attr('disabled','disabled');
  },
  success:function(data){

   if(data.status=='1')
   {
    $('addPacienteBtn').val('Guardar');
    $('addPacienteBtn').attr('disabled',true);
   // $('#prueba').DataTable().ajax.reload();

    alertify.set('notifier','position','top-center');
    alertify.success(response.msg);
   }
   

    $('#message').html(data.msg);

     setTimeout(function(){
      $('#message').html('');
     },5000);
     
  }
})
});





$(document).on('click','.viewPacienteDataBtn', function () {
  var pacienteId=$(this).closest('.pacienteId').attr('data-attr');
  

    //llamada ajax para mostrar los servicios asociados
  $.ajax({
    method: "post",
    url:'<?= base_url('Paciente/getPacienteDetails')?>',
    data: {'pacienteId':pacienteId},
    success: function (response) {
     //limpiando el span de enfermedades
     $('#diagnosticosSpan').html("");

      $('#nombresSpan').html(" "+response.pacienteDetails[0].Nombres);
      $('#apellidosSpan').html(" "+response.pacienteDetails[0].Apellidos);
      $('#correoSpan').html(" "+response.pacienteDetails[0].Correo);
      $('#telefonoSpan').html(" "+response.pacienteDetails[0].telefono);
      $('#direccionSpan').html(" "+response.pacienteDetails[0].direccion);
      $('#etniaSpan').html(" "+response.pacienteDetails[0].etnia);
      $('#fechaSpan').html(" "+response.pacienteDetails[0].fechaRegistro);
      $('#razaSpan').html(" "+response.pacienteDetails[0].raza);
      $('#referidoPorSpan').html(" "+response.pacienteDetails[0].referidoPor);
      if(response.pacienteDetails[0].fumador==1)
      {
         $('#fumadorSpan').html(" SI");
      }
      else{
        $('#fumadorSpan').html(" NO");
      }
     

      if(response.pacienteDetails[0].sexo=='f'){ $('#sexoSpan').html("Femenino");}else {$('#sexoSpan').html("Masculino");}
     
      $('#edadSpan').html(" "+response.pacienteDetails[0].edad);
      $('#fechaRegistroSpan').html(" "+response.pacienteDetails[0].fechaRegistro);
      $('#descripcionSpan').html(" "+response.pacienteDetails[0].descripcion);

      $.each(response.pacientesEnfermedades, function (key, value) { 
        $('#diagnosticosSpan').append(value.diagnostico+",");

      });

      $('#showPacienteModal').modal('show');

    }
  });


});
// --------------------EDITAR PACIENTE-------------------------------------------------------------------------------------
$(document).on('click','#editPacienteDataBtn', function () {
  var pacienteId=$(this).closest('.pacienteId').attr('data-attr');
  
  
    //llamada ajax para mostrar los servicios asociados
  $.ajax({
    method: "post",
    url:'<?= base_url('Paciente/getPacienteDetails')?>',
    data: {'pacienteId':pacienteId},
    success: function (response) {
     
      $('#editNombres').val(" "+response.pacienteDetails[0].Nombres);
      $('#editApellidos').val(" "+response.pacienteDetails[0].Apellidos);
      $('#editCorreo').val(" "+response.pacienteDetails[0].Correo);
      $('#editTelefono').val(" "+response.pacienteDetails[0].telefono);
      $('#editDireccion').val(" "+response.pacienteDetails[0].direccion);

      $('#editEtnia').html(" "+response.pacienteDetails[0].etnia);

      $('#editFecha').val(" "+response.pacienteDetails[0].fechaRegistro);

      $('#razaSpan').html(" "+response.pacienteDetails[0].raza);

      $('#editReferidoPor').val(" "+response.pacienteDetails[0].referidoPor);

      if(response.pacienteDetails[0].sexo=='f'){ $('#sexoSpan').html("Femenino");}else {$('#sexoSpan').html("Masculino");}
     
      $('#editEdad').val(parseInt(response.pacienteDetails[0].edad));
      //$('#editFechaRegistro').val(" "+response.pacienteDetails[0].fechaRegistro);
      $('#editDescripcion').val(" "+response.pacienteDetails[0].descripcion);

      $.each(response.pacientesEnfermedades, function (key, value) { 
        $('#diagnosticosSpan').append(value.diagnostico+",");

      });

      $('#editPacienteModal').modal('show');

    }
  });


});
// -------------------END EDITAR PACIENTE--------------------------------------------------------------------------------------



$(document).on('change','#codPenalizacionesId', function () {
  var penalizacion=$("#codPenalizacionesId option:selected").text()[0];
  var montoRentaMasServicios=$('#montoRealTotal').val();
  var montoTotalReal=(montoRentaMasServicios*(penalizacion/100))+parseFloat(montoRentaMasServicios);
  
  $('#montoRealTotal').val(montoTotalReal);
  
  
});


})




</script>

<?= $this->endSection()?>





