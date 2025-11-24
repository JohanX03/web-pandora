<?php
session_start();
$mostrarModal = true;

if(isset($_SESSION['usuario_registrado']) && $_SESSION['usuario_registrado'] === true){
    $mostrarModal = false;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <title>Pandora</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <!-- Modal -->
  <div class="modal fade" id="registroModal" tabindex="-1" aria-labelledby="registroModalLabel" aria-hidden="true">
    <div class="modal-dialog ">
      <div class="modal-content">    
        <div class="modal-header">
          <h4 class="modal-title fs-5" id="registroModalLabel">
            <img width="300" src="https://pandoraperu.vtexassets.com/assets/vtex.file-manager-graphql/images/5373683d-e384-4723-867e-ef5318cc8eef___1895436049597ffa9941f8b6f673b2e9.webp" alt=""><br>
            <span style="font-size: 18px;">REGÍSTRATE</span>
          </h4>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <p>Suscríbete a nuestro <strong>newsletter</strong> y entérate de todas nuestras novedades.</p>

          <form action="guardar_registro.php" method="POST">
            <div class="mb-3">
              <label class="form-label">Nombre:</label>
              <input type="text" class="form-control" name="nombre" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Apellido:</label>
              <input type="text" class="form-control" name="apellido" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Correo electrónico:</label>
              <input type="email" class="form-control" name="correo" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Fecha de nacimiento:</label>
              <input type="date" class="form-control" name="fecha_nacimiento" required>
            </div>
              </label>
            </div>

            <button type="submit" class="btn btn-enviar">ENVIAR</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!--Para Mostrar el modal automáticamente ni bien carge la pagina -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if(!isset($_SESSION['usuario_registrado'])): ?>
        var myModal = new bootstrap.Modal(document.getElementById('registroModal'));
        myModal.show();
    <?php endif; ?>
});
</script>

<?php if(isset($_SESSION['usuario_registrado'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        ¡Registro guardado correctamente!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['usuario_registrado']); ?>
<?php endif; ?>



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
      <img src="imagenes/bin1.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="imagenes/bin2.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="imagenes/bin3.jpeg" class="d-block w-100" alt="...">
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
<div>
  <h3 class="terminos">Ver terminos y Condiciones</h3>
</div>

<!--joyas-->
    <div class="row justify-content-center">
      <div class="col-6 col-md-2 category-item">
        <img src="imagenes/charms.png" alt="Charm">
        <p>CHARMS</p>
      </div>
      <div class="col-6 col-md-2 category-item">
        <img src="imagenes/anillos.png" alt="Anillo">
        <p>ANILLOS</p>
      </div>
      <div class="col-6 col-md-2 category-item">
        <img src="imagenes/brazalete.png" alt="Brazalete">
        <p>BRAZALETES</p>
      </div>
      <div class="col-6 col-md-2 category-item">
        <img src="imagenes/aretes.png" alt="Aretes">
        <p>ARETES</p>
      </div>
      <div class="col-6 col-md-2 category-item">
        <img src="imagenes/collares y dijes.png" alt="Collar">
        <p>COLLARES Y DIJES</p>
      </div>
      <div class="col-6 col-md-2 category-item">
        <img src="imagenes/lanzamientos.png" alt="Lanzamiento">
        <p>LANZAMIENTOS</p>
      </div>
    </div>
  </div>
<!--joyas-->

<!--video-->
<div class="video-container">
  <video autoplay muted loop playsinline>
    <source src="video/pandora.mp4" type="video/mp4">
  </video>
</div>
<!--video-->
<!--Favoritos-->
  <section class="productos">
    <h2>CONOCE LO MÁS RECIENTE DE PANDORA</h2>
    
    <!-- Flechas -->
    <span class="flecha izquierda">&#10094;</span>
    <span class="flecha derecha">&#10095;</span>

    <div class="contenedor-productos">
    <!-- Producto 1 -->
    <div class="producto">
      <div class="imagen">
        <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231429-300-300?v=638918300116930000&width=300&height=300&aspect=true" alt="Charm Medallón Cupidos" class="front">
        <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231430-300-300?v=638918300119430000&width=300&height=300&aspect=true" alt="Charm Medallón Cupidos Otro Ángulo" class="back">
      </div>
      <div class="corazon">&#10084;</div>
      <p class="categoria">PANDORA ME</p>
      <h3>Charm Medallón Cupidos</h3>
      <p class="precio">S/ 310.00</p>
      <p class="cuotas">ó en 6 cuotas de S/ 52 sin interés</p>
      <button class="btn-compra">COMPRA AHORA</button>
    </div>

    <!-- Producto 2 -->
    <div class="producto">
      <div class="imagen">
        <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231453-300-300?v=638918300382970000&width=300&height=300&aspect=true" alt="Charm Medallón Rosa" class="front">
        <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231454-300-300?v=638918300385470000&width=300&height=300&aspect=true" alt="Charm Medallón Rosa Otro Ángulo" class="back">
      </div>
      <div class="corazon">&#10084;</div>
      <p class="categoria">PANDORA ME</p>
      <h3>Charm Medallón Rosa</h3>
      <p class="precio">S/ 280.00</p>
      <p class="cuotas">ó en 6 cuotas de S/ 47 sin interés</p>
      <button class="btn-compra">COMPRA AHORA</button>
    </div>

    <!-- Producto 3 -->
    <div class="producto">
      <div class="imagen">
        <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231371-300-300?v=638918299398430000&width=300&height=300&aspect=true" alt="Charm Medallón Estrella" class="front">
        <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231372-300-300?v=638918299401230000&width=300&height=300&aspect=true" alt="Charm Medallón Estrella Otro Ángulo" class="back">
      </div>
      <div class="corazon">&#10084;</div>
      <p class="categoria">PANDORA MOMENTS</p>
      <h3>Charm Medallón Estrella</h3>
      <p class="precio">S/ 680.00</p>
      <p class="cuotas">ó en 6 cuotas de S/ 113 sin interés</p>
      <button class="btn-compra">COMPRA AHORA</button>
    </div>

    <!-- Producto 4 -->
    <div class="producto">
      <div class="imagen">
        <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231554-300-300?v=638918301674030000&width=300&height=300&aspect=true" alt="Charm Medallón Corazón" class="front">
        <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231555-300-300?v=638918301676400000&width=300&height=300&aspect=true" alt="Charm Medallón Corazón Otro Ángulo" class="back">
      </div>
      <div class="corazon">&#10084;</div>
      <p class="categoria">PANDORA ME</p>
      <h3>Charm Medallón Corazón</h3>
      <p class="precio">S/ 770.00</p>
      <p class="cuotas">ó en 6 cuotas de S/ 128 sin interés</p>
      <button class="btn-compra">COMPRA AHORA</button>
    </div>

<!-- Producto 5 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231449-300-300?v=638918300337600000&width=300&height=300&aspect=true" alt="Charm Medallón León" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231450-300-300?v=638918300341030000&width=300&height=300&aspect=true" alt="Charm Medallón León otro ángulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Charm Medallón León</h3>
  <p class="precio">S/ 330.00</p>
  <p class="cuotas">ó en 6 cuotas de S/ 55 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 6 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/230254-300-300?v=638894064183970000&width=300&height=300&aspect=true" alt="Aretes Abrazo Azul Claro" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/230255-300-300?v=638894064186630000&width=300&height=300&aspect=true" alt="Aretes Abrazo Azul Claro otro ángulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Aretes Abrazo Azul Claro</h3>
  <p class="precio">S/ 1285.00</p>
  <p class="cuotas">ó en 6 cuotas de S/ 214 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 7 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231295-300-300?v=638918298779200000&width=300&height=300&aspect=true" alt="Anillo Corazón Grabable" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231296-300-300?v=638918298781230000&width=300&height=300&aspect=true" alt="Anillo Corazón Grabable otro ángulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA MOMENTS</p>
  <h3>Anillo Corazón Grabable</h3>
  <p class="precio">S/ 570.00</p>
  <p class="cuotas">ó en 6 cuotas de S/ 95 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 8 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231421-300-300?v=638918300027270000&width=300&height=300&aspect=true" alt="Charm Medallón Calavera" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/231422-300-300?v=638918300030400000&width=300&height=300&aspect=true" alt="Charm Medallón Calavera otro ángulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Charm Medallón Calavera</h3>
  <p class="precio">S/ 1535.00</p>
  <p class="cuotas">ó en 6 cuotas de S/ 256 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>
</div>

<!-- Producto 9 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/222433/198282CZ_1.png?v=638865694159900000" alt="Anillo Hueso De Los Deseos" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/222434-300-300?v=638865694162530000&width=300&height=300&aspect=true" alt="Anillo Hueso De Los Deseos" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Anillo Hueso De Los Deseos</h3>
  <p class="precio">S/ 175.00</p>
  <p class="cuotas">ó en 6 cuotas de S/ 35 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 10 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/229128/167736C01_1.png?v=638865775329000000" alt="Anillo Tiara Deseo" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/229129/167736C01_2.png?v=638865775331830000" alt="Anillo Tiara Deseo otro angulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Anillo Tiara Deseo</h3>
  <p class="precio">S/ 457.50</p>
  <p class="cuotas">ó en 6 cuotas de S/ 85 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 11 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/216785/190892CZ_2.png?v=638865636026170000" alt="Anillo trenzado reluciente" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/216786/190892CZ_3.png?v=638865636028800000" alt="Anillo trenzado reluciente otro ángulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA MOMENTS</p>
  <h3>Anillo Trenzado Reluciente</h3>
  <p class="precio">S/ 515.00</p>
  <p class="cuotas">ó en 6 cuotas de S/ 90 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 12 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/228609/393600C01_1.png?v=638865769667800000" alt="Collar Estrella Polar" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/228610/393600C01_2.png?v=638865769670500000" alt="Collar Estrella Polar otro ángulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Collar Estrella Polar</h3>
  <p class="precio">S/ 327.50</p>
  <p class="cuotas">ó en 6 cuotas de S/ 65 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>
</div>

<!-- Producto 13 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/227985/793351C00_1.png?v=638865760756830000" alt="Charm Mochila Aventuras" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/227986/793351C00_2.png?v=638865760759300000" alt="Charm Mochila Aventuras otro angulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Charm Mochila Aventuras</h3>
  <p class="precio">S/ 150.00</p>
  <p class="cuotas">ó en 6 cuotas de S/ 30 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 14 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/229482/763765C01_1.png?v=638865779853000000" alt="Charm Colgante Doble Corazón Brillante Dorado" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/229483/763765C01_2.png?v=638865779855170000" alt="Charm Colgante Doble Corazón Brillante Dorado otro angulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Charm Corazón Dorado</h3>
  <p class="precio">S/ 345.50</p>
  <p class="cuotas">ó en 6 cuotas de S/ 80 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 15 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/227140/792988C01_2.png?v=638865750322200000" alt="Charm Pingüino Esquiador" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/227139/792988C01_1.png?v=638865750319870000" alt="Charm Pingüino Esquiador otro ángulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA MOMENTS</p>
  <h3>Charm Pingüino Esquiador</h3>
  <p class="precio">S/ 242.50</p>
  <p class="cuotas">ó en 6 cuotas de S/ 50 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>

<!-- Producto 16 -->
<div class="producto">
  <div class="imagen">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/230296/593738C01_1.png?v=638894064995670000" alt="Brazalete de Cadena de Serpiente Stitch de Disney" class="front">
    <img src="https://pandoraperu.vtexassets.com/arquivos/ids/230297/593738C01_2.png?v=638894064998200000" alt="Brazalete de Cadena de Serpiente Stitch de Disney otro ángulo" class="back">
  </div>
  <div class="corazon">&#10084;</div>
  <p class="categoria">PANDORA ME</p>
  <h3>Brazalete Stitch de Disney</h3>
  <p class="precio">S/ 480.00</p>
  <p class="cuotas">ó en 6 cuotas de S/ 90 sin interés</p>
  <button class="btn-compra">COMPRA AHORA</button>
</div>
</div>
</section>
<!--Favoritos-->

  <!-- Modal -->
  <div class="modal" id="modalProducto">
    <div class="modal-contenido">
      <span class="cerrar" onclick="cerrarModal()">×</span>
      <img id="modalImagen" src="" alt="Producto">
      <div class="modal-info">
        <h2 id="modalNombre"></h2>
        <p id="modalDescripcion"></p>
        <div class="tallas" id="modalTallas"></div>
        <div class="precio" id="modalPrecio"></div>
        <button class="btn-agregar">Añadir a la bolsa</button>
      </div>
    </div>
  </div>
<!-- /Modal Compra Rápida -->

<!--Banner Promocional-->
<section class="banner-promo">
  <div class="banner-imagen"> 
    <img src="https://pandoraperu.vtexassets.com/assets/vtex.file-manager-graphql/images/ff432f5e-9ab5-49ef-bcdf-7c57d7f58469___f0a3e6e4b92c13060b3c30bb24776e06.jpg" alt="Promo Pandora">
  </div>
  <div class="banner-texto">
    <h2> Tus joyas favoritas con descuentos increibles</h2>
  </div>
</section>
<!--Pandora discover-->
<header class="heaaader">
    <h1 class="tituloo">DISCOVER</h1>
    <img src="imagenes/PAnDORAAAA.webp" 
         alt="Pandora" class="logoo">
  </header>
    <!--Tarjetas-->
  <section class="productoos">
    <div class="tarjetaa">
      <img src="imagenes/Expresa_pandora.webp" alt="Pandora Talisman">
      <h3>EXPRESA TU FORTALEZA</h3>
      <p>COMPRAR PANDORA TALISMAN</p>
    </div>

    <div class="tarjetaa">
      <img src="imagenes/Anillos_pandora.webp" alt="Pandora Essence">
      <h3>ANILLOS QUE HABLAN POR TI</h3>
      <p>COMPRAR PANDORA ESSENCE</p>
    </div>

    <div class="tarjetaa">
      <img src="imagenes/Historia_pandora.webp" alt="Pandora Moments">
      <h3>TU HISTORIA, EN MINI CHARMS</h3>
      <p>COMPRAR PANDORA MOMENTS</p>
    </div>

    <div class="tarjetaa">
      <img src="imagenes/Regalo_pandora.webp" alt="Joyero de regalo">
      <h3>CONSÍGUE EL REGALO PERFECTO DESDE S/849</h3>
      <p>COMPRAR AHORA</p>
    </div>
  </section>
<!--Beneficios-->
  <section class="beneficiooos">
    <div class="beneficioos">
      <a href="https://www.pandoraoficial.com.pe/terminos-y-condiciones">
        <img src="imagenes/cuotas_icon.svg" alt="Cuotas" class="landing-icon">
      </a>
      <div>
        <h3>Cuotas</h3>
        <p>Hasta 6 cuotas sin interés. Sin mínimo de compra.</p>
      </div>
    </div>

    <div class="beneficioos">
      <a href="https://www.pandoraoficial.com.pe/arma-tu-set">
        <img src="imagenes/Promo_icon.svg" alt="Promociones" class="landing-icon">
      </a>
      <div>
        <h3>Promociones</h3>
        <p>Elige nuestras joyas para regalar en cada momento especial.</p>
      </div>
    </div>

    <div class="beneficioos">
      <a href="https://www.pandoraoficial.com.pe/politica-de-envios">
        <img src="imagenes/envio_icon.svg" alt="Envío Gratis" class="landing-icon">
      </a>
      <div>
        <h3>Envío Gratis</h3>
        <p>Envío gratis en todas tus compras superiores a S/490.</p>
      </div>
    </div>

    <div class="beneficioos">
      <a href="https://www.pandoraoficial.com.pe/cambios-y-devoluciones">
        <img src="imagenes/devolucion_icon.svg" alt="Devoluciones" class="landing-icon">
      </a>
      <div>
        <h3>Devoluciones</h3>
        <p>Retornos garantizados.</p>
      </div>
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
                    <li><a class="text-dark text-decoration-none" href="AYUDA/centrodeayuda.php">Centro de Ayuda</a></li>
                    <li><a class="text-dark text-decoration-none" href="AYUDA/pedidos.php">Mis Pedidos</a></li>
                    <li><a class="text-dark text-decoration-none" href="AYUDA/tallas.php">Guía de tallas</a></li>
                    <li><a class="text-dark text-decoration-none" href="AYUDA/devoluciones.php" >Devoluciones</a></li>
                    <li><a class="text-dark text-decoration-none" href="AYUDA/garantias.php">Garantías</a></li>
                    <li><a class="text-dark text-decoration-none" href="AYUDA/politicas-de-envio.php">Políticas de Envíos</a></li>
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
                    <li><a  class="text-dark text-decoration-none  link-contacto" href="atencioncliente/contacto.php">Contáctanos</a></li>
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

<script>
// Cuando el usuario hace clic en FINALIZAR COMPRA
document.addEventListener("DOMContentLoaded", function () {
    const btnFinalizar = document.querySelector(".btn-finalizar");

    if (btnFinalizar) {
        btnFinalizar.addEventListener("click", function () {
            // Redirigir a la página de registro
            window.location.href = "registrooos.php";
        });
    }
});
</script>

<script src="main-script.js"></script>
</body>
</html>
