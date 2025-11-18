<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="index.css">
    <title>Envio a BD</title>
</head>
<body>
    <h1>Formulario de Ingreso a la Cuenca.</h1>
    <form action="conexiondb.php" method="POST">
        <label>Introduce tu nombre:</label>
        <input type="text" class="form-control" name="nombre" placeholder="Juan" required> 

        <label>Introduce tu Apellido:</label>
        <input type="text" class="form-control" name="apellido" placeholder="Funalito" required>

        <label>Introduce tu edad:</label>
        <input type="number" class="form-control" name="edad" placeholder="13" required>

        
        <label>Introduce tu hobby:</label>
        <textarea name="hobby" id="" class="textarea" placeholder="Añade a algo que te guste" required></textarea>

        <input type="submit" class="btn btn-primary" value="Enviar">
        <input type="reset" class="btn btn-secondary" value="Limpiar">
    </form>

    <hr>

</body>
</html>
