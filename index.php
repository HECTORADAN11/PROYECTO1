<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Datos</title>
</head>
<body>
    <h1>Ingresa tus datos</h1>
    <form action="resultados.php" method="POST">
        <label>Nombre: <input type="text" name="Name" required></label><br>
        <label>Edad: <input type="number" name="Age" required></label><br>
        <label>Ciudad: <input type="text" name="City" required></label><br>
        <label>Fecha de nacimiento: <input type="date" name="Birthday" required></label><br>
        <label>Pasatiempos: <input type="text" name="Hobby" required></label><br>
        <input type="submit" value="Enviar">
    </form>
    <div id="popUpOverlay" style="display:none;"></div>
<div id="popUpBox" style="display:none;">
    <div id="box"></div>
</div>

</body>
</html>










