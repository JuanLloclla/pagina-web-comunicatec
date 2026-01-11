// Obtener el array de objetos del localStorage y convertirlo a un array de JavaScript
var celulares = JSON.parse(localStorage.getItem("celulares")) || [];

// Realizar la solicitud AJAX con el array de objetos
$.ajax({
    type: "POST",
    url: "./obtenerLocalStorage.php",
    data: { celulares: celulares },
    success: function(response) {
        // Puedes hacer algo con la respuesta si es necesario
        console.log(response);
    }
});