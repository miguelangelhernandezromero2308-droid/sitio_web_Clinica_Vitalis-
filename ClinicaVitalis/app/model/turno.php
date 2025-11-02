<?php
// C:/xampp/htdocs/miguel/ClinicaVitalis/app/model/Turno.php

// Ruta para incluir tu función conectarBD().
// Usamos __DIR__ para una ruta relativa robusta, asumiendo que 'funcion.php' está en app/controller.
require_once "C:/xampp/htdocs/miguel/ClinicaVitalis/ClinicaVitalis/app/controller/funcion.php";
 
class Turno {
    /**
     * Genera un código de turno único de 4 caracteres.
     * Intenta 10 veces para asegurar unicidad.
     * @param mysqli $conn La conexión a la base de datos.
     * @return string|false Un código de turno único o false si no se pudo generar.
     */
    private static function generarCodTurUnico($conn) {
        $maxAttempts = 10;
        for ($i = 0; $i < $maxAttempts; $i++) {
            $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            $randomString = '';
            for ($j = 0; $j < 4; $j++) {
                $randomString .= $characters[rand(0, strlen($characters) - 1)];
            }
            $cod_tur_candidato = $randomString;

            // Verificar si el código ya existe en la base de datos
            $stmt = $conn->prepare("SELECT cod_tur FROM turnos WHERE cod_tur = ?");
            if ($stmt === false) {
                error_log("Error al preparar la verificación de cod_tur: " . $conn->error);
                return false;
            }
            $stmt->bind_param("s", $cod_tur_candidato);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows === 0) {
                $stmt->close();
                return $cod_tur_candidato; // Es único, lo devolvemos
            }
            $stmt->close();
        }
        error_log("No se pudo generar un cod_tur único después de $maxAttempts intentos.");
        return false;
    }

    /**
     * Verifica la disponibilidad del médico para una fecha y hora específicas.
     * @param mysqli $conn La conexión a la base de datos.
     * @param int|null $cod_med El código del médico.
     * @param string $fecha_tur La fecha del turno.
     * @param string $hora_tur La hora del turno.
     * @param string|null $cod_tur_excluir Código de turno a excluir (para actualizaciones).
     * @return bool True si el médico está disponible, false en caso contrario.
     */
    private static function verificarDisponibilidadMedico($conn, $cod_med, $fecha_tur, $hora_tur, $cod_tur_excluir = null) {
        if ($cod_med === null) {
            // Si no hay médico asignado, se considera disponible (o tu lógica de negocio aquí)
            return true;
        }

        $sql = "SELECT COUNT(*) FROM turnos WHERE cod_med = ? AND fecha_tur = ? AND hora_tur = ?";
        
        // Si estamos actualizando un turno, debemos excluirlo de la verificación
        if ($cod_tur_excluir !== null) {
            $sql .= " AND cod_tur != ?";
        }

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar la verificación de disponibilidad: " . $conn->error);
            return false;
        }

        if ($cod_tur_excluir !== null) {
            // El orden de los tipos y los parámetros debe ser exacto
            $stmt->bind_param("isss", $cod_med, $fecha_tur, $hora_tur, $cod_tur_excluir);
        } else {
            // El orden de los tipos y los parámetros debe ser exacto
            $stmt->bind_param("iss", $cod_med, $fecha_tur, $hora_tur);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_row();
        
        $stmt->close();
        // Si el contador es 0, significa que el horario está libre para ese médico.
        return $row[0] == 0; 
    }

    // Método para agregar un nuevo turno
    public static function agregar($cod_ser, $cod_usu, $fecha_tur, $hora_tur, $cod_med) {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión al agregar turno.");
            return false;
        }

        // 1. Verificar disponibilidad del médico antes de intentar agregar
        if (!self::verificarDisponibilidadMedico($conn, $cod_med, $fecha_tur, $hora_tur)) {
            error_log("Intento de agregar turno: El médico ya tiene un turno en esta fecha y hora. Fecha: $fecha_tur, Hora: $hora_tur, Médico: " . ($cod_med ?? 'N/A'));
            $conn->close();
            return false; // El médico no está disponible
        }

        // 2. Generar un nuevo cod_tur único
        $cod_tur = self::generarCodTurUnico($conn);
        if ($cod_tur === false) {
            error_log("Falló la generación de cod_tur único.");
            $conn->close();
            return false;
        }
        
        $sql = "INSERT INTO turnos (cod_tur, cod_ser, cod_usu, fecha_tur, hora_tur, cod_med) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar agregar turno: " . $conn->error);
            $conn->close();
            return false;
        }
        
        // CORRECCIÓN: La cadena de tipos debe coincidir con los parámetros.
        // Asumiendo que cod_ser, cod_usu, fecha_tur, hora_tur y cod_med son VARCHAR.
        // Si cod_med es INT, cámbialo.
        $stmt->bind_param("sssiss", $cod_tur, $cod_ser, $cod_usu, $fecha_tur, $hora_tur, $cod_med);
        // La cadena de tipos correcta debería ser: "ssissi" si todos los codigos son INT
        // Si tu columna 'cod_ser' y 'cod_usu' son VARCHAR, la cadena 'sssiss' estaría bien.
        // A la base de datos se le pasa: (s)cod_tur, (s)cod_ser, (s)cod_usu, (i)fecha_tur, (s)hora_tur, (s)cod_med
        // Es un error. La fecha debe ser 's'.
        
        $stmt->bind_param("sssssi", $cod_tur, $cod_ser, $cod_usu, $fecha_tur, $hora_tur, $cod_med);


        $result = $stmt->execute();
        
        if (!$result) {
            error_log("Error al ejecutar agregar turno: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return $result;
    }

    // Método para listar los turnos de un paciente específico, con filtros y nombre de servicio/médico
    public static function listar($busqueda = null, $filtro_servicio = null, $cod_usu_paciente = null, $filtro_fecha = null) {
        $conn = conectarBD(); // Obtener la conexión a la base de datos
        if (!$conn) {
            error_log("Error de conexión a la base de datos en Turno::listar");
            return [];
        }

        $sql = "SELECT t.*, s.nom_ser, 
                         COALESCE(u_med.nom_usu, 'No Asignado') AS nom_med, 
                         COALESCE(u_med.ape_usu, '') AS ape_med
                 FROM turnos t
                 INNER JOIN servicios s ON t.cod_ser = s.cod_ser
                 LEFT JOIN usuario u_med ON t.cod_med = u_med.cod_usu
                 WHERE t.cod_usu = ? "; // Filtrar por el paciente logueado

        $params = [$cod_usu_paciente];
        $types = "s"; // 's' para string (cod_usu_paciente es VARCHAR, como los 'cod_usu' en tu DB)

        if ($busqueda) {
            $sql .= " AND (t.cod_tur LIKE ? OR s.nom_ser LIKE ?) ";
            $params[] = "%" . $busqueda . "%";
            $params[] = "%" . $busqueda . "%";
            $types .= "ss";
        }

        if ($filtro_servicio) {
            $sql .= " AND t.cod_ser = ? ";
            $params[] = $filtro_servicio;
            $types .= "s"; // Asumiendo cod_ser es VARCHAR en la DB
        }

        if ($filtro_fecha) {
            $sql .= " AND t.fecha_tur = ? ";
            $params[] = $filtro_fecha;
            $types .= "s";
        }
        
        $sql .= " ORDER BY t.fecha_tur DESC, t.hora_tur ASC";

        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar la consulta listar turnos: " . $conn->error);
            $conn->close();
            return [];
        }

        // Enlazar parámetros dinámicamente
        if (!empty($params)) {
            // Usar el operador de expansión (...) para pasar los elementos del array como argumentos individuales
            $stmt->bind_param($types, ...$params);
        }
        
        $stmt->execute();
        $result = $stmt->get_result();
        $turnos = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();
        $conn->close();
        return $turnos;
    }

    // Método para obtener un turno por su ID
    public static function obtenerPorId($cod_tur) {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión al obtener turno por ID.");
            return null;
        }

        $sql = "SELECT t.*, s.nom_ser, 
                         COALESCE(u_med.nom_usu, 'No Asignado') AS nom_med, 
                         COALESCE(u_med.ape_usu, '') AS ape_med
                 FROM turnos t
                 INNER JOIN servicios s ON t.cod_ser = s.cod_ser
                 LEFT JOIN usuario u_med ON t.cod_med = u_med.cod_usu
                 WHERE t.cod_tur = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar obtener turno por ID: " . $conn->error);
            $conn->close();
            return null;
        }
        $stmt->bind_param("s", $cod_tur);
        $stmt->execute();
        $result = $stmt->get_result();
        $turno = $result->fetch_assoc();

        $stmt->close();
        $conn->close();
        return $turno;
    }

    // Método para actualizar un turno existente
    public static function actualizar($cod_tur, $cod_ser, $fecha_tur, $hora_tur, $cod_med) {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión al actualizar turno.");
            return false;
        }

        // 1. Verificar disponibilidad del médico antes de actualizar, excluyendo el turno actual
        if (!self::verificarDisponibilidadMedico($conn, $cod_med, $fecha_tur, $hora_tur, $cod_tur)) {
            error_log("Intento de actualizar turno: El médico ya tiene un turno en esta fecha y hora. Fecha: $fecha_tur, Hora: $hora_tur, Médico: " . ($cod_med ?? 'N/A') . ", Turno excluido: $cod_tur");
            $conn->close();
            return false; // El médico no está disponible
        }

        $sql = "UPDATE turnos SET cod_ser = ?, fecha_tur = ?, hora_tur = ?, cod_med = ? WHERE cod_tur = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar actualizar turno: " . $conn->error);
            $conn->close();
            return false;
        }
        
        // CORRECCIÓN: La cadena de tipos para actualizar debe ser "sssis"
        $stmt->bind_param("sssis", $cod_ser, $fecha_tur, $hora_tur, $cod_med, $cod_tur);
        $result = $stmt->execute();

        if (!$result) {
            error_log("Error al ejecutar actualizar turno: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return $result;
    }

    // Método para eliminar un turno
    public static function eliminar($cod_tur) {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión al eliminar turno.");
            return false;
        }

        $sql = "DELETE FROM turnos WHERE cod_tur = ?";
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            error_log("Error al preparar eliminar turno: " . $conn->error);
            $conn->close();
            return false;
        }
        $stmt->bind_param("s", $cod_tur);
        $result = $stmt->execute();

        if (!$result) {
            error_log("Error al ejecutar eliminar turno: " . $stmt->error);
        }

        $stmt->close();
        $conn->close();
        return $result;
    }

    // Nuevo método para listar todos los usuarios que son médicos
    public static function listarMedicos() {
        $conn = conectarBD();
        if (!$conn) {
            error_log("Error de conexión a la base de datos en Turno::listarMedicos");
            return [];
        }
        // Asumiendo que 'cod_rol = 11' es para médicos. Verifica que este rol ID sea correcto en tu DB.
        $sql = "SELECT cod_usu, nom_usu, ape_usu FROM usuario WHERE cod_rol = 11 ORDER BY ape_usu, nom_usu";
        $result = $conn->query($sql);
        
        if (!$result) {
            error_log("Error al listar médicos: " . $conn->error);
            $conn->close();
            return [];
        }

        $medicos = $result->fetch_all(MYSQLI_ASSOC);

        $conn->close();
        return $medicos;
    }
}
?>