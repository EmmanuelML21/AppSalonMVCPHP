<?php 

require_once __DIR__ . '/../includes/app.php';

use Controllers\AdminController;
use Controllers\APIcontroller;
use Controllers\CitaController;
use Controllers\LoginController;
use Controllers\ServicioController;
use MVC\Router;

$router = new Router();

//Iniciar seccion
$router->get('/' , [LoginController::class, 'login']);
$router->post('/' , [LoginController::class, 'login']);
$router->get('/logout' , [LoginController::class, 'logout']);

//recuperar pasword
$router->get('/recuperar',[LoginController::class, 'recuperar']);
$router->post('/recuperar',[LoginController::class, 'recuperar']);
$router->get('/restablecer',[LoginController::class, 'restablecer']);
$router->post('/restablecer',[LoginController::class, 'restablecer']);

//crear cuenta
$router->get('/crear_cuenta',[LoginController::class, 'crear']);
$router->post('/crear_cuenta',[LoginController::class, 'crear']);

//confrimar cuenta
$router->get('/validar-cuenta', [LoginController::class, 'validar']);
$router->get('/mensaje', [LoginController::class, 'mensaje']);

/*Area privada*/
$router->get('/cita',[CitaController::class, 'index']);
//area de administracion
$router->get('/admin',[AdminController::class, 'index']);
//serviocios CRUD
$router->get('/servicios',[ServicioController::class, 'index']);
$router->get('/servicios/crear',[ServicioController::class, 'crearS']);
$router->post('/servicios/crear',[ServicioController::class, 'crearS']);
$router->get('/servicios/actualizar',[ServicioController::class, 'actualizar']);
$router->post('/servicios/actualizar',[ServicioController::class, 'actualizar']);
$router->post('/servicios/eliminar',[ServicioController::class, 'eliminar']);

//API de citas
$router->get('/api/servicios', [APIcontroller::class, 'index']);
$router->post('/api/citas', [APIcontroller::class, 'guardar']);
$router->post('/api/eliminar', [APIcontroller::class, 'eliminar']);
// Comprueba y valida las rutas, que existan y les asigna las funciones del Controlador 
$router->comprobarRutas();