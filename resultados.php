<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados de Datos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="dive2">
        <h1>Resultados</h1>
        <center>
            <img src="img/hres.jpg" width="150" alt="hoja">
        </center>
        <h2>Bien Hecho</h2>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = htmlspecialchars($_POST['Name'] ?? 'No especificado');
            $age = htmlspecialchars($_POST['Age'] ?? 'No especificado');
            $city = htmlspecialchars($_POST['City'] ?? 'No especificado');
            $birthday = htmlspecialchars($_POST['Birthday'] ?? 'No especificado');
            $hobby = htmlspecialchars($_POST['Hobby'] ?? 'No especificado');

            echo "<p><b>Nombre:</b> $name</p>";
            echo "<p><b>Edad:</b> $age años</p>";
            echo "<p><b>Ciudad:</b> $city</p>";
            echo "<p><b>Cumpleaños:</b> $birthday</p>";
            echo "<p><b>Pasatiempos:</b> $hobby</p>";
        } else {
            echo "<p>No se han recibido datos.</p>";
        }
        ?>

        <button onclick="window.location.href='formulario.php'" class="btn">Volver a Ingresar</button>
    </div>
</body>
</html>
