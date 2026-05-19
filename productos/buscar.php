<?php

require_once __DIR__ . '/../config/conexion.php';

$busqueda = $_POST['busqueda'];

$sql = "SELECT * FROM productos
        WHERE nombre LIKE '%$busqueda%'
        OR categoria LIKE '%$busqueda%'
        OR marca LIKE '%$busqueda%'";

$resultado = mysqli_query($conexion, $sql);

while ($fila = mysqli_fetch_assoc($resultado)) {

?>

    <tr>

        <td><?php echo $fila['id_producto']; ?></td>

        <td>
            <img
                src="../uploads/productos/<?php echo $fila['imagen']; ?>"
                width="60">
        </td>

        <td><?php echo $fila['nombre']; ?></td>

        <td><?php echo $fila['marca']; ?></td>

        <td><?php echo $fila['categoria']; ?></td>

        <td>$<?php echo $fila['precio']; ?></td>

        <td><?php echo $fila['stock']; ?></td>

        <td>

            <a
                href="detalle.php?id=<?php echo $fila['id_producto']; ?>"
                class="btn btn-info btn-sm">
                Ver
            </a>

            <a
                href="editar.php?id=<?php echo $fila['id_producto']; ?>"
                class="btn btn-warning btn-sm">
                Editar
            </a>

        </td>

    </tr>

<?php } ?>