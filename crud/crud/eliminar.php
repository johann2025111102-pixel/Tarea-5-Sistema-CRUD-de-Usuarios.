<?php

require 'includes/database.php';

if(isset($_GET['id'])) {

    $id = $_GET['id'];

    $query = "DELETE FROM usuarios WHERE id = $id";

    $resultado = mysqli_query($db, $query);

    if($resultado) {
        header("Location: index.php");
    } else {
        echo "Error al eliminar";
    }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Eliminar Usuario</title>
<link rel="stylesheet" href="build/css/styles.css">
</head>
<body>

<nav>
<a href="index.php">Inicio</a>
</nav>

<div class="container">


</div>

</body>
</html>