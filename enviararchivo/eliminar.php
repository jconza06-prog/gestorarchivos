<?php

// Script Para Eliminar Archivos de Manera Segura
require_once 'ConexionBD.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $db = new ConexionBD();
    
    // Obtener la Información del Archivo Para Saber su Nombre Seguro en el Disco
    $archivo = $db->obtenerArchivoPorId($id);
    
    if ($archivo) {
        $rutaArchivo = 'uploads/' . $archivo['nombre_seguro'];
        
        // Intentar Borrar Primero el Archivo Físico del Disco del Servidor
        if (file_exists($rutaArchivo)) {
            
            if (!unlink($rutaArchivo)) {
                error_log("No se pudo eliminar el archivo físico en la ruta: " . $rutaArchivo);
            }
        }
        
        // Eliminar el Registro en la Base de Datos
        $db->eliminarRegistro($id);
        
        // Redirigir de Nuevo al Gestor de Archivos
        header("Location: gestor.php");
        exit;
    } else {
        die("Error: El archivo que intentas eliminar no existe.");
    }
} else {
    die("Error: ID de archivo inválido.");
}

?>