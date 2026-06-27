<?php

class GestorArchivos {
    
    private $archivo;                  
    private $directorioDestino;        
    private $tamanoMaximo;             
    private $extensionesPermitidas;   
    private $mimesPermitidos;         

    public function __construct($archivoRecibido, $directorioDestino = 'uploads/') {
        $this->archivo = $archivoRecibido;
        // Nos Aseguramos de que el Directorio Termine con una Barra Inclinada '/'
        $this->directorioDestino = rtrim($directorioDestino, '/') . '/';
        
        // Medida de Seguridad: Limitar Tamaño 
        $this->tamanoMaximo = 20 * 1024 * 1024; 
        
        // Medida de Seguridad: Definir Extensiones y Tipos MIME Permitidos
        $this->extensionesPermitidas = ['pdf', 'png', 'jpg'];
        
        $this->mimesPermitidos = [
            'pdf'  => 'application/pdf',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
        ];
    }

    // Validar Tamaño de Archivo
    private function validarTamano() {
        if ($this->archivo['size'] > $this->tamanoMaximo) {
            return false;
        }
        return true;
    }

    // Validar Extensión y Tipo MIME
    private function validarTipoYExtension() {

        // Obtener la Extensión del Archivo Subido
        $nombreOriginal = $this->archivo['name'];
        $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

        // Verificar si la Extensión Está en Nuestra Lista Permitida
        if (!in_array($extension, $this->extensionesPermitidas)) {
            return false;
        }

        // Obtener el Tipo MIME Real Leyendo la Cabecera Interna del Archivo
        $rutaTemporal = $this->archivo['tmp_name'];
        
        // (File Information) Para Analizar el Archivo Real
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeReal = finfo_file($finfo, $rutaTemporal);
        finfo_close($finfo);

        // Verificar si el Tipo MIME Real Obtenido Coincide con la Extensión Declarada
        if (!isset($this->mimesPermitidos[$extension]) || $this->mimesPermitidos[$extension] !== $mimeReal) {
            return false; 
        }

        return true;
    }

    // Generar un Nombre Seguro
    private function generarNombreSeguro() {
        $nombreOriginal = $this->archivo['name'];
        $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));

        // Creamos una cadena única aleatoria e irrepetible usando bytes criptográficos y el tiempo actual
        $codigoAleatorio = bin2hex(random_bytes(8)); 
        $marcaDeTiempo = time();                    
        
        return $codigoAleatorio . '_' . $marcaDeTiempo . '.' . $extension;
    }

    // Procesar la subida del archivo
    public function procesarYGuardar() {
        // Verificar si el Archivo se Subió Correctamente Mediante el Protocolo HTTP POST
        if (!is_uploaded_file($this->archivo['tmp_name'])) {
            return [
                'exito' => false,
                'mensaje' => 'Intento de subida inválido o archivo no recibido.'
            ];
        }

        // Validar el tamaño máximo 
        if (!$this->validarTamano()) {
            return [
                'exito' => false,
                'mensaje' => 'Seguridad: El archivo excede el tamaño máximo permitido de una 20 MB.'
            ];
        }

        // Validar tipo MIME y Extensión 
        if (!$this->validarTipoYExtension()) {
            return [
                'exito' => false,
                'mensaje' => 'Seguridad: Tipo de archivo no permitido o extensión no válida.'
            ];
        }

        // Renombrar de forma segura
        $nuevoNombre = $this->generarNombreSeguro();
        $rutaCompletaDestino = $this->directorioDestino . $nuevoNombre;

        // Intentar mover el archivo desde la carpeta temporal de PHP hacia nuestra carpeta protegida /uploads
        if (move_uploaded_file($this->archivo['tmp_name'], $rutaCompletaDestino)) {
            return [
                'exito' => true,
                'mensaje' => '¡Archivo procesado y guardado de forma segura!',
                'nombre_seguro' => $nuevoNombre,
                'nombre_original' => $this->archivo['name'],
                'tamano' => round($this->archivo['size'] / (1024 * 1024), 2) . ' MB',
                'tipo_mime' => $this->archivo['type']
            ];
        } else {
            return [
                'exito' => false,
                'mensaje' => 'Error: No se pudo almacenar el archivo en la carpeta de destino.'
            ];
        }
    }
}

?>