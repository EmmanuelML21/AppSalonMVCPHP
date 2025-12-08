<h1  class="nombre-pagina">Crea una cuenta</h1>
<p class="descripcion-pagina">Registrate en el siguinete formulario</p>
<?php include_once __DIR__ . '/../templates/alertas.php'?>

<form action="/crear_cuenta" method="POST" class="formulario">
    <div class="campo">
        <label for="nombre">Nombre:</label>
        <input id="nombre" name="nombre" placeholder="Ingresa su nombre" type="text" value="<?php echo s($usuario->nombre); ?>">
    </div>
    <div class="campo">
        <label for="apellido">Apellido(s)</label>
        <input id="apellido" name="apellido" placeholder="Ingrese su(s) Apellido(s)" type="text" value="<?php echo s($usuario->apellido); ?>">
    </div>
    <div class="campo">
        <label for="fechaNacimiento">Fecha de nacimiento</label>
        <input id="fechaNacimiento" name="fechaNacimiento" type="date" value="<?php echo s($usuario->fechaNacimiento); ?>">
    </div>
    <div class="campo">
        <label for="telefono">Telefono:</label>
        <input id="telefono" name="telefono" placeholder="Ingrese su numero de telefono" type="tel" value="<?php echo s($usuario->telefono); ?>">
    </div>
     <div class="campo">
        <label for="email">Email:</label>
        <input id="email" name="email" placeholder="Ingresa un email" type="email" value="<?php echo s($usuario->email); ?>">
    </div>
    <div class="campo">
        <label for="password">Contraseña:</label>
        <input id="password" name="password" placeholder="Ingrese una contraseña" type="password">
    </div>
    <input class="boton" value="Registrar" type="submit">
</form>
<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia sesión</a>
    <a href="/recuperar">¿Olvidaste tu contraseña?</a>
</div>