<?php

namespace Controllers;

use Model\Cita;
use Model\CitaServicio;
use Model\Servicio;

class APIcontroller{
    public static function index(){
        $servicios = Servicio::all();
        echo json_encode($servicios);
    }
    public static function guardar(){
        //Almacena la cita y devuelve id
        $cita = new Cita($_POST);
        $respuesta = $cita->guardar();
        //estrar el id de la cita
        $id = $respuesta['id'];
        //guarda la cita y los servicios
        $idservicios = explode(",", $_POST['servicios']);
        foreach($idservicios as $idservicio){
            $args =[
                'servicioId' => $idservicio,
                'citaId' => $id 
            ];
            $citaServicio = new CitaServicio($args);
            $citaServicio->guardar();
        }
        //retornamos respuesta
        echo json_encode(['resultado' => $respuesta]);
    }
    public static function eliminar(){
        if($_SERVER['REQUEST_METHOD']=== 'POST'){
            $id = $_POST['id'];
            $cita = Cita::find($id);
            $cita->eliminar();
            header('Location: '. $_SERVER['HTTP_REFERER']);
           
        }
    }
}