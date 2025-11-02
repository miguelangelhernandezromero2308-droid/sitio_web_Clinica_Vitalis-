<?php
session_start();
require_once "../model/Autenticacion.php"; // Asegúrate de que esta ruta sea correcta

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = $_POST['email'];
    $contraseña = $_POST['password'];

    $usuario = Autenticacion::obtenerUsuarioPorCorreo($correo); // Asumiendo que esta función existe y es correcta

    if ($usuario) {
        // Verificar si la contraseña coincide (considera usar password_verify() para contraseñas hasheadas en producción)
        if ($contraseña === $usuario['con_usu']) { // ¡ADVERTENCIA: Para producción, usa password_verify() con contraseñas hasheadas!
            // Verificar el estado del usuario
            if ($usuario['cod_est'] == 1) { // Asumiendo que '1' es el código para 'Activo'
                // **** CAMBIO CLAVE AQUI ****
                // Usa 'cod_usu' para ser consistente con el resto de la aplicación 
                $_SESSION['cod_usu'] = $usuario['cod_usu'];
                $_SESSION['usuario_nombre'] = $usuario['nom_usu'];
                $_SESSION['usuario_rol'] = $usuario['cod_rol'];
                $_SESSION['loggedin'] = true; // Añadir una bandera explícita de login

                // Redirigir según el rol del usuario 
                switch ($_SESSION['usuario_rol']) {
                    case 1: // administrador
                        header("Location: ../view/menus/menu_admin.php");
                        break;
                    case 2: // paciente
                        // **** RUTA DE REDIRECCIÓN AJUSTADA ****
                        // Si tu index.php del paciente está en la raíz del proyecto,
                        // y tu login.php está en 'controller/', entonces subes un nivel '../'
                        header("Location: ../view/menu_paciente.php"); 
                        break;
                    case 11: // medico
                        header("Location: ../view/menus/medico_menu.php"); // Verifica que esta ruta sea correcta para HTML
                        break;
                    case 4: // cocinera
                        header("Location: ../view/menus/Cocinera.html"); // Verifica que esta ruta sea correcta para HTML
                        break;
                    case 5: // cliente (¿Es lo mismo que paciente o es un rol diferente?)
                        header("Location: ../view/menus/cliente/Cliente.html"); // Verifica que esta ruta sea correcta para HTML
                        break;
                    default:
                        // Redirección por defecto si el rol no coincide
                        header("Location: ../view/login.php?error=rol_desconocido"); // Asumiendo que tu login.php está en view/
                        break;
                }
                exit(); // Es crucial usar exit() después de header()
            } else {
                // Cuenta inactiva, redirigir con un mensaje de error
                header("Location: ../view/login.php?error=cuenta_inactiva");
                exit();
            }
        } else {
            // Contraseña incorrecta, redirigir con un mensaje de error
            header("Location: ../view/login.php?error=credenciales_invalidas"); // Mensaje más específico
            exit();
        }
    } else {
        // Usuario no encontrado, redirigir con un mensaje de error
        header("Location: ../view/login.php?error=credenciales_invalidas"); // Mensaje más específico
        exit();
    }
} else {
    // Si alguien intenta acceder a login.php directamente por GET, redirigir al formulario de login
    header("Location: ../view/login.php");
    exit();
}
?> 