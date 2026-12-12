<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["usuario"]) || !isset($_SESSION["usuario_id"])) {
    header("Location: inicio.php");
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_SESSION["usuario_id"];
    $p0  = $_POST["pregunta0"] ?? "";
    $p1  = $_POST["pregunta1"] ?? "";
    $p2  = $_POST["pregunta2"] ?? "";
    $p3  = $_POST["pregunta3"] ?? "";
    $p4  = $_POST["pregunta4"] ?? "";
    $p5  = trim($_POST["pregunta5"] ?? "");
    $p6  = trim($_POST["pregunta6"] ?? "");
    $p7  = trim($_POST["pregunta7"] ?? "");
    $p8  = $_POST["pregunta8"] ?? "";
    $p9  = $_POST["pregunta9"] ?? "";
    $p10 = $_POST["pregunta10"] ?? "";
    $p11 = $_POST["pregunta11"] ?? "";
    $p12 = $_POST["pregunta12"] ?? "";

    $sql = "INSERT INTO formulario (
                usuario_id, genero, p1, p2, p3, p4, 
                p5, p6, p7, p8, p9, 
                p10, p11, p12
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexion, $sql);
    
    mysqli_stmt_bind_param(
        $stmt, "isssssssssssss", 
        $usuario_id, $p0, $p1, $p2, $p3, $p4, $p5, $p6, $p7, $p8, $p9, $p10, $p11, $p12
    );

    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        header("Location: final.php");
        exit();
    } else {
        $mensaje = "Hubo un error al guardar tus respuestas: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario</title>
    <link rel="stylesheet" href="css/estilos_index-formulario.css">
</head>
<body>
    <div style="text-align: right; padding: 10px;" class="cerrar">
        Usuario: <strong><?php echo htmlspecialchars($_SESSION["usuario"]); ?></strong> | 
        <a href="cerrar_sesion.php">Cerrar sesión</a>
    </div>

    <div class="t2"><h1>Formulario</h1></div>
    <div class="p1">
        <p>Contesta las preguntas con sinceridad. Podemos ayudarte.</p>
        <?php if ($mensaje != "") echo "<p><strong>$mensaje</strong></p>"; ?>
    </div>

    <section class="formulario">
        <form method="POST" action="">
            <label>¿Cuál es tu género?</label><br>
            <input type="radio" id="p0_m" name="pregunta0" value="Masculino" required>
            <label for="p0_m">Masculino</label>
            <input type="radio" id="p0_f" name="pregunta0" value="Femenino">
            <label for="p0_f">Femenino</label><br>
            <br>

            <label>1. ¿Alguna vez has sufrido bullying?</label><br>
            <input type="radio" id="p1_si" name="pregunta1" value="Si" required>
            <label for="p1_si">Sí</label>
            <input type="radio" id="p1_no" name="pregunta1" value="No">
            <label for="p1_no">No</label><br>
            <br>

            <label>2. ¿Has visto que excluyan a alguien de un grupo intencionalmente?</label><br>
            <input type="radio" id="p2_si" name="pregunta2" value="Si" required>
            <label for="p2_si">Sí</label>
            <input type="radio" id="p2_no" name="pregunta2" value="No">
            <label for="p2_no">No</label><br>
            <br>

            <label>3. ¿Alguna vez te han puesto un apodo que te haya hecho sentir mal?</label><br>
            <input type="radio" id="p3_si" name="pregunta3" value="Si" required>
            <label for="p3_si">Sí</label>
            <input type="radio" id="p3_no" name="pregunta3" value="No">
            <label for="p3_no">No</label><br>
            <br>

            <label>4. ¿Has visto alguna situación de bullying dentro de la escuela?</label><br>
            <input type="radio" id="p4_si" name="pregunta4" value="Si" required>
            <label for="p4_si">Sí</label>
            <input type="radio" id="p4_no" name="pregunta4" value="No">
            <label for="p4_no">No</label><br>
            <br>

            <label for="p5">5. ¿Cuando ves o sufres de bullying a quién acudes?</label><br>
            <input type="text" id="p5" name="pregunta5" required><br>
            <br>

            <label for="p6">6. ¿Qué haces tú cuando sufres de bullying?</label><br>
            <input type="text" id="p6" name="pregunta6" required><br>
            <br>

            <label for="p7">7. ¿Qué tipo de bullying consideras más común? (físico, verbal, social, cibernético, etc.)</label><br>
            <input type="text" id="p7" name="pregunta7" required><br>
            <br>

            <label>8. ¿Piensas que las redes sociales han aumentado los casos de bullying?</label><br>
            <input type="radio" id="p8_si" name="pregunta8" value="Si" required>
            <label for="p8_si">Sí</label>
            <input type="radio" id="p8_no" name="pregunta8" value="No">
            <label for="p8_no">No</label><br>
            <br>

            <label>9. ¿Evitas platicar con gente nueva por miedo a que te critiquen o algo parecido?</label><br>
            <input type="radio" id="p9_si" name="pregunta9" value="Si" required>
            <label for="p9_si">Sí</label>
            <input type="radio" id="p9_no" name="pregunta9" value="No">
            <label for="p9_no">No</label><br>
            <br>

            <label>10. ¿Crees que las víctimas de bullying pueden tener miedo de hablar?</label><br>
            <input type="radio" id="p10_si" name="pregunta10" value="Si" required>
            <label for="p10_si">Sí</label>
            <input type="radio" id="p10_no" name="pregunta10" value="No">
            <label for="p10_no">No</label><br>
            <br>

            <label>11. ¿Has visto que alguien tenga miedo de ir a la escuela por ser molestado?</label><br>
            <input type="radio" id="p11_si" name="pregunta11" value="Si" required>
            <label for="p11_si">Sí</label>
            <input type="radio" id="p11_no" name="pregunta11" value="No">
            <label for="p11_no">No</label><br>
            <br>

            <label>12. ¿Crees que compartir fotos de alguien para burlarse puede ser bullying?</label><br>
            <input type="radio" id="p12_si" name="pregunta12" value="Si" required>
            <label for="p12_si">Sí</label>
            <input type="radio" id="p12_no" name="pregunta12" value="No">
            <label for="p12_no">No</label><br>
            <br><br>

            <button type="submit">Guardar mensaje</button>
        </form>
    </section>

    <p class="link2"><a href="index.php">Volver al inicio</a></p>
</body>
</html>