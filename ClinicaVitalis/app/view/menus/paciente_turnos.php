<?php
session_start();

// Validar que el usuario esté logueado y obtener su ID.
if (!isset($_SESSION['cod_usu'])) {
    header("Location: ../../index.php?error=no_logueado");
    exit();
}
$cod_usu_paciente = $_SESSION['cod_usu'];
$usuario_nombre = $_SESSION['usuario_nombre'] ?? 'Invitado';

require_once "../../model/turno.php";
require_once "../../model/gestion.servicios.php";
require_once "../../controller/funcion.php";

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : null;
$filtro_servicio = isset($_GET['filtro_servicio']) && $_GET['filtro_servicio'] != '' ? $_GET['filtro_servicio'] : null;
$filtro_fecha = isset($_GET['filtro_fecha']) && $_GET['filtro_fecha'] != '' ? $_GET['filtro_fecha'] : null;

// Listar solo los turnos del paciente logueado
$turnos = Turno::listar($busqueda, $filtro_servicio, $cod_usu_paciente, $filtro_fecha);
$servicios_disponibles = Servicio::listar();
$medicos_disponibles = Turno::listarMedicos();

if (isset($_GET['mensaje'])) {
    echo "<p style='color: green; text-align: center;'>" . htmlspecialchars(str_replace('_', ' ', $_GET['mensaje'])) . "</p>";
}
if (isset($_GET['error'])) {
    echo "<p style='color: red; text-align: center;'>" . htmlspecialchars(str_replace('_', ' ', $_GET['error'])) . "</p>";
}

$turno_a_editar = null;
if (isset($_GET['editar']) && is_string($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    $turno_a_editar = Turno::obtenerPorId($id_editar);

    if (!$turno_a_editar || $turno_a_editar['cod_usu'] != $cod_usu_paciente) {
        echo "<p style='color: red; text-align: center;'>No tienes permiso para editar este turno o no existe.</p>";
        $mostrar_editar = false;
    } else {
        $mostrar_editar = true;
    }
} else {
    $mostrar_editar = false;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Solicitar y Gestionar Turnos - Clínica Vitalis</title>
          <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <style>
        /* Estilos Generales */
        body {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            background-color: #f4f4f4;
            background-image: url("../img/clinica.webp");
            background-size: cover;
            background-position: center;
            color: #003f6b;
        }

        /* Cabecera y Navegación */
        header {
            background-color: #005b96;
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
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

        .nav-left a, .nav-right a {
            color: white;
            padding: 15px 20px;
            text-decoration: none;
            display: inline-block;
        }

        .nav-left a:hover, .nav-right a:hover {
            background-color: #004f84;
        }

        .nav-right h1 {
            color: #f4f4f4;
            margin: 0;
            font-size: 1.5rem;
        }

        /* Contenedor Principal */
        .contenedor-gestion {
            max-width: 1100px;
            margin: 30px auto;
            padding: 30px;
            background-color: white;
            border-radius: 15px;
            box-shadow: 10px 10px 20px rgba(0.5, 0.5, 0.5, 0.5);
            color: #003f6b;
        }

        h2 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 8px;
            margin-bottom: 20px;
            color: #005b96;
            text-align: center;
        }

        /* --- Formulario de Solicitud de Turno --- */
        .formulario-solicitud {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px 30px;
            margin-bottom: 30px;
        }

        .campo-formulario {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .campo-formulario label {
            flex-basis: 30%;
            text-align: right;
            font-weight: bold;
            color: #005b96;
        }

        .campo-formulario input,
        .campo-formulario select {
            flex-grow: 1;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
            box-sizing: border-box;
            color: #333;
            background-color: #f9f9f9;
        }

        .formulario-solicitud button {
            grid-column: 1 / -1;
            background-color: #0099cc;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
            justify-self: center;
            width: 50%;
            max-width: 300px;
        }

        .formulario-solicitud button:hover {
            background-color: #007299;
        }

        /* --- Formulario de Edición de Turno --- */
        .edit-form {
            border: 2px solid #005b96;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
            background-color: #e6f0fa;
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 15px 25px;
            align-items: center;
        }

        .edit-form label {
            display: block;
            margin-bottom: 0;
            font-weight: bold;
            color: #003f6b;
            text-align: right;
        }

        .edit-form button {
            grid-column: span 2;
            justify-self: center;
            margin-top: 10px;
            width: auto;
            max-width: 200px;
        }

        .edit-form button:nth-of-type(2) {
            background-color: #6c757d;
        }

        .edit-form button:nth-of-type(2):hover {
            background-color: #5a6268;
        }

        /* --- Búsqueda y Filtros --- */
        .search-filter-container {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .search-form, .filter-form {
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #ddd;
            color: #333;
            flex-grow: 1;
            min-width: 280px;
        }

        .search-form input, .filter-form select, .filter-form input[type="date"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .search-form button, .filter-form button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
        }

        .search-form button:hover, .filter-form button:hover {
            background-color: #0056b3;
        }

        .filter-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /* --- Tabla de Turnos --- */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #e6f0fa;
            color: #333;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #cceeff;
        }

        table th {
            background-color: #005b96;
            color: white;
        }

        .acciones {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .acciones a, .acciones button {
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }

        .btn-edit { background-color: #f39c12; }
        .btn-delete { background-color: #e74c3c; }

        .btn-edit:hover { background-color: #d68910; }
        .btn-delete:hover { background-color: #c0392b; }

        .acciones form {
            margin: 0;
            display: inline;
        }

        /* Pie de página */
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
        <img src="../img/vitalis.png" alt="Logo Vitalis">
        <h1 style="text-align: center;">Clínica Vitalis</h1>
        <p style="text-align: center;">Cuidando tu salud con excelencia y compromiso</p>
    </header>

    <nav>
        <div class="nav-left">
            <a href="../menu_paciente.php">Inicio</a>
            <a href="nosotros.html">Nosotros</a>
            <a href="paciente_servicios.php">Servicios</a>
            <a href="paciente_turnos.php">Mis Turnos</a>
            <a href="contato.html">Contacto</a>
            <a href="help.html">Soporte Guia</a>
        </div>
        <div class="nav-right">
            <h1>Bienvenido, <?php echo htmlspecialchars($usuario_nombre); ?></h1>
        </div>
    </nav>

    <div class="contenedor-gestion">
        <h2>Solicitar Nuevo Turno</h2>
        <form method="POST" action="../../controller/paciente_controller_turnos.php" class="formulario-solicitud">
            <input type="hidden" name="accion" value="agregar">
            <input type="hidden" name="cod_usu" value="<?php echo htmlspecialchars($cod_usu_paciente); ?>">
            
            <div class="campo-formulario">
                <label for="cod_ser">Servicio:</label>
                <select id="cod_ser" name="cod_ser" required>
                    <option value="">Seleccione un Servicio</option>
                    <?php foreach ($servicios_disponibles as $servicio): ?>
                        <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>"> 
                            <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo-formulario">
                <label for="cod_med">Médico:</label>
                <select id="cod_med" name="cod_med" required>
                    <option value="">Seleccione un Médico</option>
                    <?php foreach ($medicos_disponibles as $medico): ?>
                        <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>">
                            <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="campo-formulario">
                <label for="fecha_tur">Fecha:</label>
                <input type="date" id="fecha_tur" name="fecha_tur" required min="<?php echo date('Y-m-d'); ?>">
            </div>
            
            <div class="campo-formulario">
                <label for="hora_tur">Hora:</label>
                <input type="time" id="hora_tur" name="hora_tur" required>
            </div>

            <button type="submit">Solicitar Turno</button>
        </form>

        <?php if ($mostrar_editar): ?>
        <h2>Editar Mi Turno</h2>
        <form id="formEditarTurno" class="edit-form" method="POST" action="../../controller/paciente_controller_turnos.php">
            <input type="hidden" name="accion" value="editar">
            <input type="hidden" name="cod_tur" value="<?php echo htmlspecialchars($turno_a_editar['cod_tur']); ?>">
            <input type="hidden" name="cod_usu" value="<?php echo htmlspecialchars($cod_usu_paciente); ?>">
            
            <label for="edit_cod_ser">Servicio:</label>
            <select id="edit_cod_ser" name="cod_ser" required>
                <option value="">Seleccione un Servicio</option>
                <?php foreach ($servicios_disponibles as $servicio): ?>
                    <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>"
                        <?php echo ($turno_a_editar['cod_ser'] == $servicio['cod_ser']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="edit_cod_med">Médico:</label>
            <select id="edit_cod_med" name="cod_med" required>
                <option value="">Seleccione un Médico</option>
                <?php foreach ($medicos_disponibles as $medico): ?>
                    <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>"
                        <?php echo ($turno_a_editar['cod_med'] == $medico['cod_usu']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="edit_fecha_tur">Fecha:</label>
            <input type="date" id="edit_fecha_tur" name="fecha_tur" required value="<?php echo htmlspecialchars($turno_a_editar['fecha_tur']); ?>" min="<?php echo date('Y-m-d'); ?>">

            <label for="edit_hora_tur">Hora:</label>
            <input type="time" id="edit_hora_tur" name="hora_tur" required value="<?php echo htmlspecialchars($turno_a_editar['hora_tur']); ?>">

            <button type="submit">Guardar Cambios</button>
            <button type="button" onclick="window.location.href='paciente_turnos.php'">Cancelar</button>
        </form>
        <?php endif; ?>

        <div class="search-filter-container">
            <form method="GET" action="paciente_turnos.php" class="search-form">
                <input type="text" name="busqueda" placeholder="Buscar por código de turno o servicio" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>">
                <button type="submit">Buscar</button>
            </form>

            <form method="GET" action="paciente_turnos.php" class="filter-form">
                <label for="filter_servicio">Filtrar por Servicio:</label>
                <select id="filter_servicio" name="filtro_servicio">
                    <option value="">Todos los Servicios</option>
                    <?php foreach ($servicios_disponibles as $servicio): ?>
                        <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>"
                            <?php echo ($filtro_servicio == $servicio['cod_ser']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="filter_fecha">Filtrar por Fecha:</label>
                <input type="date" id="filter_fecha" name="filtro_fecha" value="<?php echo isset($_GET['filtro_fecha']) ? htmlspecialchars($_GET['filtro_fecha']) : ''; ?>">

                <button type="submit">Aplicar Filtros</button>
            </form>
        </div>

        <div>
            <h3>Mis Turnos Programados</h3>
            <table>
                <thead>
                    <tr>
                        <th>Código Turno</th>
                        <th>Servicio</th>
                        <th>Médico</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($turnos)): ?>
                        <?php foreach ($turnos as $turno): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($turno['cod_tur']); ?></td>
                                <td><?php echo htmlspecialchars($turno['nom_ser']); ?></td>
                                <td><?php echo htmlspecialchars($turno['nom_med'] . ' ' . $turno['ape_med']); ?></td>
                                <td><?php echo htmlspecialchars($turno['fecha_tur']); ?></td>
                                <td><?php echo htmlspecialchars($turno['hora_tur']); ?></td>
                                <td class="acciones">
                                    <a href="paciente_turnos.php?editar=<?php echo $turno['cod_tur']; ?>" class="btn-edit">🖍</a>
                                    <form method="POST" action="../../controller/paciente_controller_turnos.php">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="cod_tur" value="<?php echo $turno['cod_tur']; ?>">
                                        <button type="submit" class="btn-delete" onclick="return confirm('¿Estás seguro de eliminar este turno?')">✖</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No tienes turnos programados.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
    </footer>

</body>
</html>