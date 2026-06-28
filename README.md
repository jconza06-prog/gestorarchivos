**Sistema de Gestión de Carga de Archivos**

**Descripción del Sistema**

Este sistema permite la carga segura de archivos al servidor a través de una interfaz web. 
Su función principal es gestionar la recepción de documentos, asegurando que se almacenen de manera controlada y verificada.


**Instrucciones de Uso**

Acceso: Abrir la pagina de Formulario (form.html) en el sitio web.
Selección: Seleccionar un archivo desde el equipo local utilizando el botón de exploración.
Carga: Presionar el botón "Subir" para enviar el archivo al servidor.
Validación: El sistema confirmará si el archivo se subió correctamente o si ocurrió algún error en el proceso.


**Explicación de la Clase Utilizada**

El sistema utiliza una clase centralizada para manejar la lógica de subida, lo que permite:

- Encapsular las reglas de validación en un solo lugar.
- Gestionar de forma orientada a objetos el nombre y la ruta de destino.
- Centralizar el manejo de errores para mejorar el mantenimiento del código.


**Medidas de Seguridad Aplicadas**

Para proteger el servidor, se han implementado las siguientes restricciones críticas:

- Validación de Extensiones: Solo se permiten tipos de archivos específicos (ej. .pdf, .jpg, .png) para prevenir la ejecución de scripts maliciosos
si se intenta subir un archivo o imagen con las extenciones que no están permitidas aparecera un mensaje en la pantalla "Seguridad: Tipo de archivo no permitido o extensión no válida.".
- Límite de Tamaño: Se ha establecido un peso máximo permitido para evitar ataques de denegación de servicio (DoS) por saturación de almacenamiento, el peso maximo de los archivos subidos es de 20 MB,
si se pasa del peso permitido aparecera un mensaje en la pantalla "Seguridad: El archivo excede el tamaño máximo permitido de una 20 MB.".
- Sanitización de Nombres: Los nombres de los archivos se procesan para eliminar caracteres especiales, evitando rutas de directorio peligrosas o colisiones.
- En la Base de Datos se guardaran con bits aletorios, esta es una medida de seguridad para evitar duplicación
$codigoAleatorio = bin2hex(random_bytes(8)); 
  $marcaDeTiempo = time();

**Archivos usados**

index.html              Pequeños párrafos para mejor aspecto visual. 
form.html               Formulario.
gestor.php              La pagina de Gestor Documental donde se ve todo lo subido por los usuarios.
estilos.css             Para mejor aspecto visual a la pagina.
GestorArchivos.php      Clase donde también se realizo las medidas de seguridad.
subir.php               Para que los archivos se suban correctamente en la Base de Datos y se visualice en la pagina Gestor Documental.
ConexionBD.php          Clase ConexionBD para la conexion con la base de datos:
  class ConexionBD {
      // Atributos de Conexión
      private $host = '127.0.0.1';
      private $port = '3307';
      private $dbName = 'gestor_archivos';
      private $user = 'root';
      private $password = '1234';              
      private $charset = 'utf8mb4';
      private $conexion; 
descarga.php            Para que la descarga de archivos e imagenes sean correcta y sin errores.
eliminar.php            Para la eliminación de los archivos, tanto de la Base de Datos como de la pagina Gestor Documental.
/uploads                Repositorio donde se almacenarán todos los archivos cargados por los usuarios.
  .htaccess             Medida de seguridad crítica para evitar que los atacantes ejecuten código malicioso en tu servidor.
