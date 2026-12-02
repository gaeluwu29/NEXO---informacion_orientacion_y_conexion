
// Recuperar el estado enviado desde PHP
const parametros = new URLSearchParams(window.location.search);
const estado = parametros.get("estado");

// Obtener el espacio donde aparecerá el mensaje
const mensaje = document.getElementById("mensaje");

// Comprobar el estado recibido
if (estado === "existente") {

    mensaje.textContent = "Este nombre de usuario ya está registrado.";
    mensaje.className = "mensaje error";

} else if (estado === "exitoso") {

    mensaje.innerHTML = `
        <p>¡Cuenta creada exitosamente!</p>
        <a href="login.php" class="boton-mensaje">
            Iniciar sesión
        </a>
    `;

    mensaje.className = "mensaje exito";

} else if (estado === "error") {

    mensaje.textContent = "No se pudo crear la cuenta.";
    mensaje.className = "mensaje error";

} else if (estado === "inexistente") {

    mensaje.textContent = "El usuario no existe.";
    mensaje.className = "mensaje error";

} else if (estado === "contrasena") {

    mensaje.textContent = "La contraseña es incorrecta.";
    mensaje.className = "mensaje error";

}
