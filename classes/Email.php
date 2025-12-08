<?php
namespace Classes;

use PHPMailer\PHPMailer\PHPMailer;

class Email{
    public $email;
    public $nombre;
    public $token;
    public function __construct($email, $nombre, $token){
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }
    public function enviarConfrimacion(){
        //crear el objeto email
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];
        //quien envia el email
        $mail->setFrom('estetica@appsalon.com');
        $mail->addAddress('cuentas@appsalon.com', 'AppSalon.com');
        $mail->Subject = 'Confrima tu cuenta';
        //set html
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        //contenido
        $contenido = "<html>";
        $contenido .= "<p><strong>Hola ". $this->nombre ."</strong> Has creaado una cuenta 
        en la pagina Estetica unisex, solo debes precionar el siguinete enlace para confirmarla</p>";
        $contenido .= "<p>Presiona aqui: <a href ='". $_ENV['APP_URL'] ."/validar-cuenta?token=".$this->token."'>
        Confrimar Cuenta</a></p>";
        $contenido .= "<p>Si no solicitaste esta cuenta, ignora el mensaje</p>";
        $contenido .= "</html>";
        //guardar contendio
        $mail->Body = $contenido;
        //enviar mail
        $mail->send();
    }
    public function enviarRecuperacion(){
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];
        //quien envia el email
        $mail->setFrom('estetica@appsalon.com');
        $mail->addAddress('cuentas@appsalon.com', 'AppSalon.com');
        $mail->Subject = 'Confrima tu cuenta';
        //set html
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';
        //contenido
        $contenido = "<html>";
        $contenido .= "<p><strong>Hola ". $this->nombre ."</strong> Has solicitado un cambio de contraseña
        en la pagina Estetica unisex, solo debes precionar el siguinete enlace para cambiarla</p>";
        $contenido .= "<p>Presiona aqui: <a href ='". $_ENV['APP_URL'] ."/restablecer?token=".$this->token."'>
        Cambiar contraseña</a></p>";
        $contenido .= "<p>Si no solicitaste este cambio, ignora el mensaje</p>";
        $contenido .= "</html>";
        //guardar contendio
        $mail->Body = $contenido;
        //enviar mail
        $mail->send();
    }
}