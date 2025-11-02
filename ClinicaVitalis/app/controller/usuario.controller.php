<?php
require_once "../model/Usuario.php";

    // Registro de usuario
    if (isset($_POST['registrar'])) { 
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $identificacion = $_POST['identificacion'];
        $correo = $_POST['correo'];
        $telefono = $_POST['telefono'];
        $direccion = $_POST['direccion'];
        $fecha_nac = $_POST['fecha_nac'];
        $clave =  $_POST['clave'];
        $tipo_identificacion = $_POST['tipo_identificacion']; // Recibimos el tipo de identificación

        if (Usuario::verificarCorreo($correo)) {
            header("Location: ../../registro.php?error=correo_existe");
            exit();
        }

        // Asignamos un rol por defecto (rol 2 para cliente)
        $rol_defecto = 2;

        // Asignamos el estado por defecto (estado 1 para Activo - asumiendo que 'Activo' tiene cod_est = 1)
        $estado_defecto = 1;

        if (Usuario::registrar(
            $nombre,
            $apellido,
            $identificacion,
            $tipo_identificacion, // Pasamos el tipo de identificación
            $correo,
            $telefono,
            $direccion,
            $fecha_nac,
            $rol_defecto,
            $estado_defecto, // Pasamos el estado por defecto
            $clave
        )) {
            header("Location: ../view/login.php?registro_exitoso");
            exit();
        } else {
            header("Location: ../../registro.php?error=registro_fallido");
            exit();
        }
    }
    ?>
    