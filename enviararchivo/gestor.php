<?php

require_once 'ConexionBD.php';
$conexion = new ConexionBD();

// Mensajes de feedback Para el Usuario
$mensajeAlerta = '';
$tipoAlerta = ''; // 'exito' o 'error'

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'renamed') {
        $mensajeAlerta = '¡El nombre amigable del archivo ha sido actualizado con éxito!';
        $tipoAlerta = 'exito';
    } elseif ($_GET['status'] === 'deleted') {
        $mensajeAlerta = '¡El archivo y su registro han sido eliminados de forma segura!';
        $tipoAlerta = 'exito';
    } elseif ($_GET['status'] === 'error') {
        $mensajeAlerta = 'Ocurrió un inconveniente al procesar la operación solicitada.';
        $tipoAlerta = 'error';
    }
}

// Procesar Renombrado
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'renombrar') {
    $id = intval($_POST['id']);
    $nuevoNombre = trim($_POST['nuevo_nombre']);
    
    if ($id > 0 && !empty($nuevoNombre)) {
        // Obtenemos los Metadatos del Archivo
        $archivo = $conexion->obtenerArchivoPorId($id);
        if ($archivo) {
            $extensionOriginal = pathinfo($archivo['nombre_original'], PATHINFO_EXTENSION);
            $extensionNueva = pathinfo($nuevoNombre, PATHINFO_EXTENSION);
            
            // Si el Usuario Olvidó Escribir la Extensión, se la Concatenamos Automáticamente
            if (strtolower($extensionOriginal) !== strtolower($extensionNueva)) {
                $nuevoNombre .= '.' . $extensionOriginal;
            }
            
            if ($conexion->actualizarNombreOriginal($id, $nuevoNombre)) {
                header("Location: gestor.php?status=renamed");
                exit;
            } else {
                header("Location: gestor.php?status=error");
                exit;
            }
        }
    }
}

// Consultamos Todos los Archivos de la Base de Datos
$listaArchivos = $conexion->obtenerArchivos();

// Función Para Renderizar Iconos Según el Formato MIME
 
function obtenerIconoSegunMIME($mime) {
    if (strpos($mime, 'pdf') !== false) {
        // Icono PDF (Rojo)
        return '
        <div class="p-2 bg-red-100 text-red-600 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
            </svg>
        </div>';
    } elseif (strpos($mime, 'image') !== false) {
        // Icono Imagen (Verde)
        return '
        <div class="p-2 bg-green-100 text-green-600 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>';
    } else {
        // Icono Genérico (Gris)
        return '
        <div class="p-2 bg-gray-100 text-gray-600 rounded-lg">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
        </div>';
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentación</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .dropdown-menu {
            transition: opacity 0.15s ease, transform 0.15s ease;
        }
    </style>
</head>
<body>
    
    <header class="bg-black text-white p-4 shadow-md">
        <nav class="container mx-auto flex justify-center items-center gap-x-[40px] text-lg font-normal">
            <a href="index.html" class="hover:text-gray-400 transition">Inicio</a>
            <a href="form.html" class="hover:text-gray-400 transition">Formulario</a>
            <a href="gestor.php" class="text-white border-b-2 border-white pb-1">Gestor Documental</a>
        </nav>
    </header>

    <!-- Contenido Principal -->
    <main class="flex-grow max-w-7xl w-full mx-auto px-6 py-10">
        
        <!-- Alertas dinámicas -->
        <?php if (!empty($mensajeAlerta)): ?>
            <div id="banner-alerta" class="mb-6 p-4 rounded-xl border flex items-center justify-between <?php echo $tipoAlerta === 'exito' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-rose-50 border-rose-200 text-rose-800'; ?>">
                <div class="flex items-center space-x-3">
                    <p class="font-medium text-sm"><?php echo $mensajeAlerta; ?></p>
                </div>
                <button onclick="document.getElementById('banner-alerta').remove()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
        <?php endif; ?>

        <!-- Encabezado -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800">Repositorio Seguro de Documentos</h1>
            <p class="text-gray-500 mt-2">Visualiza, descarga, renombra y elimina archivos del servidor.</p>
        </div>

        <!-- Tabla interactiva -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-visible">
            <div class="overflow-x-auto overflow-y-visible">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-200 text-gray-600 text-xs font-bold uppercase tracking-wider">
                            <th class="py-5 px-6">Nombre</th>
                            <th class="py-5 px-6">Subido Por</th>
                            <th class="py-5 px-6">Tamaño</th>
                            <th class="py-5 px-6">Fecha</th>
                            <th class="py-5 px-6 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm text-gray-600">
                        <?php if (empty($listaArchivos)): ?>
                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-500">
                                    No hay archivos resguardados todavía.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($listaArchivos as $archivo): ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="py-5 px-6 font-medium text-gray-800">
                                        <div class="flex items-center space-x-3">
                                            <?php echo obtenerIconoSegunMIME($archivo['tipo_mime']); ?>
                                            <div class="max-w-xs truncate">
                                                <span class="block truncate font-bold text-black" title="<?php echo htmlspecialchars($archivo['nombre_original']); ?>">
                                                    <?php echo htmlspecialchars($archivo['nombre_original']); ?>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-5 px-6">
                                        <span class="font-medium text-gray-700"><?php echo htmlspecialchars($archivo['nombre_usuario']); ?></span>
                                    </td>
                                    <td class="py-5 px-6 text-gray-700 font-medium">
                                        <?php echo $archivo['tamano']; ?>
                                    </td>
                                    <td class="py-5 px-6 text-gray-500">
                                        <?php echo date('d/m/Y H:i', strtotime($archivo['fecha_subida'])); ?>
                                    </td>
                                    <td class="py-5 px-6 text-center relative overflow-visible">
                                        <div class="inline-block text-left">
                                            <!-- Botón de 3 puntos -->
                                            <button onclick="toggleDropdown(event, 'dropdown-<?php echo $archivo['id']; ?>')" 
                                                    class="p-2 hover:bg-gray-200 rounded-lg transition focus:outline-none text-gray-600 font-bold" 
                                                    title="Opciones">
                                                ⋮
                                            </button>

                                            <!-- Dropdown Flotante -->
                                            <div id="dropdown-<?php echo $archivo['id']; ?>" 
                                                 class="dropdown-menu absolute right-10 mt-0 w-40 bg-white border border-gray-200 rounded-xl shadow-xl z-50 py-1 hidden opacity-0 scale-95 origin-top-right transition">
                                                
                                                <button onclick="abrirModalRenombrar(<?php echo $archivo['id']; ?>, '<?php echo addslashes(htmlspecialchars($archivo['nombre_original'])); ?>')"
                                                        class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center space-x-2 text-sm">
                                                    <span>Renombrar</span>
                                                </button>

                                                <a href="descarga.php?id=<?php echo $archivo['id']; ?>" 
                                                   class="w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100 flex items-center space-x-2 text-sm">
                                                    <span>Descargar</span>
                                                </a>

                                                <div class="border-t border-gray-100 my-1"></div>

                                                <a href="eliminar.php?id=<?php echo $archivo['id']; ?>" 
                                                   onclick="return confirmarEliminacion('<?php echo addslashes(htmlspecialchars($archivo['nombre_original'])); ?>')"
                                                   class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 flex items-center space-x-2 text-sm">
                                                    <span>Eliminar</span>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL DE RENOMBRADO -->
    <div id="modalRenombrar" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300">
        <div class="bg-white rounded-2xl max-w-md w-full mx-4 shadow-2xl border border-gray-200 overflow-hidden transform scale-95 transition-transform duration-300">
            <div class="bg-black px-6 py-4 flex justify-between items-center text-white">
                <h3 class="font-bold text-lg">Modificar Nombre Visual</h3>
                <button onclick="cerrarModalRenombrar()" class="text-gray-400 hover:text-white transition text-xl">&times;</button>
            </div>
            <form action="gestor.php" method="POST" class="p-6">
                <input type="hidden" name="action" value="renombrar">
                <input type="hidden" id="modalId" name="id">
                
                <div class="mb-5">
                    <label for="nuevo_nombre" class="block text-sm font-semibold text-gray-700 mb-2">Nuevo Nombre</label>
                    <input type="text" id="modalInputNombre" name="nuevo_nombre" required
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-black focus:bg-white transition text-gray-800 font-medium">
                </div>

                <div class="flex justify-end space-x-3 pt-2">
                    <button type="button" onclick="cerrarModalRenombrar()" 
                            class="px-5 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl text-sm font-semibold transition">
                        Cancelar
                    </button>
                    <button type="submit" 
                            class="px-5 py-2.5 bg-black hover:bg-gray-800 text-white rounded-xl text-sm font-semibold shadow-md transition">
                        Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

    <footer class="bg-black text-white text-center text-sm py-7 mt-12">
        <p>@JuanConza / jconza06@gmail.com</p>
    </footer>

    <!-- JavaScript --> 
    <script>
    // 1. Cambiamos el nombre a toggleDropdown para que coincida con el botón
    function toggleDropdown(event, id) {
        event.stopPropagation();
        
        // 2. Buscamos el menú específico por ID
        const menu = document.getElementById(id); // Pasamos el ID completo
        
        // 3. Usamos '.dropdown-menu' porque es la clase que tienes en tu HTML
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            if (m !== menu) {
                m.classList.add('hidden');
                m.classList.add('opacity-0');
                m.classList.add('scale-95');
            }
        });

        // 4. Alternamos las clases para mostrarlo
        if (menu) {
            menu.classList.toggle('hidden');
            // Un pequeño delay para que la animación CSS surta efecto
            setTimeout(() => {
                menu.classList.toggle('opacity-0');
                menu.classList.toggle('scale-95');
            }, 10);
        }
    }

    // Cierra todo al hacer clic fuera
    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu').forEach(m => {
            m.classList.add('hidden');
            m.classList.add('opacity-0');
            m.classList.add('scale-95');
        });
    });

    function abrirModalRenombrar(id, nombre) {
        document.getElementById('modalId').value = id;
        document.getElementById('modalInputNombre').value = nombre;
        const modal = document.getElementById('modalRenombrar');
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
        }, 10);
    }

    function cerrarModalRenombrar() {
        const modal = document.getElementById('modalRenombrar');
        modal.classList.add('opacity-0');
        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300); 
    }
</script>

</body>
</html>