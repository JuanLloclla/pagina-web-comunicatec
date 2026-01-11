const contenedorTarjetas = document.getElementById("container-producto");

function crearTarjetaProducto(producto) {
    let formatter = new Intl.NumberFormat('es-PE', {
        style: 'currency',
        currency: 'PEN', // Código de la moneda para Nuevos Soles
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
    let precioFormateado = formatter.format(producto.precio);

    contenedorTarjetas.innerHTML = "";
    const nuevoCelular = document.createElement("div");
    nuevoCelular.classList = "tarjeta-producto";
    nuevoCelular.innerHTML = `
            <img src="../img/${producto.img}" alt="iPhone 15" class="img-fluid animate__animated animate__fadeInLeft">
            <div class="info">
                <h3>${producto.nombre}</h3>
                <p>${precioFormateado}</p>
                <button class="agregarCarro">Agregar al Carro</button>
                <p class="mensaje-agotado"></p>
            </div>
        `
    contenedorTarjetas.appendChild(nuevoCelular);

    const botonAgregarAlCarro = nuevoCelular.querySelector("button");
    const mensajeAgotado = nuevoCelular.querySelector(".mensaje-agotado");

    validarStock(producto);

    if (producto.stock > 0) {

        // Añadir evento al botón para restar 1 a producto.stock
        botonAgregarAlCarro.addEventListener("click", () => {

            // Restar 1 al stock solo si es mayor que 0
            if (producto.stock > 0) {

                //Restar menos uno al stock cuando agregas
                producto.stock -= 1;

                // Llamar a la función agregarAlCarrito con el producto actual
                agregarAlCarrito(producto);
            } else {
                botonAgregarAlCarro.disabled = true;
                mensajeAgotado.textContent = `STOCK AGOTADO`;
            }
        });
    } else {
        // Si el stock es 0, deshabilitar el botón y mostrar mensaje
        botonAgregarAlCarro.disabled = true;
        mensajeAgotado.textContent = `STOCK AGOTADO`;
    }
}

function validarStock(producto) {
    const memoria = JSON.parse(localStorage.getItem("celulares")) || [];
    const almacenadoCelular = memoria.find(celular => celular.nombre === producto.nombre);
    if (almacenadoCelular) {
        producto.stock = almacenadoCelular.stock;
    }
}

crearTarjetaProducto(celular);
