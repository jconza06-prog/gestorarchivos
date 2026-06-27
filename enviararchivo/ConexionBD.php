<?php

class ConexionBD {
    // Atributos de Conexión
    private $host = '127.0.0.1';
    private $port = '3307';
    private $dbName = 'gestor_archivos';
    private $user = 'root';
    private $password = '1234';              
    private $charset = 'utf8mb4';
    private $conexion;

    // Inicializa la Conexión PDO de Forma Segura.
      
    public function __construct() {
        try {
            
            $dsn = "mysql:host={$this->host};port={$this->port};dbname={$this->dbName};charset={$this->charset}";
            
            // Opciones de Seguridad 
            $opciones = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // Activa el Reporte de Errores Como Excepciones
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // Devuelve los Resultados Como Arreglos Asociativos
                PDO::ATTR_EMULATE_PREPARES   => false,                    // Desactiva la Emulación Para Mayor Seguridad Anti SQL-Injection
            ];
            
            $this->conexion = new PDO($dsn, $this->user, $this->password, $opciones);
        } catch (PDOException $e) {
            // Mensaje de Error de Conexión, Detiene la Ejecución y Avisa
            die("Error crítico de conexión a la Base de Datos: " . $e->getMessage());
        }
    }

    // Registrar un Archivo en la Base de Datos y Guarda de Forma Lógica los Metadatos de los Archivos Subidos.
    public function registrarArchivo($usuario, $correo, $nombreSeguro, $nombreOriginal, $tamano, $mime) {
        $sql = "INSERT INTO archivos (nombre_usuario, correo_usuario, nombre_seguro, nombre_original, tamano, tipo_mime) 
                VALUES (:usuario, :correo, :nombre_seguro, :nombre_original, :tamano, :mime)";
        
        try {
            // Sentencias Preparadas (Para prevenir ataques de Inyección SQL)
            $stmt = $this->conexion->prepare($sql);
            return $stmt->execute([
                ':usuario'         => htmlspecialchars($usuario),
                ':correo'          => htmlspecialchars($correo),
                ':nombre_seguro'   => $nombreSeguro,
                ':nombre_original' => htmlspecialchars($nombreOriginal),
                ':tamano'          => $tamano,
                ':mime'            => $mime
            ]);
        } catch (PDOException $e) {
            error_log("Error al registrar archivo: " . $e->getMessage());
            return false;
        }
    }

    // Obtener Todos los Archivos Registrados
    public function obtenerArchivos() {
        $sql = "SELECT * FROM archivos ORDER BY fecha_subida DESC";
        try {
            $stmt = $this->conexion->query($sql);
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al consultar archivos: " . $e->getMessage());
            return [];
        }
    }

    // Obtener Archivo Específico por su ID Único
    public function obtenerArchivoPorId($id) {
        $sql = "SELECT * FROM archivos WHERE id = :id LIMIT 1";
        try {
            $stmt = $this->conexion->prepare($sql);
            $stmt->execute([':id' => $id]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error al buscar archivo por ID: " . $e->getMessage());
            return false;
        }
    }

    // Renombrado Lógico
    public function actualizarNombreOriginal($id, $nuevoNombre) {
        $sql = "UPDATE archivos SET nombre_original = :nuevo WHERE id = :id";
        try {
            $stmt = $this->conexion->prepare($sql);
            return $stmt->execute([
                ':nuevo' => htmlspecialchars($nuevoNombre),
                ':id'    => $id
            ]);
        } catch (PDOException $e) {
            error_log("Error al renombrar archivo: " . $e->getMessage());
            return false;
        }
    }

    // Eliminar el Registro de la Base de Datos
    public function eliminarRegistro($id) {
        $sql = "DELETE FROM archivos WHERE id = :id";
        try {
            $stmt = $this->conexion->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error al eliminar registro: " . $e->getMessage());
            return false;
        }
    }
}

?>