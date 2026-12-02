<?php require_once("./datos/obtener_profecionales.php"); ?>

<section class="contenedor-profesionales">

    <?php if ($resultado->num_rows > 0): ?>

        <?php while ($profesional = $resultado->fetch_assoc()): ?>

            <article class="tarjeta-profesional">

                <h2>
                    <?= htmlspecialchars($profesional['nombre_publico']) ?>
                </h2>

                <p>
                    <?= htmlspecialchars($profesional['descripcion']) ?>
                </p>

                <p>
                    <strong>Ubicación:</strong>
                    <?= htmlspecialchars($profesional['ubicacion']) ?>
                </p>

                <p>
                    <strong>Modalidad:</strong>
                    <?= htmlspecialchars($profesional['modalidades'] ?? 'No especificada') ?>
                </p>

                <p>
                    <strong>Especialidad:</strong>
                    <?= htmlspecialchars($profesional['especialidades'] ?? 'No especificada') ?>
                </p>

                <a href="vista_usuario_a_psi.php?id=<?= (int)$profesional['id_perfil'] ?>"
                    class="boton-ver-perfil">
                    Ver perfil
                </a>

            </article>

        <?php endwhile; ?>

    <?php else: ?>

        <p>No hay profesionales disponibles.</p>

    <?php endif; ?>

</section>