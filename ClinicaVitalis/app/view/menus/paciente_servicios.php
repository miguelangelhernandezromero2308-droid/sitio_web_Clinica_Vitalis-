<?php
session_start();

// Asegúrate de que el usuario esté logueado como paciente para acceder a esta página
// if (!isset($_SESSION['cod_usu']) || $_SESSION['cod_rol'] != /* ID del rol de Paciente */) {
//     header("Location: ../../index.php"); // Redirigir si no está logueado o no es paciente
//     exit();
// }

require_once "../../model/gestion.servicios.php"; // Incluye el modelo de servicios
require_once "../../controller/funcion.php"; // Incluye tu archivo de conexión a la BD

$servicios = Servicio::listar(); // Obtiene todos los servicios registrados

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Nuestros Servicios - Clínica Vitalis</title>
              <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        /* El CSS de esta página será una combinación del que ya tienes para los bloques de servicio,
           más el CSS general de tu sitio para el header, nav y footer. */
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            background: #f4f4f4;
            background-image: url("../img/clinica.webp"); /* Ajusta la ruta de la imagen de fondo si es necesario */
            background-size: cover;
            background-position: center;
            color: #003f6b;
        }

        header {
            background-color: #005b96;
            color: white;
            padding: 20px;
            text-align: center;
            position: relative; /* Necesario para posicionar la imagen */
        }
        header img {
            position: absolute;
            top: 10px;
            left: 10px;
            height: 140px;
        }

        nav {
            background-color: #003f6b;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .nav-left, .nav-right {
            display: flex;
            align-items: center;
        }

        nav a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: inline-block;
        }

        nav a:hover {
            background-color: #004f84;
        }
        .nav-right h1 {
            color: #f4f4f4;
            margin: 0; /* Elimina el margen por defecto del h1 */
            font-size: 1.5rem; /* Ajusta el tamaño de fuente si es necesario */
        }


        .contenedor {
            padding: 40px 20px;
            max-width: 1000px;
            margin: auto;
            background: white;
            box-shadow: 10px 10px 20px rgba(0.5, 0.5, 0.5, 0.5);
            margin-top: 30px; /* Espacio para que no choque con la nav */
        }

        h2 {
            text-align: center;
            color: #005b96;
            margin-bottom: 30px;
            font-size: 2em;
        }

        /* Estilos específicos para la cuadrícula de servicios */
        .servicios-grid { /* Nuevo nombre de clase para la cuadrícula principal */
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            padding: 20px;
        }

        .servicio-item { /* Nuevo nombre de clase para cada servicio */
            background-color: #e0f2ff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            text-align: center;
        }

        .servicio-item:hover {
            transform: translateY(-5px);
        }

        .servicio-item h3 {
            color: #0077b6;
            margin-bottom: 10px;
            font-size: 1.3rem;
        }

        .servicio-item p {
            font-size: 1rem;
            color: #444;
            margin-bottom: 5px;
        }
        .servicio-item .descripcion {
            font-style: italic;
            color: #666;
            min-height: 40px; /* Asegura un espacio mínimo para la descripción */
        }
        .servicio-item .modalidad {
            font-weight: bold;
            color: #005b96;
        }


        footer {
            background-color: #003f6b;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <header>
        <img src="../img/vitalis.png" alt="Logo Vitalis"> <h1 style="text-align: center;">Clínica Vitalis</h1>
        <p style="text-align: center;">Cuidando tu salud con excelencia y compromiso</p>
    </header>

    <nav>
        <div class="nav-left">
            <a href="../menu_paciente.php">Inicio</a> <a href="nosotros.html">Nosotros</a>
            <a href="paciente_servicios.php">Servicios</a>
            <a href="paciente_turnos.php">mis turnos</a>
            <a href="contato.html">Contacto</a>
            <a href="help.html">Soporte Guia</a>
        </div>
        <div class="nav-right">
            <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Invitado'); ?></h1>
        </div>
    </nav>

    <div class="contenedor">
        <h2>Todos Nuestros Servicios</h2>

        <?php if (!empty($servicios)): ?>
            <div class="servicios-grid">
                <?php foreach ($servicios as $servicio): ?>
                    <div class="servicio-item">
                        <h3><?php echo htmlspecialchars($servicio['nom_ser']); ?></h3>
                        <p class="descripcion"><?php echo htmlspecialchars($servicio['des_ser'] ?? 'Sin descripción'); ?></p>
                        <p class="modalidad">Modalidad: <?php echo htmlspecialchars($servicio['mod_ser'] ?? 'No especificada'); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p style="text-align: center; font-size: 1.2em; color: #888;">Actualmente no tenemos servicios registrados.</p>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
    </footer>

</body>
</html>