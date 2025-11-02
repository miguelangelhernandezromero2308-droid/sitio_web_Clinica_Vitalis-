<?php
require_once "../controller/funcion.php";
 
class Usuario {

    // Función para registrar usuario
    public static function registrar($nombre, $apellido, $numId, $tipoId, $correo, $telefono, $direccion, $fecha, $rol, $estado, $clave) {
        $conexion = conectarBD();
        $sql = "INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cod_tiid, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, cod_est, con_usu)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("ssssssssiis", $nombre, $apellido, $numId, $tipoId, $correo, $telefono, $direccion, $fecha, $rol, $estado, $clave);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function verificarCorreo($correo) {
        $conexion = conectarBD();
        $sql = "SELECT * FROM usuario WHERE Cor_usu = ?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $usuario;
    }
}
?>
                       