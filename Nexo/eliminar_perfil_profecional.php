
<?php


session_start();

require("conexion.php");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);


// 1. COMPROBAR SESIÓN


if (
    !isset($_SESSION['id_usuario']) ||
    !isset($_SESSION['tipo_usuario']) ||
    $_SESSION['tipo_usuario'] !== 'profesional'
) {
    header("Location: login.php");
    exit();
}


// 2. COMPROBAR MÉTODO POST


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: perfil_profecionales2.php");
    exit();
}


// 3. COMPROBAR TOKEN CSRF


if (
    !isset($_POST['csrf_token']) ||

    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("Solicitud no válida.");
}


// 4. OBTENER ID DEL USUARIO


$id_usuario = $_SESSION['id_usuario'];

try {

    $conexion->begin_transaction();


    // 5. IDENTIFICAR EL PERFIL DEL USUARIO


    $sql = "
        SELECT pp.id_perfil

        FROM profesionales p

        INNER JOIN perfiles_profesionales pp
            ON p.id_profesional = pp.id_profesional

        WHERE p.id_usuario = ?
    ";

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param("i", $id_usuario);

    $consulta->execute();

    $resultado = $consulta->get_result();

    $perfil = $resultado->fetch_assoc();

    $consulta->close();

    // Comprobar que exista un perfil
    if (!$perfil) {
        throw new Exception("No se encontró el perfil profesional.");
    }

    $id_perfil = $perfil['id_perfil'];


    // 6. ELIMINAR ESPECIALIDADES


    $sql = "
        DELETE FROM perfil_especialidades
        WHERE id_perfil = ?
    ";

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param("i", $id_perfil);

    $consulta->execute();

    $consulta->close();


    // 7. ELIMINAR MODALIDADES


    $sql = "
        DELETE FROM perfil_modalidades
        WHERE id_perfil = ?
    ";

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param("i", $id_perfil);

    $consulta->execute();

    $consulta->close();


    // 8. ELIMINAR HORARIOS


    $sql = "
        DELETE FROM horarios
        WHERE id_perfil = ?
    ";

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param("i", $id_perfil);

    $consulta->execute();

    $consulta->close();


    // 9. ELIMINAR PERFIL PROFESIONAL


    $sql = "
        DELETE FROM perfiles_profesionales
        WHERE id_perfil = ?
    ";

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param("i", $id_perfil);

    $consulta->execute();

    // Comprobar que se haya eliminado el perfil
    if ($consulta->affected_rows !== 1) {
        throw new Exception("No se pudo eliminar el perfil.");
    }

    $consulta->close();


    // 10. CONFIRMAR ELIMINACIÓN


    $conexion->commit();

    $_SESSION['mensaje_perfil'] =
        "Tu perfil profesional se eliminó correctamente.";

    // Renovar token CSRF
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    header("Location: perfil_profecionales2.php");
    exit();

} catch (Throwable $error) {

    // Deshacer todas las eliminaciones
    $conexion->rollback();

    error_log(
        "Error al eliminar perfil: " . $error->getMessage()
    );

    $_SESSION['mensaje_perfil'] =
        "No fue posible eliminar el perfil profesional.";

    header("Location: perfil_profecionales2.php");
    exit();
}

?>
