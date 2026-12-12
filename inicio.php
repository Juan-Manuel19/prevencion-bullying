<?php
session_start();
include("conexion.php");
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"]);
    $pass = $_POST["password"];

    $stmt = mysqli_prepare($conexion, "SELECT id, password FROM usuarios WHERE nombre = ?");
    mysqli_stmt_bind_param($stmt, "s", $nombre);
    mysqli_stmt_execute($stmt);
    $resultado = mysqli_stmt_get_result($stmt);

    if ($fila = mysqli_fetch_assoc($resultado)) {
        if (password_verify($pass, $fila["password"])) {
            $_SESSION["usuario_id"] = $fila["id"];
            $_SESSION["usuario"] = $nombre;
            header("Location: index.php");
            exit();
        } else {
            $mensaje = "Contraseña incorrecta.";
        }
    } else {
        $mensaje = "El usuario no existe.";
    }
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="css/estilos_inicio.css">
</head>
<body>
    <section>
        <h2>Iniciar Sesión</h2>
        <?php if ($mensaje != "") echo "<p><strong>$mensaje</strong></p>"; ?>

        <form method="POST" action="">
            <label>Nombre de usuario:</label><br>
            <input type="text" name="nombre" required><br><br>

            <label>Contraseña:</label><br>
            <input type="password" name="password" required><br><br>

            <button type="submit">Entrar al formulario</button>
        </form>

        <br>
        <a href="registro.php">¿No tienes cuenta? Regístrate aquí</a>
    </section>
</body>
</html>