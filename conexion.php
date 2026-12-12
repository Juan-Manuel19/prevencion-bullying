<?php
$servidor = "sql202.infinityfree.com";
$usuario = "if0_43435281";
$password = "qUWUJJWbATZCCP";
$bd = "if0_43435281_datos_formulario"; 

$conexion = mysqli_connect($servidor, $usuario, $password, $bd);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>