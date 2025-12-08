<?php

namespace Model;

class Usuario extends ActiveRecord
{
    //TABLA
    protected static $tabla = 'usuarios';
    //COLUMNAS DE LA TABLA
    protected static $columnasDB = ['id', 'nombre', 'apellido', 'fechaNacimiento', 'email', 'password', 'telefono', 'admin', 'confirmado', 'token'];
    //ATRIBUTOS
    public $id;
    public $nombre;
    public $apellido;
    public $fechaNacimiento;
    public $email;
    public $password;
    public $telefono;
    public $admin;
    public $confirmado;
    public $token;
    //CONSTRUCTOR
    public function __construct($args = [])
    {
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->fechaNacimiento = $args['fechaNacimiento'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->password = $args['password'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
        $this->admin = $args['admin'] ?? '0';
        $this->confirmado = $args['confirmado'] ?? '0';
        $this->token = $args['token'] ?? '';
    }
    //VALIDAR ERRORES
    public function validarNuevaCuenta()
    {
        if (!$this->nombre) {
            self::$alertas['error'][] = 'Debe ingresar un nombre';
        }
        if (!$this->apellido) {
            self::$alertas['error'][] = 'Debe ingresar un apellido';
        }
        if (!$this->fechaNacimiento) {
            self::$alertas['error'][] = 'Debe ingresar una fecha de nacimiento';
        }
        if (!$this->email) {
            self::$alertas['error'][] = 'Debe ingresar un email';
        }
        if (!$this->password) {
            self::$alertas['error'][] = 'Debe ingresar una contraseña';
        }
        if (strlen($this->password) < 6) {
            self::$alertas['error'][] = 'La contraseña debe tener al menos 6 caracteres';
        }
        if (!$this->telefono) {
            self::$alertas['error'][] = 'Debe ingresar un telefono';
        }

        return self::$alertas;
    }
    //validar si ya existe la cuenta
    public function existeUsuario()
    {
        $query = "SELECT * FROM " . self::$tabla . " WHERE email = '" . $this->email . "' LIMIT 1";
        $resultado = self::$db->query($query);
        //validar si ecxite un resultado
        if ($resultado->num_rows) {
            //guaradar mensaje de error
            self::$alertas['error'][] = 'El email ya esta registrado';
        }
        return $resultado;
    }
    //hash password
    public function hashPassword()
    {
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }
    //crear token
    public function crearToken()
    {
        $this->token = uniqid();
    }
    public function validarLogin()
    {
        if (!$this->email) {
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        if (!$this->password) {
            self::$alertas['error'][] = 'La contraseña es obligatoria';
        }
        return self::$alertas;
    }
    //validar email
    public function validarEmail()
    {
        if (!$this->email) {
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        return self::$alertas;
    }
    //validar password
    public function validarPassword(){
        if (!$this->password) {
            self::$alertas['error'][] = 'Debe ingresar una contraseña';
        }
        if (strlen($this->password) < 6) {
            self::$alertas['error'][] = 'La contraseña debe tener al menos 6 caracteres';
        }
        return self::$alertas;
    }
    public function comprobarPasswordAndVerificado($password)
    {
        $resultado = password_verify($password, $this->password);

        if ($resultado) {
            if (!$this->confirmado) {
                self::$alertas['error'][] = 'El usario no esta validado';
            } else {
                return true;
            }
        }else{
            self::$alertas['error'][] = 'Contraseña incorrecta';
        }
    }
}
