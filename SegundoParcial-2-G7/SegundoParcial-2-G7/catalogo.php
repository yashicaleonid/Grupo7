<?php
include("conexion.php");

// Consulta SQL con JOIN (esta parte no cambia)
$sql = "SELECT r.titulo, r.fotografia, t.tiporeceta 
        FROM recetas r 
        INNER JOIN tiporeceta t ON r.idtiporeceta = t.id";
$resultado = mysqli_query($con, $sql);
?>

<div class="galeria">
    <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
        <div class="tarjeta" 
             onclick="abrirModal('<?php echo $fila['titulo']; ?>', 
                               'images/<?php echo $fila['fotografia']; ?>', 
                               '<?php echo $fila['tiporeceta']; ?>')">
            
            <img src="images/<?php echo $fila['fotografia']; ?>" alt="<?php echo $fila['titulo']; ?>">
            <h4><?php echo $fila['titulo']; ?></h4>
        </div>
    <?php } ?>
</div>

<div id="miModal" class="modal-fondo">
    <div class="modal-contenido">
        <span class="modal-cerrar" onclick="cerrarModal()">&times;</span>
        <img id="modal-img" src="">
        <h3 id="modal-titulo"></h3>
        
        <p id="modal-tipo" style="color:#c50f46;"></p> 
    </div>
</div>