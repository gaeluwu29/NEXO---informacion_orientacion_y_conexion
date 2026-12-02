<?php
session_start();
require_once 'conexion.php';

$rol = $_SESSION['tipo_usuario'] ?? '';
if (!isset($_SESSION['id_usuario']) || ($rol !== 'admin' && $rol !== 'profesional')) {
    header("Location: biblioteca.php");
    exit();
}

$accion = $_POST['accion'] ?? '';

if ($accion === 'crear') {
    $id_usuario = intval($_SESSION['id_usuario']);
    $tema = trim($_POST['tema']);
    $titulo = trim($_POST['titulo']);
    $resumen = trim($_POST['resumen']);
    $contenido = trim($_POST['contenido']);
    $recomendaciones = trim($_POST['recomendaciones']);
    $senales_alerta = trim($_POST['senales_alerta']);
    $fuente = trim($_POST['fuente']);
    $tiempo = trim($_POST['tiempo_lectura']) ?: '4 min de lectura';
    $imagen = 'default_articulo.jpg';

    // Procesar subida de imagen si se adjuntó una
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        if (!is_dir('img_articulos')) {
            mkdir('img_articulos', 0777, true);
        }
        $extension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $permitidas = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($extension, $permitidas)) {
            $nombre_archivo = uniqid('art_') . '.' . $extension;
            if (move_uploaded_file($_FILES['imagen']['tmp_name'], 'img_articulos/' . $nombre_archivo)) {
                $imagen = $nombre_archivo;
            }
        }
    }

    $stmt = $conexion->prepare("
        INSERT INTO articulos (id_usuario, tema, titulo, resumen, contenido, recomendaciones, senales_alerta, fuente, imagen, tiempo_lectura) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("isssssssss", $id_usuario, $tema, $titulo, $resumen, $contenido, $recomendaciones, $senales_alerta, $fuente, $imagen, $tiempo);
    $stmt->execute();
    $stmt->close();

    header("Location: biblioteca.php?estado=publicado");
    exit();

} elseif ($accion === 'eliminar') {
    $id_articulo = intval($_POST['id_articulo']);
    $id_usuario = intval($_SESSION['id_usuario']);

    if ($rol === 'admin') {
        $stmt = $conexion->prepare("DELETE FROM articulos WHERE id_articulo = ?");
        $stmt->bind_param("i", $id_articulo);
    } else {
        $stmt = $conexion->prepare("DELETE FROM articulos WHERE id_articulo = ? AND id_usuario = ?");
        $stmt->bind_param("ii", $id_articulo, $id_usuario);
    }
    $stmt->execute();
    $stmt->close();

    header("Location: biblioteca.php?estado=eliminado");
    exit();
}
?>