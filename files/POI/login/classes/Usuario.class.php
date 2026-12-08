<?php/* POO */

    class Usuario{
        
        //Atributos
        private $usu;
        private $pass;

        //Constructor
        function __construct($nom="", $pwd=""){
            $this->usu = $nom;
            $this->pass = $pwd;
        }
    }

?>