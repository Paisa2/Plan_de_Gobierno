  <!-- Tiendas de Campaña Section Start -->
    <section class="section-padding bg-white-gray" id="ubicaciones">
      <div class="container">
        <!-- Título -->
        <div class="text-center mb-5">
          <h3 class="text-danger fadeInUp">UNIDOS</h3>
          <h2 class="text-dark fadeInUp">
            Tiendas de <span class="text-warning">Campaña</span>
          </h2>
          <p class="text-secondary mt-2">
            Encuentra nuestras tiendas y acércate a conocer nuestras propuestas.
          </p>
        </div>

        <div class="row align-items-stretch g-4">
          <!-- Botones -->
          <div class="col-lg-4 col-md-5">
            <div class="bg-white shadow-sm rounded p-4 h-100">
              <h5 class="text-dark mb-3">Ubicaciones</h5>

              <div class="d-grid gap-2">
                <button
                  class="btn btn-outline-danger btn-mapa"
                  onclick="
                    cambiarMapa(
                      this,
                      'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1645.0485235879307!2d-66.24307413941213!3d-17.390577417180474!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93e30bf04e4d7b1f%3A0xd70318f69895e308!2sAgente%20BCP%20%22H%26D%20CELL%202%22!5e0!3m2!1ses-419!2sbo!4v1769711518808!5m2!1ses-419!2sbo',
                    )
                  "
                >
                  📍 Av. Blanco Galindo y Aroma
                </button>

                <button
                  class="btn btn-outline-danger btn-mapa"
                  onclick="
                    cambiarMapa(
                      this,
                      'https://www.google.com/maps/embed?pb=!1m17!1m12!1m3!1d3807.4363885249563!2d-66.22461292483487!3d-17.390832983496963!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m2!1m1!2zMTfCsDIzJzI3LjAiUyA2NsKwMTMnMTkuMyJX!5e0!3m2!1ses-419!2sbo!4v1769711698542!5m2!1ses-419!2sbo',
                    )
                  "
                >
                  📍 Av. Blanco Galindo km 7
                </button>

                <button
                  class="btn btn-outline-danger btn-mapa"
                  onclick="
                    cambiarMapa(
                      this,
                      'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d467.25487374544326!2d-66.23440796135169!3d-17.36656982744491!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x93e37545024ddd0b%3A0xfe6e3fe83ffb52f5!2sRESTAURANT%20CRISSEL%20.%20Comida%20Tradicional.!5e0!3m2!1ses-419!2sbo!4v1769712070562!5m2!1ses-419!2sbo',
                    )
                  "
                >
                  📍 Barrio Kami
                </button>

                <button
                  class="btn btn-outline-danger d-none"
                  onclick="
                    cambiarMapa(
                      'https://www.google.com/maps?q=Mercado+Colcapirhua&output=embed',
                    )
                  "
                >
                  📍 Mercado Central
                </button>
              </div>

              <p class="text-muted mt-3 small">
                Selecciona una ubicación para ver dónde nos encontramos.
              </p>
            </div>
          </div>

          <!-- Mapa -->
          <div class="col-lg-8 col-md-7">
            <div class="bg-white shadow-sm rounded overflow-hidden h-100">
              <iframe
                id="mapaCampania"
                src="https://www.google.com/maps?q=Colcapirhua+Plaza+Principal&output=embed"
                width="100%"
                height="100%"
                style="border: 0; min-height: 350px"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
              >
              </iframe>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- Tiendas de Campaña Section End -->