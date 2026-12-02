<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario']) || ($_SESSION['tipo_usuario'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

$accion = $_POST['accion'] ?? '';

if ($accion === 'crear') {
    $nombre = trim($_POST['nombre_usuario']);
    $pass_hash = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    $tipo = $_POST['tipo_usuario'];

    $stmt = $conexion->prepare("INSERT INTO usuarios (nombre_usuario, contrasena, tipo_usuario) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nombre, $pass_hash, $tipo);
    
    if ($stmt->execute()) {
        header("Location: panel_admin.php?msg=Usuario+creado+correctamente");
    } else {
        header("Location: panel_admin.php?msg=Error:+el+usuario+ya+existe");
    }
    $stmt->close();

} elseif ($accion === 'editar_rol') {
    $id = intval($_POST['id_usuario']);
    $tipo = $_POST['tipo_usuario'];

    $stmt = $conexion->prepare("UPDATE usuarios SET tipo_usuario = ? WHERE id_usuario = ?");
    $stmt->bind_param("si", $tipo, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: panel_admin.php?msg=Rol+actualizado");

} elseif ($accion === 'eliminar') {
    $id = intval($_POST['id_usuario']);
    if ($id !== intval($_SESSION['id_usuario'])) {
        $stmt = $conexion->prepare("DELETE FROM usuarios WHERE id_usuario = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    header("Location: panel_admin.php?msg=Usuario+eliminado");
}

$conexion->close();
exit();
?>