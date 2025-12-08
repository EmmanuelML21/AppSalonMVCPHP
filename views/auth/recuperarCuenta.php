<h1 class="nombre-pagina">Recuperar contraseña</h1>
<p class="descripcion-pagina">Ingrese su email para restablecer su contraseña</p>

<?php include_once __DIR__ . '/../templates/alertas.php'; ?>

<form method="POST" class="formulario" action="/recuperar">
    <div class="campo">
        <label for="email">Email:</label>
        <input id="email" name="email" placeholder="Ingrese su email" type="email">
    </div>
    <input class="boton" value="Enviar email de recuperacion" type="submit">
</form>
<div class="acciones">
    <a href="/crear_cuenta">¿Aun no tienes una cuenta? Crear una</a>
    <a href="/">¿Ya tienes una cuenta? Inicia sesión</a>
</div>