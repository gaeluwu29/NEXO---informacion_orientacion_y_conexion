<?php

session_start();

// Generar token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Comprobar que el usuario haya iniciado sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

// Comprobar que sea un profesional
if ($_SESSION['tipo_usuario'] != 'profesional') {
    header("Location: index.php");
    exit();
}

// Conectar con la base de datos
require("conexion.php");

// Buscar si el profesional ya tiene un perfil
$sql = "SELECT 
            p.id_profesional,
            pp.id_perfil,
            pp.nombre_publico,
            pp.descripcion,
            pp.ubicacion,
            pp.precio
        FROM usuarios u
        LEFT JOIN profesionales p 
            ON u.id_usuario = p.id_usuario
        LEFT JOIN perfiles_profesionales pp 
            ON p.id_profesional = pp.id_profesional
        WHERE u.id_usuario = ?";

$consulta = $conexion->prepare($sql);

$id_usuario = $_SESSION['id_usuario'];

$consulta->bind_param("i", $id_usuario);
$consulta->execute();

$resultado = $consulta->get_result();

$perfil = $resultado->fetch_assoc();

// Comprobar si existe un perfil
$tienePerfil = ($perfil && $perfil['id_perfil'] !== null);

$consulta->close();

$citas_profesional = [];
$horarios_profesional = [];

if ($tienePerfil) {
    $id_prof = (int) $perfil['id_profesional'];
    $id_perf = (int) $perfil['id_perfil'];

    // 1. Traer solicitudes de citas de este profesional
    $sql_citas = "SELECT 
                    c.id_cita,
                    c.estado,
                    c.fecha,
                    u.nombre_usuario AS paciente,
                    h.dia_semana,
                    h.hora_inicio,
                    h.hora_fin
                    FROM citas c
                    INNER JOIN usuarios u ON c.id_usuario = u.id_usuario
                    INNER JOIN horarios h ON c.id_horario = h.id_horario
                    WHERE c.id_profesional = ?
                    ORDER BY c.fecha DESC";

    $stmt_c = $conexion->prepare($sql_citas);
    $stmt_c->bind_param("i", $id_prof);
    $stmt_c->execute();
    $res_c = $stmt_c->get_result();
    while ($fila = $res_c->fetch_assoc()) {
        $citas_profesional[] = $fila;
    }
    $stmt_c->close();

    // 2. Traer horarios del profesional (para contraproponer)
    $sql_hor = "SELECT id_horario, dia_semana, hora_inicio, hora_fin 
                FROM horarios WHERE id_perfil = ?";
    $stmt_h = $conexion->prepare($sql_hor);
    $stmt_h->bind_param("i", $id_perf);
    $stmt_h->execute();
    $res_h = $stmt_h->get_result();
    while ($fila_h = $res_h->fetch_assoc()) {
        $horarios_profesional[] = $fila_h;
    }
    $stmt_h->close();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Panel Profesional | NEXO</title>

    <!-- Hoja de estilos -->
    <link rel="stylesheet" href="./css/perfil_profecionales2.css">

    <!-- Tipografía -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="./css/targeta_resumen_psi.css">
</head>

<body>

    <!-- ENCABEZADO -->
    <header class="encabezado">

        <div class="contenedor encabezado-contenido">

            <!-- Logo -->
            <a href="#" class="logo">
                <h2>NEXO</h2>
                <p>Conectamos personas con apoyo real</p>
            </a>

            <!-- Navegación -->
            <nav class="navegacion">

                <a href="cerrar_secion.php" class="boton-cerrar">
                    Cerrar sesión
                </a>

            </nav>

        </div>

    </header>


    <!-- BIENVENIDA -->
    <section class="bienvenida">

        <div class="contenedor">

            <span class="etiqueta">
                Portal exclusivo para especialistas
            </span>

            <h1>
                Bienvenido, <?= htmlspecialchars($_SESSION['nombre_usuario'], ENT_QUOTES, 'UTF-8') ?>
            </h1>

            <p>
                Administra tu perfil profesional y mantén actualizada
                tu información en NEXO.
            </p>

        </div>

    </section>


    <!-- CONTENIDO PRINCIPAL -->
    <main class="contenedor contenido-principal">

        <!-- COLUMNA DEL PERFIL -->
        <section class="seccion-perfil">
            <div class="titulo-seccion">
                <h2>Mi Perfil Profesional</h2>
                <p>
                    Así se muestra tu información en el directorio público.
                </p>
            </div>

            <?php if (isset($_SESSION['mensaje_perfil'])): ?>

                <div class="mensaje-perfil">

                    <?= htmlspecialchars(
                        $_SESSION['mensaje_perfil'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

                <?php unset($_SESSION['mensaje_perfil']); ?>

            <?php endif; ?>


            <!-- TARJETA DEL PERFIL -->
            <article class="tarjeta-perfil">

                <div class="tarjeta-encabezado">
                    <span>Vista previa de tu perfil</span>
                </div>


                <div class="tarjeta-contenido">

                    <?php if ($tienePerfil): ?>
                        <?php
                            require_once("targetas_resumen_psi.php");
                        ?>

                        <div class="acciones-perfil">

                                <a
                                    href="editar_perfil_vista.php"
                                    class="boton-editar"
                                >
                                    Editar perfil
                                </a>

                            <form
                                method="POST"
                                action="eliminar_perfil_profecional.php"
                                class="form-eliminar"
                                onsubmit="return confirm('¿Estás seguro de que deseas eliminar tu perfil profesional? Esta acción no se puede deshacer.');"
                            >

                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                                >

                                <button type="submit" class="boton-eliminar">
                                    Eliminar perfil
                                </button>

                            </form>

                        </div>

                    <?php else: ?>

                        <!-- Aquí aparece cuando todavía no tiene perfil -->
                        <section class="tarjeta-perfil">
                            <h2>Mi Perfil Profesional</h2>

                            <p>
                                Todavía no has creado tu perfil profesional.
                            </p>

                            <a href="creacion_perfil_vista.php" class="boton-crear">
                                Crear perfil
                            </a>
                        </section>

                    <?php endif; ?> 
                </div>

            </article>

        </section>

        <!-- COLUMNA DE CITAS -->
        <section class="seccion-citas">
            <div class="titulo-seccion">
                <h2>Gestión de Citas</h2>
                <p>Administra las solicitudes de atención de tus pacientes.</p>
            </div>

            <article class="tarjeta-citas">
                <?php if (!$tienePerfil): ?>
                    <p>Crea tu perfil profesional primero para comenzar a recibir citas.</p>
                <?php elseif (empty($citas_profesional)): ?>
                    <p>Aún no tienes solicitudes de citas registradas.</p>
                <?php else: ?>
                    <div class="vista-agenda">
                        <?php foreach ($citas_profesional as $cita): ?>
                            <div class="cita-ejemplo" style="flex-direction: column; align-items: flex-start; gap: 8px; margin-bottom: 12px;">
                                <div>
                                    <strong>Paciente: <?= htmlspecialchars($cita['paciente']) ?></strong>
                                    <p>
                                        <?= ucfirst($cita['dia_semana']) ?> de 
                                        <?= date("H:i", strtotime($cita['hora_inicio'])) ?> a 
                                        <?= date("H:i", strtotime($cita['hora_fin'])) ?> hrs
                                    </p>
                                    <span>Estado: <strong><?= strtoupper($cita['estado']) ?></strong></span>
                                </div>

                                <?php if ($cita['estado'] === 'pendiente'): ?>
                                    <form method="POST" action="gestionar_cita_psi.php" style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="id_cita" value="<?= (int)$cita['id_cita'] ?>">
                                        
                                        <button type="submit" name="accion" value="aceptada" class="boton-editar">
                                            Aceptar cita
                                        </button>
                                        <button type="submit" name="accion" value="rechazada" class="boton-eliminar">
                                            Rechazar
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </article>
        </section>

    </main>


    <!-- PIE DE PÁGINA -->
    <footer class="pie-pagina">

        <div class="contenedor pie-contenido">

            <p>
                © 2026 <strong>NEXO</strong> —
                Conectamos personas con apoyo real.
            </p>

            <p>Panel de Gestión Profesional</p>

        </div>

    </footer>

</body>
</html>