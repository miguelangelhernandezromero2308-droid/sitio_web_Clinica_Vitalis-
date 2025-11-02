<?php
session_start();

require_once "../../model/gestion.usuarios.php";

$busqueda = isset($_GET['busqueda']) ? $_GET['busqueda'] : null;
$roles_filtrados = isset($_GET['roles']) && is_array($_GET['roles']) ? $_GET['roles'] : [];

$usuarios = Usuario::listar($busqueda, $roles_filtrados);

if (isset($_GET['mensaje'])) {
    echo "<p style='color: green;'>".$_GET['mensaje']."</p>";
}
if (isset($_GET['error'])) {
    echo "<p style='color: red;'>".$_GET['error']."</p>";
}

$usuario_a_editar = null;
if (isset($_GET['editar']) && is_numeric($_GET['editar'])) {
    $id_editar = $_GET['editar'];
    $usuario_a_editar = Usuario::obtenerPorId($id_editar);

    if (!$usuario_a_editar) {
        echo "<p style='color: red;'>Usuario no encontrado para editar.</p>";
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
    <title>Gestión de Usuarios</title>
          <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <style>
        body {
            background-color: #0a2a36;
            font-family: Arial, sans-serif;
            color: white;
            margin: 0;
            padding: 0;
                  font-family: 'Times New Roman', Times, serif;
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
            gap: 2px;
            margin-bottom: 2px;
            align-items: flex-start;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 8px;
            border: 1px solid #ddd;
            width: 500px;
            justify-content: center;
            justify-items: center;
            justify-self: center;
        }


        .search-form button, .filter-form button {
            padding: 10px 15px;
            background-color: #006ea1ff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 120px;
        }

        .search-form button:hover, .filter-form button:hover {
            background-color: #0056b3;
                        width: 120px;
        }

        .filter-form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .filter-form input[type="checkbox"] {
            margin-right: 5px;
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

/* Tabla */
.tabla-usuarios {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}
.tabla-centro {
  display: flex;
  justify-content: center;
  margin-top: 20px;
}


    </style>
</head>
<body>

<header>
      <nav class="hi">
                    <img src="../img/vit.png" style="width: 120px;">
        <h1>Gestión de Usuarios</h1>
      <a href="../menus/menu_admin.php">⬅</a>
  </nav>
</header>

<div class="contenedor-gestion">
    <h2>Agregar Nuevo Usuario</h2>
<form method="POST" action="../../controller/gestion_usuarios.controller.php">
    <input type="hidden" name="accion" value="agregar">

    <input type="text" id="nombre" name="nom_usu" placeholder="Nombre" required>
    <input type="text" id="apellido" name="ape_usu" placeholder="Apellido" required>
    <input type="text" id="numId" name="numId_usu" placeholder="Número de Identificación" required>

    <select id="tipo_identificacion" name="cod_tiid" required>
        <option value="">Seleccione tipo de identificación</option>
        <?php
        $conexion = conectarBD();
        $sqlTiposIdAgregar = "SELECT cod_tiid, nom_tiid FROM tipoidentificacion";
        $resultadoTiposIdAgregar = $conexion->query($sqlTiposIdAgregar);
        if ($resultadoTiposIdAgregar->num_rows > 0) {
            while ($filaTipoIdAgregar = $resultadoTiposIdAgregar->fetch_assoc()) {
                echo '<option value="' . htmlspecialchars($filaTipoIdAgregar['cod_tiid']) . '">' . htmlspecialchars($filaTipoIdAgregar['nom_tiid']) . '</option>';
            }
        }
        $conexion->close();
        ?>
    </select>

    <input type="email" id="correo" name="cor_usu" placeholder="Correo electrónico" required>
    <input type="text" id="telefono" name="tel_usu" placeholder="Teléfono">
    <input type="text" id="direccion" name="dir_usu" placeholder="Dirección">
    <input type="date" id="fechaNacimiento" name="fechaNa_usu">

    <select id="rol" name="cod_rol" required>
        <option value="">Seleccione un rol</option>
        <?php
        $conexion = conectarBD();
        $sqlRolesAgregar = "SELECT cod_rol, nom_rol FROM rol";
        $resultadoRolesAgregar = $conexion->query($sqlRolesAgregar);
        if ($resultadoRolesAgregar->num_rows > 0) {
            while ($filaRolAgregar = $resultadoRolesAgregar->fetch_assoc()) {
                echo '<option value="' . htmlspecialchars($filaRolAgregar['cod_rol']) . '">' . htmlspecialchars($filaRolAgregar['nom_rol']) . '</option>';
            }
        }
        $conexion->close();
        ?>
    </select>

    <select id="estado" name="cod_est" required>
        <option value="">Seleccione estado</option>
        <?php
        $conexion = conectarBD();
        $sqlEstadosAgregar = "SELECT cod_est, nom_est FROM estado";
        $resultadoEstadosAgregar = $conexion->query($sqlEstadosAgregar);
        if ($resultadoEstadosAgregar->num_rows > 0) {
            while ($filaEstadoAgregar = $resultadoEstadosAgregar->fetch_assoc()) {
                echo '<option value="' . htmlspecialchars($filaEstadoAgregar['cod_est']) . '">' . htmlspecialchars($filaEstadoAgregar['nom_est']) . '</option>';
            }
        }
        $conexion->close();
        ?>
    </select>

    <div style="grid-column: span 2;">
        <input type="password" id="contrasena" name="con_usu" placeholder="Contraseña" required>
        <small>Máximo 10 caracteres.</small>
    </div>

    <button type="submit">Agregar Usuario</button>
</form>

    <?php if ($mostrar_editar): ?>
    <h2>Editar Usuario</h2>
    <form id="formEditarUsuario" class="edit-form" method="POST" action="../../controller/gestion_usuarios.controller.php">
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="cod_usu" value="<?php echo htmlspecialchars($usuario_a_editar['cod_usu']); ?>">

        <input type="text" name="nom_usu" placeholder="Nombre" required value="<?php echo htmlspecialchars($usuario_a_editar['nom_usu']); ?>">
        <input type="text" name="ape_usu" placeholder="Apellido" required value="<?php echo htmlspecialchars($usuario_a_editar['ape_usu']); ?>">
        <input type="text" name="numId_usu" placeholder="Número de Identificación" required value="<?php echo htmlspecialchars($usuario_a_editar['numId_usu']); ?>">

        <select name="cod_tiid" required>
            <option value="">Seleccione tipo de identificación</option>
            <?php
            $conexion = conectarBD();
            $sqlTiposIdEditar = "SELECT cod_tiid, nom_tiid FROM tipoidentificacion";
            $resultadoTiposIdEditar = $conexion->query($sqlTiposIdEditar);
            if ($resultadoTiposIdEditar->num_rows > 0) {
                while ($filaTipoIdEditar = $resultadoTiposIdEditar->fetch_assoc()) {
                    $selectedTipoId = ($usuario_a_editar['cod_tiid'] == $filaTipoIdEditar['cod_tiid']) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($filaTipoIdEditar['cod_tiid']) . '" ' . $selectedTipoId . '>' . htmlspecialchars($filaTipoIdEditar['nom_tiid']) . '</option>';
                }
            }
            $conexion->close();
            ?>
        </select>

        <input type="email" name="cor_usu" placeholder="Correo electrónico" required value="<?php echo htmlspecialchars($usuario_a_editar['cor_usu']); ?>">
        <input type="text" name="tel_usu" placeholder="Teléfono" value="<?php echo htmlspecialchars($usuario_a_editar['tel_usu']); ?>">
        <input type="text" name="dir_usu" placeholder="Dirección" value="<?php echo htmlspecialchars($usuario_a_editar['dir_usu']); ?>">
        <input type="date" name="fechaNa_usu" value="<?php echo htmlspecialchars($usuario_a_editar['fechaNa_usu']); ?>">

        <select name="cod_rol" required>
            <option value="">Seleccione un rol</option>
            <?php
            $conexion = conectarBD();
            $sqlRolesEditar = "SELECT cod_rol, nom_rol FROM rol";
            $resultadoRolesEditar = $conexion->query($sqlRolesEditar);
            if ($resultadoRolesEditar->num_rows > 0) {
                while ($filaRolEditar = $resultadoRolesEditar->fetch_assoc()) {
                    $selectedRol = ($usuario_a_editar['cod_rol'] == $filaRolEditar['cod_rol']) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($filaRolEditar['cod_rol']) . '" ' . $selectedRol . '>' . htmlspecialchars($filaRolEditar['nom_rol']) . '</option>';
                }
            }
            $conexion->close();
            ?>
        </select>

        <select name="cod_est" required>
            <option value="">Seleccione estado</option>
            <?php
            $conexion = conectarBD();
            $sqlEstadosEditar = "SELECT cod_est, nom_est FROM estado";
            $resultadoEstadosEditar = $conexion->query($sqlEstadosEditar);
            if ($resultadoEstadosEditar->num_rows > 0) {
                while ($filaEstadoEditar = $resultadoEstadosEditar->fetch_assoc()) {
                    $selectedEstado = ($usuario_a_editar['cod_est'] == $filaEstadoEditar['cod_est']) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($filaEstadoEditar['cod_est']) . '" ' . $selectedEstado . '>' . htmlspecialchars($filaEstadoEditar['nom_est']) . '</option>';
                }
            }
            $conexion->close();
            ?>
        </select>

        <div style="grid-column: span 2;">
            <input type="password" name="con_usu" placeholder="Nueva Contraseña (opcional)">
            <small>Máximo 10 caracteres. Dejar en blanco para no cambiar.</small>
        </div>

        <button type="submit">Guardar Cambios</button>
        <button type="button" onclick="window.location.href='usuarios.php'">Cancelar</button>
    </form>
<?php endif; ?>

 <div class="search-filter-container">

        <form method="GET" action="usuarios.php" class="filter-form" style="color: #003e73;">
            <label>Filtrar por Rol:</label><br>
            <input type="checkbox" name="roles[]" value="1" <?php if (isset($_GET['roles']) && in_array(1, $_GET['roles'])) echo 'checked'; ?>> Administrador<br>
            <input type="checkbox" name="roles[]" value="2" <?php if (isset($_GET['roles']) && in_array(2, $_GET['roles'])) echo 'checked'; ?>> Paciente<br>
            <input type="checkbox" name="roles[]" value="11" <?php if (isset($_GET['roles']) && in_array(11, $_GET['roles'])) echo 'checked'; ?>> Médico<br>
            <input type="checkbox" name="roles[]" value="4" <?php if (isset($_GET['roles']) && in_array(4, $_GET['roles'])) echo 'checked'; ?>> Auxiliar<br>
            <input type="checkbox" name="roles[]" value="5" <?php if (isset($_GET['roles']) && in_array(5, $_GET['roles'])) echo 'checked'; ?>> Recepcionista<br>
                        <button type="submit"><cemter>Filtrar</cemter></button>
                    <form method="GET" action="usuarios.php" class="search-form">
            <input type="text" name="busqueda" placeholder="Buscar por nombre, apellido, ID o correo" value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>">
            <center><button type="submit">Buscar</button></center>
        </form>
    </div>

    <div>
        <div class="tabla-centro">
            <table class="tabla-usuarios">
        <thead>
    <tr>
        <th>Nombre</th>
        <th>Apellido</th>
        <th>Número de Identificación</th>
        <th>Tipo de Identificación</th> <th>Correo</th>
        <th>Teléfono</th>
        <th>Dirección</th>
        <th>Fecha de Nacimiento</th>
        <th>Rol</th>
        <th>Estado</th> <th>Acciones</th>
    </tr>
</thead> 
<tbody>
    <?php if (!empty($usuarios)): ?>
        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?php echo htmlspecialchars($usuario['nom_usu']); ?></td>
                <td><?php echo htmlspecialchars($usuario['ape_usu']); ?></td>
                <td><?php echo htmlspecialchars($usuario['numId_usu']); ?></td>
                <td><?php echo htmlspecialchars($usuario['nom_tipo_identificacion'] ?? ''); ?></td> <td><?php echo htmlspecialchars($usuario['cor_usu']); ?></td>
                <td><?php echo htmlspecialchars($usuario['tel_usu'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($usuario['dir_usu'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($usuario['fechaNa_usu'] ?? ''); ?></td>
                <td><?php echo htmlspecialchars($usuario['nom_rol']); ?></td>
                <td><?php echo htmlspecialchars($usuario['nom_estado'] ?? ''); ?></td> <td class="acciones">
                    <a href="usuarios.php?editar=<?php echo $usuario['cod_usu']; ?>" class="btn-edit">🖍</a>
                    <form method="POST" action="../../controller/gestion_usuarios.controller.php">
                        <input type="hidden" name="accion" value="eliminar">
                        <input type="hidden" name="cod_usu" value="<?php echo $usuario['cod_usu']; ?>">
                        <button type="submit" class="btn-delete" onclick="return confirm('¿Estás seguro de eliminar este usuario?')">✖</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="11">No se encontraron usuarios.</td></tr>
    <?php endif; ?>
</tbody>
    </table>
</div>
</body>
</html>
