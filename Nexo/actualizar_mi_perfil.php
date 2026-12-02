<?php
session_start();
require_once 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = intval($_SESSION['id_usuario']);
$accion = $_POST['accion'] ?? '';

if ($accion === 'datos') {
    $nuevo_nombre = trim($_POST['nombre_usuario']);

    if ($nuevo_nombre === '') {
        header("Location: mi_perfil.php?tipo=error&msg=El+nombre+no+puede+estar+vacio");
        exit();
    }

    $stmt = $conexion->prepare("UPDATE usuarios SET nombre_usuario = ? WHERE id_usuario = ?");
    $stmt->bind_param("si", $nuevo_nombre, $id_usuario);

    if ($stmt->execute()) {
        $_SESSION['nombre_usuario'] = $nuevo_nombre;
        header("Location: mi_perfil.php?msg=Nombre+de+usuario+actualizado");
    } else {
        header("Location: mi_perfil.php?tipo=error&msg=Ese+nombre+de+usuario+ya+esta+en+uso");
    }
    $stmt->close();

} elseif ($accion === 'password') {
    $pass_actual = $_POST['pass_actual'] ?? '';
    $pass_nueva = $_POST['pass_nueva'] ?? '';

    $stmt = $conexion->prepare("SELECT contrasena FROM usuarios WHERE id_usuario = ?");
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $usuario = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($usuario && password_verify($pass_actual, $usuario['contrasena'])) {
        $nuevo_hash = password_hash($pass_nueva, PASSWORD_DEFAULT);
        $upd = $conexion->prepare("UPDATE usuarios SET contrasena = ? WHERE id_usuario = ?");
        $upd->bind_param("si", $nuevo_hash, $id_usuario);
        $upd->execute();
        $upd->close();

        header("Location: mi_perfil.php?msg=Contrasena+actualizada+correctamente");
    } else {
        header("Location: mi_perfil.php?tipo=error&msg=La+contrasena+actual+es+incorrecta");
    }
}

$conexion->close();
exit();
?>