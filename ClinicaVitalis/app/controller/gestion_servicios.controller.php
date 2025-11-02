<?php
require_once "../model/gestion.servicios.php"; // Nueva ruta al modelo de servicios

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                $nom_ser = $_POST['nom_ser'];
                $des_ser = $_POST['des_ser'] ?? null;
                $mod_ser = $_POST['mod_ser'] ?? null;

                if (Servicio::agregar($nom_ser, $des_ser, $mod_ser)) {
                    header("Location: ../view/gestion/servicios.php?mensaje=servicio_agregado");
                } else {
                    header("Location: ../view/gestion/servicios.php?error=Error_al_agregar_el_servicio_o_ya_existe"); 
                }
                break;

            case 'editar':
                $cod_ser = $_POST['cod_ser'];
                $nom_ser = $_POST['nom_ser'];
                $des_ser = $_POST['des_ser'] ?? null;
                $mod_ser = $_POST['mod_ser'] ?? null;

                if (Servicio::editar($cod_ser, $nom_ser, $des_ser, $mod_ser)) {
                    header("Location: ../view/gestion/servicios.php?mensaje=servicio_editado");
                } else {
                    header("Location: ../view/gestion/servicios.php?error=Error_al_editar_el_servicio_o_el_nombre_ya_existe");
                }
                break;

            case 'eliminar':
                $cod_ser = $_POST['cod_ser'];
                if (Servicio::eliminar($cod_ser)) {
                    header("Location: ../view/gestion/servicios.php?mensaje=servicio_eliminado");
                } else {
                    header("Location: ../view/gestion/servicios.php?error=Error_al_eliminar_el_servicio_o_esta_en_uso");
                }
                break;

            default:
                header("Location: ../view/gestion/servicios.php?error=accion_invalida");
                break;
        }
    } else {
        header("Location: ../view/gestion/servicios.php");
    }
    exit();
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    // Esto es para obtener un servicio por ID (útil para APIs o JS, aunque la vista lo hace directamente con PHP)
    $cod_ser = $_GET['id'];
    $servicio = Servicio::obtenerPorId($cod_ser);
    header('Content-Type: application/json');
    echo json_encode($servicio);
    exit();
} else {
    header("Location: ../view/gestion/servicios.php");
    exit();
}
?> 