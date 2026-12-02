
<?php

require_once "./datos/profecionales.php";

$id = $_GET["id"] ?? null;

if ($id === null || !isset($profesionales[$id])) {
    header("Location: index.php");
    exit;
}

$profesional = $profesionales[$id];

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perfil profesional | NEXO</title>

    <link rel="stylesheet" href="./css/index.css">
    <link rel="stylesheet" href="./css/perfil_profecionales.css">
</head>

<body>

    <header class="encabezado">
        <div>
            <h1>NEXO</h1>
            <p>Conectamos personas con apoyo real</p>
        </div>

        <a href="index.php">Volver al inicio</a>
    </header>

    <main class="perfil-completo">

        <h2>
            <?php echo htmlspecialchars($profesional["nombre"]); ?>
        </h2>

        <p class="descripcion">
            <?php echo htmlspecialchars($profesional["descripcion"]); ?>
        </p>

        <section class="informacion-perfil">

            <h3>Información profesional</h3>

            <p>
                <strong>Ubicación:</strong>
                <?php echo htmlspecialchars($profesional["ubicacion"]); ?>
            </p>

            <p>
                <strong>Modalidad:</strong>
                <?php echo htmlspecialchars($profesional["modalidad"]); ?>
            </p>

            <p>
                <strong>Especialidad:</strong>
                <?php echo htmlspecialchars($profesional["especialidad"]); ?>
            </p>

        </section>

        <section class="informacion-perfil">

            <h3>Horarios de atención</h3>

            <p>
                <?php echo htmlspecialchars($profesional["horarios"]); ?>
            </p>

            <h3>Precio de consulta</h3>

            <p>
                <?php echo htmlspecialchars($profesional["precio"]); ?>
            </p>

        </section>

    </main>

</body>
</html>
