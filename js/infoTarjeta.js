
const contenedorTarjetas = document.getElementById("producto-paga");
const unidadesElement = document.getElementById("unidades");

contenedorTarjetas.innerHTML= "";
function crearTarjetasProductosInicio(){
    
    const productos = JSON.parse(localStorage.getItem("celulares"));
    let productoCuenta =0;
    console.log(productos);
    if(productos && productos.length >0){
        productos.forEach(producto => {
            productoCuenta+=producto.cantidad;
            const nuevoCelular = document.createElement("div");
            nuevoCelular.classList = "tarjeta-producto";
            nuevoCelular.innerHTML = `
                <img src="./img/${producto.img}">
                <div>
                    <h3>${producto.nombre}</h3>
                    <span class="cantidad">Unidades :${producto.cantidad}</span>
                </div>
                <p>S/ ${producto.precio}</p>

            `
            
            contenedorTarjetas.appendChild(nuevoCelular);
        });
    }
    unidadesElement.innerHTML = productoCuenta;
}

crearTarjetasProductosInicio();


let numeroTarjetaInput = document.getElementById('numeroTarjeta');
let mesVencimientoInput = document.getElementById('mesVencimiento');
let anioVencimientoInput = document.getElementById('anioVencimiento');
let cvvInput = document.getElementById('cvv');
let dniInput = document.getElementById('dni');

let mensajeErrorNumeroTarjeta = document.getElementById('mensajeErrorNumeroTarjeta');
let mensajeErrorDNI = document.getElementById('mensajeErrorDNI');
let mensajeErrorCVV = document.getElementById('mensajeErrorCVV');



/*Validar datos de la tarjeta*/
function validarNumeroTarjeta() {
    var numeroTarjetaInput = document.getElementById('numeroTarjeta');
    var mensajeErrorNumeroTarjeta = document.getElementById('mensajeErrorNumeroTarjeta');

    if (!/^[0-9]{12,19}$/.test(numeroTarjetaInput.value)) {
        mensajeErrorNumeroTarjeta.textContent = 'El número de tarjeta debe tener entre 12 y 19 dígitos numéricos.';
    } else {
        mensajeErrorNumeroTarjeta.textContent = '';
    }
}

function validarDNI() {
    var dniInput = document.getElementById('dni');
    var mensajeErrorDNI = document.getElementById('mensajeErrorDNI');

    if (!/^\d{8,8}$/.test(dniInput.value)) {
        mensajeErrorDNI.textContent = 'El DNI debe contener 8 dígitos numéricos.';
    } else {
        mensajeErrorDNI.textContent = '';
    }
}

function validarCVV() {
    var cvvInput = document.getElementById('cvv');
    var mensajeErrorCVV = document.getElementById('mensajeErrorCVV');

    if (!/^[0-9]{3,4}$/.test(cvvInput.value)) {
        mensajeErrorCVV.textContent = 'El CVV debe tener 3 o 4 dígitos numéricos.';
    } else {
        mensajeErrorCVV.textContent = '';
    }
}



