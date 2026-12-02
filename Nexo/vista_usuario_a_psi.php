<?php
require_once("./datos/obtener_profecional_completo.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perfil Profesional | NEXO</title>

    <link rel="stylesheet" href="./css/vista_usuario_a_psi.css">
</head>

<body>

    <!-- ENCABEZADO -->
    <header class="encabezado">

        <div class="contenedor-nav">

            <a href="#" class="logo">
                <span class="logo-titulo">NEXO</span>
                <span class="logo-subtitulo">
                    Conectamos personas con apoyo real
                </span>
            </a>

            <nav class="menu-enlaces">
                <a href="#" class="enlace-nav">Directorio</a>
                <a href="#" class="enlace-nav">Recursos Informativos</a>

                <?php if (!$sesion_iniciada): ?>

                    <a href="login.php" class="btn-borde">
                        Iniciar Sesión
                    </a>

                    <a href="registro.php" class="btn-solido">
                        Registrarse
                    </a>

                <?php endif; ?>
            </nav>

        </div>

    </header>


    <!-- CABECERA DEL PERFIL -->
    <section class="hero-perfil">

        <div class="contenedor-principal">

            <a href="<?= $es_profesional ? 'perfil_profecionales2.php' : 'index.php' ?>" class="btn-volver">
                ← Volver al directorio
            </a>

            <div class="datos-principales">

                <h1 class="nombre-psicologo">
                    <?= htmlspecialchars($perfil['nombre_publico'], ENT_QUOTES, 'UTF-8') ?>
                </h1>

                <div class="etiquetas-hero">

                    <span class="etiqueta">
                        <?= htmlspecialchars($perfil['especialidades'] ?? 'Sin especialidades', ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <span class="etiqueta">
                        <?= htmlspecialchars($perfil['modalidades'] ?? 'Sin modalidades', ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <span class="etiqueta">
                        <?= htmlspecialchars($perfil['ubicacion'], ENT_QUOTES, 'UTF-8') ?>
                    </span>

                </div>

            </div>

        </div>

    </section>


    <!-- CONTENIDO PRINCIPAL -->
    <main class="seccion-contenido">

        <!-- COLUMNA IZQUIERDA -->
        <section class="columna-izquierda">

            <!-- DESCRIPCIÓN PROFESIONAL -->
            <article class="tarjeta">

                <h2 class="tarjeta-titulo">
                    Sobre mí y mi enfoque de trabajo
                </h2>

                <p class="texto-descripcion">
                    <?= nl2br(htmlspecialchars($perfil['descripcion'], ENT_QUOTES, 'UTF-8')) ?>
                </p>

            </article>


            <!-- ESPECIALIDADES -->
            <article class="tarjeta">

                <h2 class="tarjeta-titulo">
                    Especialidades y Áreas de Atención
                </h2>

                <p class="texto-descripcion">
                    Estas son las especialidades del profesional:
                </p>

                <div class="grid-especialidades">

                    <?php if (!empty($perfil['especialidades'])): ?>

                        <?php foreach (explode(',', $perfil['especialidades']) as $especialidad): ?>

                            <div class="item-especialidad">

                                <h3>
                                    <?= htmlspecialchars(trim($especialidad), ENT_QUOTES, 'UTF-8') ?>
                                </h3>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p>No hay especialidades registradas.</p>

                    <?php endif; ?>

                </div>

            </article>


            <!-- MODALIDAD Y UBICACIÓN -->
            <article class="tarjeta">

                <h2 class="tarjeta-titulo">
                    Modalidad y Ubicación
                </h2>

                <div class="grid-informacion">

                    <div class="caja-info">

                        <h3 class="etiqueta-pequena">
                            Modalidad de Atención
                        </h3>

                        <p class="valor-destacado">
                            <?= htmlspecialchars($perfil['modalidades'] ?? 'No especificada', ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    </div>

                    <div class="caja-info">

                        <h3 class="etiqueta-pequena">
                            Ubicación
                        </h3>

                        <p class="valor-destacado">
                            <?= htmlspecialchars($perfil['ubicacion'], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                    </div>

                </div>

            </article>

        </section>


        <!-- COLUMNA DERECHA -->
        <aside class="columna-derecha">

            <!-- TARIFAS Y HORARIOS -->
            <article class="tarjeta-cita">

                <!-- TARIFA -->
                <div class="caja-precio">

                    <p class="precio-texto">
                        Tarifa por consulta individual
                    </p>

                    <p class="precio-numero">
                        $<?= number_format((float)$perfil['precio'], 2) ?> MXN
                    </p>

                </div>

                <!-- HORARIOS -->
                <h2 class="titulo-horarios">
                    Horarios de Atención
                </h2>

                <ul class="lista-horarios">

                    <?php if (!empty($horarios)): ?>

                        <?php foreach ($horarios as $horario): ?>

                            <li class="fila-horario">

                                <span>
                                    <?= $dias[$horario['dia_semana']] ?? htmlspecialchars($horario['dia_semana']) ?>
                                </span>

                                <span>
                                    <?= date("g:i A", strtotime($horario['hora_inicio'])) ?>
                                    -
                                    <?= date("g:i A", strtotime($horario['hora_fin'])) ?>
                                </span>

                            </li>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <li class="fila-horario">
                            <span>No hay horarios registrados.</span>
                        </li>

                    <?php endif; ?>

                </ul>

                <div class="seccion-citas">

                    <?php if (isset($_SESSION['id_usuario'])): ?>

                        <?php if (in_array($_SESSION['tipo_usuario'] ?? '', ['normal', 'usuario'], true)): ?>

                            <a href="reservar_cita_vista.php?id_perfil=<?= (int)$perfil['id_perfil'] ?>" class="btn-agendar">
                                Agendar cita
                            </a>

                        <?php else: ?>

                            <p class="texto-aviso" style="text-align:center; color:#666; font-size:0.9rem;">
                                Iniciaste sesión como <strong><?= htmlspecialchars($_SESSION['tipo_usuario']) ?></strong>. 
                                Para agendar una cita, entra con una cuenta de paciente.
                            </p>

                        <?php endif; ?>

                    <?php else: ?>

                        <a href="login.php" class="btn-agendar">
                            Inicia sesión para agendar
                        </a>

                    <?php endif; ?>

                </div>

            </article>

        </aside>

    </main>


    <!-- PIE DE PÁGINA -->
    <footer class="pie-pagina">

        © 2026 <strong>NEXO</strong> —
        Conectamos personas con apoyo real

    </footer>

</body>

</html>