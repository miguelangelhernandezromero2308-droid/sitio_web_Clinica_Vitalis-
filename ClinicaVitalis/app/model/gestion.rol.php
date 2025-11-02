<?php
require_once "C:/xampp/htdocs/miguel/ClinicaVitalis/ClinicaVitalis/app/controller/funcion.php"; // Ajusta esta ruta si 'funcion.php' no está en la misma carpeta que el modelo

class Rol {

    public static function listar($busqueda = null) {
        $conexion = conectarBD();
        $roles = [];
        $query = "SELECT cod_rol, nom_rol, des_rol FROM rol";
        $condiciones = [];
        $parametros = [];
        $tipos = "";

        if ($busqueda) {
            $condiciones[] = "(nom_rol LIKE ? OR des_rol LIKE ?)";
            $parametros[] = "%" . $busqueda . "%";
            $parametros[] = "%" . $busqueda . "%";
            $tipos .= "ss";
        }

        if (!empty($condiciones)) {
            $query .= " WHERE " . implode(" AND ", $condiciones);
        }

        $stmt = $conexion->prepare($query);

        if (!empty($parametros)) {
            $stmt->bind_param($tipos, ...$parametros);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($fila = $resultado->fetch_assoc()) {
            $roles[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $roles;
    }

    public static function obtenerPorId($cod_rol) {
        $conexion = conectarBD();
        $query = "SELECT cod_rol, nom_rol, des_rol FROM rol WHERE cod_rol = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("i", $cod_rol);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $rol = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $rol;
    }

    public static function agregar($nom_rol, $des_rol) {
        $conexion = conectarBD();

        // Verificar si el nombre de rol ya existe
        $queryVerificar = "SELECT COUNT(*) FROM rol WHERE nom_rol = ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        $stmtVerificar->bind_param("s", $nom_rol);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            // El rol ya existe
            $conexion->close();
            return false;
        }

        $query = "INSERT INTO rol (nom_rol, des_rol) VALUES (?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ss", $nom_rol, $des_rol);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function editar($cod_rol, $nom_rol, $des_rol) {
        $conexion = conectarBD();

        // Verificar si el nuevo nombre de rol ya existe y no pertenece al rol actual
        $queryVerificar = "SELECT COUNT(*) FROM rol WHERE nom_rol = ? AND cod_rol != ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        $stmtVerificar->bind_param("si", $nom_rol, $cod_rol);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            // El nombre de rol ya está en uso por otro rol
            $conexion->close();
            return false;
        }

        $query = "UPDATE rol SET nom_rol = ?, des_rol = ? WHERE cod_rol = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ssi", $nom_rol, $des_rol, $cod_rol);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function eliminar($cod_rol) {
        $conexion = conectarBD();

        // Opcional: Verificar si el rol está siendo usado en la tabla 'usuario' antes de eliminar
        // Esto evitaría un error de clave foránea si tienes una restricción en la DB.
        $queryVerificarUso = "SELECT COUNT(*) FROM usuario WHERE cod_rol = ?";
        $stmtVerificarUso = $conexion->prepare($queryVerificarUso);
        $stmtVerificarUso->bind_param("i", $cod_rol);
        $stmtVerificarUso->execute();
        $stmtVerificarUso->bind_result($countUsuarios);
        $stmtVerificarUso->fetch();
        $stmtVerificarUso->close();

        if ($countUsuarios > 0) {
            // No se puede eliminar el rol porque está asociado a uno o más usuarios
            $conexion->close();
            return false;
        }


        $query = "DELETE FROM rol WHERE cod_rol = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("i", $cod_rol);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }
}
?>