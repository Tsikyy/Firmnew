<?php

include('fonction_Recherche.php');
session_start();

// $a_chercher = $_GET['valeur_cherchee'];
$_SESSION['a_chercher'] = $_GET['valeur_cherchee'];
$a_chercher = $_SESSION['a_chercher'];

// if (isset ($a_chercher) ) { 
    recherche ($a_chercher);

    header("Location:../pages/valina_Recherche.php");
    // exit(); 
// }

?>