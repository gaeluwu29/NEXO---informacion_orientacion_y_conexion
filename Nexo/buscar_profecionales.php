<?php

require_once "conexion.php";

// Recuperar filtros del formulario
$ubicacion = $_GET['ubicacion'] ?? '';
$especialidad = $_GET['especialidad'] ?? '';
$modalidad = $_GET['modalidad'] ?? '';

// Preparar condiciones
$filtros = [];
$parametros = [];
$tipos = "";

// Filtro de ubicación
if ($ubicacion !== '') {

    $filtros[] = "pp.ubicacion LIKE ?";

    $parametros[] = "%$ubicacion%";

    $tipos .= "s";
}


// Filtro de especialidad
if ($especialidad !== '') {

    $filtros[] = "EXISTS (
        SELECT 1
        FROM perfil_especialidades pe
        WHERE pe.id_perfil = pp.id_perfil
        AND pe.id_especialidad = ?
    )";

    $parametros[] = (int) $especialidad;

    $tipos .= "i";
}


// Filtro de modalidad
if ($modalidad !== '') {

    $filtros[] = "EXISTS (
        SELECT 1
        FROM perfil_modalidades pm
        WHERE pm.id_perfil = pp.id_perfil
        AND pm.id_modalidad = ?
    )";

    $parametros[] = (int) $modalidad;

    $tipos .= "i";
}

// Consulta principal
$sql = "SELECT
            pp.id_perfil,
            pp.nombre_publico,
            pp.descripcion,
            pp.ubicacion,
            pp.precio

        FROM perfiles_profesionales pp";


// Agregar condiciones solamente si existen
if (!empty($filtros)) {

    $sql .= " WHERE " . implode(" AND ", $filtros);

}

$consulta = $conexion->prepare($sql);

if (!empty($parametros)) {

    $consulta->bind_param($tipos, ...$parametros);

}

$consulta->execute();

$resultado = $consulta->get_result();

$profesionales = $resultado->fetch_all(MYSQLI_ASSOC);

$consulta->close();

echo "<pre>";
print_r($profesionales);
echo "</pre>";

?>