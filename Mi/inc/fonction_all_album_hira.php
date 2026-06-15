<?php

function connexion()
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

function all_hira_Id_album ($album ){

    $sql = " SELECT songs.title as lohateny,duration,sary FROM albums JOIN songs ON albums.id=songs.album_id WHERE albums.title= '$album' ";
    $nes = mysqli_query(connexion(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

}


function all_hira_Id_album_q_la_chanson ($sing ){

    $sql = " SELECT songs.title as chapitre,duration,songs.sary as sary,name as anarana FROM albums JOIN songs ON albums.id=songs.album_id JOIN artists ON artists.id=songs.artist_id  WHERE songs.title= '$sing' ";
    $nes = mysqli_query(connexion(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

}



?>