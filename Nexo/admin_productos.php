<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario']) || ($_SESSION['tipo_usuario'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

$accion = $_POST['accion'] ?? '';

if ($accion === 'crear') {
    $titulo = trim($_POST['titulo']);
    $descripcion = trim($_POST['descripcion']);
    $categoria = trim($_POST['categoria']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $imagen = 'default.jpg';

    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir('img_productos')) {
            mkdir('img_productos', 0777, true);
        }
        $ext = pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION);
        $nombre_archivo = uniqid('prod_') . '.' . $ext;
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], 'img_productos/' . $nombre_archivo)) {
            $imagen = $nombre_archivo;
        }
    }

    $stmt = $conexion->prepare("INSERT INTO productos (titulo, descripcion, categoria, precio, stock, imagen) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssdis", $titulo, $descripcion, $categoria, $precio, $stock, $imagen);
    $stmt->execute();
    $stmt->close();
    header("Location: panel_admin.php?msg=Producto+agregado+al+catalogo");

} elseif ($accion === 'editar') {
    $id = intval($_POST['id_producto']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);

    $stmt = $conexion->prepare("UPDATE productos SET precio = ?, stock = ? WHERE id_producto = ?");
    $stmt->bind_param("dii", $precio, $stock, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: panel_admin.php?msg=Producto+actualizado");

} elseif ($accion === 'eliminar') {
    $id = intval($_POST['id_producto']);
    $stmt = $conexion->prepare("DELETE FROM productos WHERE id_producto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: panel_admin.php?msg=Producto+eliminado");
}

$conexion->close();
exit();
?>