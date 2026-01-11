<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/headerCSS.css" />
    <link rel="stylesheet" type="text/css" href="css/nosotrosCSS.css">
    <link rel="stylesheet" type="text/css" href="css/footerCSS.css">
    <script src="./js/carritoService.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>COMUNICATEC&reg; - Nosotros</title>
    <link rel="icon" href="img/favicon_2.png" /> <!-- Icono del sitio web -->
</head>

<body>

    <?php
    require_once 'header.php';
    ?>

    <div class="containerNosot">
        <div class="container">
            <p>
            <h2>HISTORIA DE COMUNICATEC</h2>
            </p>
            <p>Un grupo de estudiantes apasionados por la innovación decidió unirse para crear una nueva página web dedicada exclusivamente a la última generación de teléfonos celulares. Su visión era proporcionar a los usuarios una experiencia de compra única y accesible para todos. Así nació "ComunicaTec". La página ofrece una amplia variedad de teléfonos móviles, desde modelos económicos hasta los últimos buques insignia de las principales marcas. Lo que realmente diferenciaba a ComunicaTec era su enfoque en la experiencia del cliente. Implementaron una función de comparación de productos que permitía a los usuarios evaluar fácilmente las especificaciones y características de diferentes teléfonos. Además, ofrecían reseñas honestas de productos escritas por expertos y por la comunidad de usuarios, lo que ayudaba a los compradores a tomar decisiones informadas.</p>
        </div>

        <div class="container">
            <p>
            <h2>MISIÓN</h2>
            </p>
            <p>La misión de ComunicaTec es brindar la mejor experiencia de usuario a sus clientes a través de hardware, software y servicios innovadores que vienen acompañados junto con nuestros equipos, creemos que estamos sobre la faz de la tierra para hacer grandes productos.</p>
        </div>

        <div class="container">
            <p>
            <h2>VISIÓN</h2>
            </p>
            <p>Mejorar la calidad de vida de nuestros clientes a través de tres pilares, profesionalismo, tecnología y trayectoria, para ser reconocidos como la tienda líder en ventas de smartphones.</p>
        </div>
    </div>

    <?php
    require_once 'footer.php';
    ?>

</body>

</html>