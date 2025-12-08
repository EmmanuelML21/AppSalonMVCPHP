<h1 class="nombre-pagina">Restablece la contraseña de tu cuenta</h1>
<p class="descripcion-pagina"> Ingresa una nueva contraseña</p> 

<?php include_once __DIR__ . '/../templates/alertas.php'?>
<?php if($error) return; ?>
<form method="POST" class="formulario">
    <div class="campo">
        <label for="password">Nueva contraseña:</label>
        <input id="password" name="password" placeholder="Ingrese su nueva contraseña" type="password">
    </div>
    <input type="submit" class="boton" value="Cambiar">
</form>
<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia sesión</a>
    <a href="/crear_cuenta">¿Aun no tienes una cuenta? Crea una</a>
</div>