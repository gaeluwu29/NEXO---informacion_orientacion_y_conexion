
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - NEXO</title>
    <link rel="stylesheet" href="./css/acceso.css">
</head>
<body>

    <main class="contenedor-acceso">

        <section class="formulario-acceso">

            <h1>Crear cuenta</h1>
            <p class="descripcion">
                Únete a NEXO y encuentra el apoyo que necesitas.
            </p>

            <div id="mensaje" class="mensaje"></div>

            <form action="registrar_usuario.php" method="POST">

                <div class="campo">
                    <label for="usuario">Nombre de usuario</label>
                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Ingresa tu nombre de usuario"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="contrasena">Contraseña</label>
                    <input
                        type="password"
                        id="contrasena"
                        name="contrasena"
                        placeholder="Ingresa tu contraseña"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="tipo_usuario">Tipo de cuenta</label>
                    <select id="tipo_usuario" name="tipo_usuario" required>
                        <option value="" disabled selected>
                            Selecciona una opción
                        </option>
                        <option value="normal">Usuario normal</option>
                        <option value="profesional">Profesional</option>
                    </select>
                </div>

                <button type="submit">Crear cuenta</button>

            </form>

            <p class="alternativa">
                ¿Ya tienes una cuenta?
                <a href="login.php">Inicia sesión</a>
            </p>

        </section>

    </main>

    <script src="js/avisos.js"></script>

</body>
</html>
