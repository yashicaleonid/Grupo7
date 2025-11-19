<?php
include("conexion.php");

if (isset($_GET['tipo'])) {
    $tipo = $_GET['tipo'];
    
    $sql = "SELECT r.fotografia, r.titulo, t.tiporeceta, r.preparacion 
            FROM recetas r 
            INNER JOIN tiporeceta t ON r.idtiporeceta = t.id";
            
    if ($tipo != 'todos') {
        $sql .= " WHERE r.idtiporeceta = $tipo";
    }

    $resultado = mysqli_query($con, $sql); 
    
    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>";
        echo "<td style='text-align:center'><img src='images/" . $fila['fotografia'] . "' width='50' height='50' style='border-radius:50%; object-fit:cover;'></td>";
        echo "<td>" . $fila['titulo'] . "</td>";
        echo "<td style='color:#c50f46; font-weight:bold;'>" . $fila['tiporeceta'] . "</td>";
        echo "<td>" . substr($fila['preparacion'], 0, 50) . "...</td>";
        echo "</tr>";
    }
    exit;
}
?>

<h3>Listado de Recetas</h3>

<div style="margin-bottom: 10px;">
    <label>Filtrar por Tipo: </label>
    <select id="filtroTipo" onchange="filtrarRecetas()">
        <option value="todos">Todos</option>
        <?php
        $sql_tipos = "SELECT * FROM tiporeceta";
        $res_tipos = mysqli_query($con, $sql_tipos);
        
        while ($row = mysqli_fetch_assoc($res_tipos)) {
            echo "<option value='" . $row['id'] . "'>" . $row['tiporeceta'] . "</option>";
        }
        ?>
    </select>
</div>

<table border="1" cellspacing="0" cellpadding="5" style="width:100%; border-collapse: collapse;">
    <thead style="background-color: #c50f46; color: white;">
        <tr>
            <th>Imagen</th>
            <th>Título</th>
            <th>Tipo</th>
            <th>Preparación</th>
        </tr>
    </thead>
    <tbody id="tabla-cuerpo">
        </tbody>
</table>

<script>
    setTimeout(filtrarRecetas, 100);
</script>