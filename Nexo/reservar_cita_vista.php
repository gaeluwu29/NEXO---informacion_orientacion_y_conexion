
<?php
require_once("./datos/reservar_cita_datos.php");
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reservar cita - NEXO</title>

    <link rel="stylesheet" href="css/reservar_cita_vista.css">
</head>

<body>

    <div class="contenedor">

        <div class="formulario">

            <h1>Reservar cita</h1>

            <p class="descripcion">
                Selecciona uno de los horarios disponibles.
            </p>

            <h3>
                <?= htmlspecialchars($perfil['nombre_publico'], ENT_QUOTES, 'UTF-8') ?>
            </h3>


            <?php if (!empty($mensaje_exito)): ?>

                <div class="mensaje-exito">
                    <?= htmlspecialchars($mensaje_exito, ENT_QUOTES, 'UTF-8') ?>
                </div>

            <?php endif; ?>


            <?php if (!empty($error)): ?>

                <div class="mensaje-error">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </div>

            <?php endif; ?>


            <form action="reservar_cita_vista.php" method="POST">

                <input
                    type="hidden"
                    name="id_perfil"
                    value="<?= $id_perfil ?>"
                >

                <label for="id_horario">
                    Horarios disponibles
                </label>

                <select name="id_horario" id="id_horario" required>

                    <option value="">Selecciona un horario</option>

                    <?php foreach ($horarios_disponibles as $horario): ?>

                        <option value="<?= $horario['id_horario'] ?>">

                            <?= ucfirst($horario['dia_semana']) ?>:

                            <?= date("g:i A", strtotime($horario['hora_inicio'])) ?>

                            -

                            <?= date("g:i A", strtotime($horario['hora_fin'])) ?>

                        </option>

                    <?php endforeach; ?>

                </select>


                <?php if (empty($horarios_disponibles)): ?>

                    <p class="sin-horarios">
                        No hay horarios disponibles.
                    </p>

                <?php endif; ?>


                <div class="botones">

                    <button
                        type="submit"
                        class="btn-reservar"
                        <?= empty($horarios_disponibles) ? 'disabled' : '' ?>
                    >
                        Reservar cita
                    </button>

                    <a href="index.php" class="btn-cancelar">
                        Cancelar
                    </a>

                </div>

            </form>

        </div>

    </div>

</body>

</html>
