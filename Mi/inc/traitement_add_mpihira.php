<?php 

include('fonction_add_artiste.php');

$artiste_antsika = $_GET['mpihira'];

$verif_artiste = add_mphira ($artiste_antsika) ;


    if($verif_artiste == "efa misy an le artiste compose io"){

        header("location: ../pages/acceuil.php");
    }
    if ($verif_artiste == "mbola tsisy"){
        
        header("location: ../pages/erreur.php");

    }






?>