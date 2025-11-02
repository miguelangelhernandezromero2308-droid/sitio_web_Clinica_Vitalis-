<?php
// Ruta corregida: Si el modelo está en /app/model y funcion.php en /app/controller
require_once "C:/xampp/htdocs/miguel/ClinicaVitalis/ClinicaVitalis/app/controller/funcion.php";

class Turno {

    private static function generarCodigoTurno() {
        $conexion = conectarBD();
        $query = "SELECT MAX(cod_tur) AS max_cod FROM turnos WHERE cod_tur LIKE 'T%'";
        $resultado = $conexion->query($query);
        $fila = $resultado->fetch_assoc();
        $max_cod = $fila['max_cod'];

        if ($max_cod) {
            $numero = (int) substr($max_cod, 1);
            $numero++;
            $nuevo_cod = 'T' . str_pad($numero, 3, '0', STR_PAD_LEFT);
        } else {
            $nuevo_cod = 'T001';
        }
        $conexion->close();
        return $nuevo_cod;
    }

    // MODIFICADO: Ahora incluye datos del médico y un nuevo filtro para médico
    public static function listar($busqueda = null, $filtro_servicio = null, $filtro_usuario = null, $filtro_fecha = null, $filtro_medico = null) {
        $conexion = conectarBD();
        $turnos = [];
        $query = "SELECT t.cod_tur, t.fecha_tur, t.hora_tur,
                         s.nom_ser, u_paciente.nom_usu AS nom_paciente, u_paciente.ape_usu AS ape_paciente,
                         u_medico.nom_usu AS nom_medico, u_medico.ape_usu AS ape_medico,
                         t.cod_ser, t.cod_usu, t.cod_med
                  FROM turnos t
                  JOIN servicios s ON t.cod_ser = s.cod_ser
                  JOIN usuario u_paciente ON t.cod_usu = u_paciente.cod_usu
                  LEFT JOIN usuario u_medico ON t.cod_med = u_medico.cod_usu"; // LEFT JOIN para permitir turnos sin médico asignado

        $condiciones = [];
        $parametros = [];
        $tipos = "";

        if ($busqueda) {
            $condiciones[] = "(t.cod_tur LIKE ? OR s.nom_ser LIKE ? OR u_paciente.nom_usu LIKE ? OR u_paciente.ape_usu LIKE ? OR u_medico.nom_usu LIKE ? OR u_medico.ape_usu LIKE ?)";
            $parametros[] = "%" . $busqueda . "%";
            $parametros[] = "%" . $busqueda . "%";
            $parametros[] = "%" . $busqueda . "%";
            $parametros[] = "%" . $busqueda . "%";
            $parametros[] = "%" . $busqueda . "%";
            $parametros[] = "%" . $busqueda . "%";
            $tipos .= "ssssss";
        }
        if ($filtro_servicio) {
            $condiciones[] = "t.cod_ser = ?";
            $parametros[] = $filtro_servicio;
            $tipos .= "i";
        }
        if ($filtro_usuario) {
            $condiciones[] = "t.cod_usu = ?";
            $parametros[] = $filtro_usuario;
            $tipos .= "i";
        }
        if ($filtro_fecha) {
            $condiciones[] = "t.fecha_tur = ?";
            $parametros[] = $filtro_fecha;
            $tipos .= "s";
        }
        if ($filtro_medico) { // NUEVA CONDICIÓN PARA FILTRAR POR MÉDICO
            $condiciones[] = "t.cod_med = ?";
            $parametros[] = $filtro_medico;
            $tipos .= "i";
        }

        if (!empty($condiciones)) {
            $query .= " WHERE " . implode(" AND ", $condiciones);
        }

        $query .= " ORDER BY t.fecha_tur DESC, t.hora_tur ASC";

        $stmt = $conexion->prepare($query);

        if (!empty($parametros)) {
            $stmt->bind_param($tipos, ...$parametros);
        }

        $stmt->execute();
        $resultado = $stmt->get_result();

        while ($fila = $resultado->fetch_assoc()) {
            $turnos[] = $fila;
        }

        $stmt->close();
        $conexion->close();
        return $turnos;
    }

    // MODIFICADO: Ahora incluye datos del médico
    public static function obtenerPorId($cod_tur) {
        $conexion = conectarBD();
        $query = "SELECT t.cod_tur, t.fecha_tur, t.hora_tur, t.cod_ser, t.cod_usu, t.cod_med,
                         s.nom_ser, u_paciente.nom_usu AS nom_paciente, u_paciente.ape_usu AS ape_paciente,
                         u_medico.nom_usu AS nom_medico, u_medico.ape_usu AS ape_medico
                  FROM turnos t
                  JOIN servicios s ON t.cod_ser = s.cod_ser
                  JOIN usuario u_paciente ON t.cod_usu = u_paciente.cod_usu
                  LEFT JOIN usuario u_medico ON t.cod_med = u_medico.cod_usu
                  WHERE t.cod_tur = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("s", $cod_tur);
        $stmt->execute();
        $resultado = $stmt->get_result();
        $turno = $resultado->fetch_assoc();
        $stmt->close();
        $conexion->close();
        return $turno;
    }

    // MODIFICADO: Añade $cod_med como parámetro
    public static function agregar($cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur) {
        $conexion = conectarBD();

        $cod_tur = self::generarCodigoTurno();

        // Verificar si ya existe un turno para el mismo usuario, fecha y hora
        $queryVerificar = "SELECT COUNT(*) FROM turnos WHERE cod_usu = ? AND fecha_tur = ? AND hora_tur = ?";
        $stmtVerificar = $conexion->prepare($queryVerificar);
        $stmtVerificar->bind_param("iss", $cod_usu, $fecha_tur, $hora_tur);
        $stmtVerificar->execute();
        $stmtVerificar->bind_result($count);
        $stmtVerificar->fetch();
        $stmtVerificar->close();

        if ($count > 0) {
            $conexion->close();
            return false;
        }
        
        // Verificar si la fecha y hora ya están ocupadas por el médico
        if ($cod_med !== null) { // Solo verificar si se asigna un médico
            $queryVerificarMedico = "SELECT COUNT(*) FROM turnos WHERE cod_med = ? AND fecha_tur = ? AND hora_tur = ?";
            $stmtVerificarMedico = $conexion->prepare($queryVerificarMedico);
            $stmtVerificarMedico->bind_param("iss", $cod_med, $fecha_tur, $hora_tur);
            $stmtVerificarMedico->execute();
            $stmtVerificarMedico->bind_result($countMedico);
            $stmtVerificarMedico->fetch();
            $stmtVerificarMedico->close();

            if ($countMedico > 0) {
                $conexion->close();
                // Puedes cambiar este mensaje de error para que sea más específico
                return false; // El médico ya tiene un turno en esa fecha y hora
            }
        }


        $query = "INSERT INTO turnos (cod_tur, cod_ser, cod_usu, cod_med, fecha_tur, hora_tur) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($query);
        
        // Determinar el tipo para cod_med: "i" para INT, "s" si fuera string (no es el caso)
        // Y considerar si es NULL. Si cod_med es NULL, bind_param requiere 'null' o ajustar el tipo a 's' para string y pasar null,
        // o manejarlo con stmt->bind_param(..., null) directamente si MySQLi lo soporta para INT NULL.
        // La forma más robusta es pasar el tipo 'i' y asegurar que $cod_med sea int o null.
        if ($cod_med === null) {
             // Si $cod_med es null, MySQLi requiere que se pase un null, no una cadena vacía.
             // Puedes pasar una cadena "null" si bind_param es 's', pero para 'i' es más directo null.
             // Aquí asumimos que MySQLi puede manejar 'null' para un tipo 'i' cuando la columna es nullable.
             $stmt->bind_param("siiiss", $cod_tur, $cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur);
        } else {
             $stmt->bind_param("siiiss", $cod_tur, $cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur);
        }
       
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // MODIFICADO: Añade $cod_med como parámetro
    public static function editar($cod_tur, $cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur) {
        $conexion = conectarBD();

        // Verificar si la nueva combinación de usuario, fecha y hora ya existe en OTRO turno
        $queryVerificarUsuario = "SELECT COUNT(*) FROM turnos WHERE cod_usu = ? AND fecha_tur = ? AND hora_tur = ? AND cod_tur != ?";
        $stmtVerificarUsuario = $conexion->prepare($queryVerificarUsuario);
        $stmtVerificarUsuario->bind_param("isss", $cod_usu, $fecha_tur, $hora_tur, $cod_tur);
        $stmtVerificarUsuario->execute();
        $stmtVerificarUsuario->bind_result($countUsuario);
        $stmtVerificarUsuario->fetch();
        $stmtVerificarUsuario->close();
 
        if ($countUsuario > 0) {
            $conexion->close();
            return false; // La combinación de usuario, fecha y hora ya está en uso por otro turno de este usuario
        }

        // Verificar si la nueva combinación de médico, fecha y hora ya existe en OTRO turno
        if ($cod_med !== null) { // Solo verificar si se asigna un médico
            $queryVerificarMedico = "SELECT COUNT(*) FROM turnos WHERE cod_med = ? AND fecha_tur = ? AND hora_tur = ? AND cod_tur != ?";
            $stmtVerificarMedico = $conexion->prepare($queryVerificarMedico);
            $stmtVerificarMedico->bind_param("isss", $cod_med, $fecha_tur, $hora_tur, $cod_tur);
            $stmtVerificarMedico->execute();
            $stmtVerificarMedico->bind_result($countMedico);
            $stmtVerificarMedico->fetch();
            $stmtVerificarMedico->close();

            if ($countMedico > 0) {
                $conexion->close();
                return false; // El médico ya tiene un turno en esa fecha y hora para otro turno
            }
        }
        
        $query = "UPDATE turnos SET cod_ser = ?, cod_usu = ?, cod_med = ?, fecha_tur = ?, hora_tur = ? WHERE cod_tur = ?";
        $stmt = $conexion->prepare($query);
        
        // Para $cod_med, si es null, se debe pasar 'null' directamente a bind_param.
        // MySQLi es un poco quisquilloso con los nulls y los tipos. La forma más segura para nullables
        // es no incluirlos en bind_param si son NULL, o pasar una referencia a NULL.
        // O más simple, dejar el tipo 'i' y PHP/MySQLi suelen manejar bien el null para int.
        
        // Ajuste en el bind_param: se añade 'i' para $cod_med
        $stmt->bind_param("iiiiss", $cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur, $cod_tur); 
        
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    public static function eliminar($cod_tur) {
        $conexion = conectarBD();
        $query = "DELETE FROM turnos WHERE cod_tur = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("s", $cod_tur);
        $resultado = $stmt->execute();
        $stmt->close();
        $conexion->close();
        return $resultado;
    }

    // NUEVA FUNCIÓN: Para listar solo médicos
    public static function listarMedicos() {
        $conexion = conectarBD();
        $medicos = [];
        // Filtramos por cod_rol = 11 (Médico)
        $query = "SELECT cod_usu, nom_usu, ape_usu FROM usuario WHERE cod_rol = 11 ORDER BY nom_usu, ape_usu";
        $resultado = $conexion->query($query);

        while ($fila = $resultado->fetch_assoc()) {
            $medicos[] = $fila;
        }
        $conexion->close();
        return $medicos;
    }
}
?>