<?php
include "conexion.php";

// 1) Top 5 productos más vendidos
$sql_top5 = "SELECT p.nombre, SUM(dv.cantidad) AS total_vendidos
             FROM productos p
             JOIN detalle_venta dv ON p.id_producto = dv.id_producto
             GROUP BY p.id_producto
             ORDER BY total_vendidos DESC
             LIMIT 5";
$top5 = $conexion->query($sql_top5);

// 2) Ventas totales por categoría
$sql_ventas_cat = "SELECT c.nombre AS categoria, SUM(dv.cantidad) AS total_vendido
                    FROM categorias c
                    JOIN productos p ON c.id_categoria = p.id_categoria
                    JOIN detalle_venta dv ON p.id_producto = dv.id_producto
                    GROUP BY c.id_categoria";
$ventas_cat = $conexion->query($sql_ventas_cat);

// 3) Ranking de más vendidos por categoría
$sql_ranking = "SELECT nombre, categoria, total_vendido,
                 RANK() OVER (PARTITION BY categoria ORDER BY total_vendido DESC) AS ranking
                 FROM (
                     SELECT p.nombre, c.nombre AS categoria, SUM(dv.cantidad) AS total_vendido
                     FROM productos p
                     JOIN categorias c ON p.id_categoria = c.id_categoria
                     JOIN detalle_venta dv ON p.id_producto = dv.id_producto
                     GROUP BY p.id_producto
                 ) sub
                 ORDER BY categoria, ranking";
$ranking = $conexion->query($sql_ranking);

// 4) Artículos con stock por debajo del promedio de su categoría
$sql_stock_bajo = "SELECT p.nombre, p.stock, c.nombre AS categoria
                    FROM productos p
                    JOIN categorias c ON p.id_categoria = c.id_categoria
                    WHERE p.stock < (
                        SELECT AVG(p2.stock)
                        FROM productos p2
                        WHERE p2.id_categoria = p.id_categoria
                    )";
$stock_bajo = $conexion->query($sql_stock_bajo);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes de ventas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Reportes de ventas</h1>

    <div class="nav-reportes">
        <a href="index.php">Volver al catálogo</a>
    </div>

    <div class="reporte">
        <h2>Top 5 artículos más vendidos</h2>
        <table>
            <tr><th>Producto</th><th>Unidades vendidas</th></tr>
            <?php while ($fila = $top5->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $fila['nombre']; ?></td>
                    <td><?php echo $fila['total_vendidos']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <div class="reporte">
        <h2>Ventas totales por categoría</h2>
        <table>
            <tr><th>Categoría</th><th>Unidades vendidas</th></tr>
            <?php while ($fila = $ventas_cat->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $fila['categoria']; ?></td>
                    <td><?php echo $fila['total_vendido']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <div class="reporte">
        <h2>Ranking de más vendidos por categoría</h2>
        <table>
            <tr><th>Categoría</th><th>Producto</th><th>Vendidos</th><th>Lugar</th></tr>
            <?php while ($fila = $ranking->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $fila['categoria']; ?></td>
                    <td><?php echo $fila['nombre']; ?></td>
                    <td><?php echo $fila['total_vendido']; ?></td>
                    <td><?php echo $fila['ranking']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <div class="reporte">
        <h2>Artículos con stock por debajo del promedio de su categoría</h2>
        <table>
            <tr><th>Producto</th><th>Categoría</th><th>Stock</th></tr>
            <?php while ($fila = $stock_bajo->fetch_assoc()) { ?>
                <tr>
                    <td><?php echo $fila['nombre']; ?></td>
                    <td><?php echo $fila['categoria']; ?></td>
                    <td><?php echo $fila['stock']; ?></td>
                </tr>
            <?php } ?>
        </table>
    </div>

</body>
</html>