<?php
include "conexion.php";

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $nombre = $conexion->real_escape_string($_POST['nombre']);
    $id_categoria = $conexion->real_escape_string($_POST['categoria']);
    $precio = $conexion->real_escape_string($_POST['precio']);
    $stock = $conexion->real_escape_string($_POST['stock']);
    $nombre_imagen = "";

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $carpeta_destino = "imagenes/";
        if (!is_dir($carpeta_destino)) {
            mkdir($carpeta_destino, 0777, true);
        }
        $nombre_imagen = time() . "_" . basename($_FILES['imagen']['name']);
        move_uploaded_file($_FILES['imagen']['tmp_name'], $carpeta_destino . $nombre_imagen);
    }

    $sql = "INSERT INTO productos (id_categoria, nombre, precio, stock, imagen)
            VALUES ('$id_categoria', '$nombre', '$precio', '$stock', '$nombre_imagen')";

    if ($conexion->query($sql)) {
        $mensaje = "Producto agregado correctamente.";
    } else {
        $mensaje = "Error al guardar: " . $conexion->error;
    }
}

$categorias = $conexion->query("SELECT * FROM categorias");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar producto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Agregar producto</h1>

    <div class="nav-reportes">
        <a href="index.php">Volver al catálogo</a>
    </div>

    <?php if ($mensaje != "") { ?>
        <div class="reporte">
            <p><?php echo $mensaje; ?></p>
        </div>
    <?php } ?>

    <div class="reporte">
        <form method="POST" action="agregar.php" enctype="multipart/form-data">

            <p>
                <label>Imagen del producto:</label><br>
                <input type="file" name="imagen" accept="image/*">
            </p>

            <p>
                <label>Nombre del producto:</label><br>
                <input type="text" name="nombre" required style="width: 100%; padding: 6px;">
            </p>

            <p>
                <label>Categoría:</label><br>
                <select name="categoria" required style="width: 100%; padding: 6px;">
                    <option value="">-- Selecciona --</option>
                    <?php while ($cat = $categorias->fetch_assoc()) { ?>
                        <option value="<?php echo $cat['id_categoria']; ?>">
                            <?php echo $cat['nombre']; ?>
                        </option>
                    <?php } ?>
                </select>
            </p>

            <p>
                <label>Precio:</label><br>
                <input type="number" step="0.01" name="precio" required style="width: 100%; padding: 6px;">
            </p>

            <p>
                <label>Stock:</label><br>
                <input type="number" name="stock" required style="width: 100%; padding: 6px;">
            </p>

            <button type="submit">Guardar producto</button>
        </form>
    </div>

</body>
</html>