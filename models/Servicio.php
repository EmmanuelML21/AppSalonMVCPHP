<?php

namespace Model;

class Servicio extends ActiveRecord{
    //bd
    protected static $tabla = 'servicios';
    protected static $columnasDB = ['id','nombre','precio'];

    //atributos
    public $id;
    public $nombre;
    public $precio;

    //constructor
    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->precio = $args['precio'] ?? '';
    }
    public function validar()
    {
        if(!$this->nombre){
            self::$alertas['error'][] = 'El nombre del servicio es obigatorio';
        }
        if(!$this->precio){
            self::$alertas['error'][] = 'El precio del servicio es obigatorio';
        }
        if(!is_numeric($this->precio)){
            self::$alertas['error'][] = 'El precio no es valido';
        }
        return self::$alertas;
    }
    
}