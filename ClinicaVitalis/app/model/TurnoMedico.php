<?php

// Ruta para incluir tu función conectarBD().
// Basado en tu última ruta de la vista, si la vista es app/view/menu_medico.php
// y el controlador es app/controller/MedicoController.php
// y tu función conectarBD() está en app/controller/funcion.php,
// entonces desde app/model/TurnoMedico.php, la ruta correcta sería:
// ../controller/funcion.php (sube a app/, luego entra en controller/)
require_once "C:/xampp/htdocs/miguel/ClinicaVitalis/ClinicaVitalis/app/controller/funcion.php";

class TurnoMedico {
    private $conn;

    public function __construct() {
        $this->conn = conectarBD(); // Llama a tu función global para obtener la conexión MySQLi
        if (!$this->conn) {
            error_log("Error: No se pudo establecer la conexión a la base de datos MySQLi en TurnoMedico.");
            // En un entorno de producción, aquí podrías redirigir o mostrar un error amigable.
            // Para depuración, 'die' es útil.
            die("Error interno del servidor. Por favor, inténtelo más tarde.");
        }
    }

    /**
     * Obtiene la próxima cita para un médico específico.
     * Ya parece estar funcionando, pero la revisamos para consistencia MySQLi.
     * @param int $cod_med El ID del médico (cod_usu en tu tabla usuario).
     * @return object|null La próxima cita o null si no hay.
     */
    public function obtenerProximaCita($cod_med) {
        try {
            $currentDateTime = date('Y-m-d H:i:s'); // Fecha y hora actual

            $sql = "SELECT
                        t.cod_tur,
                        t.fecha_tur,
                        t.hora_tur,
                        p.nom_usu AS nombre_paciente,
                        p.ape_usu AS apellido_paciente,
                        s.nom_ser AS nombre_servicio
                    FROM
                        turnos t
                    JOIN
                        usuario p ON t.cod_usu = p.cod_usu
                    JOIN
                        servicios s ON t.cod_ser = s.cod_ser
                    WHERE
                        t.cod_med = ?
                        AND CONCAT(t.fecha_tur, ' ', t.hora_tur) >= ?
                    ORDER BY
                        t.fecha_tur ASC, t.hora_tur ASC
                    LIMIT 1";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar la consulta obtenerProximaCita: " . $this->conn->error);
                return null;
            }

            $stmt->bind_param("is", $cod_med, $currentDateTime); // 'i' para int, 's' para string
            $stmt->execute();
            $result = $stmt->get_result();
            $proximaCita = $result->fetch_object();
            $stmt->close();
            return $proximaCita;

        } catch (Exception $e) {
            error_log("Excepción en obtenerProximaCita: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtiene el total de citas para el día actual de un médico específico.
     * Esta función es la que probablemente no está devolviendo 0.
     * @param int $cod_med El ID del médico.
     * @return int El número total de citas para hoy.
     */
    public function getTotalCitasHoy($cod_med) {
        try {
            $today = date('Y-m-d'); // Fecha actual en formato 'YYYY-MM-DD'

            $sql = "SELECT COUNT(*) AS total_citas
                    FROM turnos
                    WHERE cod_med = ? AND fecha_tur = ?";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar la consulta getTotalCitasHoy: " . $this->conn->error);
                return 0;
            }

            $stmt->bind_param("is", $cod_med, $today); // 'i' para int, 's' para string (fecha)
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_object();
            $stmt->close();

            return $row ? $row->total_citas : 0;

        } catch (Exception $e) {
            error_log("Excepción en getTotalCitasHoy: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtiene todos los turnos de un médico específico.
     * Esta función es la que probablemente no está devolviendo la lista completa.
     * @param int $cod_med El ID del médico.
     * @return array Un array de objetos con todos los turnos del médico.
     */
    public function obtenerTodosLosTurnos($cod_med) {
        try {
            $sql = "SELECT
                        t.cod_tur,
                        t.fecha_tur,
                        t.hora_tur,
                        p.nom_usu AS nombre_paciente,
                        p.ape_usu AS apellido_paciente,
                        s.nom_ser AS nombre_servicio
                    FROM
                        turnos t
                    JOIN
                        usuario p ON t.cod_usu = p.cod_usu
                    JOIN
                        servicios s ON t.cod_ser = s.cod_ser
                    WHERE
                        t.cod_med = ?
                    ORDER BY
                        t.fecha_tur DESC, t.hora_tur DESC";

            $stmt = $this->conn->prepare($sql);
            if ($stmt === false) {
                error_log("Error al preparar la consulta obtenerTodosLosTurnos: " . $this->conn->error);
                return [];
            }

            $stmt->bind_param("i", $cod_med); // 'i' para int
            $stmt->execute();
            $result = $stmt->get_result();

            $todosLosTurnos = [];
            while ($row = $result->fetch_object()) {
                $todosLosTurnos[] = $row;
            }
            $stmt->close();
            return $todosLosTurnos;

        } catch (Exception $e) {
            error_log("Excepción en obtenerTodosLosTurnos: " . $e->getMessage());
            return [];
        }
    }
}
?>