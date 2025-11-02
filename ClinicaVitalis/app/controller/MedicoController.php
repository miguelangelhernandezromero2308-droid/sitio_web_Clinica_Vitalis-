<?php
session_start(); // Inicia la sesión al principio del script

// La ruta a TurnoMedico.php es desde controller hasta model
require_once 'C:/xampp/htdocs/miguel/ClinicaVitalis/ClinicaVitalis/app/model/TurnoMedico.php';

// === LÓGICA DE SESIÓN DEL MÉDICO ===
// En un entorno real, el cod_usu del médico debe venir de la sesión después del login.
// Para pruebas, si no hay sesión, asignamos un ID de médico de ejemplo.
if (!isset($_SESSION['cod_usu'])) {
    // ESTO ES SOLO PARA PRUEBAS Y DESARROLLO.
    // EN PRODUCCIÓN, DEBERÍAS REDIRIGIR AL USUARIO A LA PÁGINA DE LOGIN.
    $_SESSION['cod_usu'] = 11; // ASUMIMOS que el usuario con cod_usu = 3 es un médico en tu DB
    // Verifica que este ID (ej. 3) realmente exista en tu tabla 'usuario'
    // con 'cod_rol' que corresponda a un médico, y que tenga turnos en la tabla 'turnos'.
}

$cod_med_logeado = $_SESSION['cod_usu'];

$turnoMedicoModel = new TurnoMedico();

// Obtener los datos para las tarjetas y la tabla
$proximaCita = $turnoMedicoModel->obtenerProximaCita($cod_med_logeado);
$totalCitasHoy = $turnoMedicoModel->getTotalCitasHoy($cod_med_logeado);
$todosLosTurnos = $turnoMedicoModel->obtenerTodosLosTurnos($cod_med_logeado);

// Las variables $proximaCita, $totalCitasHoy, $todosLosTurnos
// ahora estarán disponibles en la vista (menu_medico.php)
?>