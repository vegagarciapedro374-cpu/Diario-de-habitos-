<?php

    if(!isset($_REQUEST['login'])){
        header("refresh:0; url=../login.php");
        die();
    }

    $usu = $_REQUEST["usu"];
    $pass = $_REQUEST["pass"];
    $usulocal = "p-vega";
    $passlocal = "1234";

    if($usu == $usulocal){
        if($pass == $passlocal){
            echo("Bienvenido, cargando página...");
            http_response_code(201); /* el |header| para rederigir */
            session_start();
            $_SESSION['usu'] = $usu;
            header("refresh:5; url=../aceptacion.php");
            die();
        }
    }

    echo ("Acceso Denegado...");
    http_response_code(401);
    header("refresh:5; url=../rechazo.php");
    die();