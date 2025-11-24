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
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/232009/394259C01_1.png?v=638943532394100000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar con Colgante Luna Creciente</h3>
            <p class="precio-original">S/ 755.00</p>
            <p class="precio">S/ 377.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 50% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/232011-300-300?v=638943532434200000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar con Colgante Mariposa Azul</h3>
            <p class="precio-original">S/ 900.00</p>
            <p class="precio">S/ 450.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/232013-300-300?v=638943532506070000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar con Colgante Mariposa Plateado</h3>
            <p class="precio-original">S/ 655.00</p>
            <p class="precio">S/ 327.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/232012-300-300?v=638943532469830000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar con Colgante Mariposa Dorado</h3>
            <p class="precio-original">S/ 1,120.00</p>
            <p class="precio">S/ 560.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/199289-300-300?v=638930558088600000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar cadena de serpiente Pandora Moments</h3>
            <p class="precio-original">S/ 1,265.00</p>
            <p class="precio">S/ 632.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/199276/590200_1.png?v=638598001730630000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar cadena de cable</h3>
            <p class="precio-original">S/ 500.00</p>
            <p class="precio">S/ 250.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/232007/393560C02_1.png?v=638943532357200000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar Collier con Colgante Halo</h3>
            <p class="precio-original">S/ 990.00</p>
            <p class="precio">S/ 495.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>


        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/199272/590515_1.png?v=638598001679700000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar cadena de cable clásico</h3>
            <p class="precio-original">S/ 425.00</p>
            <p class="precio">S/ 212.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        
        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/199261/580413_1.png?v=638598001507670000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar Cadena Clásica Recubrimiento en Oro Rosa de 14k</h3>
            <p class="precio-original">S/ 855.00</p>
            <p class="precio">S/ 427.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/213943-300-300?v=638778235986670000&width=300&height=300&aspect=true">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Gargantilla de malla Pandora Reflexions</h3>
            <p class="precio-original">S/ 770.00</p>
            <p class="precio">S/ 385.00</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/205131/392451C00_1.png?v=638598060645070000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar cadena decorada Pandora Moments Recubrimiento en Oro Rosa de 14k</h3>
            <p class="precio-original">S/ 1,265.00</p>
            <p class="precio">S/ 632.50</p>
            <button class="btn-compra">COMPRA AHORA</button>
        </div>

        <div class="item">
            <span class="tag-desc">Hasta 70% OFF</span>
            <img src="https://pandoraperu.vtexassets.com/arquivos/ids/203871/389685C00_1.png?v=638598046502400000">
            <p class="categoria">PANDORA MOMENTS</p>
            <h3 class="titulo">Collar De Cadena De Eslabones Recubrimiento en Oro Rosa De 14K Pandora Me</h3>
            <p class="precio-original">S/ 1,870.00</p>
            <p class="precio">S/ 935.00</p>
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