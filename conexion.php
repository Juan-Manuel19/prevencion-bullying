<?php
$servidor = "HTTPS://infinityfree.com";
$usuario = "if0_XXXXXXXX";
$password = "TU_CONTRASEÑA_AQUI";
$bd = "if0_XXXXXXXX_datos_formulario"; 

$conexion = mysqli_connect($servidor, $usuario, $password, $bd);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>
