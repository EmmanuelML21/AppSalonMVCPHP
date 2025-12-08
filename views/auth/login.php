<h1 class="nombre-pagina">Estetica unisex</h1>
<p class="descripcion-pagina">Inicia sesión</p>

<?php include_once __DIR__ . '/../templates/alertas.php'; ?>

<form class="formulario" method="POST" action="/" >
    <div class="campo">
        <label for="email">Email:</label>
        <input id="email" name="email" placeholder="Ingrese su email" type="email">
    </div>
    <div class="campo">
        <label for="password">Contraseña:</label>
        <input id="password" name="password" placeholder="Ingrese su contraseña" type="password">
    </div>
    <input type="submit" class="boton" value="Iniciar seccion">
</form>
<div class="acciones">
    <a href="/crear_cuenta">¿Aun no tienes una cuenta? Crear una</a>
    <a href="/recuperar">¿Olvidaste tu contraseña?</a>
</div>