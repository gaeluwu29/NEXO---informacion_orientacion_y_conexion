<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayuda inmediata y recursos de atención — Nexo</title>
    <link rel="stylesheet" href="css/ayuda_inmediata.css">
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
            <a href="vista_usuario_a_psi.php">Directorio</a>
            <a href="biblioteca.php">Biblioteca</a>
            <a href="tests.php">Autoevaluación</a>
            <a href="catalogo.php">Catálogo</a>
            <a href="ayuda_inmediata.php" class="enlace-activo">Ayuda Inmediata</a>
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

    <!-- Aviso de acompañamiento si proviene de un cuestionario con alerta -->
    <?php if (isset($_GET['alerta']) && $_GET['alerta'] === 'crisis'): ?>
    <div class="aviso-acompanamiento" role="alert">
        <div class="contenedor">
            <p><strong>Estamos contigo.</strong> Detectamos en tu cuestionario señales de malestar importante. No tienes que atravesar este momento en soledad; aquí tienes líneas gratuitas y confidenciales disponibles ahora mismo.</p>
        </div>
    </div>
    <?php endif; ?>

    <!-- Presentación de la sección -->
    <section class="portada-ayuda">
        <div class="contenedor portada-contenido">
            <div class="portada-texto">
                <h1>No tienes que resolverlo todo ahora</h1>
                <p>Encuentra orientación, acompañamiento y servicios de atención cuando los necesites. Aquí puedes consultar diferentes alternativas de apoyo disponibles para ti.</p>
            </div>
            <div>
                <a href="#emergencia-911" class="boton-emergencia">Ir a Emergencias (911)</a>
            </div>
        </div>
    </section>

    <main class="contenedor">

        <!-- Tarjeta destacada: Emergencias 911 -->
        <section id="emergencia-911" class="caja-emergencia" aria-labelledby="titulo-911">
            <div class="emergencia-detalle">
                <span class="etiqueta-urgente">Atención urgente · 24 horas · Cobertura nacional · Gratuito</span>
                <h2 id="titulo-911">911 — Número de emergencias</h2>
                <p>Atención ante situaciones de peligro inmediato para la vida o integridad física, emergencias médicas y situaciones de violencia que requieran intervención urgente.</p>
            </div>
            <div class="emergencia-contacto">
                <div class="telefono-grande" aria-label="Teléfono de emergencia 911">911</div>
                <div class="grupo-acciones">
                    <a href="tel:911" class="boton-llamar-urgente">Llamar al 911</a>
                    <button type="button" class="boton-copiar" data-telefono="911">Copiar número</button>
                </div>
            </div>
        </section>

        <!-- Categorías de atención -->
        <section class="bloque-seccion" aria-labelledby="titulo-categorias">
            <div class="cabecera-bloque">
                <h2 id="titulo-categorias">¿Qué tipo de apoyo buscas en este momento?</h2>
                <p>Selecciona una categoría para filtrar los servicios disponibles o consulta todo el directorio.</p>
            </div>

            <div class="rejilla-categorias" role="group" aria-label="Filtrar por categoría de atención">
                <button type="button" class="tarjeta-categoria seleccionada" data-categoria="todas">
                    <span class="icono-categoria" aria-hidden="true"></span>
                    <h3>Todos los recursos</h3>
                    <p>Visualiza el directorio completo de líneas de orientación y apoyo.</p>
                </button>

                <button type="button" class="tarjeta-categoria" data-categoria="crisis">
                    <span class="icono-categoria" aria-hidden="true"></span>
                    <h3>Crisis emocional</h3>
                    <p>Orientación psicológica, apoyo emocional e intervención en crisis.</p>
                </button>

                <button type="button" class="tarjeta-categoria" data-categoria="violencia">
                    <span class="icono-categoria" aria-hidden="true"></span>
                    <h3>Violencia</h3>
                    <p>Atención ante violencia familiar, de pareja o de género.</p>
                </button>

                <button type="button" class="tarjeta-categoria" data-categoria="especializado">
                    <span class="icono-categoria" aria-hidden="true"></span>
                    <h3>Apoyo especializado</h3>
                    <p>Servicios dirigidos a juventudes y poblaciones específicas.</p>
                </button>

                <button type="button" class="tarjeta-categoria" data-categoria="presencial">
                    <span class="icono-categoria" aria-hidden="true"></span>
                    <h3>Atención presencial</h3>
                    <p>Centros de atención, unidades especializadas y servicios locales.</p>
                </button>
            </div>
        </section>

        <!-- Directorio de líneas de atención -->
        <section class="bloque-seccion" aria-labelledby="titulo-lineas">
            <div class="cabecera-bloque">
                <h2 id="titulo-lineas">Directorio de líneas de atención</h2>
                <p id="resumen-lineas">Mostrando recursos disponibles</p>
            </div>

            <div id="lista-lineas" class="rejilla-recursos" aria-live="polite">
                <!-- Se llena desde js/ayuda_inmediata.js -->
            </div>
        </section>

        <!-- Recursos estatales y locales -->
        <section class="bloque-seccion caja-estatal" aria-labelledby="titulo-estatal">
            <div class="cabecera-bloque">
                <h2 id="titulo-estatal">Recursos de tu estado</h2>
                <p>Consulta servicios de atención psicológica, psiquiátrica y acompañamiento disponibles a nivel estatal y municipal.</p>
            </div>

            <form id="filtros-estatales" class="barra-filtros" aria-label="Filtros de recursos estatales">
                <div class="campo-filtro">
                    <label for="select-estado">Estado</label>
                    <select id="select-estado" name="estado">
                        <option value="Yucatán" selected>Yucatán</option>
                        <option value="todos">Todos los estados registrados</option>
                    </select>
                </div>

                <div class="campo-filtro">
                    <label for="select-municipio">Municipio</label>
                    <select id="select-municipio" name="municipio">
                        <option value="">Todos los municipios</option>
                    </select>
                </div>

                <div class="campo-filtro">
                    <label for="select-servicio">Tipo de servicio</label>
                    <select id="select-servicio" name="servicio">
                        <option value="">Todos los servicios</option>
                        <option value="Psicológico">Atención psicológica</option>
                        <option value="Psiquiátrico">Atención psiquiátrica</option>
                        <option value="Violencia">Atención ante violencia</option>
                        <option value="Adicciones">Adicciones y salud mental</option>
                    </select>
                </div>

                <div class="campo-filtro">
                    <label for="select-modalidad">Modalidad</label>
                    <select id="select-modalidad" name="modalidad">
                        <option value="">Presencial y telefónica</option>
                        <option value="Presencial">Presencial</option>
                        <option value="Telefónica">Telefónica</option>
                    </select>
                </div>
            </form>

            <div id="lista-estatales" class="rejilla-recursos" aria-live="polite">
                <!-- Se llena desde js/ayuda_inmediata.js -->
            </div>
        </section>

    </main>

    <!-- Acceso rápido flotante a emergencias -->
    <a href="#emergencia-911" class="acceso-flotante" aria-label="Acceso rápido a emergencias 911">
        Emergencias: <strong>911</strong>
    </a>

    <!-- Mensaje breve al copiar teléfono -->
    <div id="notificacion-copiado" class="notificacion-copiado" role="status" aria-live="polite"></div>

    <!-- Pie de página con nota informativa -->
    <footer class="pie-informativo">
        <div class="contenedor">
            <p>Nexo es una plataforma informativa y no sustituye la atención de profesionales de la salud mental ni los servicios de emergencia. Los recursos publicados tienen diferentes modalidades y alcances de atención. Si te encuentras en peligro inmediato, comunícate al 911.</p>
        </div>
    </footer>

    <script src="js/ayuda_inmediata.js"></script>
</body>
</html>