
<?php

session_start();

// Comprobar que el usuario haya iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Comprobar que sea un profesional
if ($_SESSION['tipo_usuario'] !== 'profesional') {
    header("Location:  index.php");
    exit();
}


if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Conexión a la base de datos
require("conexion.php");

// Consultar especialidades disponibles
$sql_especialidades = "
    SELECT id_especialidad, nombre
    FROM especialidades
    ORDER BY nombre ASC
";

$consulta_especialidades = $conexion->query($sql_especialidades);

// Consultar modalidades disponibles
$sql_modalidades = "
    SELECT id_modalidad, nombre
    FROM modalidades
    ORDER BY nombre ASC
";

$consulta_modalidades = $conexion->query($sql_modalidades);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Crear perfil profesional | NEXO</title>

    <link rel="stylesheet" href="./css/creacion_perfil_vista.css">
</head>

<body>

    <main class="contenedor">

        <form class="formulario-perfil" method="POST" action="guardar_profecional.php" novalidate>

            <input type="hidden" 
            name="csrf_token" 
            value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>"
            >

            <!-- Encabezado -->
            <header class="encabezado">

                <div class="icono">
                    <span>✚</span>
                </div>

                <div class="titulo">
                    <h1>Información del perfil profesional</h1>
                    <p>
                        Completa los datos que visualizarán
                        los usuarios en el directorio.
                    </p>
                </div>

            </header>


            <!-- Información general -->
            <section class="seccion">

                <h2>Información general</h2>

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
                        placeholder="Ej. Lic. Ana Gómez"
                        required
                    >

                </div>


                <!-- Especialidades -->
                <div class="campo">

                    <label>
                        Especialidades
                        <span>*</span>
                    </label>

                    <div class="opciones">

                        <?php while ($especialidad = $consulta_especialidades->fetch_assoc()): ?>

                            <label class="opcion">

                                <input
                                    type="checkbox"
                                    name="especialidades[]"
                                    value="<?= (int) $especialidad['id_especialidad'] ?>"
                                >

                                <span>
                                    <?= htmlspecialchars(
                                        $especialidad['nombre'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>

                            </label>

                        <?php endwhile; ?>

                    </div>

                    <small>
                        Selecciona las especialidades que atiendes.
                    </small>

                </div>


                <!-- Modalidades -->
                <div class="campo">

                    <label>
                        Modalidades de atención
                        <span>*</span>
                    </label>

                    <div class="opciones">

                        <?php while ($modalidad = $consulta_modalidades->fetch_assoc()): ?>

                            <label class="opcion">

                                <input
                                    type="checkbox"
                                    name="modalidades[]"
                                    value="<?= (int) $modalidad['id_modalidad'] ?>"
                                >

                                <span>
                                    <?= htmlspecialchars(
                                        $modalidad['nombre'],
                                        ENT_QUOTES,
                                        'UTF-8'
                                    ) ?>
                                </span>

                            </label>

                        <?php endwhile; ?>

                    </div>

                    <small>
                        Puedes seleccionar más de una modalidad.
                    </small>

                </div>


                <!-- Ubicación -->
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
                        placeholder="Ej. Tizimín, Yucatán (Col. Centro)"
                        required
                    >

                </div>


                <!-- Precio -->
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
                            placeholder="500.00"
                            required
                        >

                    </div>

                    <small>
                        Introduce únicamente una cantidad numérica.
                    </small>

                </div>


                <!-- Descripción -->
                <div class="campo campo-completo">

                    <label for="descripcion">
                        Descripción profesional y enfoque terapéutico
                        <span>*</span>
                    </label>

                    <textarea
                        id="descripcion"
                        name="descripcion"
                        rows="5"
                        placeholder="Describe tu experiencia, enfoque terapéutico y población que atiendes..."
                        required
                    ></textarea>

                </div>

            </section>


            <!-- Horarios -->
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

                    $dias = [
                        'lunes' => 'Lunes',
                        'martes' => 'Martes',
                        'miercoles' => 'Miércoles',
                        'jueves' => 'Jueves',
                        'viernes' => 'Viernes',
                        'sabado' => 'Sábado',
                        'domingo' => 'Domingo'
                    ];

                    foreach ($dias as $valor => $nombre):

                    ?>

                        <div class="fila-horario">

                            <strong><?= $nombre ?></strong>

                            <input
                                type="time"
                                name="horarios[<?= $valor ?>][manana_inicio]"
                                aria-label="<?= $nombre ?> inicio mañana"
                            >

                            <input
                                type="time"
                                name="horarios[<?= $valor ?>][manana_fin]"
                                aria-label="<?= $nombre ?> fin mañana"
                            >

                            <input
                                type="time"
                                name="horarios[<?= $valor ?>][tarde_inicio]"
                                aria-label="<?= $nombre ?> inicio tarde"
                            >

                            <input
                                type="time"
                                name="horarios[<?= $valor ?>][tarde_fin]"
                                aria-label="<?= $nombre ?> fin tarde"
                            >

                        </div>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- Botones -->
            <footer class="acciones">

            
                <a href="perfil_profecionales2.php" class="boton-cancelar">Cancelar</a>
                

                <button type="submit" class="boton-guardar">
                    Crear perfil
                </button>

            </footer>

        </form>

    </main>

    <script src="./js/validaciones_crear_perfil_psi.js" defer></script>

</body>
</html>
