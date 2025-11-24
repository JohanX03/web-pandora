<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <title>Pandora</title>
  <link rel="stylesheet" href="joyas.css">
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!--NavBar-->
  <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#"><img src="imagenes/Logo-Pandora.png" width="152"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
        data-bs-target="#navbarPandora" aria-controls="navbarPandora" 
        aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarPandora">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link fw-semibold text-white custom-hover" href="index2.php">Lanzamientos</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="chram.php">Charms</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="brazaletes.php">Brazaletes</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="anillos.php">Anillos</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="aretes.php">Aretes</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="collares.php">Collares y Dijes</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="regalos.php">Regalos</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="descubrir.php">Descubrir</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="best.php">Best Sellers</a></li>
          <li class="nav-item"><a class="nav-link text-dark fw-semibold" href="last.php">Last Chance</a></
        </ul>
        </div>
      </div>
    </div>
    <div class="d-flex align-items-center">
  <button id="btnCarrito" class="btn position-relative">
  <img src="data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='26' height='26' viewBox='0 0 24 24' fill='none' stroke='black' stroke-width='1.6' stroke-linecap='round' stroke-linejoin='round'><rect x='4' y='8' width='16' height='12' rx='1.5' /><path d='M8 8C8 5.8 9.7 4 12 4C14.3 4 16 5.8 16 8' /></svg>" alt="bolso" />
  <span id="contadorCarrito" class="contador-carrito">0</span>
</button>



  </nav>
  <!--NavBar-->

  <!--Carrusel-->
  <div id="carouselExample" class="carousel slide">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="imagenes/brazalete_banner1.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="imagenes/brazalete_banner2.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="imagenes/brazalete_banner3.png" class="d-block w-100" alt="...">
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
  <!--Carrusel-->


<section class="catalogo">
    <div class="grid-productos">

        <!-- === TARJETA === -->
        <div class="item">
            <span class="tag-desc">Hasta 50% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226349/Anillo_reluciente_Coraz-C3-B3n_doble_dorado_1.png?v=638865741154500000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Anillo reluciente Corazón doble dorado</h3>
            <p class="precio-original">S/ 1,175.00</p>
            <p class="precio">S/ 587.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 50% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226298/Aretes_de_bot-C3-B3n_Racimo_herbario_reluciente_1.png?v=638865740172200000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Aretes de botón Racimo herbario reluciente</h3>
            <p class="precio-original">S/ 680.00</p>
            <p class="precio">S/ 340.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226402/Charm_colgante_Pasaporte_que_se_puede_abrir_Pandora_Plata_Esterlina_1.png?v=638865741908000000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Charm colgante Pasaporte que se puede abrir Pandora Plata Esterlina</h3>
            <p class="precio-original">S/ 470.00</p>
            <p class="precio">S/ 235.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226414/Charm_colgante_Vestido_de_Ariel_de_La_Sirenita_de_Disney_Pandora_Plata_Esterlina_1.png?v=638865742115700000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Charm colgante Vestido de Ariel de La Sirenita de Disney Pandora Plata Esterlina</h3>
            <p class="precio-original">S/ 500.00</p>
            <p class="precio">S/ 175.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226387/Charm_Colgante_Concha_Encantada_de_La_Sirenita_de_Disney_Recubrimiento_en_Oro_de_14k_1.png?v=638865741642800000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Charm Colgante Concha Encantada de La Sirenita de Disney Recubrimiento en Oro de 14k</h3>
            <p class="precio-original">S/ 750.00</p>
            <p class="precio">S/ 375.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226381/Charm_colgante_Cangrejo_ermita-C3-B1o_que_brilla_en_la_oscuridad_Pandora_Plata_Esterlina_1.png?v=638865741538130000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Charm colgante Cangrejo ermitaño que brilla en la oscuridad Pandora Plata Esterlina</h3>
            <p class="precio-original">S/ 485.00</p>
            <p class="precio">S/ 242.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226420/Charm_Oc-C3-A9ano_azul_intenso_opalescente_Pandora_Plata_Esterlina_1.png?v=638865742221470000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Charm Océano azul intenso opalescente Pandora Plata Esterlina</h3>
            <p class="precio-original">S/ 540.00</p>
            <p class="precio">S/ 270.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>


        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226393/Charm_colgante_Mano_Hamsa_protectora_Recubrimiento_en_Oro_Rosa_de_14k_1.png?v=638865741749400000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Charm colgante Mano Hamsa protectora Recubrimiento en Oro Rosa de 14k</h3>
            <p class="precio-original">S/ 845.00</p>
            <p class="precio">S/ 242.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        
        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226284/Anillo_Hilera_de_pav-C3-A9_doble_de_Pandora_Timeless_1.png?v=638865739976170000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Anillo Hilera de pavé doble de Pandora Timeless</h3>
            <p class="precio-original">S/ 1,275.00</p>
            <p class="precio">S/ 637.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226299/Aretesde_aro_Hilera_de_pav-C3-A9_doble_Pandora_Timeless_1.png?v=638865740217470000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Aretesde aro Hilera de pavé doble Pandora Timeless</h3>
            <p class="precio-original">S/ 965.00</p>
            <p class="precio">S/ 482.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226390/Charm_Colgante_doble_de_dos_tonos_Celestial_Recubrimiento_en_Oro_de_14k_Pandora_Plata_Esterlina_1.png?v=638865741696530000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Charm Colgante doble de dos tonos Celestial Recubrimiento en Oro de 14k</h3>
            <p class="precio-original">S/ 680.00</p>
            <p class="precio">S/ 340.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/226402/Charm_colgante_Pasaporte_que_se_puede_abrir_Pandora_Plata_Esterlina_1.png?v=638865741908000000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Charm colgante Pasaporte</h3>
            <p class="precio-original">S/ 460.00</p>
            <p class="precio">S/ 230.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>
        <!-- Agrega todas tus tarjetas aquí copiando el bloque -->
        
    </div>
</section>




  <!--footer-->  
      <footer class="mt-5">
      <!-- TOP -->
      <div class="bg-light py-3 border-bottom">
        <div
          class="container d-flex flex-wrap justify-content-center align-items-center gap-4"
        >
          <!-- Redes -->
          <div class="d-flex gap-3">
            <img src="imagenes/fb.svg" alt="Facebook" height="20" />
            <img src="imagenes/instagram.svg" alt="Instagram" height="20" />
            <img src="imagenes/yt.svg" alt="Youtube" height="20" />
            <img
              src="imagenes/twitter-footer___00c64f97b647b11a19580fb182233e72.svg"
              alt="Twitter"
              height="20"
            />
          </div>

          <div class="vr d-none d-md-block"></div>

          <!-- Pagos -->
          <div class="d-flex gap-3">
            <img src="imagenes/Visa.png" alt="Visa" height="25" />
            <img src="imagenes/Master.png" alt="Mastercard" height="25" />
            <img src="imagenes/Amex-2.png" alt="Amex" height="25" />
          </div>
        </div>
      </div>

      <!-- MIDDLE -->
      <div class="bg-body-tertiary py-5">
        <div class="container">
          <div class="row gy-4">
            <!-- Newsletter -->
            <div class="col-12 col-md-4">
              <h3>¡Únete a nuestro newsletter!</h3>
              <p>
                Regístrate a nuestro newsletter y obtén notificaciones sobre
                nuevos productos y promociones.
              </p>
              <button class="btn btn-custom">SUSCRÍBETE</button>
            </div>

            <!-- Links -->
            <div class="col-12 col-md-8">
              <div class="row">
                <!-- Ayuda -->
                <div class="col-6 col-lg-4">
                  <h4>AYUDA</h4>
                  <ul class="list-unstyled links-ayuda">
                    <li><a href="#" class="text-dark text-decoration-none">Centro de Ayuda</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Mis Pedidos</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Guía de tallas</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Devoluciones</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Garantías</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Políticas de Envíos</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Protección de Datos</a></li>
                  </ul>
                </div>

                <!-- Nosotros -->
                <div class="col-6 col-lg-4">
                  <h4>NOSOTROS</h4>
                  <ul class="list-unstyled link-nosotros">
                    <li><a href="#" class="text-dark text-decoration-none">Sobre Pandora</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Nuestra Historia</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Joyería Responsable</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Instrucciones de Cuidado</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Términos y Condiciones</a></li>
                    <li><a href="#" class="text-dark text-decoration-none">Política de Privacidad</a></li>
                  </ul>
                </div>

                <!-- Atención -->
                <div class="col-12 col-lg-4">
                  <h4>ATENCIÓN A CLIENTE</h4>
                  <ul class="list-unstyled">
                    <li><a href="#" class="text-dark text-decoration-none link-contacto">Contáctanos</a></li>
                    <li>Horario de Atención:<br />Lunes a Viernes 8:00 - 18:00 Hrs</li>
                    <li><a href="#" class="text-dark text-decoration-none link-reclamacion">Libro de Reclamaciones</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- BOTTOM -->
      <div class="bg-secondary text-white py-3">
        <div
          class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3"
        >
          <div>© Pandora Jewelry Perú. Todos los derechos reservados.</div>
          <div class="d-flex gap-3 align-items-center">
            <img src="imagenes/xd.svg" alt="Infracommerce" height="25" />
            <!-- VTEX -->
            <svg
              xmlns="http://www.w3.org/2000/svg"
              width="69"
              height="25"
              viewBox="0 0 69 25"
              fill="none"
            >
              <path d="M0 0L25 12.5L0 25V0Z" fill="#FF3366" />
              <text
                x="30"
                y="17"
                font-family="Arial, sans-serif"
                font-size="14"
                font-weight="bold"
                fill="#FF3366"
              >
                VTEX
              </text>
            </svg>
          </div>
        </div>
      </div>
    </footer>
  <!--footer-->  

<!--carrito de compra--> 
<div id="sideCart" class="side-cart">
  <div class="side-cart-header">
    <span class="close-cart">&times;</span>
    <h4>Bolsa de Compras</h4>

    <div class="envio-gratis-box">
      <p>Te falta S/ <span id="faltanteEnvio">0</span> para obtener <strong>ENVÍO GRATIS</strong></p>
      <div class="barra">
        <div id="barraProgreso"></div>
      </div>
    </div>
  </div>

  <div id="sideCartItems" class="side-cart-items"></div>

  <div class="side-cart-footer">
    <div class="detalle">
      <span>Subtotal</span> <span id="subtotalFinal">S/ 0.00</span>
    </div>
    <div class="detalle">
      <span>Entrega</span> <span>Por calcular</span>
    </div>
    <hr>
    <div class="total">
      <strong>Total</strong> <strong id="totalFinal">S/ 0.00</strong>
    </div>
    <button class="btn-finalizar">FINALIZAR COMPRA</button>
  </div>
</div>



<script src="main-script.js"></script>

</body>
</html>