<?php
session_start();
if (!isset($_SESSION["usuario"])) {
    header("Location: inicio.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Respuesta Registrada</title>
    <link rel="stylesheet" href="css/estilos_final.css">
</head>
<body>
    <div class="t2"><h1>¡Tu respuesta se ha registrado!</h1></div>
    
    <section class="par1" style="text-align: center; margin-top: 30px;">
        <p>Muchas gracias, <strong><?php echo htmlspecialchars($_SESSION["usuario"]); ?></strong>, por contestar con sinceridad.</p>
        <p>Tu participación ayuda a prevenir el bullying 
            <br> y construir una comunidad más segura.</p>
        <br>
        <p class="link2">
            <a href="index.php">Volver al inicio</a> | 
            <a href="cerrar_sesion.php">Cerrar sesión</a>
        </p>
    </section>
</body>
</html>