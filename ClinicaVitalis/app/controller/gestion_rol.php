<?php
require_once "../model/gestion.rol.php"; // Nueva ruta al modelo de roles

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
                $nom_rol = $_POST['nom_rol'];
                $des_rol = $_POST['des_rol'] ?? null;

                if (Rol::agregar($nom_rol, $des_rol)) {
                    header("Location: ../view/gestion/rol.php?mensaje=rol_agregado");
                } else {
                    header("Location: ../view/gestion/rol.php?error=Error_al_agregar_el_rol_o_ya_existe");
                }
                break;

            case 'editar':
                $cod_rol = $_POST['cod_rol'];
                $nom_rol = $_POST['nom_rol'];
                $des_rol = $_POST['des_rol'] ?? null;

                if (Rol::editar($cod_rol, $nom_rol, $des_rol)) {
                    header("Location: ../view/gestion/rol.php?mensaje=rol_editado");
                } else {
                    header("Location: ../view/gestion/rol.php?error=Error_al_editar_el_rol_o_el_nombre_ya_existe");
                }
                break;

            case 'eliminar':
                $cod_rol = $_POST['cod_rol'];
                if (Rol::eliminar($cod_rol)) {
                    header("Location: ../view/gestion/rol.php?mensaje=rol_eliminado");
                } else {
                    header("Location: ../view/gestion/rol.php?error=Error_al_eliminar_el_rol_o_esta_en_uso");
                }
                break;

            default:
                header("Location: ../view/gestion/rol.php?error=accion_invalida");
                break;
        }
    } else {
        header("Location: ../view/gestion/rol.php");
    }
    exit();
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    // Esto es para obtener un rol por ID (útil para APIs o JS, aunque la vista lo hace directamente con PHP)
    $cod_rol = $_GET['id'];
    $rol = Rol::obtenerPorId($cod_rol);
    header('Content-Type: application/json');
    echo json_encode($rol);
    exit();
} else {
    header("Location: ../view/gestion/rol.php");
    exit();
}
?>