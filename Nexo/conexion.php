
<?php

$servidor = "sql102.infinityfree.com";
$usuario = "if0_43590299";
$contrasena = "BpJu45Et7guAE40";
$base_datos = "if0_43590299_XXX";

$conexion = new mysqli(
    $servidor,
    $usuario,
    $contrasena,
    $base_datos
);

if ($conexion->connect_error) {
    error_log("Error de conexión: " . $conexion->connect_error);
    die("No se pudo conectar con la base de datos.");
}

$conexion->set_charset("utf8mb4");

?>
