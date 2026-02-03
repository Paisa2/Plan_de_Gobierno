<!-- Contact / Registro de Personas Start -->
<section class="contact-section fix section-padding pt-5 bg-light">
    <div class="container">
        <div class="contact-wrapper">
            <div class="row justify-content-center">

                <!-- Mapa -->
                <div class="col-lg-6 mb-4">
                    <div class="map-items shadow rounded" style="position: relative; z-index: 1;">
                        <div id="map" style="width: 100%; height: 500px; border-radius: 8px;"></div>
                    </div>
                </div>

                <!-- Formulario -->
                <div class="col-lg-6">
                    <div class="contact-content bg-white shadow rounded p-4 text-dark">
                        <div class="section-title text-center mb-4">
                            <h2 class=" fadeInUp text-danger">Formulario de Registro</h2>
                            <p class=" fadeInUp" data--delay=".2s">Llena tus datos correctamente</p>
                        </div>

                        <form id="registro-form" class="contact-form-items">
                            @csrf
                            <div class="row g-3">

                                <div class="col-lg-6">
                                    <label for="ci">C.I. <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control placeholder-gray" name="ci" id="ci" placeholder="Número de C.I" >
                                </div>

                                <div class="col-lg-6">
                                    <label for="nombre_completo">Nombre Completo <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control placeholder-gray" name="nombre_completo" id="nombre_completo" placeholder="Tu nombre completo" oninput="this.value=this.value.toUpperCase()">
                                </div>

                                <div class="col-lg-6">
                                    <label for="celular">Celular <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control placeholder-gray" name="celular" id="celular" placeholder="Número de celular">
                                </div>

                                <div class="col-lg-6">
                                    <label for="ocupacion">Ocupación <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control placeholder-gray" name="ocupacion" id="ocupacion" placeholder="Ocupación" oninput="this.value=this.value.toUpperCase()">
                                </div>

                                <div class="col-lg-6">
                                    <label for="fecha_nacimiento">Fecha de nacimiento <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control placeholder-gray" name="fecha_nacimiento" id="fecha_nacimiento"  >
                                </div>

                                <div class="col-lg-6">
                                    <label for="personas_en_casa">Personas en Casa<span class="text-danger">*</span></label>
                                    <input type="number" class="form-control placeholder-gray" name="personas_en_casa" id="personas_en_casa" placeholder="Número de personas" >
                                </div>

                               <div class="col-lg-6">
    <label for="distrito">Distrito <span class="text-danger">*</span></label>
    <select class="form-select " id="distrito" name="distrito" >
        <option value="">Selecciona tu distrito</option>
        <option value="A">A</option>
        <option value="B">B</option>
        <option value="C">C</option>
        <option value="D">D</option>
        <option value="E">E</option>
    </select>
    <div class="invalid-feedback"></div>
</div>

<div class="col-lg-6" id="otb-container" style="display:none;">
    <label for="otb">OTB <span class="text-danger">*</span></label>
    <select class="form-select text-dark" id="otb" name="otb">
        <option value="">Selecciona OTB</option>
    </select>
    <div class="invalid-feedback"></div>
</div>
                                <div class="col-12">
    <label for="recinto">Recinto <span class="text-danger">*</span></label>
    <select class="form-select text-dark" name="recinto" id="recinto">
        <option value="">Selecciona un recinto</option>
        <option value="Recinto 1">Recinto 1</option>
        <option value="Recinto 2">Recinto 2</option>
        <option value="Recinto 3">Recinto 3</option>
        <option value="Recinto 4">Recinto 4</option>
        <option value="Recinto 5">Recinto 5</option>
    </select>
    <div class="invalid-feedback"></div>
</div>

                                  <b class="text-warning fw-bold ">Seleccione la ubicacion de su domicilio en el mapa</b>
                                <div class="col-12">
                                    <label for="referencia">Referencia del Domicilio <span class="text-danger">*</span></label>
                                    <textarea class="form-control placeholder-gray" name="referencia" id="referencia" placeholder="Calle, barrio, referencias" oninput="this.value=this.value.toUpperCase()"></textarea>
                                    <div class="invalid-feedback"></div>
                                </div>

                                <div class="col-lg-6 d-none">
                                    <label for="latitud">Latitud<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control placeholder-gray" name="latitud" id="latitud" readonly >
                                </div>

                                <div class="col-lg-6 d-none">
                                    <label for="longitud">Longitud<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control placeholder-gray" name="longitud" id="longitud" readonly >
                                </div>

                                <div class="col-12 mt-3 text-center">
                                    <button type="submit" class="theme-btn px-5">Enviar Registro</button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>


<script src="{{asset('assets/js/formulario/mapa.js')}}"></script>






