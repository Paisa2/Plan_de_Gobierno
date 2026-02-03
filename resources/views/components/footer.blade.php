 <!-- Footer Section Start -->
    <footer class="footer-section bg-white-gray text-dark fix">
      <div class="container">
        <div class="footer-widgets-wrapper">
          <div class="row justify-content-between">
            <div class="col-xl-4 col-lg-4 col-md-6 fadeInUp" data--delay=".2s">
              <div class="single-footer-widget">
                <div class="widget-head">
                  <a href="/">
                    <img
                      src="{{ asset('assets/img/marcas/logo.png')}}"
                      alt="img"
                      style="width: 200px"
                    />
                  </a>
                </div>
                <div class="footer-content">
                  <p class="text-danger fw-bold">AVANZAR ES EL CAMINO</p>
                  <div class="social-icon d-flex align-items-center">
                    <a
                      href="https://www.facebook.com/share/1CrFmQ7K4S/?mibextid=wwXIfr"
                      ><i class="fab fa-facebook-f"></i
                    ></a>
                    <a href="#"><i class="fab fa-tiktok"></i></a>
                  </div>
                </div>
              </div>
            </div>
            <div
              class="col-xl-4 col-lg-5 col-md-6 ps-lg-3 fadeInUp"
              data--delay=".4s"
            >
              <div class="single-footer-widget">
                <div class="widget-head">
                  <h3 class="text-danger">Enlaces rapidos</h3>
                </div>
                <ul class="list-items text-dark">
                  <li>
                    <a href="#inicio" class="text-dark"> Inicio </a>
                  </li>
                  <li>
                    <a href="#plan_gobierno" class="text-dark">
                      Plan de Gobierno
                    </a>
                  </li>
                  <li>
                    <a href="#propuestas" class="text-dark"> Propuestas</a>
                  </li>
                  <li>
                    <a href="#obras" class="text-dark"> Obras </a>
                  </li>
                  <li>
                    <a href="#ubicaciones" class="text-dark"> Ubicaciones </a>
                  </li>
                  <li>
                    <a href="contact.html" class="text-dark"> Noticias </a>
                  </li>
                </ul>
              </div>
            </div>
            <div
              class="col-xl-3 col-lg-4 col-md-6 ps-lg-5 fadeInUp d-none"
              data--delay=".6s"
            >
              <div class="single-footer-widget">
                <div class="widget-head">
                  <h3>Office</h3>
                </div>
                <div class="footer-content">
                  <p>4517 Washington. Manchester, Kentucky 39495</p>
                  <div class="contact-text">
                    <h4 class="pb-3">
                      <a href="tel:6035550123">(603) 555-0123</a>
                    </h4>
                    <h5>
                      <a href="mailto:info@example.com">info@example.com</a>
                    </h5>
                  </div>
                </div>
              </div>
            </div>
            <div
              class="col-xl-3 col-lg-4 col-md-6 ps-lg-3 fadeInUp d-none"
              data--delay=".8s"
            >
              <div class="single-footer-widget">
                <div class="widget-head">
                  <h3>Subscribe to our newsletter</h3>
                </div>
                <div class="footer-content">
                  <div class="footer-input">
                    <input
                      type="email"
                      id="email"
                      placeholder="Enter your email"
                    />
                    <button class="newsletter-btn" type="submit">
                      <i class="fa-sharp fa-light fa-paper-plane"></i>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="footer-bottom">
          <div class="footer-bottom-wrapper">
            <p class="fadeInUp text-dark" data--delay=".3s">Copyright @ 2026</p>
            <p class="fadeInUp text-dark" data--delay=".5s"></p>
          </div>
        </div>
      </div>
    </footer>

    <!--<< All JS Plugins >>-->
    <script src="assets/js/jquery-3.7.1.min.js"></script>
    <!--<< Viewport Js >>-->
    <script src="assets/js/viewport.jquery.js"></script>
    <!--<< Bootstrap Js >>-->
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <!--<< Nice Select Js >>-->
    <script src="assets/js/jquery.nice-select.min.js"></script>
    <!--<< Waypoints Js >>-->
    <script src="assets/js/jquery.waypoints.js"></script>
    <!--<< Counterup Js >>-->
    <script src="assets/js/jquery.counterup.min.js"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="assets/js/swiper-bundle.min.js"></script>
    <!--<< MeanMenu Js >>-->
    <script src="assets/js/jquery.meanmenu.min.js"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="assets/js/jquery.magnific-popup.min.js"></script>
    <!--<<  Animation Js >>-->
    <script src="assets/js/.min.js"></script>
    <!--<< Main.js >>-->
    <script src="assets/js/main.js"></script>

<!-- Tom Select CSS y JS -->
<link href="https://cdn.jsdelivr.net/npm/tom-select/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/tom-select/dist/js/tom-select.complete.min.js"></script>

    @yield('scripts')
    <script>
      function cambiarMapa(boton, url) {
        const mapa = document.getElementById("mapaCampania");
        const contenedor = mapa.parentElement;

        // =========================
        // Crear loader (si no existe)
        // =========================
        let loader = contenedor.querySelector(".map-loader");

        if (!loader) {
          loader = document.createElement("div");
          loader.className = "map-loader";

          loader.innerHTML = `
        <div style="text-align:center;font-weight:600;font-size:14px">
          <div style="
            width:36px;
            height:36px;
            border:4px solid #f3bcbc;
            border-top:4px solid #dc3545;
            border-radius:50%;
            animation: spin 1s linear infinite;
            margin:0 auto 10px;">
          </div>
          Cargando mapa…
        </div>
      `;

          Object.assign(loader.style, {
            position: "absolute",
            inset: "0",
            background: "rgba(255,255,255,0.95)",
            display: "flex",
            alignItems: "center",
            justifyContent: "center",
            zIndex: "10",
            transition: "opacity .3s ease",
          });

          contenedor.style.position = "relative";
          contenedor.appendChild(loader);
        }

        loader.style.opacity = "1";
        loader.style.display = "flex";

        // =========================
        // Cambiar mapa
        // =========================
        mapa.src = url;

        // Cuando el mapa termine de cargar
        mapa.onload = () => {
          loader.style.opacity = "0";
          setTimeout(() => {
            loader.style.display = "none";
          }, 300);
        };

        // =========================
        // Botones
        // =========================
        document.querySelectorAll(".btn-mapa").forEach((btn) => {
          btn.classList.remove("bg-danger", "text-white");
          btn.classList.add("btn-outline-danger");
        });

        boton.classList.remove("btn-outline-danger");
        boton.classList.add("bg-danger", "text-white");
      }

      // =========================
      // Spinner animation (JS)
      // =========================
      document.addEventListener("DOMContentLoaded", () => {
        const style = document.createElement("style");
        style.innerHTML = `
      @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
      }
    `;
        document.head.appendChild(style);

        // Activar primer botón
        const primerBoton = document.querySelector(".btn-mapa");
        if (primerBoton) {
          primerBoton.click();
        }
      });
    </script>
    <!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function () {

    function limpiarError(campo) {
        campo.removeClass('is-invalid');
        campo.next('.invalid-feedback').remove();
    }

    function mostrarError(campo, mensaje) {
        limpiarError(campo);
        campo.addClass('is-invalid');
        campo.after('<div class="invalid-feedback d-block">' + mensaje + '</div>');
    }

    // VALIDACIÓN EN TIEMPO REAL
    $('#registro-form').on('input change', 'input, select, textarea', function () {
        let campo = $(this);

        if (campo.val().trim() !== '') {
            limpiarError(campo);
        }
    });

    // ENVÍO DEL FORMULARIO
    $('#registro-form').on('submit', function (e) {
        e.preventDefault();

        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        let form = $(this);
        let formData = form.serialize();

        $.ajax({
            url: "{{ route('personas.store') }}",
            type: "POST",
            data: formData,

            success: function (response) {
                Swal.fire({
                    title: '¡Registro exitoso!',
                    text: response.message,
                    imageUrl: '/assets/img/extras/vota.jpeg',
                    imageWidth: 300,
                    imageHeight: 100,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true
                }).then(() => {
                    location.reload();
                });
            },

            error: function (xhr) {

                // ⛔ ERROR DE VALIDACIÓN
                if (xhr.status === 422) {

                    let response = xhr.responseJSON;
                    let errors = response.errors ?? {};
                    let serverMessage = response.message ?? 'Existen errores en el formulario';

                    // Mostrar errores por campo
                    $.each(errors, function (field, messages) {
                        let campo = $('[name="' + field + '"]');
                        if (campo.length) {
                            mostrarError(campo, messages[0]);
                        }
                    });

                    // Modal con error del servidor (ej: menor de edad)
                    Swal.fire({
                        icon: 'error',
                        title: 'No se pudo registrar',
                        text: serverMessage
                    });

                    // Scroll al primer error
                    if ($('.is-invalid').length) {
                        $('html, body').animate({
                            scrollTop: $('.is-invalid:first').offset().top - 120
                        }, 600);
                    }

                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Ocurrió un error inesperado'
                    });
                }
            }
        });
    });

});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const distritoSelect = document.getElementById('distrito');
    const otbContainer = document.getElementById('otb-container');
    const otbSelect = document.getElementById('otb');

    const otbsPorDistrito = {
        'A': ['OTB A', 'OTB B', 'OTB C', 'OTB D', 'OTB E'],
        'B': ['OTB 1', 'OTB 2', 'OTB 3'],
        'C': ['OTB 1', 'OTB 2', 'OTB 3'],
        'D': ['OTB 1', 'OTB 2', 'OTB 3'],
        'E': ['OTB 1', 'OTB 2', 'OTB 3']
    };

    // Inicializar Tom Select sobre OTB
    const otbTom = new TomSelect('#otb', {
        plugins: ['dropdown_input'], 
        placeholder: 'Selecciona OTB',
        allowEmptyOption: true
    });

    distritoSelect.addEventListener('change', function() {
        const distrito = this.value;

        if (distrito && otbsPorDistrito[distrito]) {
            // Limpiar opciones actuales
            otbTom.clearOptions();

            // Agregar nuevas opciones
            otbsPorDistrito[distrito].forEach(otb => {
                otbTom.addOption({ value: otb, text: otb });
            });

            otbContainer.style.display = 'block';
        } else {
            otbTom.clearOptions();
            otbContainer.style.display = 'none';
        }
    });
});
</script>
