<?php
require_once "C:/xampp/htdocs/miguel/ClinicaVitalis/ClinicaVitalis/app/controller/funcion.php"; // Ajusta esta ruta si 'funcion.php' no está en la misma carpeta que el modelo

class Servicio {

    public static function listar($busqueda = null) {
        $conexion = conectarBD();
        $servicios = [];
        $query = "SELECT cod_ser, nom_ser, des_ser, mod_ser FROM servicios";
        $condiciones = [];
        $parametros = [];
        $tipos = "";

        if ($busqueda) {
            $condiciones[] = "(nom_ser LIKE ? OR des_ser LIKE ?)";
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
            $servicios[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $servicios;
    }

    public static function obtenerPorId($cod_ser) {
        $conexion = conectarBD();
        $query = "SELECT cod_ser, nom_ser, des_ser, mod_ser FROM servicios WHERE cod_ser = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("i", $cod_ser);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $servicio = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $servicio;
    }

    public static function agregar($nom_ser, $des_ser, $mod_ser) {
        $conexion = conectarBD();

        // Verificar si el nombre de servicio ya existe
        $queryVerificar = "SELECT COUNT(*) FROM servicios WHERE nom_ser = ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        $stmtVerificar->bind_param("s", $nom_ser);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            // El servicio ya existe
            $conexion->close(); 
            return false;
        }

        $query = "INSERT INTO servicios (nom_ser, des_ser, mod_ser) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sss", $nom_ser, $des_ser, $mod_ser);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function editar($cod_ser, $nom_ser, $des_ser, $mod_ser) {
        $conexion = conectarBD();

        // Verificar si el nuevo nombre de servicio ya existe y no pertenece al servicio actual
        $queryVerificar = "SELECT COUNT(*) FROM servicios WHERE nom_ser = ? AND cod_ser != ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        $stmtVerificar->bind_param("si", $nom_ser, $cod_ser);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            // El nombre de servicio ya está en uso por otro servicio
            $conexion->close();
            return false;
        }

        $query = "UPDATE servicios SET nom_ser = ?, des_ser = ?, mod_ser = ? WHERE cod_ser = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sssi", $nom_ser, $des_ser, $mod_ser, $cod_ser);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function eliminar($cod_ser) {
        $conexion = conectarBD();

        // Opcional: Verificar si el servicio está siendo usado en otras tablas (ej. citas, etc.)
        // Esto evitaría un error de clave foránea si tienes una restricción en la DB.
        // Por ejemplo, si un servicio está asociado a citas:
        /*
        $queryVerificarUso = "SELECT COUNT(*) FROM citas WHERE cod_ser = ?";
        $stmtVerificarUso = $conexion->prepare($queryVerificarUso);
        $stmtVerificarUso->bind_param("i", $cod_ser);
        $stmtVerificarUso->execute();
        $stmtVerificarUso->bind_result($countUsos);
        $stmtVerificarUso->fetch();
        $stmtVerificarUso->close();

        if ($countUsos > 0) {
            $conexion->close();
            return false; // No se puede eliminar porque está en uso
        }
        */

        $query = "DELETE FROM servicios WHERE cod_ser = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("i", $cod_ser);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }
}
?>