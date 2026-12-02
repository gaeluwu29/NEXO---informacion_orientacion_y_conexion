<?php
session_start();
require_once "conexion.php";

if (!isset($_SESSION['id_usuario']) || ($_SESSION['tipo_usuario'] ?? '') !== 'profesional') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_cita = (int) ($_POST['id_cita'] ?? 0);
    $accion  = $_POST['accion'] ?? '';

    if ($id_cita > 0 && in_array($accion, ['aceptada', 'rechazada'], true)) {
        $stmt = $conexion->prepare("UPDATE citas SET estado = ? WHERE id_cita = ?");
        $stmt->bind_param("si", $accion, $id_cita);
        $stmt->execute();
        $stmt->close();

        $_SESSION['mensaje_perfil'] = "La cita ha sido marcada como " . $accion . ".";
    }
}

header("Location: perfil_profecionales2.php");
exit();