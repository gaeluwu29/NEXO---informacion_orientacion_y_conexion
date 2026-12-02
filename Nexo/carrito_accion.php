<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$accion = $_POST['accion'] ?? $_GET['accion'] ?? '';

if ($accion === 'agregar') {
    $id = intval($_POST['id_producto']);
    $stmt = $conexion->prepare("SELECT id_producto, titulo, precio, stock FROM productos WHERE id_producto = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $prod = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($prod && $prod['stock'] > 0) {
        if (isset($_SESSION['carrito'][$id])) {
            if ($_SESSION['carrito'][$id]['cantidad'] < $prod['stock']) {
                $_SESSION['carrito'][$id]['cantidad']++;
            }
        } else {
            $_SESSION['carrito'][$id] = [
                'id_producto' => $prod['id_producto'],
                'titulo' => $prod['titulo'],
                'precio' => floatval($prod['precio']),
                'cantidad' => 1
            ];
        }
    }
    header("Location: catalogo.php?agregado=1");
    exit();

} elseif ($accion === 'eliminar') {
    $id = intval($_GET['id']);
    unset($_SESSION['carrito'][$id]);
    header("Location: carrito.php");
    exit();

} elseif ($accion === 'vaciar') {
    $_SESSION['carrito'] = [];
    header("Location: carrito.php");
    exit();

} elseif ($accion === 'comprar') {
    // Exigir sesión iniciada para registrar a quién pertenece la venta
    if (!isset($_SESSION['id_usuario'])) {
        header("Location: login.php?msg=Inicia+sesion+para+completar+tu+compra");
        exit();
    }

    if (empty($_SESSION['carrito'])) {
        header("Location: carrito.php");
        exit();
    }

    $id_usuario = intval($_SESSION['id_usuario']);
    $total = 0;
    foreach ($_SESSION['carrito'] as $item) {
        $total += $item['precio'] * $item['cantidad'];
    }

    // 1. Insertar cabecera en tabla ventas
    $stmt_venta = $conexion->prepare("INSERT INTO ventas (id_usuario, total) VALUES (?, ?)");
    $stmt_venta->bind_param("id", $id_usuario, $total);
    $stmt_venta->execute();
    $id_venta = $conexion->insert_id;
    $stmt_venta->close();

    // 2. Insertar cada producto en detalle_ventas y actualizar stock
    $stmt_det = $conexion->prepare("INSERT INTO detalle_ventas (id_venta, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
    $stmt_stock = $conexion->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ? AND stock >= ?");

    foreach ($_SESSION['carrito'] as $item) {
        $stmt_det->bind_param("iiid", $id_venta, $item['id_producto'], $item['cantidad'], $item['precio']);
        $stmt_det->execute();

        $stmt_stock->bind_param("iii", $item['cantidad'], $item['id_producto'], $item['cantidad']);
        $stmt_stock->execute();
    }

    $stmt_det->close();
    $stmt_stock->close();

    // 3. Vaciar carrito de sesión
    $_SESSION['carrito'] = [];

    header("Location: carrito.php?compra_exitosa=" . $id_venta);
    exit();
}
?>