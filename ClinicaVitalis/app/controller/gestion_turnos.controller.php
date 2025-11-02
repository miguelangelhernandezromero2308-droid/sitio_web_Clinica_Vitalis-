<?php
session_start(); 
require_once "../model/gestion.turnos.php"; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                $cod_ser = $_POST['cod_ser'];
                $cod_usu = $_POST['cod_usu'];
                $cod_med = isset($_POST['cod_med']) && $_POST['cod_med'] !== '' ? (int)$_POST['cod_med'] : null; 
                $fecha_tur = $_POST['fecha_tur']; 
                $hora_tur = $_POST['hora_tur']; 

                if (Turno::agregar($cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur)) { 
                    header("Location: ../view/gestion/turnos.php?mensaje=turno_agregado");
                } else {
                    
                    header("Location: ../view/gestion/turnos.php?error=Error_al_agregar_el_turno_o_ya_existe_un_conflicto_de_horario");
                }
                break;

            case 'editar':
                $cod_tur = $_POST['cod_tur'];
                $cod_ser = $_POST['cod_ser'];
                $cod_usu = $_POST['cod_usu'];
                $cod_med = isset($_POST['cod_med']) && $_POST['cod_med'] !== '' ? (int)$_POST['cod_med'] : null; 
                $fecha_tur = $_POST['fecha_tur'];
                $hora_tur = $_POST['hora_tur'];

                if (Turno::editar($cod_tur, $cod_ser, $cod_usu, $cod_med, $fecha_tur, $hora_tur)) { 
                    header("Location: ../view/gestion/turnos.php?mensaje=turno_editado");
                } else {
                    
                    header("Location: ../view/gestion/turnos.php?error=Error_al_editar_el_turno_o_la_fecha_y_hora_ya_estan_reservadas");
                }
                break;

            case 'eliminar':
                $cod_tur = $_POST['cod_tur'];
                if (Turno::eliminar($cod_tur)) {
                    header("Location: ../view/gestion/turnos.php?mensaje=turno_eliminado");
                } else {
                    header("Location: ../view/gestion/turnos.php?error=Error_al_eliminar_el_turno");
                }
                break;

            default:
                header("Location: ../view/gestion/turnos.php?error=accion_invalida");
                break;
        }
    } else {
        header("Location: ../view/gestion/turnos.php");
    }
    exit();
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    $cod_tur = $_GET['id'];
    $turno = Turno::obtenerPorId($cod_tur);
    header('Content-Type: application/json');
    echo json_encode($turno);
    exit();
} else {
    header("Location: ../view/gestion/turnos.php");
    exit();
}
?>    