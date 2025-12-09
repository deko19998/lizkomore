<?php
if ($_POST) {
    $texto = "[" . date("d-m-Y H:i") . "]\n" . $_POST['mensaje'] . "\n\n";
    file_put_contents("diario.txt", $texto, FILE_APPEND);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Diario de mi amor</title>

    <style>
        body {
            background: linear-gradient(135deg, #ff1e82, #00c8c8);
            font-family: 'Poppins', sans-serif;
            color: white;
            padding: 50px;
        }
        textarea {
            width: 100%;
            height: 250px;
            padding: 20px;
            border-radius: 20px;
            font-size: 18px;
            border: none;
            outline: none;
        }
        .btn {
            margin-top: 20px;
            padding: 15px 30px;
            border-radius: 50px;
            background: white;
            border: none;
            font-size: 20px;
            color: #ff1e82;
            cursor: pointer;
        }
    </style>
</head>

<body>

    <h1>Escribe cómo te sientes, amor</h1>

    <form method="POST">
        <textarea name="mensaje" placeholder="Cuéntame lo que hay en tu corazón..."></textarea>
        <br>
        <button class="btn">Guardar en el diario</button>
    </form>

    <br><br>
    <a class="btn" href="index.php">Volver</a>

</body>
</html>
