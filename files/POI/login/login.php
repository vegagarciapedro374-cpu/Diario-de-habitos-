<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>.:: LOGIN ::.</title>
    <link rel="icon" href="../imgs/favicon.png">
    <link rel="stylesheet" href="/POI/login/css/login.css">
</head>
<body>
    <header>
        <h1>.:: REGISTRO ::.</h1>
    </header>
    <main>
        <section>
            <form method="POST" action="services/usuario.php">
                <fieldset>
                    <legend>Ingresa tu nombre
                        Completo</legend>
                        <label for="nom">Ingresa tu nombre</label>
                        <input type="text" name="nom" id="nom"
                        placeholder="Nombre" required>
                        <br><br>
                        <label for="apat">Ingresa tu apellido paterno</label>
                        <input type="text" name="apat" id="apat"
                        placeholder="Ingresa tu apellido paterno" required>
                        <br><br>
                        <label for="amat">Ingresa tu apellido materno</label>
                        <input type="text" name="amat" id="amat"
                        placeholder="Ingresa tu apellido materno">
                        <label for="usuario">Ingresa tu usuario</label>
                        <input type="text" name="usuario" id="usuario"
                        placeholder="Usuario" required>
                        <br><br>
                        <label for="password">Ingresa tu contraseña</label>
                        <input type="password" name="password" id="password"
                        placeholder="Contraseña" required>
                        <br><br>
                        
                </fieldset>
                <input type="reset" value="Reiniciar">
                <input type="submit" value="Entrar" name="req">
            </form>
        </section>
    </main>
    <footer>
        <span>Derechos Reservados Alum.Pedro&copy; 
        2026</span>
    </footer>
</body>
</html>