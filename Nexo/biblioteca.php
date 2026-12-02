<?php
session_start();
require_once 'conexion.php';

$rol = $_SESSION['tipo_usuario'] ?? '';
$puede_publicar = isset($_SESSION['id_usuario']) && ($rol === 'admin' || $rol === 'profesional');

// Consultar artículos publicados junto con el autor
$consulta = $conexion->query("
    SELECT a.*, u.nombre_usuario, u.tipo_usuario 
    FROM articulos a 
    INNER JOIN usuarios u ON a.id_usuario = u.id_usuario 
    ORDER BY a.fecha_publicacion DESC
");

$lista_articulos = [];
if ($consulta) {
    while ($fila = $consulta->fetch_assoc()) {
        $lista_articulos[] = $fila;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca de artículos y orientación — Nexo</title>
    <link rel="stylesheet" href="css/biblioteca.css">
</head>
<body>

    <header class="encabezado">
        <div class="marca">
            <a href="index.php" class="marca-nombre">NEXO</a>
            <span class="marca-lema">Orientación y bienestar emocional</span>
        </div>

        <nav class="navegacion" aria-label="Navegación principal">
            <a href="index.php">Inicio</a>
            <a href="biblioteca.php" class="enlace-activo">Biblioteca</a>
            <a href="tests.php">Autoevaluación</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="ayuda_inmediata.php" class="enlace-emergencia">Ayuda Inmediata</a>
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <?php if ($rol === 'admin'): ?>
                    <a href="panel_admin.php">Panel Admin</a>
                <?php endif; ?>
                <a href="cerrar_secion.php">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <section class="portada-biblioteca">
        <div class="contenedor portada-flex">
            <div>
                <h1>Biblioteca de salud mental y autocuidado</h1>
                <p>Consulta artículos educativos, guías breves y recomendaciones basadas en fuentes especializadas para comprender y cuidar tu bienestar emocional.</p>
            </div>

            <?php if ($puede_publicar): ?>
                <button type="button" id="boton-abrir-editor" class="boton-publicar">+ Publicar artículo</button>
            <?php endif; ?>
        </div>
    </section>

    <main class="contenedor">

        <?php if (isset($_GET['estado']) && $_GET['estado'] === 'publicado'): ?>
            <div class="aviso-exito">El artículo se publicó correctamente en la biblioteca.</div>
        <?php elseif (isset($_GET['estado']) && $_GET['estado'] === 'eliminado'): ?>
            <div class="aviso-exito">El artículo fue eliminado.</div>
        <?php endif; ?>

        <!-- FORMULARIO PARA ADMIN Y PROFESIONALES (oculto por defecto) -->
        <?php if ($puede_publicar): ?>
        <section id="caja-editor" class="caja-editor oculto">
            <div class="barra-lectura">
                <h2>Publicar nuevo artículo informativo</h2>
                <button type="button" id="boton-cerrar-editor" class="boton-regresar">Cancelar</button>
            </div>

            <form action="guardar_articulo.php" method="POST" enctype="multipart/form-data" class="formulario-articulo">
                <input type="hidden" name="accion" value="crear">

                <div class="fila-doble">
                    <div class="campo-form">
                        <label for="tema">Categoría temática</label>
                        <select id="tema" name="tema" required>
                            <option value="Ansiedad y estrés">Ansiedad y estrés</option>
                            <option value="Estado de ánimo">Estado de ánimo</option>
                            <option value="Sueño y descanso">Sueño y descanso</option>
                            <option value="Autocuidado">Autocuidado</option>
                            <option value="Salud estudiantil">Salud estudiantil</option>
                        </select>
                    </div>

                    <div class="campo-form">
                        <label for="tiempo_lectura">Tiempo estimado de lectura</label>
                        <input type="text" id="tiempo_lectura" name="tiempo_lectura" value="4 min de lectura" required>
                    </div>
                </div>

                <div class="campo-form">
                    <label for="titulo">Título del artículo</label>
                    <input type="text" id="titulo" name="titulo" placeholder="Ej. Cómo manejar el estrés antes de un examen" required>
                </div>

                <div class="campo-form">
                    <label for="resumen">Resumen breve (se mostrará en el cuadro principal)</label>
                    <textarea id="resumen" name="resumen" rows="2" placeholder="Describe en dos líneas de qué trata el artículo..." required></textarea>
                </div>

                <div class="campo-form">
                    <label for="contenido">Contenido explicativo (separa los párrafos con un salto de línea)</label>
                    <textarea id="contenido" name="contenido" rows="5" placeholder="Desarrolla la explicación clara y accesible para el lector..." required></textarea>
                </div>

                <div class="campo-form">
                    <label for="recomendaciones">Recomendaciones prácticas (escribe una recomendación por línea)</label>
                    <textarea id="recomendaciones" name="recomendaciones" rows="3" placeholder="Recomendación 1&#10;Recomendación 2&#10;Recomendación 3" required></textarea>
                </div>

                <div class="campo-form">
                    <label for="senales_alerta">Señales para buscar ayuda profesional</label>
                    <textarea id="senales_alerta" name="senales_alerta" rows="2" placeholder="Indica cuándo es recomendable acudir con un especialista..." required></textarea>
                </div>

                <div class="campo-form">
                    <label for="fuente">Fuentes y referencias bibliográficas</label>
                    <input type="text" id="fuente" name="fuente" placeholder="Ej. Organización Mundial de la Salud (OMS), OPS..." required>
                </div>

                <div class="campo-form">
                    <label for="imagen">Imagen de portada (opcional: JPG, PNG o WebP)</label>
                    <input type="file" id="imagen" name="imagen" accept="image/jpeg, image/png, image/webp">
                </div>

                <button type="submit" class="boton-primario">Guardar y publicar en biblioteca</button>
            </form>
        </section>
        <?php endif; ?>

        <!-- VISTA 1: Cuadros de artículos y filtros -->
        <section id="vista-lista" class="bloque-biblioteca">
            <div class="barra-categorias" role="group" aria-label="Filtrar artículos por tema">
                <button type="button" class="filtro-tema activo" data-tema="todos">Todos los temas</button>
                <button type="button" class="filtro-tema" data-tema="Ansiedad y estrés">Ansiedad y estrés</button>
                <button type="button" class="filtro-tema" data-tema="Estado de ánimo">Estado de ánimo</button>
                <button type="button" class="filtro-tema" data-tema="Sueño y descanso">Sueño y descanso</button>
                <button type="button" class="filtro-tema" data-tema="Autocuidado">Autocuidado</button>
                <button type="button" class="filtro-tema" data-tema="Salud estudiantil">Salud estudiantil</button>
            </div>

            <div id="cuadros-articulos" class="rejilla-articulos" aria-live="polite"></div>
        </section>

        <!-- VISTA 2: Lectura completa del artículo -->
        <article id="vista-lectura" class="caja-articulo oculto" aria-live="polite">
            <div class="barra-lectura">
                <button type="button" id="boton-regresar" class="boton-regresar">← Volver a la biblioteca</button>
                <span id="lectura-tema" class="etiqueta-tema"></span>
            </div>

            <header class="cabecera-articulo">
                <h2 id="lectura-titulo"></h2>
                <p id="lectura-autor" class="autor-articulo"></p>
                <p id="lectura-bajada" class="bajada-articulo"></p>
            </header>

            <div class="portada-lectura">
                <img id="lectura-imagen" src="" alt="Ilustración del artículo">
            </div>

            <div id="lectura-cuerpo" class="cuerpo-articulo"></div>

            <div class="caja-practica">
                <h3>Recomendaciones prácticas</h3>
                <ul id="lectura-recomendaciones"></ul>
            </div>

            <div class="caja-senales">
                <h3>¿Cuándo buscar apoyo profesional?</h3>
                <p id="lectura-senales"></p>
            </div>

            <div class="fuente-articulo">
                <strong>Fuentes y referencia:</strong> <span id="lectura-fuente"></span>
            </div>

            <div class="acciones-lectura">
                <a href="index.php" class="boton-primario">Buscar un profesional en el directorio</a>
                <a href="tests.php" class="boton-secundario">Realizar autoevaluación orientativa</a>
                
                <!-- Botón eliminar visible solo para admin o el autor del artículo -->
                <form id="form-eliminar-articulo" action="guardar_articulo.php" method="POST" class="oculto" onsubmit="return confirm('¿Seguro que deseas eliminar este artículo?');">
                    <input type="hidden" name="accion" value="eliminar">
                    <input type="hidden" name="id_articulo" id="input-eliminar-id">
                    <button type="submit" class="boton-eliminar">Eliminar artículo</button>
                </form>
            </div>
        </article>

    </main>

    <footer class="pie-informativo">
        <div class="contenedor">
            <p>El contenido de la biblioteca de Nexo tiene fines educativos y de divulgación. No reemplaza la consulta ni el diagnóstico de un profesional de la salud mental.</p>
        </div>
    </footer>

    <!-- Pasamos los artículos de la BD y datos de sesión al script -->
    <script>
        const articulosBD = <?= json_encode($lista_articulos, JSON_UNESCAPED_UNICODE) ?>;
        const sesionActual = {
            idUsuario: <?= intval($_SESSION['id_usuario'] ?? 0) ?>,
            rol: <?= json_encode($rol) ?>
        };
    </script>
    <script src="js/biblioteca.js"></script>
</body>
</html>