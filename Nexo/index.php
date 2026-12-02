<?php

session_start();

require_once "conexion.php";


// Obtener especialidades
$sql_especialidades = "
    SELECT id_especialidad, nombre
    FROM especialidades
    ORDER BY nombre
";

$resultado_especialidades = $conexion->query($sql_especialidades);


// Obtener modalidades
$sql_modalidades = "
    SELECT id_modalidad, nombre
    FROM modalidades
    ORDER BY nombre
";

$resultado_modalidades = $conexion->query($sql_modalidades);


// Obtener profesionales (con o sin filtros)
require_once "obtener_todos_profecionales.php";

?>
<!DOCTYPE html>

<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>NEXO - Atención Psicológica</title>

    <link rel="stylesheet" href="css/index.css">
    <link rel="stylesheet" href="css/targeta_resumen_psi_index.css">
    
</head>

<body>

    <!-- Encabezado -->
    <header class="encabezado">

        <div class="logo">
            <h1>NEXO</h1>
            <p>Conectamos personas con apoyo real</p>
        </div>

        <nav class="navegacion">
            <a href="index.php">Inicio</a>
            <a href="biblioteca.php">Biblioteca</a>
            <a href="tests.php">Autoevaluación</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="ayuda_inmediata.php" class="enlace-emergencia">Ayuda inmediata</a>

            <?php if (isset($_SESSION['id_usuario'])): ?>
                <?php if (($_SESSION['tipo_usuario'] ?? '') === 'profesional'): ?>
                    <a href="perfil_profecionales2.php">Mi Panel Profesional</a>
                <?php elseif (($_SESSION['tipo_usuario'] ?? '') === 'admin'): ?>
                    <a href="panel_admin.php">Panel Admin</a>
                <?php else: ?>
                    <a href="Perfil_usuarios.php">Mis Citas y Perfil</a>
                <?php endif; ?>
                <a href="cerrar_secion.php">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php" class="boton-login">Iniciar sesión</a>
                <a href="registro.php" class="boton-registro">Registrarse</a>
            <?php endif; ?>
        </nav>

    </header>


    <!-- Sección principal -->
    <main>

        <section class="busqueda">

            <h2>Encuentra el apoyo psicológico que necesitas</h2>

            <p>
                Busca profesionales por ubicación, especialidad o modalidad.
            </p>

            <form method="GET" action="index.php" id="form-busqueda">

                <!-- UBICACIÓN -->

                <input
                    type="text"
                    name="ubicacion"
                    placeholder="Ej. Col. Centro"
                    value="<?= htmlspecialchars($_GET['ubicacion'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                >


                <!-- ESPECIALIDADES -->

                <select name="especialidad">

                    <option value="">Seleccionar especialidad</option>

                    <?php while ($especialidad = $resultado_especialidades->fetch_assoc()): ?>

                        <option
                            value="<?= (int)$especialidad['id_especialidad'] ?>"
                            <?= (($_GET['especialidad'] ?? '') == $especialidad['id_especialidad']) ? 'selected' : '' ?>
                        >

                            <?= htmlspecialchars($especialidad['nombre'], ENT_QUOTES, 'UTF-8') ?>

                        </option>

                    <?php endwhile; ?>

                </select>


                <!-- MODALIDADES -->

                <select name="modalidad">

                    <option value="">Seleccionar modalidad</option>

                    <?php while ($modalidad = $resultado_modalidades->fetch_assoc()): ?>

                        <option
                            value="<?= (int)$modalidad['id_modalidad'] ?>"
                            <?= (($_GET['modalidad'] ?? '') == $modalidad['id_modalidad']) ? 'selected' : '' ?>
                        >

                            <?= htmlspecialchars($modalidad['nombre'], ENT_QUOTES, 'UTF-8') ?>

                        </option>

                    <?php endwhile; ?>


                    <!-- MODALIDAD HÍBRIDA -->

                    <option
                        value="hibrida"
                        <?= (($_GET['modalidad'] ?? '') === 'hibrida') ? 'selected' : '' ?>
                    >
                        Híbrida
                    </option>

                </select>


                <button type="submit">Buscar</button>

            </form>



            <p id="mensaje"></p>

        </section>


<section class="directorio">
    <h2>Directorio de Profesionales</h2>

    
<div class="contenedor-profesionales">

    <?php if (empty($profesionales)): ?>

        <p class="mensaje-sin-resultados">
            No se encontraron profesionales con los filtros seleccionados.
        </p>

    <?php else: ?>

        <?php foreach ($profesionales as $id => $profesional): ?>

            <article class="tarjeta-profesional">

                <h3>
                    <?= htmlspecialchars($profesional["nombre_publico"]) ?>
                </h3>

                <p>
                    <?= htmlspecialchars($profesional["descripcion"]) ?>
                </p>

                <p>
                    <strong>Ubicación:</strong>
                    <?= htmlspecialchars($profesional["ubicacion"]) ?>
                </p>

                <p>
                    <strong>Modalidad:</strong>
                    <?= htmlspecialchars($profesional["modalidades"] ?? '') ?>
                </p>

                <p>
                    <strong>Especialidad:</strong>
                    <?= htmlspecialchars($profesional["especialidades"] ?? '') ?>
                </p>

                <a
                    href="vista_usuario_a_psi.php?id=<?= (int)$profesional['id_perfil'] ?>"
                    class="boton-ver-perfil"
                >
                    Ver perfil
                </a>

            </article>

        <?php endforeach; ?>

    <?php endif; ?>

</div>

</section>


    </main>

    <!-- <script src="js/index.js"></script> -->

</body>
</html>
