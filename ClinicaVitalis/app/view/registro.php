<?php
require_once __DIR__ . "/../controller/funcion.php";
$conn = conectarBD();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registro - Clínica Vitalis</title>
        <link rel="shortcut icon" type="image/x-icon" href="img/vitalisblan.png">
  <style>
         body {
            font-family: 'Times New Roman', Times, serif;
            background: #e6f0fa;
            margin: 0;
            padding: 0;
            background-image: url(img/clinic1.avif);
            background-size: cover;
            background-position: center;
        }

    .registro-container {
            width: 40%;
            height: 882px; 
            margin: 0px 1100px 0 auto;
            padding: 30px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
    }

    h2 {
      text-align: center;
      color: #005b96;
    }

    input, select {
      width: 60%;
      height: 2%;
      padding: 10px;
      margin: 10px 0 15px;
      border: 1px solid #ccc;
      border-radius: 20px;
    }

        button {
            background-color: #005b96;
            color: white;
            border: none;
            padding: 12px;
            cursor: pointer;
            border-radius: 20px;
            width: 45%;
        }
    button:hover {
      background-color: #004c80;
    }

    .login-link {
      text-align: center;
      margin-top: 15px;
    }

    .login-link a {
      color: #005b96;
      text-decoration: none;
    }

    .id {
       width: 63%;
      height: 2%;
      padding: 10px;
      margin: 10px 0 15px;
      border: 1px solid #ccc;
      border-radius: 20px;
    }
  </style>
</head>
<body>
 
<div class="registro-container">
        <img src="img/vitalisblan.png" style="position: absolute; top: 10px; left: 10px; height: 150px;">
    <h2>Registro de Usuario</h2>

    <form method="POST" action="../controller/Usuario.Controller.php"><center>
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="apellido" placeholder="Apellido" required>
        <input type="email" name="correo" placeholder="Correo" required>
        <input type="tel" name="telefono" placeholder="Teléfono" required>
        <input type="text" name="direccion" placeholder="Dirección" required>
        <input type="date" name="fecha_nac" placeholder="Fecha_nac" required>
        <input type="password" name="clave" placeholder="clave" required>
        <select class="id" name="tipo_identificacion" required>
            <option value="">Seleccione tipo de identificación</option>
            <?php
            // Consultar los tipos de identificación desde la base de datos
            $sql_tipos_id = "SELECT cod_tiid, nom_tiid FROM tipoidentificacion";
            $resultado_tipos_id = $conn->query($sql_tipos_id);

            if ($resultado_tipos_id->num_rows > 0) {
                while ($fila_tipo_id = $resultado_tipos_id->fetch_assoc()) {
                    echo '<option value="' . htmlspecialchars($fila_tipo_id['cod_tiid']) . '">' . htmlspecialchars($fila_tipo_id['nom_tiid']) . '</option>';
                }
            }
            ?>
        </select> 
        <input type="text" name="identificacion" placeholder="Identificación" required>

        <button type="submit" name="registrar">Registrarse</button>
    </form></center>

    <div class="login-link">
        ¿Ya tienes una cuenta? <a href="../view/login.php">Inicia sesión</a>
    </div>
</div>
</body>
</html>
