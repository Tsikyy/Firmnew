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

function recherche ( $le_hotadiavina ) {

    $mot = "%" .$le_hotadiavina. "%" ;
    $requete = " SELECT * FROM artists JOIN albums ON albums.artist_id=artists.id JOIN songs ON songs.artist_id=artists.id
     WHERE name LIKE '%s' OR albums.title LIKE '%s' OR songs.title LIKE '%s'  "  ;
    // $requete = "SELECT * FROM songs WHERE id='%s'" ;
    $requete = sprintf($requete, $mot, $mot, $mot );

    $mtambatra = mysqli_query(dbconnect(), $requete);
    $resultat = array();
    
    while ( $nouv = mysqli_fetch_assoc($mtambatra) ){
        $resultat[] = $nouv ;
    };
    mysqli_free_result($mtambatra);
    return $resultat;

}

function propos_du_recherche ($ito ) {

    $toFound = "%" .$ito. "%"; 
    $sql = " SELECT name as anarana FROM artists WHERE name LIKE '%s' UNION SELECT title as anarana FROM albums WHERE albums.title LIKE '%s'
     UNION SELECT title as anarana FROM songs WHERE  songs.title LIKE '%s'  ";
    $sql = sprintf ( $sql, $toFound, $toFound, $toFound );

    
    $mtambatra = mysqli_query(dbconnect(), $sql);
    $resultat = array();

    while ( $nouv = mysqli_fetch_assoc($mtambatra) ){
        $resultat[] = $nouv ;
    };
    mysqli_free_result($mtambatra);
    return $resultat;
}

?>