<?php 

include('fonction_add_playlist.php');
// include("../inc/fonct.php");


$playlist_antsika = $_GET['le_playlistttt'];

session_start();
$verif_artiste = add_playlist ($playlist_antsika,  $_SESSION["user"] ) ;


    if($verif_artiste == "efa misy an le artiste compose io"){

        echo "okey";
        header("location: ../pages/ts_Ma_playlist.php");
    }
    if ($verif_artiste == "mbola tsisy"){
        
        header("location: ../pages/erreur.php");

    }


?>