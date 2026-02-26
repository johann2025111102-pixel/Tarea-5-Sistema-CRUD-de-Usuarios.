<?php

/*
* Funcion de Obtener Usuarios
*/
function obtener_usuarios() {
    try {
        // Importar las credenciales
        require 'database.php';

        // Consulta SQL
        $sql = "SELECT * FROM usuarios;";

        // Realizar la consulta
        $consulta = mysqli_query($db, $sql);

        return $consulta;
    } catch (\Throwable $th) {
        var_dump($th);
    }
}

/*
* Funcion de Insertar Usuario
*/
function insertar_usuario($datos) {
    try {
        require 'database.php';

        $sql = "INSERT INTO usuarios(nombre, apellido, email, telefono, direccion, ciudad, pais, fecha_nacimiento, genero)
                VALUES
                ('$datos[nombre]',
                 '$datos[apellido]',
                 '$datos[email]',
                 '$datos[telefono]',
                 '$datos[direccion]',
                 '$datos[ciudad]',
                 '$datos[pais]',
                 '$datos[fecha]',
                 '$datos[genero]');";

        $conexion = mysqli_query($db, $sql);

        if($conexion) {
            header('Location: index.php');
        }

    } catch (\Throwable $th) {
        var_dump($th);
    }
}

/*
* Funcion de Editar Usuario
*
function editar_usuario($datos) {

}
*/
function actualizar_usuario($datos) {

    try {
        require 'database.php';

        $sql = "UPDATE usuarios SET
                nombre = '$datos[nombre]',
                apellido = '$datos[apellido]',
                email = '$datos[email]',
                telefono = '$datos[telefono]',
                ciudad = '$datos[ciudad]'
                WHERE id = $datos[id]";

        $resultado = mysqli_query($db, $sql);

        if($resultado) {
            header("Location: index.php");
        } else {
            echo "Error al actualizar";
        }

    } catch (\Throwable $th) {
        var_dump($th);
    }

}
/*
* Funcion de Eliminar Usuario
*
function eliminar_usuario($id) {

}
*/