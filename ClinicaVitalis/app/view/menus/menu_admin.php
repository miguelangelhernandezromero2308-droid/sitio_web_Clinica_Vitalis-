<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Menú Administrador - Clínica Vitalis</title>
      <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <style>
        body {
      font-family: 'Times New Roman', Times, serif;
      margin: 0;
      background: #f4f4f4;
      background-image: url("../img/clinica.webp"); 
      background-size: cover;
      background-position: center;
      color: #003f6b;
    }

    header {
      background-color: #005b96;
      color: white;
      padding: 20px;
      text-align: center;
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

    .hero {
      padding: 60px 20px;
      background-size: cover;
      background-position: center;
      text-align: center;

    }
    .contenedor {
      padding: 40px 20px;
      max-width: 1000px;
      margin: auto;
      background: white;
      box-shadow: 10px 10px 20px rgba(0.5, 0.5, 0.5, 0.5);
      padding: 40px;
      margin: 50px 450px 0 auto;
    }
    .servicios {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
    }

    .servicio {
      flex: 1 1 30%;
      background: #e6f0fa;
      padding: 20px;
      border-radius: 8px;
    }

    footer {
      background-color: #003f6b;
      color: white;
      text-align: center;
      padding: 20px;
      margin-top: 40px;
    }
    .nav-right{
      color: #f4f4f4;
    }

    header {
      background-color: #005b96;
      color: white;
      padding: 55px 20px;
      text-align: center;
    }

    header h1 {
      margin: 0 0 10px;
      font-size: 28px;
    }

    header p {
      margin: 0;
      font-size: 16px;
      opacity: 0.9;
    }


    .card {
      background: white;
      padding: 10px 10px;
      border-radius: 10px;
      box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
      text-align: center;
      transition: transform 0.3s, box-shadow 0.3s;
      width: 50%;
      background-color: #dbf0ffff;      
    }

    .servicio:hover {
      transform: translateY(-6px);
      box-shadow: 0 10px 10px rgba(0, 0, 0, 0.1);
    }

    .servicio h3 {
      margin-bottom: 15px;
      color: #003e73;
      font-size: 20px;
    }

    .servicio a {
      text-decoration: none;
      background-color: #007acc;
      color: white;
      padding: 10px 20px;
      border-radius: 6px;
      display: inline-block;
      transition: background-color 0.2s ease;
    }

    .servicio a:hover {
      background-color: #005b96;
    }

    .logout {
      text-align: center;
      margin: 50px 0 30px;
    }

    .logout a {
      background-color: #c0392b;
      color: white;
      padding: 12px 25px;
      border-radius: 8px;
      text-decoration: none;
      font-weight: 600;
      transition: background-color 0.3s ease;
    }

    .logout a:hover {
      background-color: #a93226;
    }
  </style>
</head>
<body>
  <header style="position: relative;">
    <img src="../img/vitalis.png" style="position: absolute; top: 10px; left: 10px; height: 140px;">
    <h1 style="text-align: center;">Clínica Vitalis</h1>
  </header>

  <nav>
    <div class="nav-left">
      <a href="../login.php">Cerrar Sesion</a>
                  <a href="#">Inicio</a>
                  <a href="../menus/hel.html">Soporte Guia</a>
    </div>
    <div class="nav-right">
      <h1>Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?></h1>
    </div>
  </nav>

  <div class="contenedor"><center>
  <div class="servicios">
    <div class="servicio">
      <h3>Gestión de Usuarios</h3>
      <a href="../gestion/usuarios.php">Gestionar Usuarios</a>
    </div>

    <div class="servicio">
      <h3>Gestión de Turnos</h3>
      <a href="../gestion/turnos.php">Ver y Modificar Turnos</a>
    </div>

    <div class="servicio">
      <h3>Tipos de Identificación</h3>
      <a href="../gestion/tipos_identificacion.php">Modificar Tipos</a>
    </div>

    <div class="servicio">
      <h3>Gestión de Servicios</h3>
      <a href="../gestion/servicios.php">Gestionar Servicios</a>
    </div>

    <div class="servicio">
      <h3>Gestión de Roles</h3>
      <a href="../gestion/rol.php">Gestionar Roles</a>
    </div></center>
  </div>
  </div>
  <footer>
    <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
  </footer>

</body>
</html>