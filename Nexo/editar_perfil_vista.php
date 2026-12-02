
<?php


session_start();
require("conexion.php");


// 1. COMPROBAR SESIÓN


if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

if ($_SESSION['tipo_usuario'] !== 'profesional') {
    header("Location: index.php");
    exit();
}


// 2. TOKEN CSRF


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}


// 3. OBTENER EL PERFIL DEL PROFESIONAL


$id_usuario = $_SESSION['id_usuario'];

$sql = "
    SELECT
        p.id_profesional,
        pp.id_perfil,
        pp.nombre_publico,
        pp.descripcion,
        pp.ubicacion,
        pp.precio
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

// Si no tiene perfil, no puede editarlo.
if (!$perfil) {
    header("Location: perfil_profecionales2.php");
    exit();
}

$id_perfil = $perfil['id_perfil'];


// 4. OBTENER ESPECIALIDADES


$sql = "
    SELECT id_especialidad, nombre
    FROM especialidades
    ORDER BY nombre ASC
";

$resultado = $conexion->query($sql);
$especialidades = $resultado->fetch_all(MYSQLI_ASSOC);

// Especialidades seleccionadas actualmente
$sql = "
    SELECT id_especialidad
    FROM perfil_especialidades
    WHERE id_perfil = ?
";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id_perfil);
$consulta->execute();

$resultado = $consulta->get_result();

$especialidadesActuales = [];

while ($fila = $resultado->fetch_assoc()) {
    $especialidadesActuales[] = $fila['id_especialidad'];
}

$consulta->close();


// 5. OBTENER MODALIDADES


$sql = "
    SELECT id_modalidad, nombre
    FROM modalidades
    ORDER BY nombre ASC
";

$resultado = $conexion->query($sql);
$modalidades = $resultado->fetch_all(MYSQLI_ASSOC);

// Modalidades seleccionadas actualmente
$sql = "
    SELECT id_modalidad
    FROM perfil_modalidades
    WHERE id_perfil = ?
";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id_perfil);
$consulta->execute();

$resultado = $consulta->get_result();

$modalidadesActuales = [];

while ($fila = $resultado->fetch_assoc()) {
    $modalidadesActuales[] = $fila['id_modalidad'];
}

$consulta->close();


// 6. OBTENER HORARIOS


$dias = [
    'lunes',
    'martes',
    'miercoles',
    'jueves',
    'viernes',
    'sabado',
    'domingo'
];

// Inicializar horarios vacíos
$horariosActuales = [];

foreach ($dias as $dia) {
    $horariosActuales[$dia] = [
        'manana_inicio' => '',
        'manana_fin' => '',
        'tarde_inicio' => '',
        'tarde_fin' => ''
    ];
}

$sql = "
    SELECT dia_semana, hora_inicio, hora_fin
    FROM horarios
    WHERE id_perfil = ?
    ORDER BY dia_semana, hora_inicio
";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("i", $id_perfil);
$consulta->execute();

$resultado = $consulta->get_result();

$horariosPorDia = [];

while ($fila = $resultado->fetch_assoc()) {
    $horariosPorDia[$fila['dia_semana']][] = $fila;
}

$consulta->close();

// Asignar el primer horario a la mañana
// y el segundo a la tarde.
foreach ($horariosPorDia as $dia => $periodos) {

    foreach ($periodos as $periodo) {

        $inicio = substr($periodo['hora_inicio'], 0, 5);
        $fin = substr($periodo['hora_fin'], 0, 5);

        if ($inicio < '12:00') {

            $horariosActuales[$dia]['manana_inicio'] = $inicio;
            $horariosActuales[$dia]['manana_fin'] = $fin;

        } else {

            $horariosActuales[$dia]['tarde_inicio'] = $inicio;
            $horariosActuales[$dia]['tarde_fin'] = $fin;

        }
    }
}

// Función para proteger los valores mostrados en HTML
function escapar($valor) {
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Editar perfil profesional | NEXO</title>

    <link rel="stylesheet" href="./css/creacion_perfil_vista.css">
</head>

<body>

    <main class="contenedor">

            <form
                class="formulario-perfil"
                method="POST"
                action="actualizar_perfil_psi.php"
                novalidate
            >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= escapar($_SESSION['csrf_token']) ?>"
            >

            <input
                type="hidden"
                name="id_perfil"
                value="<?= escapar($id_perfil) ?>"
            >

            <!-- ENCABEZADO -->

            <header class="encabezado">

                <div class="icono">
                    <span>✎</span>
                </div>

                <div class="titulo">
                    <h1>Editar perfil profesional</h1>

                    <p>
                        Actualiza la información que visualizarán
                        los usuarios en el directorio.
                    </p>
                </div>

            </header>

            <!-- INFORMACIÓN GENERAL -->

            <section class="seccion">

                <h2>Información general</h2>

                <!-- NOMBRE PÚBLICO -->
                <div class="campo campo-completo">

                    <label for="nombre_publico">
                        Nombre completo y título profesional
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="nombre_publico"
                        name="nombre_publico"
                        maxlength="100"
                        required
                        value="<?= escapar($perfil['nombre_publico']) ?>"
                    >

                </div>

            <!-- ESPECIALIDADES -->
            <div class="campo">

                <label>
                    Especialidades
                    <span>*</span>
                </label>

                <div class="opciones">

                    <?php foreach ($especialidades as $especialidad): ?>

                        <label class="opcion">

                            <input
                                type="checkbox"
                                name="especialidades[]"
                                value="<?= escapar($especialidad['id_especialidad']) ?>"
                                <?= in_array(
                                    $especialidad['id_especialidad'],
                                    $especialidadesActuales
                                ) ? 'checked' : '' ?>
                            >

                            <span>
                                <?= escapar($especialidad['nombre']) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

                <small>
                    Selecciona las especialidades que atiendes.
                </small>

            </div>

            <!-- MODALIDADES -->
            <div class="campo">

                <label>
                    Modalidades de atención
                    <span>*</span>
                </label>

                <div class="opciones">

                    <?php foreach ($modalidades as $modalidad): ?>

                        <label class="opcion">

                            <input
                                type="checkbox"
                                name="modalidades[]"
                                value="<?= escapar($modalidad['id_modalidad']) ?>"
                                <?= in_array(
                                    $modalidad['id_modalidad'],
                                    $modalidadesActuales
                                ) ? 'checked' : '' ?>
                            >

                            <span>
                                <?= escapar($modalidad['nombre']) ?>
                            </span>

                        </label>

                    <?php endforeach; ?>

                </div>

                <small>
                    Puedes seleccionar más de una modalidad.
                </small>

            </div>

            <!-- UBICACIÓN -->
            <div class="campo">

                <label for="ubicacion">
                    Ubicación / Consultorio
                    <span>*</span>
                </label>

                <input
                    type="text"
                    id="ubicacion"
                    name="ubicacion"
                    maxlength="255"
                    required
                    value="<?= escapar($perfil['ubicacion']) ?>"
                >

            </div>


            <!-- PRECIO -->

            <div class="campo">

                <label for="precio">
                    Precio por sesión (MXN)
                    <span>*</span>
                </label>

                <div class="campo-precio">

                    <span>$</span>

                    <input
                        type="number"
                        id="precio"
                        name="precio"
                        min="0"
                        max="99999999.99"
                        step="0.01"
                        required
                        value="<?= escapar($perfil['precio']) ?>"
                    >

                </div>

                <small>
                    Introduce únicamente una cantidad numérica.
                </small>

            </div>


            <!-- DESCRIPCIÓN -->
            <div class="campo campo-completo">

                <label for="descripcion">
                    Descripción profesional y enfoque terapéutico
                    <span>*</span>
                </label>

                <textarea
                    id="descripcion"
                    name="descripcion"
                    rows="5"
                    required
                ><?= escapar($perfil['descripcion']) ?></textarea>

            </div>

        </section>

            <!-- HORARIOS -->
            <section class="seccion">

                <h2>Horarios de atención</h2>

                <p class="descripcion-seccion">
                    Introduce los horarios en los que puedes atender.
                    Deja vacíos los periodos en los que no trabajas.
                </p>

                <div class="tabla-horarios">

                    <div class="fila-horario encabezado-horario">

                        <span>Día</span>
                        <span>Inicio mañana</span>
                        <span>Fin mañana</span>
                        <span>Inicio tarde</span>
                        <span>Fin tarde</span>

                    </div>

                    <?php

                    $nombresDias = [
                        'lunes' => 'Lunes',
                        'martes' => 'Martes',
                        'miercoles' => 'Miércoles',
                        'jueves' => 'Jueves',
                        'viernes' => 'Viernes',
                        'sabado' => 'Sábado',
                        'domingo' => 'Domingo'
                    ];

                    foreach ($nombresDias as $dia => $nombre):

                    ?>

                        <div class="fila-horario">

                            <strong><?= $nombre ?></strong>

                            <input
                                type="time"
                                name="horarios[<?= $dia ?>][manana_inicio]"
                                value="<?= escapar($horariosActuales[$dia]['manana_inicio']) ?>"
                            >

                            <input
                                type="time"
                                name="horarios[<?= $dia ?>][manana_fin]"
                                value="<?= escapar($horariosActuales[$dia]['manana_fin']) ?>"
                            >

                            <input
                                type="time"
                                name="horarios[<?= $dia ?>][tarde_inicio]"
                                value="<?= escapar($horariosActuales[$dia]['tarde_inicio']) ?>"
                            >

                            <input
                                type="time"
                                name="horarios[<?= $dia ?>][tarde_fin]"
                                value="<?= escapar($horariosActuales[$dia]['tarde_fin']) ?>"
                            >

                        </div>

                    <?php endforeach; ?>

                </div>
            </section>

            <!-- BOTONES -->
            <footer class="acciones">

                <a
                    href="perfil_profecionales2.php"
                    class="boton-cancelar"
                >
                    Cancelar
                </a>

                <button
                    type="submit"
                    class="boton-guardar"
                >
                    Guardar cambios
                </button>

            </footer>

    </form>

</main>

<script src="./js/validaciones_crear_perfil_psi.js" defer></script>

</body>
</html>