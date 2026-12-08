<?php

    /*
        este es
        un comentario
        de muchas
        lineas
    */
    
    // Comentario de una Linea
    $nombre = "Pedro";

    //Declaracion de una constante
    define("PRECIO",17.50);

    //mostrar texto en pantalla
    echo($nombre . "<br>");
    echo(PRECIO);

    //Sentencia de control IF
    $num = 15;

    if($num > 10){
        echo("El número es mayor que 10, el número es
        $num");
    }
    else{
        echo("El número no es mayor que 10");
    }

    //Sentencia de control SWITCH
    $opc = 5;
    switch($opc){
        case 1:
        break;

        case 2:
        break;

        case 3:
        break;

        case 4:
        break;

        case 5:
        break;

        default:

        break;
    }
    
    //Sentencia de control WHILE
    $vueltas = 0;
    while($vueltas < 10){
            $vueltas++; //contador
            echo "Vuelta número $vueltas <br>";
    }

    //Sentencia de control DO-WHILE
    do{
            $vueltas--;
            echo "Vuelta número $vueltas <br>";
    }while($vueltas > 0); //tiene que ir al lado de la llave

    //arreglos
    $nums = [1,2,3,4,5]; //cuidado con las comas ','
    $nums2 = array();

    //Ciclo controlado FOR
    for($idx=0 ; $idx<5 ; $idx++){//el ; es para separar cada condicion
        echo $nums[$idx];
    }

    foreach ($nums as $valor ) {
        echo $valor; //es similar al de arriba, pero mas sencillo
    }
    
?>