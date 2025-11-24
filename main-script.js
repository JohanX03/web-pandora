const productos = document.querySelectorAll(".producto");
const flechaIzq = document.querySelector(".flecha.izquierda");
const flechaDer = document.querySelector(".flecha.derecha");

const totalProductos = productos.length;
const visibles = 4;
let inicio = 0;

// Función para mostrar productos según inicio
function mostrarProductos() {
  productos.forEach((prod, index) => {
    if (index >= inicio && index < inicio + visibles) {
      prod.style.display = "inline-block";
    } else {
      prod.style.display = "none";
    }
  });
}

// Inicializa mostrando los primeros 4
mostrarProductos();

// Flecha derecha
flechaDer.addEventListener("click", () => {
  if (inicio + visibles < totalProductos) {
    inicio += visibles;
    mostrarProductos();
  }
});

// Flecha izquierda
flechaIzq.addEventListener("click", () => {
  if (inicio - visibles >= 0) {
    inicio -= visibles;
    mostrarProductos();
  }
});

function abrirModal(producto) {
  document.getElementById("modalImagen").src = producto.imagen;
  document.getElementById("modalNombre").textContent = producto.nombre;
  document.getElementById("modalDescripcion").textContent =
    producto.descripcion;
  document.getElementById("modalPrecio").textContent = producto.precio;

  // Mostrar tallas como botones seleccionables
  const tallasHTML = producto.tallas
    .map(
      (t) => `
    <button class="btn-talla" onclick="seleccionarTalla(this)">${t}</button>
  `
    )
    .join("");
  document.getElementById(
    "modalTallas"
  ).innerHTML = `<strong>Tallas:</strong><br>${tallasHTML}`;

  document.getElementById("modalProducto").style.display = "block";
}

function cerrarModal() {
  document.getElementById("modalProducto").style.display = "none";
}

productos.forEach((prod) => {
  const boton = prod.querySelector(".btn-compra"); // o el selector de tu botón
  if (boton) {
    boton.addEventListener("click", (e) => {
      e.stopPropagation(); // para que no se propague el click al padre si lo hay
      const productoData = {
        nombre: prod.querySelector("h3")?.textContent || "Sin nombre",
        descripcion: prod.querySelector("p")?.textContent || "Sin descripción",
        precio: prod.querySelector(".precio")?.textContent || "Sin precio",
        imagen: prod.querySelector("img")?.src || "",
        tallas: ["17 Cm", "19 Cm"], // o lo que corresponda
      };
      abrirModal(productoData);
    });
  }
});

function seleccionarTalla(boton) {
  const botones = document.querySelectorAll(".btn-talla");
  botones.forEach((b) => b.classList.remove("seleccionada"));
  boton.classList.add("seleccionada");
}

// carrito de compras
let carrito = [];
const btnsCompra = document.querySelectorAll(".btn-compra");
const btnCarrito = document.getElementById("btnCarrito");
const contadorCarrito = document.getElementById("contadorCarrito");
const listaCarrito = document.getElementById("listaCarrito");
const totalCarrito = document.getElementById("totalCarrito");

btnsCompra.forEach((btn) => {
  btn.addEventListener("click", (e) => {
    const productoCard = e.target.closest(".producto");

    const nombre = productoCard.querySelector("h3").textContent;
    const precioTexto = productoCard
      .querySelector(".precio")
      .textContent.replace("S/", "")
      .trim();
    const precio = parseFloat(precioTexto);
    const imagen = productoCard.querySelector(".front").src;
    const producto = { nombre, precio, imagen, cantidad: 1 };

    carrito.push(producto);
    actualizarCarrito();
    actualizarSideCart();
  });
});

function actualizarCarrito() {
  listaCarrito.innerHTML = "";
  let total = 0;

  carrito.forEach((prod, index) => {
    total += prod.precio * prod.cantidad;

    const item = document.createElement("li");
    item.className =
      "list-group-item d-flex align-items-center justify-content-between";
    item.innerHTML = `
      <div class="d-flex align-items-center gap-2">
        <img src="${prod.imagen}" width="50">
        <span>${prod.nombre}</span>
      </div>
      <div>
        S/ ${(prod.precio * prod.cantidad).toFixed(2)}
        <button class="btn btn-sm btn-danger ms-3" onclick="eliminarProducto(${index})">X</button>
      </div>
    `;
    listaCarrito.appendChild(item);
  });

  contadorCarrito.textContent = carrito.length;
  totalCarrito.textContent = total.toFixed(2);
}

function eliminarProducto(index) {
  carrito.splice(index, 1);
  actualizarCarrito();
  actualizarSideCart();
}

function cambiarCantidad(index, nuevaCantidad) {
  carrito[index].cantidad = parseInt(nuevaCantidad);
  actualizarCarrito();
  actualizarSideCart();
}

btnCarrito.addEventListener("click", () => {
  const modal = new bootstrap.Modal(document.getElementById("modalCarrito"));
  modal.show();
});

const sideCart = document.getElementById("sideCart");
const sideCartItems = document.getElementById("sideCartItems");
const subtotalFinal = document.getElementById("subtotalFinal");
const totalFinal = document.getElementById("totalFinal");
const faltanteEnvio = document.getElementById("faltanteEnvio");
const barraProgreso = document.getElementById("barraProgreso");

const envioGratis = 490; // Pandora usa 490 soles

// ABRIR PANEL
btnCarrito.addEventListener("click", () => {
  sideCart.classList.add("open");
  actualizarSideCart();
});

// CERRAR PANEL
document.querySelector(".close-cart").addEventListener("click", () => {
  sideCart.classList.remove("open");
});

function actualizarSideCart() {
  sideCartItems.innerHTML = "";
  let subtotal = 0;

  carrito.forEach((prod, index) => {
    subtotal += prod.precio * prod.cantidad;

    sideCartItems.innerHTML += `
    <div class="cart-item">
      <img class="cart-img" src="${prod.imagen}">
      
      <div class="cart-info">
        <span class="marca">PANDORA</span>
        <span class="nombre">${prod.nombre}</span>
        <span class="talla">Talla: Única</span>

        <select class="cantidad" onchange="cambiarCantidad(${index}, this.value)">
          ${[...Array(10).keys()]
            .map(
              (i) =>
                `<option value="${i + 1}" ${
                  prod.cantidad == i + 1 ? "selected" : ""
                }>${i + 1}</option>`
            )
            .join("")}
        </select>
      </div>

      <div class="precio-box">
        <span class="precio-final">S/ ${(prod.precio * prod.cantidad).toFixed(
          2
        )}</span>
      </div>

      <button class="btn-trash" onclick="eliminarProducto(${index})">
        <svg viewBox="0 0 24 24">
      <path d="M6 7h12l-1.2 13H7.2L6 7zm3-3h6l1 3H8l1-3z" />
    </svg>
  </button>
    </div>
  `;
  });

  subtotalFinal.textContent = "S/ " + subtotal.toFixed(2);
  totalFinal.textContent = "S/ " + subtotal.toFixed(2);

  // Barra de envío gratis
  const faltante = Math.max(0, envioGratis - subtotal);
  faltanteEnvio.textContent = faltante.toFixed(2);

  let progreso = (subtotal / envioGratis) * 100;
  if (progreso > 100) progreso = 100;
  barraProgreso.style.width = progreso + "%";
}
