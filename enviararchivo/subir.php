<?php

// La Clase de Seguridad (GestorArchivos.php)
require_once 'GestorArchivos.php';
require_once 'ConexionBD.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Capturamos los Campos de Texto del Formulario Usando sus Atributos 'name'
    $nombreUsuario = $_POST['nombre_usuario'] ?? 'Anónimo';
    $correoUsuario = $_POST['correo_usuario'] ?? 'No especificado';
    
    // Capturamos el Archivo Subido Usando $_FILES y el name 'archivo_usuario' del HTML
    $archivoRecibido = $_FILES['archivo_usuario'] ?? null;

    if ($archivoRecibido && $archivoRecibido['error'] === UPLOAD_ERR_OK) {
        
        // Crear el Objeto (Instanciar)
        $gestor = new GestorArchivos($archivoRecibido, 'uploads/');
        
        // Ejecutamos el método público para validar y guardar el archivo de forma segura
        $resultado = $gestor->procesarYGuardar();

        // Evaluamos la respuesta que nos devuelve la clase
        if ($resultado['exito']) {
            
            // Si la clase procesó todo con éxito, extraemos la información de seguridad
            $nombreFisicoSeguro = $resultado['nombre_seguro'];   
            $nombreOriginalUsuario = $resultado['nombre_original']; 
            $tamanoArchivo = $resultado['tamano'];               
            $tipoMime = $resultado['tipo_mime'];  
            
            // Conectar phpMyAdmin
            $db = new ConexionBD();
            $db->registrarArchivo($nombreUsuario, $correoUsuario, $nombreFisicoSeguro, $nombreOriginalUsuario, $tamanoArchivo, $tipoMime);

            // Mensaje de Éxito
            mostrarPantallaResultado(true, $resultado['mensaje'], $nombreOriginalUsuario, $nombreFisicoSeguro, $tamanoArchivo, $nombreUsuario);
            
        } else {
            // Si no Pasó Alguna Regla de Seguridad
            mostrarPantallaResultado(false, $resultado['mensaje'], null, null, null, $nombreUsuario);
        }
    } else {
        mostrarPantallaResultado(false, "Error: No se ha seleccionado ningún archivo o la subida falló.", null, null, null, $nombreUsuario);
    }
} else {
    // Se Lo Redirige al Formulario
    header("Location: form.html");
    exit;
}

// Función Auxiliar Para la Subida del Archivo del Usuario
 
function mostrarPantallaResultado($exito, $mensaje, $nombreOriginal, $nombreSeguro, $tamano, $usuario) {
    $colorAlerta = $exito ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
    $titulo = $exito ? '¡Subida Exitosa!' : 'Alerta de Seguridad';
    
    echo "
    <!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Resultado - Gestor</title>
        <script src='https://cdn.tailwindcss.com'></script>
    </head>
    <body class='bg-gray-100 min-h-screen flex flex-col justify-between font-sans'>
        
        <!-- Tu misma barra de navegación de tu diseño -->
        <header class='bg-black text-white p-4 shadow-md'>
            <nav class='container mx-auto flex justify-center space-x-8 text-lg font-semibold'>
                <a href='index.html' class='hover:text-gray-300'>Inicio</a>
                <a href='form.html' class='hover:text-gray-300'>Formulario</a>
                <a href='gestor.php' class='hover:text-gray-300'>Gestor Documental</a>
            </nav>
        </header>

        <!-- Contenido -->
        <main class='container mx-auto mt-10 p-4 max-w-lg flex-grow'>
            <div class='bg-white rounded-2xl shadow-xl p-8 border border-gray-200'>
                <h2 class='text-2xl font-bold text-gray-800 mb-6 text-center'>$titulo</h2>
                
                <div class='border-l-4 p-4 mb-6 rounded-r-lg $colorAlerta'>
                    <p class='font-medium'>$mensaje</p>
                </div>";

                if ($exito) {
                    echo "
                    <div class='bg-gray-50 rounded-xl p-4 text-sm text-gray-600 space-y-3 border border-gray-100'>
                        <p><strong>Subido por:</strong> " . htmlspecialchars($usuario) . "</p>
                        <p><strong>Nombre Original:</strong> " . htmlspecialchars($nombreOriginal) . "</p>
                        <p><strong>Guardado como (Seguro):</strong> <span class='font-mono text-xs bg-gray-200 px-1 rounded block mt-1 break-all'>$nombreSeguro</span></p>
                        <p><strong>Tamaño:</strong> $tamano</p>
                    </div>";
                }

    echo "
                <div class='mt-8 flex flex-col space-y-3'>
                    <a href='form.html' class='bg-black text-white text-center py-3 rounded-xl font-bold hover:bg-gray-800 transition shadow-md'>
                        Volver al Formulario
                    </a>
                </div>
            </div>
        </main>

        <footer class='bg-black text-white p-4 text-center text-sm mt-10'>
            <p>© " . date('Y') . " - Gestor Documental Seguro</p>
        </footer>
    </body>
    </html>";
}

?>