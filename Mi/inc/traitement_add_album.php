<?php 

include('fonction_add_album.php');

$album_a_ajouter = $_GET['album_tiana_ampidirina'];
$le_chanteur = $_GET['artiste_correspondant_album'];


$verif_album_oe_efa_misy_ve = add_album ($album_a_ajouter , $le_chanteur ) ;


    if($verif_album_oe_efa_misy_ve == "efa misy an le album compose io"){

        header("location: ../pages/acceuil.php");
    }
    if ($verif_album_oe_efa_misy_ve == "mbola tsisy"){
        
        header("location: ../pages/erreur.php");

    }

?>