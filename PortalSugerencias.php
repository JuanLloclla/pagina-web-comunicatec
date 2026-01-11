<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="css/headerCSS.css" />
    <link rel="stylesheet" type="text/css" href="css/portalSugerenciasCSS.css">
    <link rel="stylesheet" type="text/css" href="css/footerCSS.css">
    <script src="./js/carritoService.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>COMUNICATEC&reg; - Portal de Sugerencias</title>
    <link rel="icon" href="img/favicon_2.png" /> <!-- Icono del sitio web -->
</head>

<body>

    <?php
    require_once 'header.php';
    ?>

    <div class="containerPS">
        <form action="procesarSugerencia.php" method="post" enctype="multipart/form-data">
            <fieldset>
                <legend>Portal de Sugerencias</legend>
                <select name="Documentos">
                    <option value="d" selected>DNI</option>
                    <option value="c">Carnet de Identidad</option>
                    <input type="text" name="NroDoc" placeholder="Nro Documento *" required title="Nro Documento *" pattern="{0-9}+" maxlength="8" />
                    <input type="text" name="primer_nombre" placeholder="Primer Nombre*" required title="Primer Nombre *" maxlength="20" />
                    <input type="text" name="segundo_nombre" placeholder="Segundo Nombre*" required title="Segundo Nombre *" maxlength="20" />
                    <input type="text" name="primer_apellido" placeholder="Primer Apellido *" required title="Primer Apellido *" maxlength="20" />
                    <input type="text" name="segundo_apellido" placeholder="Segundo Apellido *" required title="Segundo Apellido *"  maxlength="20" />
                    <input type="text" name="Celular" placeholder="Celular *" required title="Celular *" pattern="{0-9}+" maxlength="9" />
                    <input type="text" name="Correo" placeholder="Correo *" required title="Correo *" maxlength="50" />
                    <label>Observaciones</label>
                    <textarea name="Obs" rows="4">
                    </textarea>
                    <div class="input-group">
                        <label for="imagen_reclamante">Adjuntar una imagen:NO debe ser mayor a 2MB</label>
                        <input type="file" id="imagen_reclamante" name="imagen_reclamante" accept="image/*">
                    </div>

                    <!-- Vista previa de la imagen -->
                    <div class="input-group">
                        <label>Vista Previa de la Imagen:</label><br>
                        <img id="vista_previa" src="#" alt="Vista Previa" style="max-width: 300px; max-height: 300px;">
                    </div>

                    <div class="input-group">
                        <label for="pedido_consumidor">Pedido del consumidor:</label>
                        <textarea id="pedido_consumidor" name="pedido_consumidor" rows="4"></textarea>
                    </div>
                    <input type="submit" value="Enviar" />
            </fieldset>

        </form>

    </div>

    <script>
        // Función para mostrar la vista previa de la imagen
        function mostrarVistaPrevia(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();

                reader.onload = function(e) {
                    // Asignar la vista previa a la imagen
                    document.getElementById('vista_previa').src = e.target.result;
                };

                reader.readAsDataURL(input.files[0]);
            }
        }

        // Escuchar cambios en el input de imagen
        document.getElementById('imagen_reclamante').addEventListener('change', function() {
            mostrarVistaPrevia(this);
        });
    </script>

    <?php
    require_once 'footer.php';
    ?>

</body>

</html>