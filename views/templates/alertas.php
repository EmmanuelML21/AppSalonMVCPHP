<?php
//primero para que busque por llaves
foreach ($alertas as $key => $mensajes):
    //para que busque por cada mensaje de alerta
    foreach ($mensajes as $mensaje):
?>
        <div class="alerta <?php echo $key ?>">
            <?php echo $mensaje; ?>
        </div>
<?php
    endforeach;
endforeach;
?>