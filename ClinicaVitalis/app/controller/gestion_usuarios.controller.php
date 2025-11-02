<?php
require_once "../model/gestion.usuarios.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST['accion'])) {
        switch ($_POST['accion']) {
            case 'agregar':
    $nombre = $_POST['nom_usu'];
    $apellido = $_POST['ape_usu']; 
    $numId = $_POST['numId_usu'];
    $correo = $_POST['cor_usu'];
    $telefono = $_POST['tel_usu'] ?? null;
    $direccion = $_POST['dir_usu'] ?? null;
    $fechaNacimiento = $_POST['fechaNa_usu'] ?? null;
    $rolCodigo = $_POST['cod_rol'];
    $contrasena = $_POST['con_usu'];
    $tipoId = $_POST['cod_tiid']; 
    $estadoCodigo = $_POST['cod_est']; 

    if (Usuario::verificarExistencia($numId, $correo)) {
        header("Location: ../view/gestion/usuarios.php?error=usuario_existente");
    } else {
        if (Usuario::agregar($nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, $rolCodigo, $contrasena, $tipoId, $estadoCodigo)) {
            header("Location: ../view/gestion/usuarios.php?mensaje=usuario_agregado");
        } else {
            header("Location: ../view/gestion/usuarios.php?error=agregar_usuario");
        }
    }
    break;

            case 'editar':
    $id = $_POST['cod_usu'];
    $nombre = $_POST['nom_usu'];
    $apellido = $_POST['ape_usu'];
    $numId = $_POST['numId_usu'];
    $correo = $_POST['cor_usu'];
    $telefono = $_POST['tel_usu'] ?? null;
    $direccion = $_POST['dir_usu'] ?? null;
    $fechaNacimiento = $_POST['fechaNa_usu'] ?? null;
    $rolCodigo = $_POST['cod_rol'];
    $contrasena = $_POST['con_usu']; 
    $tipoId = $_POST['cod_tiid']; 
    $estadoCodigo = $_POST['cod_est']; 
 
    if (Usuario::editar($id, $nombre, $apellido, $numId, $correo, $telefono, $direccion, $fechaNacimiento, $rolCodigo, $contrasena, $tipoId, $estadoCodigo)) {
        header("Location: ../view/gestion/usuarios.php?mensaje=usuario_editado");
    } else {
        header("Location: ../view/gestion/usuarios.php?error=editar_usuario");
    }
    break;

            case 'eliminar':
                $id = $_POST['cod_usu'];
                if (Usuario::eliminar($id)) {
                    header("Location: ../view/gestion/usuarios.php?mensaje=usuario_eliminado");
                } else {
                    header("Location: ../view/gestion/usuarios.php?error=eliminar_usuario");
                }
                break;

            default:
                header("Location: ../view/gestion/usuarios.php?error=accion_invalida");
                break;
        }
    } else {
        header("Location: ../view/gestion/usuarios.php");
    }
    exit();
} elseif ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET['accion']) && $_GET['accion'] === 'obtener') {
    $id = $_GET['id'];
    $usuario = Usuario::obtenerPorId($id);
    header('Content-Type: application/json');
    echo json_encode($usuario);
    exit();
} else {
    header("Location: ../view/gestion/usuarios.php");
    exit();
}

?>