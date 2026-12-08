<?php

    if(!isset($_REQUEST['req'])){
        header("refresh:0; url=../aceptacion.php");/*el aceptacion es el dash*/
        die();
    }

    session_start();
    session_destroy();
    header("refresh:0; url=../login.php");
    die();
?>