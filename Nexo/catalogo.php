<?php
session_start();
require_once 'conexion.php';

// Obtener categorías únicas para el filtro
$categorias = $conexion->query("SELECT DISTINCT categoria FROM productos WHERE categoria IS NOT NULL AND categoria != ''");

// Filtrar productos si se seleccionó una categoría
$filtro = $_GET['categoria'] ?? '';
if ($filtro !== '') {
    $stmt = $conexion->prepare("SELECT * FROM productos WHERE stock > 0 AND categoria = ? ORDER BY id_producto DESC");
    $stmt->bind_param("s", $filtro);
    $stmt->execute();
    $productos = $stmt->get_result();
} else {
    $productos = $conexion->query("SELECT * FROM productos WHERE stock > 0 ORDER BY id_producto DESC");
}

// Contar artículos en el carrito actual
$total_items = 0;
if (isset($_SESSION['carrito'])) {
    foreach ($_SESSION['carrito'] as $item) {
        $total_items += $item['cantidad'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de Libros y Guías — Nexo</title>
    <link rel="stylesheet" href="css/catalogo_carrito.css?v=2">
</head>
<body>
    <header class="nexo-nav">
        <div class="logo"><strong>Nexo</strong> — Recursos y Guías</div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="biblioteca.php">Biblioteca</a>   
            <a href="catalogo.php" class="enlace-activo">Catálogo</a>
            <a href="ayuda_inmediata.php" class="enlace-emergencia">Ayuda Inmediata</a>        
            <a href="carrito.php" class="btn-carrito">Carrito (<?= $total_items ?>)</a>
            <?php if (isset($_SESSION['id_usuario'])): ?>
                <?php if ($_SESSION['tipo_usuario'] === 'admin'): ?>
                    <a href="panel_admin.php">Panel Admin</a>
                <?php endif; ?>
                <a href="cerrar_secion.php">cerrar sesion</a>
            <?php else: ?>
                <a href="login.php">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="contenedor">
        <section class="cabecera-seccion">
            <h1>Biblioteca de Libros y Guías Recomendadas</h1>
            <p>Materiales educativos, cuadernos de trabajo y guías prácticas sobre salud mental y bienestar emocional.</p>

            <form method="GET" action="catalogo.php" class="barra-filtro">
                <label for="categoria">Filtrar por tema:</label>
                <select name="categoria" id="categoria" onchange="this.form.submit()">
                    <option value="">Todas las categorías</option>
                    <?php while ($cat = $categorias->fetch_assoc()): ?>
                        <option value="<?= htmlspecialchars($cat['categoria']) ?>" <?= $filtro === $cat['categoria'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['categoria']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </form>
        </section>

        <?php if (isset($_GET['agregado'])): ?>
            <div class="alerta-ok">Producto agregado a tu carrito. <a href="carrito.php">Ver carrito</a></div>
        <?php endif; ?>

        <section class="grid-productos">
            <?php if ($productos && $productos->num_rows > 0): ?>
                <?php while ($p = $productos->fetch_assoc()): 
                    $archivo_img = !empty($p['imagen']) ? $p['imagen'] : 'default.jpg';
                    $ruta_img = "img_productos/" . $archivo_img;
                ?>
                <article class="tarjeta-producto">
                    <div class="cuadro-portada">
                        <img src="<?= htmlspecialchars($ruta_img) ?>" 
                            alt="Portada de <?= htmlspecialchars($p['titulo']) ?>"
                            onerror="this.src='https://via.placeholder.com/300x200/e6f2ee/2c5e4f?text=Libro+Nexo'">
                    </div>
                    <span class="etiqueta-cat"><?= htmlspecialchars($p['categoria']) ?></span>
                    <h3><?= htmlspecialchars($p['titulo']) ?></h3>
                    <p class="desc"><?= htmlspecialchars($p['descripcion']) ?></p>
                    <div class="meta-producto">
                        <span class="precio">$<?= number_format($p['precio'], 2) ?> MXN</span>
                        <span class="stock">Disponibles: <?= $p['stock'] ?></span>
                    </div>
                    <form action="carrito_accion.php" method="POST">
                        <input type="hidden" name="accion" value="agregar">
                        <input type="hidden" name="id_producto" value="<?= $p['id_producto'] ?>">
                        <button type="submit" class="btn-agregar">Agregar al carrito</button>
                    </form>
                </article>
                <?php endwhile; ?>
            <?php else: ?>
                <p>No hay materiales disponibles en esta categoría por el momento.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>