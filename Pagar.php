<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: Ingresar.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/headerCSS.css" />
    <link rel="stylesheet" type="text/css" href="css/pagarCSS.css" />
    <link rel="stylesheet" type="text/css" href="css/footerCSS.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="./js/carritoService.js" defer></script>
    <title>COMUNICATEC&reg; - Paga Completada</title>
    <link rel="icon" href="img/favicon_2.png" /> <!-- Icono del sitio web -->
</head>

<body>
    <?php

    require_once 'conectarDB.php';
    $cn = getConexion();

    if (isset($_SESSION['celulares'])) {
        // Obtiene el array de la variable de sesión
        $celulares = $_SESSION['celulares'];
        $contadorInserts = 0;
        $mensaje = '';
        $sumaTotales = 0;
        foreach ($celulares as $celular) {
            $idProd = $celular['id'];
            $nombreProd = $celular['nombre'];
            $tipoProd = $celular['tipo'];
            $stock = $celular['stock'];
            $cantidad = $celular['cantidad'];
            $precioProd = $celular['precio'];
            $img = $celular['img'];

            $total = $cantidad * $precioProd;

            $sumaTotales += $total;

            $usuarioID = $_SESSION['id'];

            // Consulta SQL de inserción
            $sqlInsert = "INSERT INTO historialUsuario(usuario_id, nombreProd, tipoProd, cantidad, precio, precio_total, fecha, img) VALUES(
            $usuarioID, '$nombreProd', '$tipoProd', $cantidad, $precioProd, $total, current_timestamp(), '$img');";



            // Ejecutar la consulta
            if ($cn->query($sqlInsert) === TRUE) {
                $contadorInserts++;

                $sqlUpdate = "UPDATE producto SET stock = stock - $cantidad, cantVendidos = cantVendidos + $cantidad WHERE id = $idProd";
                if ($cn->query($sqlUpdate) === TRUE) {
    ?><script>
                        localStorage.removeItem("celulares");
                    </script><?php
                                $mensaje = "Compra Completada";
                            } else {
                                $mensaje = "Error en la inserción: " . $cn->error;
                            }
                        } else {
                            $mensaje = "Error en la inserción: " . $cn->error;
                        }
                    }

                    if ($_SESSION['tipoEntrega'] == 'delibery') {
                        $sumaTotales += 9;
                    }
                } else {
                    $mensaje = "No hay datos de celulares en la sesión.";
                }

                require_once 'header.php';
                                ?>

    <div class="contenedor-Paga">
        <?php
        if (isset($mensaje) && !empty($mensaje)) {
            echo '<section>';
            echo $mensaje;
            echo '</section>';
        }
        ?>
        <div><a href="index.php">Regresar al index</a></div>
    </div>

    <?php
    require_once 'footer.php';
    ?>

</body>

</html>