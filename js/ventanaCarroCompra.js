const contenedorTarjetas = document.getElementById("productos-container");
const productosElement = document.getElementById("cuenta-producto");
const unidadesElement = document.getElementById("unidades");
const precioElement = document.getElementById("precio");
const carritoVacioElement = document.getElementById("carrito-vacio");
const totalesElement = document.getElementById("totales");
const reiniciarCarritoElement = document.getElementById("reiniciar");

function crearTarjetasProductosInicio(){
    contenedorTarjetas.innerHTML= "";
    const productos = JSON.parse(localStorage.getItem("celulares"));
    console.log(productos);
    if(productos && productos.length >0){
        productos.forEach(producto => {
            const nuevoCelular = document.createElement("div");
            nuevoCelular.classList = "tarjeta-producto";
            nuevoCelular.innerHTML = `
                <img src="./img/${producto.img}">
                <div class="info">
                    <h3>${producto.nombre}</h3>
                    <p>S/ ${producto.precio}</p>
                </div>
                <div>
                    <button>-</button>
                    <span class="cantidad">${producto.cantidad}</span>
                    <button>+</button>
                </div>
            `
            
            contenedorTarjetas.appendChild(nuevoCelular);

            if (producto.stock > 0) {
                nuevoCelular.getElementsByTagName("button")[1].addEventListener("click",()=> {
                    if (producto.stock > 0) {
                        agregarAlCarrito(producto);
                    }else{
                        nuevoCelular.getElementsByTagName("button")[1].disabled = true;
                    }
                    crearTarjetasProductosInicio();
                    actualizarTotales();
                });
            }else{
                nuevoCelular.getElementsByTagName("button")[1].disabled = true;
            }

            nuevoCelular.getElementsByTagName("button")[0].addEventListener("click",()=> {
                restarAlCarrito(producto)
                crearTarjetasProductosInicio();
                actualizarTotales();
            });
        });
    }
}

crearTarjetasProductosInicio();
actualizarTotales();

function actualizarTotales(){
    const productos = JSON.parse(localStorage.getItem("celulares"));
    let unidades = 0;
    let precio = 0;
    if(productos && productos.length>0){
        productos.forEach(producto =>{
            unidades += producto.cantidad;
            precio += producto.precio * producto.cantidad;
        })
        
        let formatter = new Intl.NumberFormat('es-PE', {
            style: 'currency',
            currency: 'PEN', // Código de la moneda para Nuevos Soles
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
        let precioFormateado = formatter.format(precio);
        
        unidadesElement.innerHTML = unidades;
        precioElement.innerHTML = precioFormateado;
        
    }

    revisarMensajeVacio();

}

function revisarMensajeVacio(){
    const productos = JSON.parse(localStorage.getItem("celulares"));
    console.log(productos, productos ==true);
    carritoVacioElement.classList.toggle("escondido",productos && productos.length>0);
    totalesElement.classList.toggle("escondido",!(productos && productos.length>0))
}

revisarMensajeVacio();

reiniciarCarritoElement.addEventListener("click",reiniciarCarrito);
function reiniciarCarrito(){
    localStorage.removeItem("celulares");
    actualizarTotales();
    crearTarjetasProductosInicio();
    actualizarNumeroCarrito();
}