<?php
#Haciendo la conexion a la base de datos.
#Pasando los parametros de conexion.
$root = "localhost";
$user= "root";
$pass= "";
$db= "cuencaplataprueba";

#Verificando si es posible entablar una conexion.
if ($conexion = mysqli_connect($root, $user, $pass, $db)) {
    echo "<p>Conexion exitosa a la base de datos</p>";
} else {
    echo "<p>No se pudo conectar a la base de datos</p>";
    echo "<br>";
    echo "Error de conexion: " . mysqli_connect_error();
    exit;

}

#Agregando datos a la base de datos.
$nombre= $_POST['nombre'];
$apellido= $_POST['apellido'];
$edad= $_POST['edad'];
$hobby= $_POST['hobby'];

/* Verificando que las variables tengan datos */
if (empty($nombre) || empty($apellido) || empty($edad) || empty($hobby)) {
    echo "<h2>Por favor, complete todos los campos del formulario.</h2>";
    $resultado = FALSE;
    exit;
}else{
    $resultado = TRUE;
}
/*Despues del IF, si se cargaron los datos, se procede a decir en resultado si es true o false */
if ($resultado === TRUE){
    $insertar = "INSERT INTO usuarios (nombre, apellido, edad, hobby) VALUES ('$nombre', '$apellido', '$edad', '$hobby')";
    echo "<h2>Datos insertados correctamente</h2>";
} else {
    echo "<h2>Error al insertar los datos</h2>";
}
#Cerrando la conexion a la base de datos.
mysqli_close($conexion);
echo "<a href='index.php' style='width: 100%; text-align:center; background-color: #01801eff; color: white; padding: 10px 15px; border: none; border-radius: 3px; cursor: pointer; text-decoration: none; margin-bottom: 10px;'>Volver al formulario</a>";
echo "<hr>";
?>