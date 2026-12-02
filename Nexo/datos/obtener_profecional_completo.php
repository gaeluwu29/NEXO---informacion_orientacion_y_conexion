
<?php
session_start();
require_once(__DIR__ . "/../conexion.php");


// IDENTIFICAR TIPO DE USUARIO


$sesion_iniciada = isset($_SESSION['id_usuario']);

$tipo_usuario = $_SESSION['tipo_usuario'] ?? null;

$es_profesional = $sesion_iniciada && $tipo_usuario === 'profesional';
$es_usuario = $sesion_iniciada && $tipo_usuario === 'usuario';


// 1. OBTENER ID DEL PERFIL


if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die("Perfil no válido.");
}

$id_perfil = (int) $_GET['id'];


// 2. CONSULTAR DATOS DEL PERFIL


$sql = "SELECT
            pp.id_perfil,
            pp.nombre_publico,
            pp.descripcion,
            pp.ubicacion,
            pp.precio,

            (
                SELECT GROUP_CONCAT(m.nombre SEPARATOR ', ')
                FROM perfil_modalidades pm
                INNER JOIN modalidades m
                    ON pm.id_modalidad = m.id_modalidad
                WHERE pm.id_perfil = pp.id_perfil
            ) AS modalidades,

            (
                SELECT GROUP_CONCAT(e.nombre SEPARATOR ', ')
                FROM perfil_especialidades pe
                INNER JOIN especialidades e
                    ON pe.id_especialidad = e.id_especialidad
                WHERE pe.id_perfil = pp.id_perfil
            ) AS especialidades

        FROM perfiles_profesionales pp

        INNER JOIN profesionales p
            ON pp.id_profesional = p.id_profesional

        INNER JOIN usuarios u
            ON p.id_usuario = u.id_usuario

        WHERE pp.id_perfil = ?
        AND u.tipo_usuario = 'profesional'";

$stmt = $conexion->prepare($sql);

if (!$stmt) {
    die("Error al preparar la consulta.");
}

$stmt->bind_param("i", $id_perfil);
$stmt->execute();

$resultado = $stmt->get_result();


// 3. COMPROBAR SI EXISTE EL PERFIL


if ($resultado->num_rows === 0) {
    die("No se encontró el perfil profesional.");
}

$perfil = $resultado->fetch_assoc();

$stmt->close();


// 4. CONSULTAR HORARIOS


$sql_horarios = "SELECT
                    dia_semana,
                    hora_inicio,
                    hora_fin
                FROM horarios
                WHERE id_perfil = ?
                ORDER BY FIELD(
                    dia_semana,
                    'lunes',
                    'martes',
                    'miercoles',
                    'jueves',
                    'viernes',
                    'sabado',
                    'domingo'
                )";

$stmt_horarios = $conexion->prepare($sql_horarios);

if (!$stmt_horarios) {
    die("Error al preparar la consulta de horarios.");
}

$stmt_horarios->bind_param("i", $id_perfil);
$stmt_horarios->execute();

$resultado_horarios = $stmt_horarios->get_result();

$horarios = [];

while ($horario = $resultado_horarios->fetch_assoc()) {
    $horarios[] = $horario;
}

$stmt_horarios->close();


// 5. FORMATEAR LOS DÍAS


$dias = [
    'lunes' => 'Lunes',
    'martes' => 'Martes',
    'miercoles' => 'Miércoles',
    'jueves' => 'Jueves',
    'viernes' => 'Viernes',
    'sabado' => 'Sábado',
    'domingo' => 'Domingo'
];

?>
