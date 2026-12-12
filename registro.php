<?php
include("conexion.php");
$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST["nombre"]);
    $pass = $_POST["password"];

    $pass_encriptada = password_hash($pass, PASSWORD_DEFAULT);

    try {
        $stmt = mysqli_prepare($conexion, "INSERT INTO usuarios (nombre, password) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $nombre, $pass_encriptada);
        mysqli_stmt_execute($stmt);
        
        $mensaje = "¡Cuenta creada con éxito! Ya puedes iniciar sesión.";
        mysqli_stmt_close($stmt);
    } catch (mysqli_sql_exception $e) {
        // Código 1062 significa nombre duplicado
        if ($e->getCode() == 1062) {
            $mensaje = "Ese nombre de usuario ya existe. Por favor elige otro.";
        } else {
            $mensaje = "Error al registrar: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="css/estilos_registro.css">
</head>
<body>
    <section>
        <h2>Crear cuenta</h2>
        <?php if ($mensaje != "") echo "<p><strong>$mensaje</strong></p>"; ?>

        <form method="POST" action="">
            <label>Nombre de usuario:</label><br>
            <input type="text" name="nombre" required><br><br>

            <label>Contraseña (mínimo 8 caracteres):</label><br>
            <input type="password" name="password" required minlength="8"><br><br>

            <button type="submit">Registrarse</button>
        </form>

        <br>
        <a href="inicio.php">¿Ya tienes cuenta? Inicia sesión aquí</a>
    </section>
</body>
</html>