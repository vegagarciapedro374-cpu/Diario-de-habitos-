<?php

    session_start();
    if(!isset($_SESSION['usu'])){
        header("refresh:0; url=login_raiz.php");
        die();
    }

?>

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
        <h1>.:: LOGIN ::.</h1>
    </header>
    <main>
        <p>¡Bienvenido, <?php echo($_SESSION['usu']); ?>!</p>
        <p>Has iniciado sesión correctamente.</p>
        <form method="POST" action="services/logout.php">
            <input type="submit" value="Logout" name="req">
        </form>
    </main>