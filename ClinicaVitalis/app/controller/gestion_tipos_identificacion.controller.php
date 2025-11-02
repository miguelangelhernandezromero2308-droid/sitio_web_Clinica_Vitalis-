<?php
require_once "../model/gestion.tipos_identificacion.php"; // Nueva ruta al modelo

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                $sigla_tiid = $_POST['sigla_tiid'];
                $nom_tiid = $_POST['nom_tiid'];

                if (TipoIdentificacion::agregar($sigla_tiid, $nom_tiid)) {
                    header("Location: ../view/tipos_identificacion.php?mensaje=tipo_identificacion_agregado");
                } else {
                    header("Location: ../view/tipos_identificacion.php?error=Error_al_agregar_el_tipo_o_ya_existe");
                }
                break;

            case 'editar':
                $cod_tiid = $_POST['cod_tiid'];
                $sigla_tiid = $_POST['sigla_tiid'];
                $nom_tiid = $_POST['nom_tiid'];

                if (TipoIdentificacion::editar($cod_tiid, $sigla_tiid, $nom_tiid)) {
                    header("Location: ../view/tipos_identificacion.php?mensaje=tipo_identificacion_editado");
                } else {
                    header("Location: ../view/tipos_identificacion.php?error=Error_al_editar_el_tipo_o_ya_existe_otro_con_mismo_nombre_o_sigla");
                }
                break;

            case 'eliminar':
                $cod_tiid = $_POST['cod_tiid'];
                if (TipoIdentificacion::eliminar($cod_tiid)) {
                    header("Location: ../view/tipos_identificacion.php?mensaje=tipo_identificacion_eliminado");
                } else {
                    header("Location: ../view/tipos_identificacion.php?error=Error_al_eliminar_el_tipo_o_esta_en_uso");
                }
                break;

            default:
                header("Location: ../view/tipos_identificacion.php?error=accion_invalida");
                break;
        }
    } else {
        header("Location: ../view/tipos_identificacion.php");
    }
    exit();
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    $cod_tiid = $_GET['id'];
    $tipo_identificacion = TipoIdentificacion::obtenerPorId($cod_tiid);
    header('Content-Type: application/json');
    echo json_encode($tipo_identificacion);
    exit();
} else {
    header("Location: ../view/tipos_identificacion.php");
    exit();
}
?>