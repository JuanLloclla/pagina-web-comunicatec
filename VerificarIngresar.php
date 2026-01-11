<?php
session_start();

require_once 'conectarDB.php';
$cn = getConexion();


$pagina="Ingresar.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recupera los valores del formulario
    $correo = $_POST['correo'];
    $contrasena = $_POST['contrasena'];

    // Verifica la existencia del usuario en la base de datos
    $sql = "SELECT id, nombres, apellidos, correo, contrasena FROM usuarios WHERE correo = '$correo'";
    $result = $cn->query($sql);

    if ($result->num_rows > 0) {
        // El usuario existe, verifica la contraseña
        $row = $result->fetch_assoc();
        if (password_verify($contrasena, $row['contrasena'])) {
            // Contraseña correcta, inicia sesión y redirige a CarroCompra.php
            $_SESSION['id'] = $row['id'];
            $_SESSION['correo'] = $correo;
            $_SESSION['usuario'] = $row['nombres'];
            $_SESSION['apellidos'] = $row['apellidos'];
            $_SESSION['contrasena'] = $contrasena;
            $pagina="index.php";

        } else {
            // Contraseña incorrecta
            $_SESSION['login_error'] = "Contraseña incorrecta";
        }   
    } else {
        // Usuario no registrado
        $_SESSION['login_error'] = "Usuario no registrado";
    }

}

header("location:$pagina");


?>
