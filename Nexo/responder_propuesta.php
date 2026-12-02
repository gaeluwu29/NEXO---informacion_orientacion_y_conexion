
<?php

session_start();

require_once __DIR__ . "/conexion.php";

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

// Obtener datos
$id_propuesta = filter_input(
    INPUT_POST,
    "id_propuesta",
    FILTER_VALIDATE_INT
);

$decision = $_POST["decision"] ?? "";

// Validar datos
if (
    !$id_propuesta ||
    !in_array($decision, ["aceptada", "rechazada"], true)
) {
    $_SESSION["mensaje_citas"] = "Los datos enviados no son válidos.";
    $_SESSION["tipo_mensaje_citas"] = "error";

    header("Location: Perfil_usuarios.php#mis-citas");
    exit();
}

try {

    $conexion->begin_transaction();


    // 1. BUSCAR PROPUESTA Y CITA


    $consulta = $conexion->prepare(
        "SELECT
            pc.id_cita,
            pc.id_horario,
            pc.estado,
            c.estado AS estado_cita,
            c.id_profesional

        FROM propuestas_cita pc

        INNER JOIN citas c
            ON pc.id_cita = c.id_cita

        WHERE pc.id_propuesta = ?
        AND c.id_usuario = ?

        FOR UPDATE"
    );

    $consulta->bind_param("ii", $id_propuesta, $id_usuario);
    $consulta->execute();

    $resultado = $consulta->get_result();
    $propuesta = $resultado->fetch_assoc();

    $consulta->close();

    if (!$propuesta) {
        throw new Exception("No se encontró la propuesta.");
    }

    // Comprobar que siga pendiente
    if (
        $propuesta["estado"] !== "pendiente" ||
        $propuesta["estado_cita"] !== "pendiente_confirmacion"
    ) {
        throw new Exception("Esta propuesta ya no está disponible.");
    }

    $id_cita = $propuesta["id_cita"];


    // 2. SI EL USUARIO ACEPTA


    if ($decision === "aceptada") {

        // Comprobar que el horario pertenezca
        // al perfil del profesional de la cita

        $consulta_horario = $conexion->prepare(
            "SELECT
                h.id_horario,
                h.hora_inicio,
                h.hora_fin

            FROM horarios h

            INNER JOIN perfiles_profesionales pp
                ON h.id_perfil = pp.id_perfil

            WHERE h.id_horario = ?
            AND pp.id_profesional = ?

            FOR UPDATE"
        );

        $consulta_horario->bind_param(
            "ii",
            $propuesta["id_horario"],
            $propuesta["id_profesional"]
        );

        $consulta_horario->execute();

        $resultado_horario = $consulta_horario->get_result();
        $horario = $resultado_horario->fetch_assoc();

        $consulta_horario->close();

        if (!$horario) {
            throw new Exception(
                "El horario propuesto no pertenece a este profesional."
            );
        }


        // 3. COMPROBAR DISPONIBILIDAD


        $disponibilidad = $conexion->prepare(
            "SELECT id_cita

            FROM citas

            WHERE id_profesional = ?
            AND id_horario = ?
            AND id_cita != ?

            AND estado IN (
                'pendiente',
                'aceptada',
                'pendiente_confirmacion'
            )

            LIMIT 1"
        );

        $disponibilidad->bind_param(
            "iii",
            $propuesta["id_profesional"],
            $propuesta["id_horario"],
            $id_cita
        );

        $disponibilidad->execute();

        $resultado_disponibilidad = $disponibilidad->get_result();
        $cita_ocupada = $resultado_disponibilidad->fetch_assoc();

        $disponibilidad->close();

        if ($cita_ocupada) {
            throw new Exception(
                "El horario propuesto ya no está disponible."
            );
        }


        // 4. ACTUALIZAR CITA


        $actualizar_cita = $conexion->prepare(
            "UPDATE citas
            SET id_horario = ?,
                estado = 'aceptada'
            WHERE id_cita = ?
            AND id_usuario = ?"
        );

        $actualizar_cita->bind_param(
            "iii",
            $propuesta["id_horario"],
            $id_cita,
            $id_usuario
        );

        $actualizar_cita->execute();
        $actualizar_cita->close();

        $mensaje = "Aceptaste el nuevo horario de tu cita.";

    } else {


        // 5. SI EL USUARIO RECHAZA


        // La cita conserva su horario original
        // y vuelve a estar aceptada.

        $actualizar_cita = $conexion->prepare(
            "UPDATE citas
            SET estado = 'aceptada'
            WHERE id_cita = ?
            AND id_usuario = ?"
        );

        $actualizar_cita->bind_param(
            "ii",
            $id_cita,
            $id_usuario
        );

        $actualizar_cita->execute();
        $actualizar_cita->close();

        $mensaje = "Rechazaste el cambio de horario.";
    }


    // 6. ACTUALIZAR PROPUESTA


    $actualizar_propuesta = $conexion->prepare(
        "UPDATE propuestas_cita
        SET estado = ?
        WHERE id_propuesta = ?"
    );

    $actualizar_propuesta->bind_param(
        "si",
        $decision,
        $id_propuesta
    );

    $actualizar_propuesta->execute();
    $actualizar_propuesta->close();

    // Confirmar cambios
    $conexion->commit();

    $_SESSION["mensaje_citas"] = $mensaje;
    $_SESSION["tipo_mensaje_citas"] = "exito";

} catch (Exception $e) {

    $conexion->rollback();

    $_SESSION["mensaje_citas"] = $e->getMessage();
    $_SESSION["tipo_mensaje_citas"] = "error";
}

header("Location: Perfil_usuarios.php#mis-citas");
exit();

?>
