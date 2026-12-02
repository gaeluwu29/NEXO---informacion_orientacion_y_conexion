
<?php

// Conectarse a la base de datos
require("conexion.php");

// Recuperar datos del formulario
$nombre = $_POST['usuario'];
$contrasena = $_POST['contrasena'];
$tipo_usuario = $_POST['tipo_usuario'];

// Comprobar si el nombre ya existe
$sql = "SELECT id_usuario FROM usuarios WHERE nombre_usuario = ?";
$consulta = $conexion->prepare($sql);
$consulta->bind_param("s", $nombre);
$consulta->execute();
$consulta->store_result();

if ($consulta->num_rows > 0) {

    // Si ya existe, mostrar el mensaje correspondiente
    header("Location: registro.php?estado=existente");

} else {


// Encriptar contraseña
$contrasena = password_hash($contrasena, PASSWORD_DEFAULT);

// Iniciar transacción
$conexion->begin_transaction();

try {

    // 1. Registrar usuario
    $sql = "INSERT INTO usuarios
            (nombre_usuario, contrasena, tipo_usuario)
            VALUES (?, ?, ?)";

    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("sss", $nombre, $contrasena, $tipo_usuario);

    if (!$consulta->execute()) {
        throw new Exception("Error al registrar usuario");
    }

    // 2. Obtener el ID generado
    $id_usuario = $conexion->insert_id;

    // 3. Si es profesional, registrarlo en su tabla
    if ($tipo_usuario === 'profesional') {

        $sql = "INSERT INTO profesionales (id_usuario)
                VALUES (?)";

        $consulta_profesional = $conexion->prepare($sql);
        $consulta_profesional->bind_param("i", $id_usuario);

        if (!$consulta_profesional->execute()) {
            throw new Exception("Error al registrar profesional");
        }

        $consulta_profesional->close();
    }

    // Confirmar todos los cambios
    $conexion->commit();

    header("Location: registro.php?estado=exitoso");

} catch (Throwable $error) {

    // Deshacer cambios si algo falla
    $conexion->rollback();

    header("Location: registro.php?estado=error");
}

}

$consulta->close();
$conexion->close();

exit();

?>
