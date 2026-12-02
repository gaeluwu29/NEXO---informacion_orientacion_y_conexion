
<?php


// 1. PREPARAR LOS FILTROS


// Guardar las condiciones de búsqueda
$condiciones = [];

// Guardar los valores de los filtros
$parametros = [];



// 2. FILTRO POR UBICACIÓN


$ubicacion = trim($_GET['ubicacion'] ?? '');

if ($ubicacion !== '') {

    $condiciones[] = "pp.ubicacion LIKE ?";


    $parametros[] = "%" . $ubicacion . "%";
}



// 3. FILTRO POR ESPECIALIDAD


$especialidad = $_GET['especialidad'] ?? '';

if (
    ctype_digit((string)$especialidad) &&
    (int)$especialidad > 0
) {

    $condiciones[] = "
        EXISTS (
            SELECT 1
            FROM perfil_especialidades pe
            WHERE pe.id_perfil = pp.id_perfil
            AND pe.id_especialidad = ?
        )
    ";

    $parametros[] = (int)$especialidad;

}



// 4. FILTRO POR MODALIDAD


$modalidad = $_GET['modalidad'] ?? '';

if ($modalidad === 'hibrida') {

    // Comprobar que tenga modalidad presencial

    $condiciones[] = "
        EXISTS (
            SELECT 1
            FROM perfil_modalidades pm
            INNER JOIN modalidades m
                ON pm.id_modalidad = m.id_modalidad
            WHERE pm.id_perfil = pp.id_perfil
            AND LOWER(m.nombre) = 'presencial'
        )
    ";

    // Comprobar que tenga modalidad en línea

    $condiciones[] = "
        EXISTS (
            SELECT 1
            FROM perfil_modalidades pm
            INNER JOIN modalidades m
                ON pm.id_modalidad = m.id_modalidad
            WHERE pm.id_perfil = pp.id_perfil
            AND LOWER(m.nombre) IN ('en línea', 'en linea')
        )
    ";

} elseif (
    ctype_digit((string)$modalidad) &&
    (int)$modalidad > 0
) {

    $condiciones[] = "
        EXISTS (
            SELECT 1
            FROM perfil_modalidades pm
            WHERE pm.id_perfil = pp.id_perfil
            AND pm.id_modalidad = ?
        )
    ";

    $parametros[] = (int)$modalidad;

}



// 5. CONSTRUIR LA CONSULTA PRINCIPAL


$sql = "

    SELECT

        pp.id_perfil,
        pp.nombre_publico,
        pp.descripcion,
        pp.ubicacion,
        pp.precio,

        GROUP_CONCAT(
            DISTINCT m.nombre
            ORDER BY m.nombre
            SEPARATOR ', '
        ) AS modalidades,

        GROUP_CONCAT(
            DISTINCT e.nombre
            ORDER BY e.nombre
            SEPARATOR ', '
        ) AS especialidades

    FROM perfiles_profesionales pp

    INNER JOIN profesionales p
        ON pp.id_profesional = p.id_profesional

    INNER JOIN usuarios u
        ON p.id_usuario = u.id_usuario

    LEFT JOIN perfil_modalidades pm
        ON pp.id_perfil = pm.id_perfil

    LEFT JOIN modalidades m
        ON pm.id_modalidad = m.id_modalidad

    LEFT JOIN perfil_especialidades pe
        ON pp.id_perfil = pe.id_perfil

    LEFT JOIN especialidades e
        ON pe.id_especialidad = e.id_especialidad

    WHERE u.tipo_usuario = 'profesional'

";



// 6. AGREGAR LOS FILTROS


if (!empty($condiciones)) {

    $sql .= " AND " . implode(" AND ", $condiciones);

}


$sql .= "

    GROUP BY pp.id_perfil

    ORDER BY pp.nombre_publico

";



// 7. EJECUTAR LA CONSULTA


$stmt = $conexion->prepare($sql);

if (!$stmt) {

    die("Error al preparar la consulta: " . $conexion->error);

}


// Vincular los parámetros

if (!empty($parametros)) {

    $tipos = str_repeat("s", count($parametros));

    $referencias = [];

    $referencias[] = &$tipos;

    foreach ($parametros as $indice => &$valor) {

        $referencias[] = &$valor;

    }

    call_user_func_array(
        [$stmt, 'bind_param'],
        $referencias
    );

}


// Ejecutar

$stmt->execute();

$resultado = $stmt->get_result();



// 8. GUARDAR LOS RESULTADOS


$profesionales = [];

while ($fila = $resultado->fetch_assoc()) {

    $profesionales[] = $fila;

}


$stmt->close();

?>

