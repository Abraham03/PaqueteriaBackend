<?php
// 1. Configuración estricta de errores (Útil para desarrollo, apagar en producción)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// 2. Encabezados CORS (Vital para que Flutter y la Web se puedan conectar)
header("Access-Control-Allow-Origin: *"); // En producción puedes cambiar '*' por tu dominio
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

// Responder OK a las peticiones OPTIONS (Pre-flight de Flutter/Navegadores)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}


// 4. Capturar la URI y el Método HTTP
$method = $_SERVER['REQUEST_METHOD'];
// Limpiamos la URI para ignorar subcarpetas si estás en /apps/Paqueteria/api/...
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uriPath = str_replace('/apps/Paqueteria/api', '', $requestUri); // Ajusta esto según tu URL real

// 5. El "Switch" de Rutas (Aquí iremos conectando los controladores)
try {
    switch (true) {
        
        // --- RUTA DE PRUEBA ---
        case ($method === 'GET' && $uriPath === '/ping'):
            Response::success('El API de Tech Solutions está funcionando correctamente.');
            break;

        // --- RUTAS DE PAQUETES (Próximamente) ---
        // case ($method === 'POST' && $uriPath === '/paquetes/crear'):
        //     require_once __DIR__ . '/src/Controller/Api/PaqueteController.php';
        //     $controller = new PaqueteController();
        //     $controller->store();
        //     break;

        // Si la ruta no existe
        default:
            Response::error('Ruta no encontrada', Response::HTTP_NOT_FOUND);
            break;
    }
} catch (Exception $e) {
    // Si algo explota, capturamos el error sin romper el formato JSON
    Response::error('Error interno del servidor: ' . $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
}
?>