<?php
session_start();

require_once "../../model/gestion.turnos.php";
require_once "../../model/gestion.servicios.php";
require_once "../../controller/funcion.php"; // Asegúrate de que la ruta sea correcta para tu conexión BD

// Si no tienes un modelo para usuarios, crearemos uno simple o modificaremos este.
// Si gestion.usuarios.php ya existe y tiene una clase Usuario con un método listar(), entonces está bien.
// Si no, necesitaremos listar a los usuarios directamente en el modelo de Turnos como 'listarMedicos'.

// Aquí es donde necesitamos listar los usuarios que pueden ser médicos.
// Si gestion.usuarios.php tiene una clase Usuario::listar() que no filtra por rol,
// entonces usaremos la nueva función Turno::listarMedicos().
// Voy a asumir que tienes un modelo llamado 'gestion.usuarios.php' con una clase 'Usuario' y un método 'listar()' para pacientes,
// y que usaremos la nueva función 'Turno::listarMedicos()' para obtener solo a los médicos.

// Para el modelo de usuarios, necesitamos una forma de obtener a los pacientes (usuarios con rol de Cliente)
// y también una forma de obtener a los médicos (usuarios con rol de Médico).
// Voy a crear una clase simple 'Usuario' aquí mismo si no la tienes, o modificarla para listar por rol.
// Mejor aún, vamos a usar Turno::listarMedicos() para los médicos y si Usuario::listar() no filtra, lo haremos en el frontend.

// Asumiendo que gestion.usuarios.php existe y tiene una clase Usuario con listar() para todos los usuarios.
require_once "../../model/gestion.usuarios.php"; // Para obtener la lista de usuarios (pacientes)

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : null;
$filtro_servicio = isset($_GET['filtro_servicio']) && $_GET['filtro_servicio'] != '' ? $_GET['filtro_servicio'] : null;
$filtro_usuario = isset($_GET['filtro_usuario']) && $_GET['filtro_usuario'] != '' ? $_GET['filtro_usuario'] : null;
$filtro_fecha = isset($_GET['filtro_fecha']) && $_GET['filtro_fecha'] != '' ? $_GET['filtro_fecha'] : null;
$filtro_medico = isset($_GET['filtro_medico']) && $_GET['filtro_medico'] != '' ? $_GET['filtro_medico'] : null; // Nuevo filtro para médico

$turnos = Turno::listar($busqueda, $filtro_servicio, $filtro_usuario, $filtro_fecha, $filtro_medico); // Pasa el nuevo filtro
$servicios_disponibles = Servicio::listar(); // Para el select de servicios
$usuarios_disponibles = Usuario::listar(); // Para el select de usuarios (pacientes) - Asume que esto lista todos los usuarios o solo pacientes
$medicos_disponibles = Turno::listarMedicos(); // NUEVO: Para el select de médicos


if (isset($_GET['mensaje'])) {
    echo "<p style='color: green; text-align: center;'>".$_GET['mensaje']."</p>";
}
if (isset($_GET['error'])) {
    echo "<p style='color: red; text-align: center;'>".$_GET['error']."</p>";
}

$turno_a_editar = null;
if (isset($_GET['editar']) && is_string($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    $turno_a_editar = Turno::obtenerPorId($id_editar);

    if (!$turno_a_editar) {
        echo "<p style='color: red; text-align: center;'>Turno no encontrado para editar.</p>";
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
    <title>Gestión de Turnos</title>
          <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <style>
        /* Mismo estilo CSS de tus archivos anteriores */
        body {
            background-color: #0a2a36;
                  font-family: 'Times New Roman', Times, serif;
            color: white;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #071c23;
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 30px;
            background-color: #082129;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.6);
        }

        h2 {
            border-bottom: 1px solid #ccc;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }

        form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        form input, form select {
            padding: 10px;
            border-radius: 6px;
            border: none;
            width: 100%;
            box-sizing: border-box;
            color: #333; /* Para que el texto sea legible en los inputs */
        }

        form button {
            grid-column: span 2;
            background-color: #0099cc;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        form button:hover {
            background-color: #007299;
        }

        small {
            font-size: 12px;
            color: #ccc;
        }

        .edit-form {
            border: 2px solid #444;
            padding: 20px;
            margin-top: 20px;
            border-radius: 10px;
            background-color: #0c2f3d;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #0f3c4d;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #ccc;
        }

        table th {
            background-color: #09576e;
        }

        .btn-delete, .btn-edit {
            padding: 6px 12px;
            border-radius: 5px;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-edit {
            background-color: #f39c12;
        }

        .btn-delete {
            background-color: #e74c3c;
        }

        .btn-edit:hover {
            background-color: #d68910;
        }

        .btn-delete:hover {
            background-color: #c0392b;
        }

        .acciones {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .acciones form {
            margin: 0;
        }
        .contenedor-gestion {
            max-width: 1100px;
            margin: auto;
            padding: 20px;
        }
        .search-filter-container {
            display: flex;
            gap: 20px;
            margin-bottom: 20px;
            align-items: flex-start;
            flex-wrap: wrap; /* Permite que los elementos se envuelvan en pantallas pequeñas */
        }

        .search-form, .filter-form {
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #ddd;
            color: #333;
            flex-grow: 1; /* Permite que los formularios ocupen el espacio disponible */
            min-width: 280px; /* Ancho mínimo para evitar que se pongan demasiado pequeños */
        }
        .search-form input[type="text"], .filter-form select, .filter-form input[type="date"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 10px;
            width: calc(100% - 110px); /* Ajusta el ancho para dejar espacio al botón */
            color: #333;
        }
        .filter-form select {
            width: 100%; /* Las listas desplegables pueden ocupar todo el ancho */
            margin-bottom: 10px;
        }


        .search-form button, .filter-form button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .search-form button:hover, .filter-form button:hover {
            background-color: #0056b3;
        }

        .filter-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        /* Tabla */
        .tabla-turnos {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .tabla-centro {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
                    nav {
      background-color: #071c23;
;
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

    </style>
</head>
<body>

      <nav class="hi">
            <img src="../img/vit.png" style="width: 120px;">
        <h1>Gestión de Turnos</h1>
      <a href="../menus/menu_admin.php">⬅</a>
  </nav>

<div class="contenedor-gestion">
    <h2>Programar Nuevo Turno</h2>
    <form method="POST" action="../../controller/gestion_turnos.controller.php">
        <input type="hidden" name="accion" value="agregar">

        <select id="cod_ser" name="cod_ser" required>
            <option value="">Seleccione un Servicio</option>
            <?php foreach ($servicios_disponibles as $servicio): ?>
                <option value="<?php echo htmlspecialchars($servicio['cod_ser']); ?>">
                    <?php echo htmlspecialchars($servicio['nom_ser']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="cod_usu" name="cod_usu" required>
            <option value="">Seleccione un Usuario (Paciente)</option>
            <?php foreach ($usuarios_disponibles as $usuario):
            ?>
                <option value="<?php echo htmlspecialchars($usuario['cod_usu']); ?>">
                    <?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu'] . ' (' . $usuario['numId_usu'] . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select id="cod_med" name="cod_med">
            <option value="">Sin Médico Asignado</option> <?php foreach ($medicos_disponibles as $medico): ?>
                <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>">
                    <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="date" id="fecha_tur" name="fecha_tur" required>
        <input type="time" id="hora_tur" name="hora_tur" required>
  
        <button type="submit">Programar Turno</button>
    </form>

    <?php if ($mostrar_editar): ?>
    <h2>Editar Turno</h2>
    <form id="formEditarTurno" class="edit-form" method="POST" action="../../controller/gestion_turnos.controller.php">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="cod_tur" value="<?php echo htmlspecialchars($turno_a_editar['cod_tur']); ?>">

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

        <label for="edit_cod_usu">Usuario:</label>
        <select id="edit_cod_usu" name="cod_usu" required>
            <option value="">Seleccione un Usuario (Paciente)</option>
            <?php foreach ($usuarios_disponibles as $usuario): ?>
                <option value="<?php echo htmlspecialchars($usuario['cod_usu']); ?>"
                    <?php echo ($turno_a_editar['cod_usu'] == $usuario['cod_usu']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu'] . ' (' . $usuario['numId_usu'] . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="edit_cod_med">Médico Asignado:</label>
        <select id="edit_cod_med" name="cod_med">
            <option value="">Sin Médico Asignado</option>
            <?php foreach ($medicos_disponibles as $medico): ?>
                <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>"
                    <?php echo (isset($turno_a_editar['cod_med']) && $turno_a_editar['cod_med'] == $medico['cod_usu']) ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="edit_fecha_tur">Fecha:</label>
        <input type="date" id="edit_fecha_tur" name="fecha_tur" required value="<?php echo htmlspecialchars($turno_a_editar['fecha_tur']); ?>">

        <label for="edit_hora_tur">Hora:</label>
        <input type="time" id="edit_hora_tur" name="hora_tur" required value="<?php echo htmlspecialchars($turno_a_editar['hora_tur']); ?>">

        <button type="submit">Guardar Cambios</button>
        <button type="button" onclick="window.location.href='turnos.php'">Cancelar</button>
    </form>
    <?php endif; ?>

    <div class="search-filter-container">
        <form method="GET" action="turnos.php" class="search-form">
            <input type="text" name="busqueda" placeholder="Buscar por código de turno, usuario o servicio" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>">
            <button type="submit">Buscar</button>
        </form>

        <form method="GET" action="turnos.php" class="filter-form">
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

            <label for="filter_usuario">Filtrar por Usuario (Paciente):</label>
            <select id="filter_usuario" name="filtro_usuario">
                <option value="">Todos los Usuarios</option>
                <?php foreach ($usuarios_disponibles as $usuario): ?>
                    <option value="<?php echo htmlspecialchars($usuario['cod_usu']); ?>"
                        <?php echo ($filtro_usuario == $usuario['cod_usu']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($usuario['nom_usu'] . ' ' . $usuario['ape_usu']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="filter_medico">Filtrar por Médico:</label>
            <select id="filter_medico" name="filtro_medico">
                <option value="">Todos los Médicos</option>
                <?php foreach ($medicos_disponibles as $medico): ?>
                    <option value="<?php echo htmlspecialchars($medico['cod_usu']); ?>"
                        <?php echo ($filtro_medico == $medico['cod_usu']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($medico['nom_usu'] . ' ' . $medico['ape_usu']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label for="filter_fecha">Filtrar por Fecha:</label>
            <input type="date" id="filter_fecha" name="filtro_fecha" value="<?php echo isset($_GET['filtro_fecha']) ? htmlspecialchars($_GET['filtro_fecha']) : ''; ?>">

            <button type="submit">Aplicar Filtros</button>
        </form>
    </div>

    <div>
        <h3>Lista de Turnos</h3>
        <div class="tabla-centro">
            <table class="tabla-turnos">
                <thead>
                    <tr>
                        <th>Código Turno</th>
                        <th>Servicio</th>
                        <th>Usuario (Paciente)</th>
                        <th>Médico Asignado</th> <th>Fecha</th>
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
                                <td><?php echo htmlspecialchars($turno['nom_paciente'] . ' ' . $turno['ape_paciente']); ?></td>
                                <td>
                                    <?php
                                    // Muestra el nombre del médico si está asignado, de lo contrario "N/A"
                                    echo htmlspecialchars($turno['nom_medico'] ? $turno['nom_medico'] . ' ' . $turno['ape_medico'] : 'N/A');
                                    ?>
                                </td>
                                <td><?php echo htmlspecialchars($turno['fecha_tur']); ?></td>
                                <td><?php echo htmlspecialchars($turno['hora_tur']); ?></td>
                                <td class="acciones">
                                    <a href="turnos.php?editar=<?php echo $turno['cod_tur']; ?>" class="btn-edit">🖍</a>
                                    <form method="POST" action="../../controller/gestion_turnos.controller.php">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="cod_tur" value="<?php echo $turno['cod_tur']; ?>">
                                        <button type="submit" class="btn-delete" onclick="return confirm('¿Estás seguro de eliminar este turno?')">✖</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="7">No se encontraron turnos.</td></tr> <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>