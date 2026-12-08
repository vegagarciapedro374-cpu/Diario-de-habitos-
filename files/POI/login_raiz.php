<?php

    session_start();
    if(isset($_SESSION['usu'])){
        header("refresh:0; url=imdex.php");
        die();
    }

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.:: LOGIN ::.</title>
    <link rel="icon" href="imgs/favicon.png">
    <link rel="stylesheet" href="login/css/login.css">
</head>
<body>
    <header>
        <h1>.:: LOGIN ::.</h1>
    </header>
    <main>
        <section>
            <form method="POST" action="login/services/login.php">
                <fieldset>
                    <legend>Ingresa tu nombre
                        Completo</legend>
                        <label for="usuario">Ingresa tu usuario</label>
                        <input type="text" name="usu" id="usu"
                         required>
                        <br><br>
                        <label for="pass">Contraseña</label>
                        <input type="password" name="pass" id="pass"
                        required>
                        <br><br>

                </fieldset>
                <!--<input type="reset" value="Reiniciar"> -->
                <input type="submit" value="Entrar"
                name="login">
            </form>
        </section>
    </main>
    <footer>
        <span>Derechos Reservados Alum.Pedro&copy; 
        2026</span>
    </footer>
</body>
</html>