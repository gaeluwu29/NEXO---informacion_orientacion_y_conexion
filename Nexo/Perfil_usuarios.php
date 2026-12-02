<?php

session_start();

require("conexion.php");

// Verificar que el usuario haya iniciado sesión
if (!isset($_SESSION["id_usuario"])) {
    header("Location: iniciar_secion.php");
    exit();
}

// Obtener el ID del usuario
$id_usuario = $_SESSION["id_usuario"];

// Obtener el nombre de usuario de la sesión
$nombre_usuario = $_SESSION["nombre_usuario"];

// Consultar las citas del usuario
require_once __DIR__ . "/datos/obtener_citas_usuario.php";

// Crear token CSRF
if (empty($_SESSION["token_csrf"])) {
    $_SESSION["token_csrf"] = bin2hex(random_bytes(32));
}

$mensaje = $_SESSION["mensaje"] ?? "";
$tipo_mensaje = $_SESSION["tipo_mensaje"] ?? "";

// Eliminar el mensaje de la sesión después de recuperarlo
unset($_SESSION["mensaje"]);
unset($_SESSION["tipo_mensaje"]);

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Comprobar token CSRF
    if (
        !isset($_POST["token_csrf"]) ||
        !hash_equals($_SESSION["token_csrf"], $_POST["token_csrf"])
    ) {

        $_SESSION["mensaje"] = "La solicitud no es válida.";
        $_SESSION["tipo_mensaje"] = "error";

    } else {

        $accion = $_POST["accion"] ?? "actualizar";

        // ELIMINAR CUENTA

        if ($accion === "eliminar_cuenta") {

            $password_actual = $_POST["password_actual"] ?? "";

            // Consultar contraseña actual
            $consulta = $conexion->prepare(
                "SELECT contrasena FROM usuarios WHERE id_usuario = ?"
            );

            $consulta->bind_param("i", $id_usuario);
            $consulta->execute();

            $resultado = $consulta->get_result();
            $usuario = $resultado->fetch_assoc();

            $consulta->close();

            // Comprobar contraseña
            if (!$usuario || !password_verify($password_actual, $usuario["contrasena"])) {

                $_SESSION["mensaje"] = "La contraseña actual es incorrecta.";
                $_SESSION["tipo_mensaje"] = "error";

            } else {

                // Iniciar transacción
                $conexion->begin_transaction();

                try {

                    // Eliminar propuestas relacionadas con las citas del usuario
                    $eliminar_propuestas = $conexion->prepare(
                        "DELETE FROM propuestas_cita
                        WHERE id_cita IN (
                            SELECT id_cita FROM citas
                            WHERE id_usuario = ?
                        )"
                    );

                    $eliminar_propuestas->bind_param("i", $id_usuario);
                    $eliminar_propuestas->execute();
                    $eliminar_propuestas->close();

                    // Eliminar citas del usuario
                    $eliminar_citas = $conexion->prepare(
                        "DELETE FROM citas WHERE id_usuario = ?"
                    );

                    $eliminar_citas->bind_param("i", $id_usuario);
                    $eliminar_citas->execute();
                    $eliminar_citas->close();

                    // Eliminar cuenta
                    $eliminar_usuario = $conexion->prepare(
                        "DELETE FROM usuarios WHERE id_usuario = ?"
                    );

                    $eliminar_usuario->bind_param("i", $id_usuario);
                    $eliminar_usuario->execute();

                    $eliminar_usuario->close();

                    // Confirmar eliminación
                    $conexion->commit();

                    // Cerrar sesión
                    $_SESSION = [];
                    session_destroy();

                    // Regresar al inicio
                    header("Location: index.php");
                    exit();

                } catch (Exception $e) {

                    // Cancelar cambios si ocurre un error
                    $conexion->rollback();

                    $_SESSION["mensaje"] = "No fue posible eliminar tu cuenta.";
                    $_SESSION["tipo_mensaje"] = "error";
                }
            }

        } else {

            // ACTUALIZAR CUENTA

            $nuevo_usuario = trim($_POST["usuario"] ?? "");
            $password = $_POST["password"] ?? "";
            $confirmar_password = $_POST["confirmar-password"] ?? "";

            if ($nuevo_usuario === "") {

                $_SESSION["mensaje"] = "El nombre de usuario es obligatorio.";
                $_SESSION["tipo_mensaje"] = "error";

            } elseif (strlen($nuevo_usuario) > 50) {

                $_SESSION["mensaje"] = "El nombre de usuario no puede superar los 50 caracteres.";
                $_SESSION["tipo_mensaje"] = "error";

            } elseif ($password !== $confirmar_password) {

                $_SESSION["mensaje"] = "Las contraseñas no coinciden.";
                $_SESSION["tipo_mensaje"] = "error";

            } else {

                // Comprobar si el nombre ya pertenece a otro usuario
                $consulta = $conexion->prepare(
                    "SELECT id_usuario FROM usuarios
                    WHERE nombre_usuario = ? AND id_usuario != ?"
                );

                $consulta->bind_param("si", $nuevo_usuario, $id_usuario);
                $consulta->execute();

                $resultado = $consulta->get_result();

                if ($resultado->num_rows > 0) {

                    $_SESSION["mensaje"] = "Ese nombre de usuario ya está ocupado.";
                    $_SESSION["tipo_mensaje"] = "error";

                } else {

                    if ($password === "") {

                        $actualizar = $conexion->prepare(
                            "UPDATE usuarios
                            SET nombre_usuario = ?
                            WHERE id_usuario = ?"
                        );

                        $actualizar->bind_param("si", $nuevo_usuario, $id_usuario);

                    } else {

                        $password_hash = password_hash($password, PASSWORD_DEFAULT);

                        $actualizar = $conexion->prepare(
                            "UPDATE usuarios
                            SET nombre_usuario = ?, contrasena = ?
                            WHERE id_usuario = ?"
                        );

                        $actualizar->bind_param(
                            "ssi",
                            $nuevo_usuario,
                            $password_hash,
                            $id_usuario
                        );
                    }

                    if ($actualizar->execute()) {

                        $_SESSION["nombre_usuario"] = $nuevo_usuario;

                        $_SESSION["mensaje"] = "Cambios guardados correctamente.";
                        $_SESSION["tipo_mensaje"] = "exito";

                    } else {

                        $_SESSION["mensaje"] = "Ocurrió un error al actualizar tu cuenta.";
                        $_SESSION["tipo_mensaje"] = "error";
                    }

                    $actualizar->close();
                }

                $consulta->close();
            }
        }
    }

    // Redirigir para evitar reenviar el formulario
    header("Location: Perfil_usuarios.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario - Mis Citas</title>
    <link rel="stylesheet" href="css/perfil_usuarios.css">
</head>

<body>

    <header class="encabezado">

        <div class="contenedor encabezado-contenido">

            <!-- Logo -->
            <a href="../index.php" class="logo">
                <h2>NEXO</h2>
                <p>Conectamos personas con apoyo real</p>
            </a>

            <!-- Navegación -->
            <nav class="navegacion">

                <a href="index.php">Inicio</a>
                <a href="biblioteca.php">Biblioteca</a>
                <a href="tests.php">Autoevaluacion</a>
                <a href="catalogo.php">Catalogo</a>
                <a href="ayuda_inmediata.php">Ayuda inmediata</a>

                <a href="cerrar_secion.php" class="boton-cerrar">
                    Cerrar sesión
                </a>

            </nav>

        </div>

    </header>

    <!--vienvenida-->
    <section class="bienvenida">

        <div class="contenedor">
            <h1>
                Bienvenido, <?php echo htmlspecialchars($nombre_usuario); ?>
            </h1>   

            <p>
                Administra tu perfil profesional y mantén actualizada
                tu información en NEXO.
            </p>

        </div>

    </section>

    <main class="contenedor">

        <!-- 1. SECCIÓN DE NOTIFICACIONES (Visible directamente en la página) -->
        <section class="tarjeta">
            <h2>Notificaciones</h2>
            <div class="lista-notificaciones">
                <div class="notificacion alerta-mover">
                    <span class="etiqueta">Cambio propuesto</span>
                    <p>El <strong>Dr. Carlos Mendoza</strong> solicita mover tu cita del 15 de octubre a las 16:00 hrs.
                    </p>
                </div>
                <div class="notificacion alerta-aceptada">
                    <span class="etiqueta">Aceptada</span>
                    <p>Tu cita con la <strong>Lic. Ana Gómez</strong> para el 12 de octubre ha sido confirmada.</p>
                </div>
                <div class="notificacion alerta-rechazada">
                    <span class="etiqueta">Rechazada</span>
                    <p>Tu solicitud de cita con el <strong>Dr. Luis Ruiz</strong> fue rechazada por falta de
                        disponibilidad.</p>
                </div>
            </div>
        </section>

        <!-- Grid para poner Citas y Cuenta lado a lado en pantallas grandes -->
        <div class="columnas">

            <!-- GESTION DE CITAS -->

            <section class="tarjeta" id="mis-citas">

                <h2>Mis Citas Activas y Pendientes</h2>

                <p class="subtitulo">
                    Aquí puedes consultar y administrar tus citas.
                </p>

                <?php if (!empty($_SESSION["mensaje_citas"])): ?>

                    <div class="mensaje <?php echo htmlspecialchars($_SESSION["tipo_mensaje_citas"]); ?>">
                        <?php echo htmlspecialchars($_SESSION["mensaje_citas"]); ?>
                    </div>

                    <?php
                    unset($_SESSION["mensaje_citas"]);
                    unset($_SESSION["tipo_mensaje_citas"]);
                    ?>

                <?php endif; ?>


                <?php if (count($citas) > 0): ?>

                    <?php foreach ($citas as $cita): ?>

                        <div class="item-cita">

                            <div class="info-cita">

                                <?php

                                // Identificar el estado de la cita

                                $clases_estado = [
                                    "pendiente" => "estado-pendiente",
                                    "aceptada" => "estado-confirmada",
                                    "rechazada" => "estado-rechazada",
                                    "pendiente_confirmacion" => "estado-reprogramada",
                                    "cancelada" => "estado-rechazada",
                                    "completada" => "estado-confirmada"
                                ];

                                $nombres_estado = [
                                    "pendiente" => "Pendiente de confirmación",
                                    "aceptada" => "Confirmada",
                                    "rechazada" => "Rechazada",
                                    "pendiente_confirmacion" => "Cambio de horario propuesto",
                                    "cancelada" => "Cancelada",
                                    "completada" => "Completada"
                                ];

                                $estado = $cita["estado"];

                                ?>

                                <span class="estado <?php echo $clases_estado[$estado]; ?>">

                                    <?php echo $nombres_estado[$estado]; ?>

                                </span>

                                <h3>
                                    Consulta con
                                    <?php echo htmlspecialchars($cita["nombre_publico"]); ?>
                                </h3>

                                <p>
                                    <strong>Día:</strong>

                                    <?php echo ucfirst($cita["dia_semana"]); ?>
                                </p>

                                <p>
                                    <strong>Horario:</strong>

                                    <?php echo date("H:i", strtotime($cita["hora_inicio"])); ?>
                                    -
                                    <?php echo date("H:i", strtotime($cita["hora_fin"])); ?>
                                    hrs
                                </p>

                                <?php if ($estado === "pendiente_confirmacion" && !empty($cita["id_propuesta"])): ?>

                                   
                                        <p>
                                            <strong>Horario:</strong>

                                            <?php echo date("H:i", strtotime($cita["hora_inicio_propuesta"])); ?>
                                            -
                                            <?php echo date("H:i", strtotime($cita["hora_fin_propuesta"])); ?>
                                            hrs
                                        </p>

                                    </div>

                                <?php endif; ?>

                            </div>


                            <!-- ACCIONES DE LA CITA -->

                            <div class="acciones-cita">

                                <?php if ($estado === "pendiente_confirmacion" && !empty($cita["id_propuesta"])): ?>

                                    <!-- ACEPTAR PROPUESTA -->

                                    <form method="POST" action="responder_propueta.php">

                                        <input type="hidden" name="token_csrf"
                                            value="<?php echo htmlspecialchars($_SESSION["token_csrf"]); ?>">

                                        <input type="hidden" name="id_propuesta"
                                            value="<?php echo $cita["id_propuesta"]; ?>">

                                        <input type="hidden" name="decision" value="aceptada">

                                        <button type="submit" class="btn btn-aceptar">
                                            Aceptar cambio
                                        </button>

                                    </form>


                                    <!-- RECHAZAR PROPUESTA -->

                                    <form method="POST" action="responder_propueta.php">

                                        <input type="hidden" name="token_csrf"
                                            value="<?php echo htmlspecialchars($_SESSION["token_csrf"]); ?>">

                                        <input type="hidden" name="id_propuesta"
                                            value="<?php echo $cita["id_propuesta"]; ?>">

                                        <input type="hidden" name="decision" value="rechazada">

                                        <button type="submit" class="btn btn-cancelar">
                                            Rechazar cambio
                                        </button>

                                    </form>

                                <?php endif; ?>


                                <?php if (in_array($estado, ["pendiente", "aceptada", "pendiente_confirmacion"])): ?>

                                    <!-- CANCELAR CITA -->

                                    <form method="POST" action="cancelar_cita_usuario.php"  
                                        onsubmit="return confirm('¿Estás seguro de que deseas cancelar esta cita?');">

                                        <input type="hidden" name="token_csrf"
                                            value="<?php echo htmlspecialchars($_SESSION["token_csrf"]); ?>">

                                        <input type="hidden" name="id_cita"
                                            value="<?php echo $cita["id_cita"]; ?>">

                                        <button type="submit" class="btn btn-cancelar">
                                            Cancelar cita
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p class="subtitulo">
                        Actualmente no tienes citas registradas.
                    </p>

                <?php endif; ?>

            </section>


            <!-- 3. SECCIÓN DE GESTIÓN DE CUENTA -->
            <section class="tarjeta">

                <h2>Mi Cuenta</h2>

                <p class="subtitulo">Actualiza tus datos de acceso.</p>

                <?php if ($mensaje !== ""): ?>
                    <div class="mensaje <?php echo $tipo_mensaje; ?>">
                        <?php echo htmlspecialchars($mensaje); ?>
                    </div>
                <?php endif; ?>

                <form class="formulario-cuenta" method="POST">

                    <!-- Token de seguridad -->
                    <input
                        type="hidden"
                        name="token_csrf"
                        value="<?php echo htmlspecialchars($_SESSION["token_csrf"]); ?>"
                    >

                    <div class="campo">

                        <label for="usuario">Nombre de usuario</label>

                        <input
                            type="text"
                            id="usuario"
                            name="usuario"
                            maxlength="50"
                            value="<?php echo htmlspecialchars($nombre_usuario); ?>"
                            required
                        >

                    </div>

                    <div class="campo">

                        <label for="password">Nueva contraseña</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Escribe tu nueva contraseña"
                            autocomplete="new-password"
                        >

                    </div>

                    <div class="campo">

                        <label for="confirmar-password">Confirmar contraseña</label>

                        <input
                            type="password"
                            id="confirmar-password"
                            name="confirmar-password"
                            placeholder="Repite la contraseña"
                            autocomplete="new-password"
                        >

                    </div>

                    <button type="submit" class="btn btn-guardar">
                        Guardar cambios
                    </button>

                </form>

                <!-- Eliminar cuenta -->
                <div class="eliminar-cuenta">

                    <h3>Eliminar cuenta</h3>

                    <p>
                        Esta acción eliminará permanentemente tu cuenta de NEXO.
                    </p>

                    <form method="POST" onsubmit="return confirm('¿Estás seguro de que deseas eliminar tu cuenta? Esta acción no se puede deshacer.');">

                        <input
                            type="hidden"
                            name="token_csrf"
                            value="<?php echo htmlspecialchars($_SESSION["token_csrf"]); ?>"
                        >

                        <input
                            type="hidden"
                            name="accion"
                            value="eliminar_cuenta"
                        >

                        <div class="campo">

                            <label for="password-actual">Confirma tu contraseña actual</label>

                            <input
                                type="password"
                                id="password-actual"
                                name="password_actual"
                                placeholder="Escribe tu contraseña actual"
                                required
                            >

                        </div>

                        <button type="submit" class="btn btn-eliminar-cuenta">
                            Eliminar mi cuenta
                        </button>

                    </form>

                </div>

            </section>

        </div>
    </main>

</body>

</html>