<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfilador</title>
    <link rel="stylesheet" href="normalize.css">
</head>
<body>

    <form action="" method="POST">
        <label>Introduce tu nombre:</label>
        <input type="text" class="form-control" name="nombre" placeholder="Nombre">

        <label>Introduce tu Apellido:</label>
        <input type="text" class="form-control" name="apellido" placeholder="Apellido">

        <label>Introduce tu edad:</label>
        <input type="number" class="form-control" name="edad" placeholder="13">

        
        <label>Introduce tu hobby:</label>
        <textarea name="hobby" id="" class="textarea" placeholder="Añade a algo que te guste"></textarea>

        <input type="submit" class="btn btn-primary" value="Enviar">
        <input type="reset" class="btn btn-secondary" value="Limpiar">
    </form>

    <hr>

</body>
</html>
<?php
$nombre= $_POST['nombre'];
$apellido= $_POST['apellido'];
$edad= $_POST['edad'];
$hobby= $_POST['hobby'];   

echo "<h1>Perfil de Usuario</h1>";
echo "<p>Nombre: $nombre</p>";
echo "<p>Apellido: $apellido</p>";
echo "<p>Edad: $edad</p>";
echo "<p>Hobby: $hobby</p>";

if ($edad >= 18 && $edad <= 25) {
    echo "<p>Perfil Principiante</p>";
} elseif ($edad > 25 && $edad <= 40) {
    echo "<p>Perfil Profesional.</p>";
}else{
    echo "<p>Eres menor de edad por lo tanto no trabajas.</p>";
}
?>