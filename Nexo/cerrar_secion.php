
<?php

// Iniciar la sesión
session_start();

// Eliminar los datos de la sesión
session_unset();

// Destruir la sesión
session_destroy();

// Regresar al inicio
header("Location:  index.php");

exit();

?>
