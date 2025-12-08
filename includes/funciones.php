<?php

function debuguear($variable) : string {
    echo "<pre>";
    var_dump($variable);
    echo "</pre>";
    exit;
}

// Escapa / Sanitizar el HTML
function s($html) : string {
    $s = htmlspecialchars($html);
    return $s;
}
//funcion que valita autenticacion
function isAuth(): void{
    if(!isset($_SESSION['login'])){
        header('Location: /');
    }
}
//ver si el ulmi con el mismo id de servicio
function esUltimo(string $actual, string $proximo):bool{
    if($actual !== $proximo){
      return true;  
    }
    return false;
}
function isAdmin(){
    if(!isset($_SESSION['admin'])){
        header('Location: /');
    }
}
function Notificaciones($resultado)
{
    switch($resultado)
    {
        case 1:
            $mensaje = 'Creado correctamente';
            break;
        case 2:
            $mensaje = 'Actualizado correctamente';
            break;
        case 3:
            $mensaje = 'Eliminado correctamente';
            break;
        default:
            $mensaje = 'Opcion no valida';
            break;
    }
    return $mensaje;      
}   