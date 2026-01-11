<?php
session_start();
?>

<!DOCTYPE html>

<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/headerCSS.css" />
    <link rel="stylesheet" type="text/css" href="css/indexCSS.css">
    <link rel="stylesheet" type="text/css" href="css/footerCSS.css">
    <link rel="stylesheet" type="text/css" href="css/celularesTOP.css">
    <script src="./js/celularesTOP.js" defer></script>
    <script src="./js/carritoService.js" defer></script>
    <script src="js/tabsIndex.js" defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>COMUNICATEC&reg;</title>
    <link rel="icon" href="img/favicon_2.png" /> <!-- Icono del sitio web -->
</head>

<body>

    <?php

    require_once 'conectarDB.php';
    $cn = getConexion();

    $sqlIOS = "select id, nombre, tipo, precio, stock, cantVendidos, img, urlPHP from producto where tipo like 'ios' order by cantVendidos desc limit 4;";
    $sqlAndroid = "select id, nombre, tipo, precio, stock, cantVendidos, img, urlPHP from producto where tipo like 'android' order by cantVendidos desc limit 4;";

    $registro1 = mysqli_query($cn, $sqlIOS);
    $registro2 = mysqli_query($cn, $sqlAndroid);

    $resultadoIOS = [];
    $resultadoAndroid = [];

    while ($row = mysqli_fetch_assoc($registro1)) {
        $resultadoIOS[] = $row;
    }

    while ($row = mysqli_fetch_assoc($registro2)) {
        $resultadoAndroid[] = $row;
    }
    ?>

    <!-- Barra de navegación -->
    <?php
    require_once 'header.php';
    ?>
    <!-- Fin de la barra de navegación -->

    <main>

        <section class="bannerPrincipal"> <!-- Banner de bienvenida -->
            <h1 class="tituloPrincipal">BIENVENIDO A
                <br> COMUNICATEC
            </h1>
            <img src="img/fondo.png" alt="Fondo">
        </section>

        <h1 class="vendido-top">
            LOS CELULARES MÁS VENDIDOS
        </h1>


        <div class="Vendido">
            <div class="tab_header">
                <label class="active"><button class="tab_btn">IOS</button></label>
                <label><button class="tab_btn">Android</button></label>
            </div>

            <div class="celularesTOP">
                <div class="contenidoProductos active">
                    <section id="productos-IOS"></section>
                </div>
                <div class="contenidoProductos">
                    <section id="productos-Android"></section>
                </div>
            </div>
        </div>

    </main>

    <script>
        var celularesTopIOS = <?php echo json_encode($resultadoIOS); ?>;
        var celularesTopAndroid = <?php echo json_encode($resultadoAndroid); ?>;
    </script>

</body>
<!-- Footer -->
<?php
require_once 'footer.php';
?>
<!-- Fin del Footer -->

</html>