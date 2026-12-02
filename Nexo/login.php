
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión - NEXO</title>
    <link rel="stylesheet" href="./css/acceso.css">
</head>
<body>

    <main class="contenedor-acceso">

        <section class="formulario-acceso">

            <h1>Bienvenido a NEXO</h1>
            <p class="descripcion">
                Inicia sesión para continuar.
            </p>

            <div id="mensaje" class="mensaje"></div>

            <form action="iniciar_secion.php" method="POST">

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

                <button type="submit">Iniciar sesión</button>

            </form>

            <p class="alternativa">
                ¿No tienes una cuenta?
                <a href="registro.php">Regístrate</a>
            </p>

        </section>

    </main>

    <script src="./js/avisos.js"></script>
    
</body>
</html>
