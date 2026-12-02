<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Autoevaluación y bienestar emocional — Nexo</title>
    <link rel="stylesheet" href="css/tests.css">
</head>
<body>

    <!-- Encabezado principal -->
    <header class="encabezado">
        <div class="marca">
            <a href="index.php" class="marca-nombre">NEXO</a>
            <span class="marca-lema">Orientación y bienestar emocional</span>
        </div>

        <nav class="navegacion" aria-label="Navegación principal">
            <a href="index.php">Inicio</a>
            <a href="biblioteca.php">Biblioteca</a>
            <a href="tests.php" class="enlace-activo">Autoevaluación</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="ayuda_inmediata.php" class="enlace-emergencia">Ayuda Inmediata</a>
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <?php if (($_SESSION['tipo_usuario'] ?? '') === 'admin'): ?>
                    <a href="panel_admin.php">Panel Admin</a>
                <?php endif; ?>
                <a href="cerrar_secion.php">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Portada informativa -->
    <section class="portada-tests">
        <div class="contenedor">
            <h1>Instrumentos de autoevaluación</h1>
            <p>Explora diferentes aspectos de tu bienestar emocional mediante cuestionarios breves y estandarizados.</p>
            
            <div class="nota-informativa" role="note">
                <strong>Aviso importante:</strong> Estos cuestionarios tienen un carácter estrictamente informativo y orientativo. <strong>No constituyen un diagnóstico clínico</strong> ni sustituyen la valoración de un profesional de la salud mental. Tus respuestas no se guardan en nuestros servidores; se calculan únicamente en tu navegador durante esta sesión.
            </div>
        </div>
    </section>

    <main class="contenedor">

        <!-- VISTA 1: Cuadros de selección de cuestionarios -->
        <section id="vista-seleccion" class="bloque-seleccion" aria-labelledby="titulo-elegir">
            <h2 id="titulo-elegir">Elige el cuestionario que deseas responder</h2>
            <div id="cuadros-tests" class="rejilla-tests">
                <!-- Se genera desde js/tests.js -->
            </div>
        </section>

        <!-- VISTA 2: Cuestionario activo (oculto hasta elegir un cuadro) -->
        <section id="vista-cuestionario" class="caja-cuestionario oculto" aria-live="polite">
            <div class="barra-superior-test">
                <button type="button" id="boton-volver" class="boton-volver">← Volver a los cuestionarios</button>
                <span id="etiqueta-tiempo" class="etiqueta-detalle"></span>
            </div>

            <div class="cabecera-test">
                <h2 id="titulo-test"></h2>
                <p id="descripcion-test"></p>
                <p class="instruccion-periodo" id="periodo-test"></p>
            </div>

            <form id="formulario-test">
                <div id="lista-preguntas" class="lista-preguntas">
                    <!-- Preguntas dinámicas -->
                </div>

                <div id="mensaje-incompleto" class="alerta-validacion oculto" role="alert">
                    Por favor, responde todas las preguntas antes de ver tu resultado orientativo.
                </div>

                <div class="acciones-formulario">
                    <button type="submit" class="boton-evaluar">Ver resultado orientativo</button>
                </div>
            </form>
        </section>

        <!-- VISTA 3: Resultado orientativo -->
        <section id="vista-resultado" class="caja-resultado oculto" aria-live="polite">
            <div class="cabecera-resultado">
                <span class="etiqueta-resultado">Resultado orientativo</span>
                <h2 id="titulo-resultado"></h2>
                <div class="puntaje-visual">
                    Puntuación obtenida: <strong id="valor-puntaje"></strong>
                </div>
            </div>

            <div class="cuerpo-resultado">
                <h3 id="nivel-orientativo"></h3>
                <p id="texto-interpretacion"></p>
                <p id="sugerencia-apoyo" class="sugerencia-destacada"></p>
            </div>

            <div class="enlaces-siguientes">
                <a href="vista_usuario_a_psi.php" class="boton-primario">Explorar directorio profesional</a>
                <a href="biblioteca.php" class="boton-secundario">Leer artículos relacionados</a>
                <button type="button" id="boton-otro-test" class="boton-volver">Realizar otro cuestionario</button>
            </div>
        </section>

    </main>

    <!-- Pie informativo -->
    <footer class="pie-informativo">
        <div class="contenedor">
            <p>Nexo protege tu privacidad: ninguna respuesta ni resultado se almacena en bases de datos. Si atraviesas un momento difícil o necesitas apoyo inmediato, visita nuestra sección de <a href="ayuda_inmediata.php">Ayuda Inmediata</a> o llama al <strong>800 911 2000</strong>.</p>
        </div>
    </footer>

    <script src="js/tests.js"></script>
</body>
</html>