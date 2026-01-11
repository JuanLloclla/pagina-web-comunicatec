<?php
// Inicia o reanuda la sesión
session_start();

// Verificar si se recibieron datos POST
if (isset($_POST['celulares'])) {
    $celulares = $_POST['celulares'];

    // Almacena el array en la variable de sesión
    $_SESSION['celulares'] = $celulares;

    // Puedes imprimir el array para verificar que se ha recibido correctamente
    print_r($celulares);
    
} else {
    // Manejar el caso en que no se recibieron datos POST
    echo "No se recibieron datos POST.";
}
?>