<?php

// Script Para Descargar Archivos de Forma Segura
require_once 'ConexionBD.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $db = new ConexionBD();
    
    // Obtener la Información del Archivo Desde la Base de Datos
    $archivo = $db->obtenerArchivoPorId($id);
    
    if ($archivo) {
        // La ruta donde están físicamente almacenados los archivos en tu servidor
        $rutaArchivo = 'uploads/' . $archivo['nombre_seguro'];

        // Verificar Físicamente si el Archivo Existe en el Disco
        if (file_exists($rutaArchivo)) {

            if (ob_get_level()) {
                ob_end_clean();
            }

            // Configurar las Cabeceras HTTP Para Forzar la Descarga Segura
            header('Content-Description: File Transfer');
            header('Content-Type: ' . $archivo['tipo_mime']);
            header('Content-Disposition: attachment; filename="' . basename($archivo['nombre_original']) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($rutaArchivo));
            
            // Leer el Archivo y Enviarlo Directamente al Navegador del Usuario
            readfile($rutaArchivo);
            exit;
        } else {
            die("Error: El archivo físico no existe en el servidor. Pudo haber sido eliminado manualmente.");
        }
    } else {
        die("Error: Archivo no encontrado en la base de datos.");
    }
} else {
    die("Error: ID de archivo no especificado.");
}

?>