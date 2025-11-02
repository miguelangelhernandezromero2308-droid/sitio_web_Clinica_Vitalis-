
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión - Clínica Vitalis</title>
          <link rel="shortcut icon" type="image/x-icon" href="img/vitalisblan.png">
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            background: #e6f0fa;
            margin: 0;
            padding: 0;
            background-image: url(img/clinic.avif);
            background-size: cover;
            background-position: center;
        }

    .login-container {
            width: 40%;
            height: 882px; 
            margin: 0px 0px 0 auto;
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
 
        input[type="email"], input[type="password"] {
            width: 95%;
            padding: 10px;
            margin: 3px 0 6px;
            border: 1px solid #ccc;
            border-radius: 20px;
        }

        button {
            width: 100%;
            background-color: #005b96;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #004c80;
        }

        .registrarse {
            width: 100%;
            margin-top: 20px;
            text-align: center;
            color: #005b96;
        }
        a{
            color:rgb(6, 61, 97);
        }

        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }
        .iniciar{
            border-radius: 20px;
            width: 105%;
        }
    </style> 
</head>
<body>

    <div class="login-container">
        <img src="img/vitalisblan.png" style="position: absolute; top: 10px; right: 10px; height: 150px;">
      <a href="../index.html" style="position: absolute; top: 30px; right: 750px;">⬅</a>
  </nav>
        <h2>Iniciar Sesión</h2>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <?php
                switch ($_GET['error']) {
                    case 'credenciales':
                        echo "Correo o contraseña incorrectos.";
                        break;
                    case 'cuenta_inactiva':
                        echo "Su cuenta está inactiva. Por favor, contacte al administrador.";
                        break;
                    default:
                        echo "Correo o contraseña incorrectos.";
                        break;
                }
                ?>
            </div>
        <?php endif; ?>


        <form method="POST" action="../controller/login.controller.php">
                <div class="inputbox">
                    <label for="email"><h3><strong>Correo</strong></h3></label>
                    <ion-icon name="mail-outline"></ion-icon>
                    <input type="email" name="email" required  >
                </div>

                <div class="inputbox password-box">
                    <label for="password"><h3><strong>Contraseña</strong></h3></label>
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <input type="password" id="password" name="password" required  >
                </div><br>

                <button class="iniciar" type="submit" >Iniciar sesión</button>


        <div class="registrarse">
            ¿No tienes una cuenta? <a href="../view/registro.php">Regístrate aquí</a>
        </div>
    </div>

</body>
</html>
 