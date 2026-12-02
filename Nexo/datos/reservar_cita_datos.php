
<?php

session_start();

require_once(__DIR__ . "/../conexion.php");

if (
    !isset($_SESSION['id_usuario']) ||
    !in_array($_SESSION['tipo_usuario'] ?? '', ['normal', 'usuario'], true)
) {
    header("Location: login.php");
    exit;
}

$error = "";
$mensaje_exito = "";
$horarios_disponibles = [];

// Obtener el ID del perfil
$id_perfil = (int) (
    $_GET['id_perfil'] ??
    $_POST['id_perfil'] ??
    0
);

if ($id_perfil <= 0) {
    die("Perfil no válido.");
}

// Obtener información del profesional
$sql = "SELECT id_perfil, id_profesional, nombre_publico
        FROM perfiles_profesionales
        WHERE id_perfil = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id_perfil);
$stmt->execute();

$perfil = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$perfil) {
    die("Perfil no encontrado.");
}

$id_profesional = (int) $perfil['id_profesional'];

// Consultar horarios que no tengan una cita activa
$sql = "SELECT
            h.id_horario,
            h.hora_inicio,
            h.hora_fin,
            h.dia_semana

        FROM horarios h

        WHERE h.id_perfil = ?

        AND NOT EXISTS (
            SELECT 1
            FROM citas c
            WHERE c.id_profesional = ?
            AND c.id_horario = h.id_horario
            AND c.estado IN (
                'pendiente',
                'aceptada',
                'pendiente_confirmacion'
            )
        )

        AND NOT EXISTS (
            SELECT 1
            FROM propuestas_cita pc
            INNER JOIN citas c2
                ON pc.id_cita = c2.id_cita
            WHERE c2.id_profesional = ?
            AND pc.id_horario = h.id_horario
            AND pc.estado = 'pendiente'
            AND c2.estado = 'pendiente_confirmacion'
        )

        ORDER BY
            FIELD(
                h.dia_semana,
                'lunes',
                'martes',
                'miercoles',
                'jueves',
                'viernes',
                'sabado',
                'domingo'
            ),
            h.hora_inicio";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "iii",
    $id_perfil,
    $id_profesional,
    $id_profesional
);

$stmt->execute();

$resultado = $stmt->get_result();

while ($fila = $resultado->fetch_assoc()) {
    $horarios_disponibles[] = $fila;
}

$stmt->close();

// Guardar reservación
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_horario = (int) ($_POST['id_horario'] ?? 0);

    if ($id_horario <= 0) {

        $error = "Selecciona un horario.";

    } else {

        // Comprobar que el horario siga disponible
        $disponible = false;

        foreach ($horarios_disponibles as $horario) {

            if ((int) $horario['id_horario'] === $id_horario) {
                $disponible = true;
                break;
            }
        }

        if (!$disponible) {

            $error = "El horario ya no está disponible.";

        } else {

            $id_usuario = (int) $_SESSION['id_usuario'];

            $sql = "INSERT INTO citas (
                        id_usuario,
                        id_profesional,
                        id_horario,
                        estado
                    ) VALUES (?, ?, ?, 'pendiente')";

            $stmt = $conexion->prepare($sql);

            $stmt->bind_param(
                "iii",
                $id_usuario,
                $id_profesional,
                $id_horario
            );

            if ($stmt->execute()) {

                $_SESSION['mensaje_reserva'] =
                    "¡Tu cita se solicitó correctamente!";

                $stmt->close();

                header(
                    "Location: reservar_cita_vista.php?id_perfil=" . $id_perfil
                );
                exit;

            } else {

                $error = "No se pudo guardar la reservación.";

            }

            $stmt->close();
        }
    }
}
// Recuperar mensaje de éxito
if (isset($_SESSION['mensaje_reserva'])) {

    $mensaje_exito = $_SESSION['mensaje_reserva'];

    unset($_SESSION['mensaje_reserva']);
}

?>
