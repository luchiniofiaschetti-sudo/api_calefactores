<?php
// Habilitar CORS para que Angular pueda consumir la API  
// Si el navegador hace la pregunta previa de seguridad (OPTIONS) debido al Basic Auth
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("Access-Control-Allow-Origin: http://localhost:4200");
    header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
    header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
    header("Access-Control-Allow-Credentials: true");
    http_response_code(200);
    exit();
}

// Para todas las demás peticiones comunes (GET, POST, etc.), se mantiene tu configuración original intacta:
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once __DIR__ . '/libs/router/router.php';
require_once __DIR__ . '/controllers/api_modelo_controller.php';
require_once __DIR__ . '/libs/jwt/jwtMiddleware.php';
require_once __DIR__ . '/Middleware/api_guardMiddleWare.php';
require_once __DIR__ . '/controllers/api_auth_controller.php';

$router = new Router();

//MiddleWare necesario para la creacion de token
$router->addMiddleware(new JWTMiddleware());

$router->addRoute('usuarios', 'GET', 'ApiAuthController', 'login');

// 1. Colección entera (Soporta por defecto, ordenamiento por cualquier atributo, filtros y paginado)
// Ejemplos en Postman: 
//   - Por defecto:        api/modelos
//   - Solo Ordenar:       api/modelos?sortBy=nombre&order=asc 
//   - Solo Filtrar:       api/modelos?campo=categoria&filtro=calefactor
//   - Combo (Ambos):      api/modelos?campo=categoria&filtro=calefactor&sortBy=nombre&order=desc
$router->addRoute('modelos', 'GET', 'ApiModeloController', 'listarModelos'); 
// 2. Obtener un elemento específico por su ID
//GET api/modelos/:id
$router->addRoute('modelos/:id', 'GET', 'ApiModeloController', 'obtenerModeloPorId');
// 3. Obtener sub-recursos asociados
//GET api/modelos/:id/calefactores
$router->addRoute('modelos/:id/calefactores', 'GET', 'ApiModeloController', 'listarCalefactoresPorModelo');

// Autentica al usuario
$router->addMiddleware(new GuardMiddleware());
// 4. Agregar un modelo
//POST api/modelos
$router->addRoute('modelos', 'POST', 'ApiModeloController', 'agregarModelo');
// 5. Modificar un modelo por ID
//PUT api/modelos/:id
$router->addRoute('modelos/:id_modelo', 'PUT', 'ApiModeloController', 'modificarModelo');
// 6. Eliminar un modelo
//DELETE api/modelos/:id
$router->addRoute('modelos/:id_modelo', 'DELETE', 'ApiModeloController', 'eliminarModelo');

$router->route($_GET["resource"] , $_SERVER["REQUEST_METHOD"]);