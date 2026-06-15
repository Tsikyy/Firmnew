<?php


function dbconnect()
{
    static $connect = null;
    if( $connect === null){

        $connect = mysqli_connect('localhost','root','','tp_music');
        
        if(!$connect){
         
            die('il y a erreur sur la base de donne : ' .mysqli_connect_error() );
        
        }
        mysqli_set_charset($connect,'utf8mb4');
    }

    return $connect;

}

function supprime_artiste ($artiste) {

    $requete = "DELETE FROM artists WHERE name='$artiste' ";
    
        $mtambatra = mysqli_query(dbconnect(), $requete);
   
}

function supprime_album ($album) {

    $requete = "DELETE FROM albums WHERE title='$album' ";
    
        $mtambatra = mysqli_query(dbconnect(), $requete);

    
}

function supprime_song ($hira) {

    $requete = "DELETE FROM songs WHERE title='$hira' ";
    
        $mtambatra = mysqli_query(dbconnect(), $requete);

    
}


?>