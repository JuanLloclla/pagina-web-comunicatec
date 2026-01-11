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
    <link rel="stylesheet" type="text/css" href="css/ingresarCSS.css">
    <link rel="stylesheet" type="text/css" href="css/footerCSS.css">
    <script src="./js/carritoService.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>COMUNICATEC&reg;</title>
    <link rel="icon" href="img/favicon_2.png" /> <!-- Icono del sitio web -->

</head>

<body>
    <!-- Barra de navegación -->
    <?php

    require_once 'header.php';
    ?>
    <!-- Fin de la barra de navegación -->
    <div class="containerLogin">
        <section class="form-login">
            <h5>Ingresar</h5>

            <?php
            if (isset($_SESSION['login_error'])) {
                echo '<p class="error-message">' . $_SESSION['login_error'] . '</p>';
                unset($_SESSION['login_error']);
            }

            ?>

            <form action="VerificarIngresar.php" method="post">
                <input class="controls" type="text" name="correo" id="correo" value="" placeholder="Correo">
                <input class="controls" type="password" name="contrasena" id="contrasena" value="" placeholder="Contraseña">
                <input class="buttons" type="submit" value="Ingresar">
            </form>

            <p class="buttom"><a href="Registrarse.php">¿No tienes cuenta? Registrate</a></p>
        </section>
    </div>
    <!-- Footer -->
    <?php
    require_once 'footer.php';
    ?>
    <!-- Fin del Footer -->
</body>

</html>