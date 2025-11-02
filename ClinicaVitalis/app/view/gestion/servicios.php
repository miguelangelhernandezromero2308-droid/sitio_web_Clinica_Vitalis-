<?php
session_start();

require_once "../../model/gestion.servicios.php"; // Nueva ruta al modelo de servicios
require_once "../../controller/funcion.php"; // Asegúrate de que la ruta sea correcta

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : null;

$servicios = Servicio::listar($busqueda);

if (isset($_GET['mensaje'])) {
    echo "<p style='color: green; text-align: center;'>".$_GET['mensaje']."</p>";
}
if (isset($_GET['error'])) {
    echo "<p style='color: red; text-align: center;'>".$_GET['error']."</p>";
}

$servicio_a_editar = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    $servicio_a_editar = Servicio::obtenerPorId($id_editar);

    if (!$servicio_a_editar) {
        echo "<p style='color: red; text-align: center;'>Servicio no encontrado para editar.</p>";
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
    <title>Gestión de Servicios</title>
          <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <style>
        /* El estilo se incluye directamente como en tu archivo original */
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
        }

        .search-form, .filter-form {
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #ddd;
            color: #333;
        }
        .filter-form {
            display: none; /* Oculta el formulario de filtro si no se usa */
        }

        .search-form input[type="text"] {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 10px;
            width: 300px;
            color: #333;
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

        .filter-form input[type="checkbox"] {
            margin-right: 5px;
        }

        /* Tabla */
        .tabla-servicios { /* Cambiado de tabla-usuarios a tabla-servicios */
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

<header>
          <nav class="hi">
                        <img src="../img/vit.png" style="width: 120px;">
        <h1>Gestión de Servicios</h1>
      <a href="../menus/menu_admin.php">⬅</a>
  </nav>
</header>

<div class="contenedor-gestion">
    <h2>Agregar Nuevo Servicio</h2>
    <form method="POST" action="../../controller/gestion_servicios.controller.php">
        <input type="hidden" name="accion" value="agregar">

        <input type="text" id="nom_ser" name="nom_ser" placeholder="Nombre del Servicio" required>
        <input type="text" id="des_ser" name="des_ser" placeholder="Descripción del Servicio">
        <input type="text" id="mod_ser" name="mod_ser" placeholder="Modalidad del Servicio">

        <button type="submit">Agregar Servicio</button>
    </form>

    <?php if ($mostrar_editar): ?>
    <h2>Editar Servicio</h2>
    <form id="formEditarServicio" class="edit-form" method="POST" action="../../controller/gestion_servicios.controller.php">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="cod_ser" value="<?php echo htmlspecialchars($servicio_a_editar['cod_ser']); ?>">

        <input type="text" name="nom_ser" placeholder="Nombre del Servicio" required value="<?php echo htmlspecialchars($servicio_a_editar['nom_ser']); ?>">
        <input type="text" name="des_ser" placeholder="Descripción del Servicio" value="<?php echo htmlspecialchars($servicio_a_editar['des_ser']); ?>">
        <input type="text" name="mod_ser" placeholder="Modalidad del Servicio" value="<?php echo htmlspecialchars($servicio_a_editar['mod_ser']); ?>">

        <button type="submit">Guardar Cambios</button>
        <button type="button" onclick="window.location.href='servicios.php'">Cancelar</button>
    </form>
    <?php endif; ?>

    <div class="search-filter-container">
        <form method="GET" action="servicios.php" class="search-form">
            <input type="text" name="busqueda" placeholder="Buscar por nombre o descripción" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>">
            <button type="submit">Buscar</button>
        </form>

        <form class="filter-form" style="display: none;">
            </form>
    </div>

    <div>
        <h3>Lista de Servicios</h3>
        <div class="tabla-centro">
            <table class="tabla-servicios">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nombre del Servicio</th>
                        <th>Descripción</th>
                        <th>Modalidad</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($servicios)): ?>
                        <?php foreach ($servicios as $servicio): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($servicio['cod_ser']); ?></td>
                                <td><?php echo htmlspecialchars($servicio['nom_ser']); ?></td>
                                <td><?php echo htmlspecialchars($servicio['des_ser'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($servicio['mod_ser'] ?? ''); ?></td>
                                <td class="acciones">
                                    <a href="servicios.php?editar=<?php echo $servicio['cod_ser']; ?>" class="btn-edit">🖍</a>
                                    <form method="POST" action="../../controller/gestion_servicios.controller.php">
                                        <input type="hidden" name="accion" value="eliminar">
                                        <input type="hidden" name="cod_ser" value="<?php echo $servicio['cod_ser']; ?>">
                                        <button type="submit" class="btn-delete" onclick="return confirm('¿Estás seguro de eliminar este servicio?')">✖</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5">No se encontraron servicios.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>