<?php
session_start();

// Incluir el modelo de turnos para pacientes
require_once "../model/Turno.php"; 

// Incluir la función de conexión a la base de datos.
require_once __DIR__ . "/funcion.php";

// Asegurarse de que el usuario está logueado y obtener su ID
if (!isset($_SESSION['cod_usu'])) {
    header("Location: ../../index.php?error=no_logueado");
    exit();
} 
$cod_usu_paciente = $_SESSION['cod_usu'];

if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];

    switch ($accion) {
        case 'agregar':
            $cod_ser = $_POST['cod_ser'];
            // El input type="date" ya envía el formato YYYY-MM-DD
            $fecha_tur = $_POST['fecha_tur'];
            $hora_tur = $_POST['hora_tur'];
            $cod_med = isset($_POST['cod_med']) && $_POST['cod_med'] !== '' ? (int)$_POST['cod_med'] : null; 

            if (Turno::agregar($cod_ser, $cod_usu_paciente, $fecha_tur, $hora_tur, $cod_med)) {
                header("Location: ../view/menus/paciente_turnos.php?mensaje=Turno_solicitado_exitosamente");
            } else {
                header("Location: ../view/menus/paciente_turnos.php?error=Error_al_solicitar_turno_o_el_horario_no_esta_disponible");
            }
            break;

        case 'editar':
            $cod_tur = $_POST['cod_tur'];
            $cod_ser = $_POST['cod_ser'];
            // El input type="date" ya envía el formato YYYY-MM-DD0.
            $fecha_tur = $_POST['fecha_tur'];
            $hora_tur = $_POST['hora_tur'];
            $cod_med = isset($_POST['cod_med']) && $_POST['cod_med'] !== '' ? (int)$_POST['cod_med'] : null; 

            $turno_actual = Turno::obtenerPorId($cod_tur);
            if ($turno_actual && $turno_actual['cod_usu'] == $cod_usu_paciente) {
                if (Turno::actualizar($cod_tur, $cod_ser, $fecha_tur, $hora_tur, $cod_med)) {
                    header("Location: ../view/menus/paciente_turnos.php?mensaje=Turno_actualizado_exitosamente");
                } else {
                    header("Location: ../view/menus/paciente_turnos.php?error=Error_al_actualizar_turno_o_el_horario_no_esta_disponible");
                }
            } else {
                header("Location: ../view/menus/paciente_turnos.php?error=Permiso_denegado_o_turno_no_encontrado");
            }
            break;

        case 'eliminar':
            $cod_tur = $_POST['cod_tur'];
            $turno_actual = Turno::obtenerPorId($cod_tur);
            if ($turno_actual && $turno_actual['cod_usu'] == $cod_usu_paciente) {
                if (Turno::eliminar($cod_tur)) {
                    header("Location: ../view/menus/paciente_turnos.php?mensaje=Turno_eliminado_exitosamente");
                } else {
                    header("Location: ../view/menus/paciente_turnos.php?error=Error_al_eliminar_turno");
                }
            } else {
                header("Location: ../view/menus/paciente_turnos.php?error=Permiso_denegado_o_turno_no_encontrado");
            }
            break;

        default:
            header("Location: ../view/menus/paciente_turnos.php?error=Accion_no_valida");
            break;
    }
} else {
    header("Location: ../view/menus/paciente_turnos.php");
}
exit();
?>