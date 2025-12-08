<h1 class="nombre-pagina">Bienvenivo a Estetica unisex</h1>
<p class="descripcion-pagina">Crear una nueva cita</p>

<?php include_once __DIR__ . '/../templates/barra.php'; ?>

<p class="descripcion-pagina">Seleccione los servicios que desea:</p>
<!--nav-->
<nav class="tabs">
    <button type="button" data-paso="1" >Servicios</button>
    <button type="button" data-paso="2" >Cita</button>
    <button type="button" data-paso="3" >Resumen</button>
</nav>
<!--#app-->
<div id="app">
    <div class="seccion" id="paso-1">
        <h2>Servicios</h2>
        <p class="text-center">Elige tus servicios</p>
        <div class="listado-servicios" id="servicios"></div>
    </div><!--.secccion-->
    <div class="seccion" id="paso-2">
        <h2>Tus datos y cita</h2>
        <p class="text-center">Coloca tus datos y fecha de cita</p>
        <form class="fromulario">
            <div class="campo">
                <label for="nombre">Nombre:</label>
                <input id="nombre" name="nombre" value="<?php echo $nombre; ?>" disabled type="text">
            </div><!--.campo-->
            <div class="campo">
                <label for="fecha">Fecha:</label>
                <input id="fecha" name="fecha" type="date" min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
            </div><!--.campo-->
             <div class="campo">
                <label for="hora">Hora:</label>
                <input id="hora" name="hora" type="time">
            </div><!--.campo-->
            <input type="hidden" id="id" value="<?php echo $id; ?>">
        </form>
    </div><!--.secccion-->
    <div class="seccion contendio-resumen" id="paso-3">
        <h2>Resumen</h2>
        <p class="text-center">Verifica que la información sea correcta</p>
    </div><!--.secccion .contenido-resumen-->
</div>
<!--.paginacion-->
<div class="paginacion">
    <button id="anterior" class="boton"> &laquo; Anterior</button>
    <button id="siguiente" class="boton">Siguiente  &raquo;</button>
</div>

<?php 
    $script ="
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script src='build/js/app.js'></script>
    "; 
?>