<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $primer_nombre = $_POST["primer_nombre"];
    $imagen_nombre = $_FILES["imagen_reclamante"]["name"];
    $imagen_temp = $_FILES["imagen_reclamante"]["tmp_name"];
    
    // Carpeta donde se guardarán las imágenes
    $carpeta_destino = "imagenreclamacion/";

    // Ruta completa para la imagen
    $imagen_ruta = $carpeta_destino . $imagen_nombre;
    
    if (move_uploaded_file($imagen_temp, $imagen_ruta)) {
        // Conexión a la base de datos (ajusta las credenciales)
        $mysqli = new mysqli("localhost", "root", "", "paginawebcelulares");

        if ($mysqli->connect_error) {
            die("Error en la conexión a la base de datos: " . $mysqli->connect_error);
        }

        // Insertar los datos en la base de datos
        $sql = "INSERT INTO libroReclamaciones(nombre, imagen) VALUES (?, ?)";
        $stmt = $mysqli->prepare($sql);
        
        $stmt->bind_param("ss", $primer_nombre, $imagen_ruta);
        
        if ($stmt->execute()) {
            echo "Reclamación y imagen guardadas exitosamente.";
        } else {
            echo "Error al guardar la reclamación: " . $stmt->error;
        }
        
        $stmt->close();
        $mysqli->close();
    } else {
        echo "Error al subir la imagen.";
    }
}
?>

