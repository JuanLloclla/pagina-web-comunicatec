const contenedorTarjetas = document.getElementById("productos-container");

function crearTarjetasProductosInicio(productos) {
    productos.forEach(producto => {
        const nuevoCelular = document.createElement("div");
        nuevoCelular.classList = "tarjeta-producto";
        nuevoCelular.innerHTML = `
            <a href="./celularesIOS/${producto.urlPHP}">
                <img src="./img/${producto.img}" alt="${producto.img}">
                <h3>${producto.nombre}</h3>
                <h4>S/ ${producto.precio}</h4>
            </a>
            <button>Agregar al Carro</button>
            <p class="mensaje-agotado"></p>
        `
        // ` = alt+96
        contenedorTarjetas.appendChild(nuevoCelular);

        /*nuevoCelular.getElementsByTagName("button")[0].addEventListener("click", () => agregarAlCarrito(producto));*/

        const botonAgregarAlCarro = nuevoCelular.querySelector("button");
        const mensajeAgotado = nuevoCelular.querySelector(".mensaje-agotado");

        validarStock(producto);
        
        if (producto.stock > 0) {

            // Añadir evento al botón para restar 1 a producto.stock
            botonAgregarAlCarro.addEventListener("click", () => {
                validarStock(producto);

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
    });
}

function validarStock(producto) {
    const memoria = JSON.parse(localStorage.getItem("celulares")) || [];
    const almacenadoCelular = memoria.find(celular => celular.nombre === producto.nombre);
    if (almacenadoCelular) {
        producto.stock = almacenadoCelular.stock;
    }
}

crearTarjetasProductosInicio(celulares);
