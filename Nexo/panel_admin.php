<?php
session_start();
require_once 'conexion.php';

// Protección de ruta: solo administradores
if (!isset($_SESSION['id_usuario']) || ($_SESSION['tipo_usuario'] ?? '') !== 'admin') {
    header("Location: login.php");
    exit();
}

// Consultas para llenar las tablas del panel
$usuarios = $conexion->query("SELECT id_usuario, nombre_usuario, tipo_usuario, fecha_registro FROM usuarios ORDER BY id_usuario DESC");
$productos = $conexion->query("SELECT * FROM productos ORDER BY id_producto DESC");

// Reporte: Ventas de hoy
$ventas_hoy = $conexion->query("
    SELECT v.id_venta, u.nombre_usuario, v.total, v.fecha_venta 
    FROM ventas v 
    INNER JOIN usuarios u ON v.id_usuario = u.id_usuario 
    WHERE DATE(v.fecha_venta) = CURDATE()
    ORDER BY v.fecha_venta DESC
");

// Reporte: Ventas por mes
$ventas_mes = $conexion->query("
    SELECT DATE_FORMAT(fecha_venta, '%Y-%m') AS mes, COUNT(*) AS total_pedidos, SUM(total) AS ingresos_totales
    FROM ventas
    GROUP BY DATE_FORMAT(fecha_venta, '%Y-%m')
    ORDER BY mes DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración — Nexo</title>
    <link rel="stylesheet" href="css/panel_admin.css">
</head>
<body>
    <header class="admin-header">
        <h1>Nexo — Panel de Administración</h1>
        <nav>
            <span>Admin: <strong><?= htmlspecialchars($_SESSION['nombre_usuario']) ?></strong></span>
            <a href="index.php">Inicio</a>
            <a href="cerrar_secion.php" class="btn-salir">Cerrar sesión</a>
        </nav>
    </header>

    <main class="admin-container">
        <?php if (isset($_GET['msg'])): ?>
            <div class="alerta-exito"><?= htmlspecialchars($_GET['msg']) ?></div>
        <?php endif; ?>

        <!-- SECCIÓN 1: CRUD DE USUARIOS -->
        <section class="card-admin" id="usuarios">
            <h2>1. Gestión de Usuarios</h2>
            <form action="admin_usuarios.php" method="POST" class="form-inline">
                <input type="hidden" name="accion" value="crear">
                <input type="text" name="nombre_usuario" placeholder="Nombre de usuario" required>
                <input type="password" name="contrasena" placeholder="Contraseña" required>
                <select name="tipo_usuario" required>
                    <option value="normal">Normal (Cliente)</option>
                    <option value="profesional">Profesional</option>
                    <option value="admin">Administrador</option>
                </select>
                <button type="submit" class="btn-primario">Agregar Usuario</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario</th>
                        <th>Rol / Tipo</th>
                        <th>Fecha Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($u = $usuarios->fetch_assoc()): ?>
                    <tr>
                        <td><?= $u['id_usuario'] ?></td>
                        <td><?= htmlspecialchars($u['nombre_usuario']) ?></td>
                        <td>
                            <form action="admin_usuarios.php" method="POST" class="form-rol">
                                <input type="hidden" name="accion" value="editar_rol">
                                <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
                                <select name="tipo_usuario">
                                    <option value="normal" <?= $u['tipo_usuario'] === 'normal' ? 'selected' : '' ?>>Normal</option>
                                    <option value="profesional" <?= $u['tipo_usuario'] === 'profesional' ? 'selected' : '' ?>>Profesional</option>
                                    <option value="admin" <?= $u['tipo_usuario'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                </select>
                                <button type="submit" class="btn-secundario">Guardar</button>
                            </form>
                        </td>
                        <td><?= $u['fecha_registro'] ?></td>
                        <td>
                            <?php if ($u['id_usuario'] != $_SESSION['id_usuario']): ?>
                                <form action="admin_usuarios.php" method="POST" onsubmit="return confirm('¿Eliminar este usuario?');">
                                    <input type="hidden" name="accion" value="eliminar">
                                    <input type="hidden" name="id_usuario" value="<?= $u['id_usuario'] ?>">
                                    <button type="submit" class="btn-peligro">Eliminar</button>
                                </form>
                            <?php else: ?>
                                <em>Sesión actual</em>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <!-- SECCIÓN 2: CRUD DE PRODUCTOS (CATÁLOGO) -->
        <section class="card-admin" id="productos">
            <h2>2. Catálogo de Libros y Guías</h2>
            <form action="admin_productos.php" method="POST" enctype="multipart/form-data" class="form-grid">
                <input type="hidden" name="accion" value="crear">
                <input type="text" name="titulo" placeholder="Título del libro o guía" required>
                <input type="text" name="categoria" placeholder="Categoría (ej. Ansiedad, Autocuidado)" required>
                <input type="number" step="0.01" min="0" name="precio" placeholder="Precio ($ MXN)" required>
                <input type="number" min="0" name="stock" value="10" placeholder="Stock" required>
                <textarea name="descripcion" placeholder="Descripción breve del material" rows="2"></textarea>
                <input type="file" name="imagen" accept="image/*">
                <button type="submit" class="btn-primario">Agregar Producto</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Categoría</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($p = $productos->fetch_assoc()): ?>
                    <tr>
                        <td><?= $p['id_producto'] ?></td>
                        <td><?= htmlspecialchars($p['titulo']) ?></td>
                        <td><?= htmlspecialchars($p['categoria']) ?></td>
                        <td>
                            <form action="admin_productos.php" method="POST" class="form-rol">
                                <input type="hidden" name="accion" value="editar">
                                <input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>">
                                <input type="number" step="0.01" name="precio" value="<?= $p['precio'] ?>" style="width:85px;">
                        </td>
                        <td>
                                <input type="number" name="stock" value="<?= $p['stock'] ?>" style="width:65px;">
                        </td>
                        <td class="acciones-fila">
                                <button type="submit" class="btn-secundario">Actualizar</button>
                            </form>
                            <form action="admin_productos.php" method="POST" onsubmit="return confirm('¿Eliminar producto?');">
                                <input type="hidden" name="accion" value="eliminar">
                                <input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>">
                                <button type="submit" class="btn-peligro">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>

        <!-- SECCIÓN 3: REPORTES DE VENTAS -->
        <section class="card-admin" id="reportes">
            <h2>3. Reportes de Ventas (Diario y Mensual)</h2>
            
            <h3>Ventas del Día (<?= date('Y-m-d') ?>)</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID Venta</th>
                        <th>Cliente</th>
                        <th>Fecha y Hora</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ventas_hoy && $ventas_hoy->num_rows > 0): ?>
                        <?php while ($vh = $ventas_hoy->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $vh['id_venta'] ?></td>
                            <td><?= htmlspecialchars($vh['nombre_usuario']) ?></td>
                            <td><?= $vh['fecha_venta'] ?></td>
                            <td>$<?= number_format($vh['total'], 2) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No hay ventas registradas el día de hoy.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <h3 style="margin-top: 20px;">Resumen de Ventas Mensuales</h3>
            <table>
                <thead>
                    <tr>
                        <th>Mes (Año-Mes)</th>
                        <th>Pedidos Realizados</th>
                        <th>Ingresos Totales</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($ventas_mes && $ventas_mes->num_rows > 0): ?>
                        <?php while ($vm = $ventas_mes->fetch_assoc()): ?>
                        <tr>
                            <td><?= $vm['mes'] ?></td>
                            <td><?= $vm['total_pedidos'] ?></td>
                            <td>$<?= number_format($vm['ingresos_totales'], 2) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="3">Aún no hay ventas registradas en el historial.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>