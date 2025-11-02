<?php
require_once "C:/xampp/htdocs/miguel/ClinicaVitalis/ClinicaVitalis/app/controller/funcion.php";

class Usuario {

    public static function agregar($nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, $rolCodigo, $contrasena, $tipoId, $estadoCodigo) {
    $conexion = conectarBD();
    $sql = "INSERT INTO usuario (nom_usu, ape_usu, numId_usu, cor_usu, tel_usu, dir_usu, fechaNa_usu, cod_rol, con_usu, cod_tiid, cod_est)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sssssssssis", $nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, $rolCodigo, $contrasena, $tipoId, $estadoCodigo);
    $resultado = $stmt->execute();
    $stmt->close();
    $conexion->close();
    return $resultado;
}

    public static function verificarExistencia($numId, $correo) {
        $conexion = conectarBD();
        $stmt = $conexion->prepare("SELECT cod_usu FROM usuario WHERE numId_usu = ? OR cor_usu = ?");
        $stmt->bind_param("ss", $numId, $correo);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $existe = $resultado->num_rows > 0;
        $stmt->close();
        $conexion->close();
        return $existe;
    }

        public static function listar($busqueda = null, $roles = []) {
        $conexion = conectarBD();
        $sql = "SELECT
                    usu.cod_usu,
                    usu.nom_usu,
                    usu.ape_usu,
                    usu.numId_usu,
                    tiid.nom_tiid AS nom_tipo_identificacion,
                    usu.cor_usu,
                    usu.tel_usu,
                    usu.dir_usu,
                    usu.fechaNa_usu,
                    rol.nom_rol,
                    est.nom_est
                FROM
                    usuario usu
                INNER JOIN
                    rol ON usu.cod_rol = rol.cod_rol
                INNER JOIN
                    estado est ON usu.cod_est = est.cod_est
                LEFT JOIN
                    tipoidentificacion tiid ON usu.cod_tiid = tiid.cod_tiid
                WHERE 1 = 1"; // Condición base que siempre es verdadera

        // Añadir condición de búsqueda si hay un término de búsqueda
        if ($busqueda) {
            $busqueda = $conexion->real_escape_string($busqueda);
            $sql .= " AND (usu.nom_usu LIKE '%$busqueda%' OR 
                             usu.ape_usu LIKE '%$busqueda%' OR 
                             usu.numId_usu LIKE '%$busqueda%' OR 
                             usu.cor_usu LIKE '%$busqueda%')";
        }

        // Añadir condición de filtro por roles si hay roles seleccionados
        if (!empty($roles)) {
            $roles_escapados = array_map(function($rol_id) use ($conexion) {
                return intval($rol_id); // Asegurarse de que sean enteros
            }, $roles);
            $roles_string = implode(',', $roles_escapados);
            $sql .= " AND usu.cod_rol IN ($roles_string)";
        }

        $sql .= " ORDER BY usu.nom_usu ASC;";

        $resultado = $conexion->query($sql);
        $usuarios = [];
        if ($resultado->num_rows > 0) {
            while ($fila = $resultado->fetch_assoc()) {
                $usuarios[] = $fila;
            }
        }
        $conexion->close();
        return $usuarios;
    }

    public static function obtenerPorId($id) {
    $conexion = conectarBD();
    $stmt = $conexion->prepare("SELECT
                                    u.cod_usu,
                                    u.nom_usu,
                                    u.ape_usu,
                                    u.numId_usu,
                                    u.cod_tiid,
                                    ti.nom_tiid AS nom_tipo_identificacion,
                                    u.cor_usu,
                                    u.tel_usu,
                                    u.dir_usu,
                                    u.fechaNa_usu,
                                    u.cod_rol, 
                                    r.nom_rol,
                                    u.cod_est,
                                    es.nom_est AS nom_estado,
                                    u.con_usu
                                FROM usuario u
                                LEFT JOIN tipoidentificacion ti ON u.cod_tiid = ti.cod_tiid
                                LEFT JOIN rol r ON u.cod_rol = r.cod_rol
                                LEFT JOIN estado es ON u.cod_est = es.cod_est
                                WHERE u.cod_usu = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuario = $resultado->fetch_assoc();
    $stmt->close();
    $conexion->close();
    return $usuario;
}

    public static function editar($id, $nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, $rolCodigo, $contrasena, $tipoId, $estadoCodigo) {
    $conexion = conectarBD();
    $sql = "UPDATE usuario
            SET nom_usu = ?,
                ape_usu = ?,
                numId_usu = ?,
                cor_usu = ?,
                tel_usu = ?,
                dir_usu = ?,
                fechaNa_usu = ?,
                cod_rol = ?,
                con_usu = ?,
                cod_tiid = ?,
                cod_est = ?
            WHERE cod_usu = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ssssssssssii", $nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, $rolCodigo, $contrasena, $tipoId, $estadoCodigo, $id);
    $resultado = $stmt->execute();
    $stmt->close();
    $conexion->close();
    return $resultado;
}
    public static function eliminar($id) {
        $conexion = conectarBD();
        $stmt = $conexion->prepare("DELETE FROM usuario WHERE cod_usu = ?");
        $stmt->bind_param("i", $id);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }
}

?>