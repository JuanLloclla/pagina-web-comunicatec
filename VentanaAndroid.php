<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/headerCSS.css" />
    <link rel="stylesheet" type="text/css" href="css/ventanaAndroidCSS.css">
    <link rel="stylesheet" type="text/css" href="css/footerCSS.css">
    <script src="./js/ventanaAndroid.js" defer></script>
    <script src="./js/carritoService.js" defer></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>COMUNICATEC&reg; - Celulares Android</title>
    <link rel="icon" href="img/favicon_2.png" /> <!-- Icono del sitio web -->
</head>

<body>

    <?php

    require_once 'conectarDB.php';
    $cn = getConexion();

    $sql = "select id, nombre, tipo, precio, stock, cantVendidos, img, urlPHP from producto where tipo like 'android';";
    $registros = mysqli_query($cn, $sql);
    $resultado = [];

    while ($row = mysqli_fetch_assoc($registros)) {
        $resultado[] = $row;
    }
    ?>

    <?php
    require_once 'header.php';
    ?>

    <main class="containerAndroid">
        <section id="productos-container"></section>
    </main>

    <?php
    require_once 'footer.php';
    ?>

    <script>
        var celulares = <?php echo json_encode($resultado); ?>;
    </script>

</body>

</html>