<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/headerCSS.css" />
    <link rel="stylesheet" type="text/css" href="css/ventanaCarroCompra.css">
    <link rel="stylesheet" type="text/css" href="css/footerCSS.css">
    <script src="./js/ventanaCarroCompra.js" defer></script>
    <script src="./js/carritoService.js" defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>COMUNICATEC&reg; - Carro de Compras</title>
    <link rel="icon" href="img/favicon_2.png" /> <!-- Icono del sitio web -->
</head>

<body>

    <?php

    require_once 'header.php';
    ?>

    <main class="containerCC">
        <p id="carrito-vacio">Ups! No hay productos en el carrito</p>
        <section id="productos-container">
        </section>
        <section id="totales">
            <h2>Resumen de compra</h2>
            <div class="resumen-compra">
                <p>Total productos: <span id="unidades">0</span></p>
                <p>Total precio: <span id="precio">0</span></p>
                <button id="reiniciar">Reiniciar carrito</button>
                <a href="funcionCompra.php"><button>Comprar</button></a>
            </div>
        </section>
    </main>

    <?php
    require_once 'footer.php';
    ?>

</body>

</html>