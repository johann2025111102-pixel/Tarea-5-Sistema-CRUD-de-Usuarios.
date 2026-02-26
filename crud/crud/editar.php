<?php

require 'includes/database.php';
require 'includes/funciones.php';

$id = $_GET['id'];

$query = "SELECT * FROM usuarios WHERE id = $id";
$resultado = mysqli_query($db, $query);

$usuario = mysqli_fetch_assoc($resultado);

if($_SERVER['REQUEST_METHOD'] === 'POST') {

    $datos = [
        "id" => $_POST['id'],
        "nombre" => $_POST['nombre'],
        "apellido" => $_POST['apellido'],
        "email" => $_POST['email'],
        "telefono" => $_POST['telefono'],
        "ciudad" => $_POST['ciudad']
    ];

    actualizar_usuario($datos);
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Editar Usuario</title>
<link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<h1>Editar Usuario</h1>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

<label>Nombre:</label>
<input type="text" name="nombre" value="<?php echo $usuario['nombre']; ?>">

<label>Apellido:</label>
<input type="text" name="apellido" value="<?php echo $usuario['apellido']; ?>">

<label>Email:</label>
<input type="email" name="email" value="<?php echo $usuario['email']; ?>">

<label>Telefono:</label>
<input type="text" name="telefono" value="<?php echo $usuario['telefono']; ?>">

<label>Ciudad:</label>
<input type="text" name="ciudad" value="<?php echo $usuario['ciudad']; ?>">

<button type="submit">Actualizar</button>

</form>

</body>
</html>