<?php

namespace Controllers;

use Model\Servicio;
use MVC\Router;

class ServicioController
{
    public static function index(Router $router)
    {
        session_start();
        isAdmin();
        $mensaje = '';
        $servicios = Servicio::all();
        $resultado = $_GET['respuesta'] ?? '';
        if (is_numeric($resultado)) {
            $mensaje = Notificaciones($resultado);
        }
        $router->render('servicios/index', [
            'nombre' => $_SESSION['nombre'],
            'servicios' => $servicios,
            'mensaje' => $mensaje
        ]);
    }
    public static function crearS(Router $router)
    {
        session_start();
        isAdmin();
        $servicio =  new Servicio();
        $alertas = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $servicio->sincronizar($_POST);
            $alertas = $servicio->validar();
            if (empty($alertas)) {
                $servicio->guardar();
                header('Location: /servicios?respuesta=1');
            }
        }
        $router->render('servicios/crear', [
            'nombre' => $_SESSION['nombre'],
            'servicio' => $servicio,
            'alertas' => $alertas
        ]);
    }
    public static function actualizar(Router $router)
    {
        session_start();
        isAdmin();
        $id = $_GET['id'];
        //valida que se entero el ID
        if (!is_numeric($id)) header('Location: /servicios');
        //busac el servcio
        $servicio =  Servicio::find($id);
        $alertas = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //sincroiza datos
            $servicio->sincronizar($_POST);
            $alertas = $servicio->validar();
            if (empty($alertas)) {
                $servicio->guardar();
                header('Location: /servicios?respuesta=2');
            }
        }
        $router->render('servicios/actualizar', [
            'nombre' => $_SESSION['nombre'],
            'alertas' => $alertas,
            'servicio' => $servicio
        ]);
    }
    public static function eliminar()
    {
        session_start();
        isAdmin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            //valida que se entero el ID
            if (!is_numeric($id)) header('Location: /servicios');
            //busac el servcio
            $servicio =  Servicio::find($id);
            if(!empty($servicio))
            {
                $servicio->eliminar();
                header('Location: /servicios?respuesta=3');
            }
        }
    }
}
