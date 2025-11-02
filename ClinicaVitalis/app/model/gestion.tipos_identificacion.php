<?php
require_once "C:/xampp/htdocs/miguel/ClinicaVitalis/ClinicaVitalis/app/controller/funcion.php"; // Ajusta esta ruta si 'funcion.php' no está en la misma carpeta que el modelo

class TipoIdentificacion {

    public static function listar($busqueda = null) {
        $conexion = conectarBD();
        $tipos_identificacion = [];
        $query = "SELECT cod_tiid, sigla_tiid, nom_tiid FROM tipoidentificacion";
        $condiciones = [];
        $parametros = [];
        $tipos = "";

        if ($busqueda) {
            $condiciones[] = "(sigla_tiid LIKE ? OR nom_tiid LIKE ?)";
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
            $tipos_identificacion[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $tipos_identificacion;
    }

    public static function obtenerPorId($cod_tiid) {
        $conexion = conectarBD();
        $query = "SELECT cod_tiid, sigla_tiid, nom_tiid FROM tipoidentificacion WHERE cod_tiid = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("i", $cod_tiid);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $tipo_identificacion = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $tipo_identificacion;
    }

    public static function agregar($sigla_tiid, $nom_tiid) {
        $conexion = conectarBD();

        // Verificar si la sigla o el nombre ya existen
        $queryVerificar = "SELECT COUNT(*) FROM tipoidentificacion WHERE sigla_tiid = ? OR nom_tiid = ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        $stmtVerificar->bind_param("ss", $sigla_tiid, $nom_tiid);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            // Ya existe un tipo de identificación con esa sigla o nombre
            $conexion->close();
            return false;
        }

        $query = "INSERT INTO tipoidentificacion (sigla_tiid, nom_tiid) VALUES (?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ss", $sigla_tiid, $nom_tiid);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function editar($cod_tiid, $sigla_tiid, $nom_tiid) {
        $conexion = conectarBD();

        // Verificar si la nueva sigla o nombre ya existen y no pertenecen al tipo de identificación actual
        $queryVerificar = "SELECT COUNT(*) FROM tipoidentificacion WHERE (sigla_tiid = ? OR nom_tiid = ?) AND cod_tiid != ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        $stmtVerificar->bind_param("ssi", $sigla_tiid, $nom_tiid, $cod_tiid);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            // La sigla o el nombre ya están en uso por otro tipo de identificación
            $conexion->close();
            return false;
        }

        $query = "UPDATE tipoidentificacion SET sigla_tiid = ?, nom_tiid = ? WHERE cod_tiid = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ssi", $sigla_tiid, $nom_tiid, $cod_tiid);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function eliminar($cod_tiid) {
        $conexion = conectarBD();

        // Opcional: Verificar si el tipo de identificación está siendo usado en la tabla 'usuario'
        $queryVerificarUso = "SELECT COUNT(*) FROM usuario WHERE cod_tiid = ?";
        $stmtVerificarUso = $conexion->prepare($queryVerificarUso);
        $stmtVerificarUso->bind_param("i", $cod_tiid);
        $stmtVerificarUso->execute();
        $stmtVerificarUso->bind_result($countUsuarios);
        $stmtVerificarUso->fetch();
        $stmtVerificarUso->close();

        if ($countUsuarios > 0) {
            // No se puede eliminar el tipo de identificación porque está asociado a uno o más usuarios
            $conexion->close();
            return false;
        }

        $query = "DELETE FROM tipoidentificacion WHERE cod_tiid = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("i", $cod_tiid);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }
}
?>