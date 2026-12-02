<?php
session_start();
require_once 'conexion.php';

// Si no ha iniciado sesión, redirigir al login
if (!isset($_SESSION['id_usuario'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = intval($_SESSION['id_usuario']);
$rol = $_SESSION['tipo_usuario'] ?? 'normal';

// Consultar datos actuales del usuario
$stmt = $conexion->prepare("SELECT nombre_usuario, tipo_usuario, fecha_registro FROM usuarios WHERE id_usuario = ?");
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$datos_usuario = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Consultar historial de compras del usuario (ventas + productos adquiridos)
$stmt_ventas = $conexion->prepare("
    SELECT v.id_venta, v.fecha_venta, v.total,
        GROUP_CONCAT(CONCAT(p.titulo, ' (x', dv.cantidad, ')') SEPARATOR ', ') AS materiales
    FROM ventas v
    LEFT JOIN detalle_ventas dv ON v.id_venta = dv.id_venta
    LEFT JOIN productos p ON dv.id_producto = p.id_producto
    WHERE v.id_usuario = ?
    GROUP BY v.id_venta
    ORDER BY v.fecha_venta DESC
");
$stmt_ventas->bind_param("i", $id_usuario);
$stmt_ventas->execute();
$historial_compras = $stmt_ventas->get_result();

$etiquetas_rol = [
    'normal' => 'Usuario / Cliente',
    'profesional' => 'Profesional de la salud mental',
    'admin' => 'Administrador de Nexo'
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil — Nexo</title>
    <link rel="stylesheet" href="css/mi_perfil.css">
</head>
<body>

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
            <a href="ayuda_inmediata.php" class="enlace-emergencia">Ayuda Inmediata</a>
            <a href="carrito.php">Carrito</a>
            <a href="mi_perfil.php" class="enlace-activo">Mi perfil</a>
            <a href="cerrar_secion.php">Cerrar sesión</a>
        </nav>
    </header>

    <section class="portada-perfil">
        <div class="contenedor portada-flex">
            <div>
                <span class="etiqueta-rol"><?= htmlspecialchars($etiquetas_rol[$rol] ?? 'Usuario') ?></span>
                <h1>Hola, <?= htmlspecialchars($datos_usuario['nombre_usuario']) ?></h1>
                <p>Miembro de Nexo desde el <?= date('d/m/Y', strtotime($datos_usuario['fecha_registro'])) ?></p>
            </div>

            <div class="accesos-rol">
                <?php if ($rol === 'admin'): ?>
                    <a href="panel_admin.php" class="boton-primario">Ir al Panel de Administrador</a>
                <?php elseif ($rol === 'profesional'): ?>
                    <a href="perfil_profecionales2.php" class="boton-primario">Gestionar mi perfil profesional</a>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <main class="contenedor">

        <?php if (isset($_GET['msg'])): ?>
            <div class="aviso-estado <?= ($_GET['tipo'] ?? '') === 'error' ? 'aviso-error' : 'aviso-exito' ?>">
                <?= htmlspecialchars($_GET['msg']) ?>
            </div>
        <?php endif; ?>

        <div class="rejilla-perfil">

            <!-- BLOQUE 1: Datos de cuenta y cambio de contraseña -->
            <section class="tarjeta-perfil">
                <h2>Datos de mi cuenta</h2>
                <p class="subtexto">Actualiza tu nombre de usuario o modifica tu contraseña de acceso.</p>

                <form action="actualizar_mi_perfil.php" method="POST" class="formulario-perfil">
                    <input type="hidden" name="accion" value="datos">

                    <div class="campo-form">
                        <label for="nombre_usuario">Nombre de usuario</label>
                        <input type="text" id="nombre_usuario" name="nombre_usuario" 
                               value="<?= htmlspecialchars($datos_usuario['nombre_usuario']) ?>" required>
                    </div>

                    <button type="submit" class="boton-primario">Guardar nombre</button>
                </form>

                <hr class="separador">

                <h3>Cambiar contraseña</h3>
                <form action="actualizar_mi_perfil.php" method="POST" class="formulario-perfil">
                    <input type="hidden" name="accion" value="password">

                    <div class="campo-form">
                        <label for="pass_actual">Contraseña actual</label>
                        <input type="password" id="pass_actual" name="pass_actual" required>
                    </div>

                    <div class="campo-form">
                        <label for="pass_nueva">Nueva contraseña</label>
                        <input type="password" id="pass_nueva" name="pass_nueva" minlength="6" required>
                    </div>

                    <button type="submit" class="boton-secundario">Actualizar contraseña</button>
                </form>
            </section>

            <!-- BLOQUE 2: Historial de compras y privacidad -->
            <section class="tarjeta-perfil">
                <h2>Historial de materiales adquiridos</h2>
                <p class="subtexto">Consulta los libros y guías que has solicitado en el catálogo de Nexo.</p>

                <?php if ($historial_compras && $historial_compras->num_rows > 0): ?>
                    <div class="lista-pedidos">
                        <?php while ($venta = $historial_compras->fetch_assoc()): ?>
                            <article class="item-pedido">
                                <div class="cabecera-pedido">
                                    <strong>Orden #<?= $venta['id_venta'] ?></strong>
                                    <span><?= date('d/m/Y H:i', strtotime($venta['fecha_venta'])) ?></span>
                                </div>
                                <p class="detalle-libros"><?= htmlspecialchars($venta['materiales'] ?: 'Materiales educativos') ?></p>
                                <div class="total-pedido">Total: $<?= number_format($venta['total'], 2) ?> MXN</div>
                            </article>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="estado-vacio">
                        <p>Aún no has realizado solicitudes de libros o guías.</p>
                        <a href="catalogo.php" class="enlace-catalogo">Explorar catálogo recomendado →</a>
                    </div>
                <?php endif; ?>

                <div class="nota-privacidad">
                    <strong>Nota sobre tu privacidad:</strong> Nexo no almacena un historial de tus respuestas ni resultados de los tests de autoevaluación (PHQ-9, GAD-7, WHO-5). Cada cuestionario se calcula únicamente en tu sesión y se borra al salir.
                </div>
            </section>

        </div>
    </main>

    <footer class="pie-informativo">
        <div class="contenedor">
            <p>Nexo — Plataforma web de orientación y recursos de salud mental.</p>
        </div>
    </footer>

</body>
</html>