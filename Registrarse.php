<?php
session_start();
if (isset($_SESSION["usuario"])) {
    header("location:index.php");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/headerCSS.css" />
    <link rel="stylesheet" type="text/css" href="css/registrarseCSS.css">
    <link rel="stylesheet" type="text/css" href="css/footerCSS.css">
    <script src="./js/carritoService.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>COMUNICATEC&reg; - Registrarse</title>
    <link rel="icon" href="./img/favicon_2.png" /> <!-- Icono del sitio web -->
</head>

<body>

    <?php

    require_once 'conectarDB.php';
    $cn = getConexion();

    $mensaje = "";

    // Verificar si el formulario ha sido enviado
    if (isset($_POST['registro'])) {
        // Obtener los datos del formulario
        $nombres = isset($_POST['nombres']) ? $_POST['nombres'] : '';
        $apellidos = isset($_POST['apellidos']) ? $_POST['apellidos'] : '';
        $correo = isset($_POST['correo']) ? $_POST['correo'] : '';
        $contrasena = isset($_POST['contrasena']) ? $_POST['contrasena'] : '';

        $contrasena_hash = password_hash($contrasena, PASSWORD_DEFAULT);

        // Validar si los campos obligatorios están llenos
        if (empty($nombres) || empty($apellidos) || empty($correo) || empty($contrasena)) {
            $mensaje = '¡¡PORFAVOR RELLENE LOS CAMPOS REQUERIDOS PARA SU REGISTRO!!';
        } else {
            // Consulta SQL para insertar datos en la base de datos

            $consulta_correo = "SELECT id FROM usuarios WHERE correo = '$correo'";
            $resultado = $cn->query($consulta_correo);

            if ($resultado->num_rows > 0) {
                $mensaje = 'Este correo ya está registrado';
            } else {
                $sql = "INSERT INTO usuarios (nombres, apellidos, correo, contrasena) VALUES ('$nombres', '$apellidos', '$correo', '$contrasena_hash')";

                // Ejecutar la consulta y verificar si se ejecutó correctamente
                if ($cn->query($sql) === TRUE) {
                    $mensaje = 'Nuevo registro creado exitosamente';
                } else {
                    $mensaje = 'Error: ' . $sql . '<br>' . $cn->error;
                }
            }
        }
    }
    ?>

    <?php
    require_once 'header.php';
    ?>

    <form method="post">
        <div class="containerRegistrar">
            <section class="form-register">
                <h4>Formulario Registro</h4>
                <input class="controls" type="text" name="nombres" id="nombres" placeholder="Ingrese su Nombre" value="">
                <input class="controls" type="text" name="apellidos" id="apellidos" placeholder="Ingrese su Apellido" value="">
                <input class="controls" type="email" name="correo" id="correo" placeholder="Ingrese su Correo" value="">
                <input class="controls" type="password" name="contrasena" id="contrasena" placeholder="Ingrese su Contraseña" value="">
                <p>Estoy de acuerdo con <a href="#">Términos y Condiciones</a></p>
                <input class="botons" type="submit" value="Registrar" name="registro">
                <p><a class="buttom" href="Ingresar.php">Ya tengo cuenta</a></p>
                <?php
                if (!empty($mensaje)) {
                    echo '<p class="';
                    echo (strpos($mensaje, 'Nuevo registro creado exitosamente') !== false) ? 'mensaje-exito' : 'mensaje';
                    echo '">' . $mensaje . '</p>';
                }
                ?>
            </section>
        </div>
    </form>

    <?php
    require_once 'footer.php';
    ?>

</body>

</html>