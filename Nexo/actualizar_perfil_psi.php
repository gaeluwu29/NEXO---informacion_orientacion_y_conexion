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
    header("Location: index.php");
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


// 4. RECUPERAR DATOS


$id_usuario = $_SESSION['id_usuario'];

$id_perfil = filter_var(
    $_POST['id_perfil'] ?? null,
    FILTER_VALIDATE_INT
);

$nombre_publico = trim($_POST['nombre_publico'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$ubicacion = trim($_POST['ubicacion'] ?? '');
$precioTexto = $_POST['precio'] ?? '';

$especialidades = $_POST['especialidades'] ?? [];
$modalidades = $_POST['modalidades'] ?? [];
$horarios = $_POST['horarios'] ?? [];


// 5. VALIDAR DATOS PRINCIPALES


if (!$id_perfil) {
    die("Identificador de perfil no válido.");
}

if (
    $nombre_publico === '' ||
    mb_strlen($nombre_publico) > 100
) {
    die("El nombre público no es válido.");
}

if ($descripcion === '') {
    die("La descripción es obligatoria.");
}

if (
    $ubicacion === '' ||
    mb_strlen($ubicacion) > 255
) {
    die("La ubicación no es válida.");
}

if (
    $precioTexto === '' ||
    !is_numeric($precioTexto)
) {
    die("El precio no es válido.");
}

$precio = (float)$precioTexto;

if (
    !is_finite($precio) ||
    $precio < 0 ||
    $precio > 99999999.99
) {
    die("El precio se encuentra fuera del rango permitido.");
}


// 6. VALIDAR ESPECIALIDADES Y MODALIDADES


if (!is_array($especialidades) || count($especialidades) === 0) {
    die("Debes seleccionar al menos una especialidad.");
}

if (!is_array($modalidades) || count($modalidades) === 0) {
    die("Debes seleccionar al menos una modalidad.");
}

// Convertir identificadores a enteros y rechazar valores inválidos
function validarIds($elementos) {

    $ids = [];

    foreach ($elementos as $elemento) {

        $id = filter_var($elemento, FILTER_VALIDATE_INT);

        if (!$id || $id < 1) {
            throw new Exception("Se recibió un identificador no válido.");
        }

        $ids[] = $id;
    }

    return array_values(array_unique($ids));
}


// 7. VALIDAR HORARIOS


$diasPermitidos = [
    'lunes',
    'martes',
    'miercoles',
    'jueves',
    'viernes',
    'sabado',
    'domingo'
];

if (!is_array($horarios)) {
    die("Los horarios no son válidos.");
}

function validarHora($hora) {

    if ($hora === '') {
        return true;
    }

    return preg_match(
        '/^(?:[01]\d|2[0-3]):[0-5]\d$/',
        $hora
    ) === 1;
}

foreach ($horarios as $dia => $periodos) {

    if (
        !in_array($dia, $diasPermitidos, true) ||
        !is_array($periodos)
    ) {
        die("Se recibió un día no válido.");
    }

    $mananaInicio = $periodos['manana_inicio'] ?? '';
    $mananaFin = $periodos['manana_fin'] ?? '';

    $tardeInicio = $periodos['tarde_inicio'] ?? '';
    $tardeFin = $periodos['tarde_fin'] ?? '';

    $horas = [
        $mananaInicio,
        $mananaFin,
        $tardeInicio,
        $tardeFin
    ];

    foreach ($horas as $hora) {

        if (!is_string($hora) || !validarHora($hora)) {
            die("Se recibió una hora no válida.");
        }
    }

    // Mañana: ambos campos deben estar completos
    if (($mananaInicio === '') !== ($mananaFin === '')) {
        die("Debes completar el inicio y fin del horario de mañana.");
    }

    // Tarde: ambos campos deben estar completos
    if (($tardeInicio === '') !== ($tardeFin === '')) {
        die("Debes completar el inicio y fin del horario de tarde.");
    }

    // Inicio debe ser anterior al fin
    if (
        $mananaInicio !== '' &&
        $mananaInicio >= $mananaFin
    ) {
        die("El horario de mañana tiene horas incorrectas.");
    }

    if (
        $tardeInicio !== '' &&
        $tardeInicio >= $tardeFin
    ) {
        die("El horario de tarde tiene horas incorrectas.");
    }

    // Mañana no debe superponerse con la tarde
    if (
        $mananaFin !== '' &&
        $tardeInicio !== '' &&
        $mananaFin > $tardeInicio
    ) {
        die("Los horarios de mañana y tarde se superponen.");
    }
}


// 8. ACTUALIZAR BASE DE DATOS


try {

    $especialidades = validarIds($especialidades);
    $modalidades = validarIds($modalidades);

    $conexion->begin_transaction();


    // 8.1 OBTENER ID DEL PROFESIONAL


    $sql = "
        SELECT id_profesional
        FROM profesionales
        WHERE id_usuario = ?
    ";

    $consulta = $conexion->prepare($sql);
    $consulta->bind_param("i", $id_usuario);
    $consulta->execute();

    $resultado = $consulta->get_result();
    $profesional = $resultado->fetch_assoc();

    $consulta->close();

    if (!$profesional) {
        throw new Exception("No se encontró el profesional.");
    }

    $id_profesional = $profesional['id_profesional'];

    
    // 8.2 COMPROBAR PROPIEDAD DEL PERFIL


    $sql = "
        SELECT id_perfil
        FROM perfiles_profesionales
        WHERE id_perfil = ?
        AND id_profesional = ?
    ";

    $consulta = $conexion->prepare($sql);
    $consulta->bind_param(
        "ii",
        $id_perfil,
        $id_profesional
    );

    $consulta->execute();

    $resultado = $consulta->get_result();
    $perfil = $resultado->fetch_assoc();

    $consulta->close();

    if (!$perfil) {
        throw new Exception("No tienes permiso para modificar este perfil.");
    }


    // 8.3 VERIFICAR ESPECIALIDADES


    $consultaEspecialidad = $conexion->prepare(
        "SELECT id_especialidad
        FROM especialidades
        WHERE id_especialidad = ?"
    );

    foreach ($especialidades as $id_especialidad) {

        $consultaEspecialidad->bind_param(
            "i",
            $id_especialidad
        );

        $consultaEspecialidad->execute();

        if (!$consultaEspecialidad->get_result()->fetch_assoc()) {
            throw new Exception("Se recibió una especialidad inexistente.");
        }
    }

    $consultaEspecialidad->close();


    // 8.4 VERIFICAR MODALIDADES


    $consultaModalidad = $conexion->prepare(
        "SELECT id_modalidad
        FROM modalidades
        WHERE id_modalidad = ?"
    );

    foreach ($modalidades as $id_modalidad) {

        $consultaModalidad->bind_param(
            "i",
            $id_modalidad
        );

        $consultaModalidad->execute();

        if (!$consultaModalidad->get_result()->fetch_assoc()) {
            throw new Exception("Se recibió una modalidad inexistente.");
        }
    }

    $consultaModalidad->close();


    // 8.5 ACTUALIZAR DATOS DEL PERFIL


    $sql = "
        UPDATE perfiles_profesionales
        SET
            nombre_publico = ?,
            descripcion = ?,
            ubicacion = ?,
            precio = ?
        WHERE id_perfil = ?
        AND id_profesional = ?
    ";

    $consulta = $conexion->prepare($sql);

    $consulta->bind_param(
        "sssdii",
        $nombre_publico,
        $descripcion,
        $ubicacion,
        $precio,
        $id_perfil,
        $id_profesional
    );

    $consulta->execute();
    $consulta->close();


    // 8.6 ELIMINAR RELACIONES ANTERIORES


    $tablasRelacionadas = [
        'perfil_especialidades',
        'perfil_modalidades',
        'horarios'
    ];

    foreach ($tablasRelacionadas as $tabla) {

        $sql = "DELETE FROM $tabla WHERE id_perfil = ?";

        $consulta = $conexion->prepare($sql);
        $consulta->bind_param("i", $id_perfil);
        $consulta->execute();
        $consulta->close();
    }


    // 8.7 INSERTAR NUEVAS ESPECIALIDADES


    $sql = "
        INSERT INTO perfil_especialidades
        (id_perfil, id_especialidad)
        VALUES (?, ?)
    ";

    $consulta = $conexion->prepare($sql);

    foreach ($especialidades as $id_especialidad) {

        $consulta->bind_param(
            "ii",
            $id_perfil,
            $id_especialidad
        );

        $consulta->execute();
    }

    $consulta->close();


    // 8.8 INSERTAR NUEVAS MODALIDADES


    $sql = "
        INSERT INTO perfil_modalidades
        (id_perfil, id_modalidad)
        VALUES (?, ?)
    ";

    $consulta = $conexion->prepare($sql);

    foreach ($modalidades as $id_modalidad) {

        $consulta->bind_param(
            "ii",
            $id_perfil,
            $id_modalidad
        );

        $consulta->execute();
    }

    $consulta->close();


    // 8.9 INSERTAR NUEVOS HORARIOS


    $sql = "
        INSERT INTO horarios
        (id_perfil, dia_semana, hora_inicio, hora_fin)
        VALUES (?, ?, ?, ?)
    ";

    $consulta = $conexion->prepare($sql);

    foreach ($horarios as $dia => $periodos) {

        $mananaInicio = $periodos['manana_inicio'] ?? '';
        $mananaFin = $periodos['manana_fin'] ?? '';

        $tardeInicio = $periodos['tarde_inicio'] ?? '';
        $tardeFin = $periodos['tarde_fin'] ?? '';

        // Insertar horario de mañana
        if ($mananaInicio !== '') {

            $consulta->bind_param(
                "isss",
                $id_perfil,
                $dia,
                $mananaInicio,
                $mananaFin
            );

            $consulta->execute();
        }

        // Insertar horario de tarde
        if ($tardeInicio !== '') {

            $consulta->bind_param(
                "isss",
                $id_perfil,
                $dia,
                $tardeInicio,
                $tardeFin
            );

            $consulta->execute();
        }
    }

    $consulta->close();


    // 8.10 CONFIRMAR TRANSACCIÓN


    $conexion->commit();

    $_SESSION['mensaje_perfil'] =
        "Tu perfil profesional se actualizó correctamente.";

    // Renovar token CSRF
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    header("Location: perfil_profecionales2.php");
    exit();

} catch (Throwable $error) {

    $conexion->rollback();

    error_log(
        "Error al actualizar perfil: " . $error->getMessage()
    );

    $_SESSION['mensaje_perfil'] =
        "No fue posible actualizar tu perfil. Verifica los datos e inténtalo nuevamente.";

    header("Location: editar_perfil_vista.php");
    exit();
}

?>
