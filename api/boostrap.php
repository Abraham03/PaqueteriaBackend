<?php
/**
 * BOOTSTRAP DE LA APLICACIÓN
 * Carga configuraciones iniciales y el autoloader de clases.
 */

// 1. Cargar Configuración de Base de Datos y Zona Horaria
require_once __DIR__ . '/config/DatabaseConfig.php';
date_default_timezone_set('America/Mexico_City');

// 2. Autoloader Dinámico (Carga clases automáticamente sin require_once)
spl_autoload_register(function ($className) {
    $baseDir = __DIR__ . '/src/';
    
    // Lista de carpetas del proyecto de Logística donde PHP buscará las clases
    $folders = [
        '',                     // Para buscar en la raíz de src/ (Ej. Database.php)
        'Controller/Api/',      // Para buscar tus Controladores
        'Repository/',          // Para buscar tus clases con SQL
        'Utils/'                // Para buscar Response.php, Logger, etc.
    ];

    foreach ($folders as $folder) {
        $file = $baseDir . $folder . $className . '.php';
        if (file_exists($file)) {
            require_once $file;
            return; // Se detiene una vez que encuentra y carga el archivo
        }
    }
});
?>