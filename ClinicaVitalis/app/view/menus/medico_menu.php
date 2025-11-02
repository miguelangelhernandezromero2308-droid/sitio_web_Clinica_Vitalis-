<?php

require_once '../../controller/MedicoController.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Panel del Médico - Clínica Vitalis</title>
          <link rel="shortcut icon" type="image/x-icon" href="../img/vitalisblan.png">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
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
      padding: 40px;
      text-align: center;
      height: 100%;
    }
    
        header h1 {
      margin: 0 0 10px;
      font-size: 32px;
    }
    
    nav {
      background-color: #003f6b;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 20px;
      height: 70px;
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
      background-color: #ffffffff;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
      height: 40%;
      width: 50%;
      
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
      margin-top: 71px;
    }
    .nav-right{
      color: #f4f4f4;
    }
        .servicio h3 {
      color: #0077b6;
      margin-bottom: 10px;
      font-size: 1.3rem;
    }
    

    </style>
</head>
<body>
  <header style="position: relative;">
    <img src="../img/vitalis.png" style="position: absolute; top: 10px; left: 10px; height: 140px;">
    <h1 style="text-align: center;"><strong>Clínica Vitalis</strong></h1>
    <p style="text-align: center;">Cuidando tu salud con excelencia y compromiso</p>
  </header>

  <nav>
    <div class="nav-left">
      <a href="../login.php">Cerrar Sesion</a>
      <a href="#" >Inicio</a>
      <a href="#" >Mis Citas</a>
      <a href="#" >Pacientes</a>
      <a href="#" >Configuración</a>
    </div>
    <div class="nav-right">
      <h1>Bienvenido, <?php echo $_SESSION['usuario_nombre'];?> (Medico) </h1>
    </div>
  </nav>
  <center>
  <div class="contenedor">
            <main class="flex-1 p-8">
                <h2 class="text-2xl font-bold" style="color: #003f6b;">Resumen de Citas</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-10">
                    <div class=" bg-opacity-95 rounded-2xl shadow-xl p-6 transform hover:scale-105 transition-transform duration-300" style="background-color: #dbf0ffff;">
                        <h3 class="text-xl font-bold" style="color: #0077b6; ">Cita Próxima</h3>
                        <?php if ($proximaCita): ?>
                            <p><span>Paciente:</span> <?php echo htmlspecialchars($proximaCita->nombre_paciente . ' ' . $proximaCita->apellido_paciente); ?></p>
                            <p><span>Servicio:</span> <?php echo htmlspecialchars($proximaCita->nombre_servicio); ?></p>
                            <p><span>Hora:</span> <?php echo htmlspecialchars(date('h:i A', strtotime($proximaCita->hora_tur))); ?></p>
                            <p><span>Fecha:</span> <?php echo htmlspecialchars(date('d/m/Y', strtotime($proximaCita->fecha_tur))); ?></p>
                        <?php else: ?>
                            <p>No hay citas próximas programadas.</p>
                        <?php endif; ?>
                    </div>

                    <div class="bg-opacity-95 rounded-2xl shadow-xl p-6 flex flex-col items-center justify-center transform hover:scale-105 transition-transform duration-300" style="background-color: #dbf0ffff;">
                        <h3 class="text-xl font-bold" style="color: #0077b6; ">Total de Citas Hoy</h3>
                        <p class="text-5xl font-extrabold text-gray-800"><?php echo htmlspecialchars($totalCitasHoy); ?></p>
                    </div>

                    <div class="bg-opacity-95 rounded-2xl shadow-xl p-6 flex flex-col items-center justify-center transform hover:scale-105 transition-transform duration-300"style="background-color: #dbf0ffff;">
                        <h3 class="text-xl font-bold"style="color: #0077b6; ">Pacientes Nuevos (hoy)</h3>
                        <p class="text-5xl font-extrabold text-gray-800">0</p>
                        <p class="text-sm text-gray-500 mt-2">(Requiere lógica adicional)</p>
                    </div>
                </div>

                <h2 class="text-2xl font-bold" style="color: #003f6b;">Todos Mis Turnos</h2>

                <div class="bg-white bg-opacity-95 rounded-2xl shadow-xl p-6 overflow-x-auto" style="background-color: #dbf0ffff;">
                    <?php if (!empty($todosLosTurnos)): ?>
                        <table class="min-w-full leading-normal">
                            <thead >
                                <tr >
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tl-xl"style="color: #0077b6; ">
                                        Código Turno
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider"style="color: #0077b6; ">
                                        Paciente
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider"style="color: #0077b6; ">
                                        Servicio
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider"style="color: #0077b6; ">
                                        Fecha
                                    </th>
                                    <th class="px-5 py-3 border-b-2 border-gray-200 bg-gray-100 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider rounded-tr-xl"style="color: #0077b6; ">
                                        Hora
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($todosLosTurnos as $turno): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($turno->cod_tur); ?></p>
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($turno->nombre_paciente . ' ' . $turno->apellido_paciente); ?></p>
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars($turno->nombre_servicio); ?></p>
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars(date('d/m/Y', strtotime($turno->fecha_tur))); ?></p>
                                        </td>
                                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                                            <p class="text-gray-900 whitespace-no-wrap"><?php echo htmlspecialchars(date('h:i A', strtotime($turno->hora_tur))); ?></p>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-gray-600 text-center py-4">No tienes turnos programados.</p>
                    <?php endif; ?>
                </div>

            </main>
        </div>
    </div>
    </div>
  <footer>
    <p>&copy; 2025 Clínica Vitalis. Todos los derechos reservados.</p>
  </footer>

</body>
</html>