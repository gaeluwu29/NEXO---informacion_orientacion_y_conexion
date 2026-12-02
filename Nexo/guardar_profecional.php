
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


// 2. COMPROBAR TOKEN CSRF


if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    die("Solicitud no válida.");
}


// 3. RECUPERAR DATOS DEL FORMULARIO


$nombre_publico = $_POST['nombre_publico'] ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$ubicacion = $_POST['ubicacion'] ?? '';
$precio = $_POST['precio'] ?? '';

$especialidades = $_POST['especialidades'] ?? [];
$modalidades = $_POST['modalidades'] ?? [];
$horarios = $_POST['horarios'] ?? [];


// 4. OBTENER ID DEL PROFESIONAL


try {

    $conexion->begin_transaction();

    $sql_profesional = "
        SELECT id_profesional
        FROM profesionales
        WHERE id_usuario = ?
    ";

    $stmt = $conexion->prepare($sql_profesional);

    $id_usuario = $_SESSION['id_usuario'];

    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    $profesional = $resultado->fetch_assoc();

    $stmt->close();

    if (!$profesional) {
        throw new Exception("No se encontró el profesional.");
    }

    $id_profesional = $profesional['id_profesional'];


    // 5. INSERTAR PERFIL PROFESIONAL


    $sql_perfil = "
        INSERT INTO perfiles_profesionales
        (
            id_profesional,
            nombre_publico,
            descripcion,
            ubicacion,
            precio
        )
        VALUES (?, ?, ?, ?, ?)
    ";

    $stmt = $conexion->prepare($sql_perfil);

    $stmt->bind_param(
        "isssd",
        $id_profesional,
        $nombre_publico,
        $descripcion,
        $ubicacion,
        $precio
    );

    $stmt->execute();

    // Recuperar el ID generado automáticamente
    $id_perfil = $conexion->insert_id;

    $stmt->close();


    // 6. INSERTAR ESPECIALIDADES


    $sql_especialidad = "
        INSERT INTO perfil_especialidades
        (id_perfil, id_especialidad)
        VALUES (?, ?)
    ";

    $stmt = $conexion->prepare($sql_especialidad);

    foreach ($especialidades as $id_especialidad) {

        $id_especialidad = (int) $id_especialidad;

        $stmt->bind_param(
            "ii",
            $id_perfil,
            $id_especialidad
        );

        $stmt->execute();
    }

    $stmt->close();


    // 7. INSERTAR MODALIDADES


    $sql_modalidad = "
        INSERT INTO perfil_modalidades
        (id_perfil, id_modalidad)
        VALUES (?, ?)
    ";

    $stmt = $conexion->prepare($sql_modalidad);

    foreach ($modalidades as $id_modalidad) {

        $id_modalidad = (int) $id_modalidad;

        $stmt->bind_param(
            "ii",
            $id_perfil,
            $id_modalidad
        );

        $stmt->execute();
    }

    $stmt->close();


    // 8. INSERTAR HORARIOS


    $sql_horario = "
        INSERT INTO horarios
        (
            id_perfil,
            dia_semana,
            hora_inicio,
            hora_fin
        )
        VALUES (?, ?, ?, ?)
    ";

    $stmt = $conexion->prepare($sql_horario);

    foreach ($horarios as $dia => $periodos) {


        // Horario de mañana


        $inicio_manana = $periodos['manana_inicio'] ?? '';
        $fin_manana = $periodos['manana_fin'] ?? '';

        if ($inicio_manana !== '' && $fin_manana !== '') {

            $stmt->bind_param(
                "isss",
                $id_perfil,
                $dia,
                $inicio_manana,
                $fin_manana
            );

            $stmt->execute();
        }


        // Horario de tarde


        $inicio_tarde = $periodos['tarde_inicio'] ?? '';
        $fin_tarde = $periodos['tarde_fin'] ?? '';

        if ($inicio_tarde !== '' && $fin_tarde !== '') {

            $stmt->bind_param(
                "isss",
                $id_perfil,
                $dia,
                $inicio_tarde,
                $fin_tarde
            );

            $stmt->execute();
        }
    }

    $stmt->close();


    // 9. CONFIRMAR REGISTROS


    $conexion->commit();

    $_SESSION['mensaje_perfil'] =
        "Perfil profesional creado correctamente.";

    header("Location: perfil_profecionales2.php");
    exit();

} catch (Throwable $error) {

    // Deshacer todos los registros
    $conexion->rollback();

    error_log(
        "Error al guardar perfil: " . $error->getMessage()
    );

    die("Ocurrió un error al guardar el perfil profesional.");
}


?>