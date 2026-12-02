
<?php

// Conectarse a la base de datos
require("conexion.php");

// Recuperar datos del formulario
$nombre = $_POST['usuario'];
$contrasena = $_POST['contrasena'];

// Buscar al usuario
$sql = "SELECT * FROM usuarios WHERE nombre_usuario = ?";

$consulta = $conexion->prepare($sql);
$consulta->bind_param("s", $nombre);
$consulta->execute();

$resultado = $consulta->get_result();

if ($resultado->num_rows > 0) {

    // Recuperar los datos del usuario
    $usuario = $resultado->fetch_assoc();

    // Comprobar la contraseña
    if (password_verify($contrasena, $usuario['contrasena'])) {

        // Iniciar sesión
        session_start();

        // Guardar los datos del usuario
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
        $_SESSION['tipo_usuario'] = $usuario['tipo_usuario'];

        // Redirigir según el tipo de usuario
        if ($usuario['tipo_usuario'] == 'profesional') {

            header("Location: perfil_profecionales2.php");

        } else {

            header("Location: index.php");

        }

    } else {

        // Contraseña incorrecta
        header("Location: login.php?estado=contrasena");

    }

} else {

    // Usuario inexistente
    header("Location: login.php?estado=inexistente");

}

$consulta->close();
$conexion->close();

exit();

?>
