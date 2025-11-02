<?php
session_start();
?>
 

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Clínica Vitalis</title>
        <link rel="shortcut icon" type="image/x-icon" href="img/vitalisblan.png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
  <style>

    .servicios {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 30px;
    }

    .servicio {
      background-color: #e0f2ff;
      border-radius: 12px;
      padding: 25px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      transition: transform 0.3s ease;
    }

    .servicio:hover {
      transform: translateY(-5px);
    }

    .servicio h3 {
      color: #0077b6;
      margin-bottom: 10px;
      font-size: 1.3rem;
    }

    .servicio p {
      font-size: 1rem;
      color: #444;
    }
        body {
      font-family: 'Times New Roman', Times, serif;
      margin: 0;
      background: #f4f4f4;
      background-image: url("img/clinica.webp"); 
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

  </style>
</head>
<body>

  <header style="position: relative;">
    <img src="img/vitalis.png" style="position: absolute; top: 10px; left: 10px; height: 140px;">
    <h1 style="text-align: center;">Clínica Vitalis</h1>
    <p style="text-align: center;">Cuidando tu salud con excelencia y compromiso</p>
  </header>

  <nav>
    <div class="nav-left">
      <a href="login.php">Cerrar Sesion</a>
      <a href="menus/nosotros.html">Nosotros</a>
      <a href="menus/paciente_servicios.php">Servicios</a>
      <a href="menus/paciente_turnos.php">Mis Turno</a>
      <a href="menus/contato.html">Contacto</a>
      <a href="menus/help.html">Soporte Guia</a>
    </div>
    <div class="nav-right">
      <h1>Bienvenido, <?php echo $_SESSION['usuario_nombre']; ?></h1>
    </div>
  </nav>

  <div class="hero">
   <h1>Atención médica integral 24/7</h1>
    <p><h2>Tu salud es nuestra prioridad</h2></p>
  </div>

  <div class="contenedor">
    <h2>Servicios Destacados</h2>
    <div class="servicios">
      <div class="servicio">
        <h3>Emergencias</h3>
        <p>Atención inmediata con personal altamente calificado.</p>
      </div>
      <div class="servicio">
        <h3>Consulta Externa</h3>
        <p>Especialistas en múltiples áreas de la salud.</p>
      </div>
      <div class="servicio">
        <h3>Laboratorio</h3>
        <p>Pruebas clínicas rápidas y confiables.</p>
      </div>
    </div>
  </div>

  <footer>
    <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
  </footer>

</body>
</html>