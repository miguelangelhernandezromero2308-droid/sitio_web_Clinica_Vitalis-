<?php
require_once "../controller/funcion.php";

class Autenticacion {

    public static function obtenerUsuarioPorCorreo($correo) {
        $conexion = conectarBD();
        $sql = "SELECT * FROM usuario WHERE cor_usu = ?"; 
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("s", $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $usuario = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $usuario;
    }
 
    public static function iniciarSesion($correo, $contraseña) {
        $usuario = self::obtenerUsuarioPorCorreo($correo);
        if ($usuario && $contraseña === $usuario['con_usu']) {
            return $usuario;
        } else {
            return false;
        }
    }
}
?>

