<?php
include "conexion.php";

$categorias = $conexion->query("SELECT * FROM categorias");

$categoria_elegida = isset($_GET['categoria']) ? $_GET['categoria'] : "";
$buscar = isset($_GET['buscar']) ? $_GET['buscar'] : "";
$orden = isset($_GET['orden']) ? $_GET['orden'] : "";

$sql = "SELECT p.*, c.nombre AS categoria
        FROM productos p
        JOIN categorias c ON p.id_categoria = c.id_categoria
        WHERE 1=1";

if ($categoria_elegida != "") {
    $categoria_elegida_segura = $conexion->real_escape_string($categoria_elegida);
    $sql .= " AND p.id_categoria = '$categoria_elegida_segura'";
}

if ($buscar != "") {
    $buscar_seguro = $conexion->real_escape_string($buscar);
    $sql .= " AND p.nombre LIKE '%$buscar_seguro%'";
}

if ($orden == "asc") {
    $sql .= " ORDER BY p.precio ASC";
} elseif ($orden == "desc") {
    $sql .= " ORDER BY p.precio DESC";
}

$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de productos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="tituloo">
        <h1 class="t1">Mercado</h1>
        <h1 class="t2">Encerrado</h1>
    </div>

    <div class="nav-reportes">
        <a href="reportes.php">Ver reportes de ventas</a>
    </div>

    <div class="contenedor">

        <aside class="aside-izquierdo">
            <div class="caja-aside">
                <h2>Opciones</h2>
                <a href="agregar.php" class="boton-bloque">Agregar producto</a>
            </div>

            <div class="caja-aside">
                <h2>Filtrar</h2>
                <form class="filtros" method="GET" action="index.php">

                    <select name="categoria">
                        <option value="">-- Categoría --</option>
                        <?php while ($cat = $categorias->fetch_assoc()) { ?>
                            <option value="<?php echo $cat['id_categoria']; ?>"
                                <?php if ($categoria_elegida == $cat['id_categoria']) echo "selected"; ?>>
                                <?php echo $cat['nombre']; ?>
                            </option>
                        <?php } ?>
                    </select>

                    <input type="text" name="buscar" placeholder="Buscar producto..."
                           value="<?php echo htmlspecialchars($buscar); ?>">

                    <select name="orden">
                        <option value="">Ordenar por precio</option>
                        <option value="asc" <?php if ($orden == "asc") echo "selected"; ?>>Menor a mayor</option>
                        <option value="desc" <?php if ($orden == "desc") echo "selected"; ?>>Mayor a menor</option>
                    </select>

                    <button type="submit">Filtrar</button>
                    <a href="index.php" class="link-limpiar">Limpiar filtros</a>
                </form>
            </div>
        </aside>

        <main class="grid-productos">
            <?php if ($resultado->num_rows > 0) { ?>
                <?php while ($p = $resultado->fetch_assoc()) { ?>
                    <div class="tarjeta">
                        <?php if (!empty($p['imagen'])) { ?>
                            <img src="imagenes/<?php echo $p['imagen']; ?>" alt="<?php echo $p['nombre']; ?>">
                        <?php } else { ?>
                            <div class="sin-imagen">Sin imagen</div>
                        <?php } ?>
                        <h3><?php echo $p['nombre']; ?></h3>
                        <p class="precio">$<?php echo number_format($p['precio'], 2); ?></p>
                        <p class="stock"><?php echo $p['categoria']; ?></p>
                        <p class="stock">Stock: <?php echo $p['stock']; ?></p>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p class="sin-resultados">No se encontraron productos con esos filtros.</p>
            <?php } ?>
        </main>

        <aside class="aside-derecho">
            <div class="anuncio">
                <p class="anuncio-etiqueta">Publicidad</p>
                <p class="anuncio-titulo">¡Ofertas de la semana!</p>
                <p class="anuncio-texto">Hasta 30% de descuento en electrónicos</p>
            </div>
        </aside>

    </div>

</body>
</html>