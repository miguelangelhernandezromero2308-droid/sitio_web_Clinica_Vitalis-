<?php
/**
 * Establece una conexión a la base de datos MySQL.
 *
 * Esta función configura los parámetros de conexión (servidor, usuario, clave, base de datos)
 * y utiliza la extensión MySQLi para intentar conectar.
 *
 * @return mysqli Retorna un objeto mysqli que representa la conexión si es exitosa.
 * En caso de fallo, detiene la ejecución del script mostrando el error.
 */
function conectarBD() {
    // Datos de conexión a la base de datos
    $host = "localhost";     // Dirección del servidor de la base de datos
    $usuario = "root";        // Nombre de usuario para acceder a la base de datos
    $contrasena = "";        // Contraseña del usuario de la base de datos
    $baseDatos = "clinica_vitalis"; // Nombre de la base de datos a la que se quiere conectar

    // Crea un nuevo objeto mysqli para establecer la conexión
    $conn = new mysqli($host, $usuario, $contrasena, $baseDatos);

    // Verifica si hubo un error en la conexión
    if ($conn->connect_error) {
        // Si la conexión falla, se detiene la ejecución del script y se muestra un mensaje de error
        die("Conexión a la base de datos fallida: " . $conn->connect_error);
    }

    // Si la conexión fue exitosa, se retorna el objeto de conexión
    return $conn;
}
?> 