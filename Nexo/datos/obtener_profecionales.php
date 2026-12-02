<?php

require_once(__DIR__ . "/../conexion.php");

// Consulta del perfil del profesional que inició sesión
$sql = "SELECT
            pp.id_perfil,
            pp.nombre_publico,
            pp.descripcion,
            pp.ubicacion,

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

        WHERE u.tipo_usuario = 'profesional'
        AND u.id_usuario = ?

        ORDER BY pp.id_perfil DESC";

// Preparar consulta
$consulta = $conexion->prepare($sql);

// Obtener el usuario de la sesión
$id_usuario = $_SESSION['id_usuario'];

$consulta->bind_param("i", $id_usuario);

// Ejecutar consulta
$consulta->execute();

$resultado = $consulta->get_result();

// Comprobar errores
if (!$resultado) {
    die("Error al consultar profesionales: " . $conexion->error);
}

?>
