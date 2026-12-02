
<?php

session_start();

require_once "conexion.php";

// Verificar sesión
if (!isset($_SESSION["id_usuario"])) {
    header("Location: iniciar_secion.php");
    exit();
}

$id_usuario = $_SESSION["id_usuario"];

// Verificar método POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: Perfil_usuarios.php");
    exit();
}

// Verificar token CSRF
if (
    !isset($_SESSION["token_csrf"]) ||
    !isset($_POST["token_csrf"]) ||
    !hash_equals($_SESSION["token_csrf"], $_POST["token_csrf"])
) {
    $_SESSION["mensaje_citas"] = "Solicitud no válida.";
    $_SESSION["tipo_mensaje_citas"] = "error";

    header("Location: Perfil_usuarios.php#mis-citas");
    exit();
}

$id_cita = filter_input(INPUT_POST, "id_cita", FILTER_VALIDATE_INT);

if (!$id_cita) {
    $_SESSION["mensaje_citas"] = "La cita seleccionada no es válida.";
    $_SESSION["tipo_mensaje_citas"] = "error";

    header("Location: Perfil_usuarios.php#mis-citas");
    exit();
}

try {

    $conexion->begin_transaction();

    // Comprobar que la cita pertenezca al usuario
    $consulta = $conexion->prepare(
        "SELECT estado
        FROM citas
        WHERE id_cita = ? AND id_usuario = ?
        FOR UPDATE"
    );

    $consulta->bind_param("ii", $id_cita, $id_usuario);
    $consulta->execute();

    $resultado = $consulta->get_result();
    $cita = $resultado->fetch_assoc();

    $consulta->close();

    if (!$cita) {
        throw new Exception("No se encontró la cita.");
    }

    // Comprobar si se puede cancelar
    if (!in_array($cita["estado"], [
        "pendiente",
        "aceptada",
        "pendiente_confirmacion"
    ])) {
        throw new Exception("Esta cita ya no se puede cancelar.");
    }

    // Cancelar cita
    $actualizar = $conexion->prepare(
        "UPDATE citas
        SET estado = 'cancelada'
        WHERE id_cita = ? AND id_usuario = ?"
    );

    $actualizar->bind_param("ii", $id_cita, $id_usuario);
    $actualizar->execute();
    $actualizar->close();

    // Invalidar una propuesta pendiente, si existe
    $propuesta = $conexion->prepare(
        "UPDATE propuestas_cita
        SET estado = 'rechazada'
        WHERE id_cita = ? AND estado = 'pendiente'"
    );

    $propuesta->bind_param("i", $id_cita);
    $propuesta->execute();
    $propuesta->close();

    $conexion->commit();

    $_SESSION["mensaje_citas"] = "La cita fue cancelada correctamente.";
    $_SESSION["tipo_mensaje_citas"] = "exito";

} catch (Exception $e) {

    $conexion->rollback();

    $_SESSION["mensaje_citas"] = $e->getMessage();
    $_SESSION["tipo_mensaje_citas"] = "error";
}

header("Location: Perfil_usuarios.php#mis-citas");
exit();

?>
