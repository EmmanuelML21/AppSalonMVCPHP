<?php

namespace Controllers;

use Classes\Email;
use Model\Usuario;
use MVC\Router;

class LoginController
{
    public static function login(Router $router)
    {
        $alertas = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            //que gurade el post
            $auth = new Usuario($_POST);
            //validar campos
            $alertas = $auth->validarLogin();
            //si no hay alertas
            if(empty($alertas)){
                //comprobar que exista el usuario
                $usuario =  Usuario::where('email', $auth->email);
                if($usuario){
                    //verificar el password y si confrimo su email
                    if($usuario->comprobarPasswordAndVerificado($auth->password)){
                        //autenticar usuario
                        session_start();
                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['nombre'] = $usuario->nombre . " " . $usuario->apellido;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;
                        //redireccionar
                        if($usuario->admin === "1"){
                            $_SESSION['admin'] = $usuario->admin ?? null;
                            header('Location: /admin');
                        }else{
                            header('Location: /cita');
                        }
                    }
                }else{
                    Usuario::setAlerta('error','El email ingresado no esta registrado');
                }
            }
        }
        //llamar alertas
        $alertas = Usuario::getAlertas();
        $router->render('auth/login', [
            'alertas' => $alertas
        ]);
    }
    public static function logout()
    {
        session_start();
        $_SESSION = [];
        header('Location: /');

    }
    public static function recuperar(Router $router)
    {
        $alertas = [];
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            //pasar datos al modelo
            $auth = new Usuario($_POST);
            $alertas = $auth->validarEmail();
            //si escribio un mail
            if(empty($alertas)){
                $usuario = Usuario::where('email',$auth->email);
                //validar que exista y este confirmada
                if($usuario && $usuario->confirmado === "1"){
                    //generar token
                    $usuario->crearToken();
                    //actulizar
                    $usuario->guardar();
                    //enviar email
                    $email = new Email($usuario->email,$usuario->nombre, $usuario->token);
                    $email->enviarRecuperacion();
                    //alerta de exito
                    Usuario::setAlerta('exito','Se envio un correo a su email para cambiar la contraseña');
                }else{
                    Usuario::setAlerta('error','El email que intenta ingresar no esta registrado');
                }
            }
            $alertas = Usuario::getAlertas();
            
        }
        $router->render('auth/recuperarCuenta',[
            'alertas' => $alertas
        ]);
    }
    public static function restablecer(Router $router)
    {
        $alertas = [];
        $error = false;
        //leer token
        $token = s($_GET['token']);
        //buscar usario por token
        $usuario = Usuario::where('token', $token);
        if(empty($usuario)){
            Usuario::setAlerta('error','Token no valido');
            $error = true;
        }
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            //leer el nuevo password 
            $password = new Usuario($_POST);
            //validar password
            $alertas = $password->validarPassword();
            if(empty($alertas)){
                $usuario->password = $password->password;
                $usuario->hashPassword();
                $usuario->token = '';

                $resultado = $usuario->guardar();
                if($resultado){
                    Usuario::setAlerta('exito','Se realizo el cambio de contraseña');
                }
            }
        }
        $alertas = Usuario::getAlertas();
        $router->render('auth/restablece-password', [
            'alertas' => $alertas,
            'error' => $error
        ]);
    }
    public static function crear(Router $router)
    {
        $usuario = new Usuario();

        //alertas vacias
        $alertas = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $usuario->sincronizar($_POST);
            $alertas = $usuario->validarNuevaCuenta();
            //revisar que alertas este vacio
            if (empty($alertas)) {
                //verificar que el email no este registrado
                $resultado = $usuario->existeUsuario();
                //validar que no existan concidencias de email
                if ($resultado->num_rows) {
                    //genere alertas
                    $alertas = Usuario::getAlertas();
                } else {
                    //hashear paswword
                    $usuario->hashPassword();
                    //generar un token unico
                    $usuario->crearToken();
                    //enviar email
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);
                    //enviar mail con informacion
                    $email->enviarConfrimacion();
                    //guardar usurio en la BD
                    $resultado = $usuario->guardar();
                    //si se guardo mandalo a mensaje
                    if ($resultado) {
                        header('Location: /mensaje');
                    }
                }
            }
        }
        $router->render('auth/crearCuenta', [
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }
    public static function mensaje(Router $router)
    {
        $router->render('auth/mensaje');
    }
    public static function validar(Router $router)
    {
        $alertas = [];
        //obtner token de la URL
        $token = s($_GET['token']);
        //Buscar el token
        $usuario = Usuario::where('token', $token);
        //ver is el usuario esta vacio
        if (empty($usuario)) {
            //error
            Usuario::setAlerta('error', 'Token no valido');
        } else {
            //validar
            $usuario->confirmado = "1";
            //borrar token
            $usuario->token = '';
            //actulizar en la BD
            $usuario->guardar();
            //poner usuario confrimado
            Usuario::setAlerta('exito', 'Su cuenta ha sido validada correctamente');
        }
        $alertas = Usuario::getAlertas();
        $router->render('auth/confirmarCuenta', [
            'alertas' => $alertas
        ]);
    }
}
