<?php
session_start();
$carrito = $_SESSION['carrito'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito — Nexo</title>
    <link rel="stylesheet" href="css/catalogo_carrito.css">
</head>
<body>
    <header class="nexo-nav">
        <div class="logo"><strong>Nexo</strong> — Carrito de Compras</div>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="catalogo.php">Seguir explorando catálogo</a>
        </nav>
    </header>

    <main class="contenedor">
        <h1>Tu Carrito de Materiales</h1>

        <?php if (isset($_GET['compra_exitosa'])): ?>
            <div class="alerta-ok">
                <strong>¡Solicitud de compra registrada con éxito!</strong> Número de orden: #<?= intval($_GET['compra_exitosa']) ?>. 
                Ya puedes ver esta venta reflejada en los reportes del Panel de Administración.
            </div>
        <?php endif; ?>

        <?php if (!empty($carrito)): ?>
            <table class="tabla-carrito">
                <thead>
                    <tr>
                        <th>Material</th>
                        <th>Precio Unitario</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Quitar</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($carrito as $item): 
                        $subtotal = $item['precio'] * $item['cantidad'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?= htmlspecialchars($item['titulo']) ?></td>
                        <td>$<?= number_format($item['precio'], 2) ?></td>
                        <td><?= $item['cantidad'] ?></td>
                        <td>$<?= number_format($subtotal, 2) ?></td>
                        <td><a href="carrito_accion.php?accion=eliminar&id=<?= $item['id_producto'] ?>" class="btn-quitar">X</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="resumen-compra">
                <h2>Total a pagar: $<?= number_format($total, 2) ?> MXN</h2>
                <div class="botones-carrito">
                    <a href="carrito_accion.php?accion=vaciar" class="btn-secundario">Vaciar carrito</a>
                    <form action="carrito_accion.php" method="POST">
                        <input type="hidden" name="accion" value="comprar">
                        <button type="submit" class="btn-confirmar">Confirmar Compra</button>
                    </form>
                </div>
            </div>
        <?php else: ?>
            <p>Tu carrito está vacío. <a href="catalogo.php">Explora nuestros libros y guías recomendadas</a>.</p>
        <?php endif; ?>
    </main>
</body>
</html>