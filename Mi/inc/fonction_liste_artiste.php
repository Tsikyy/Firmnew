<?php

function connex()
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




function maka_artistes_retra()
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT * FROM artists ORDER BY name ASC" ;
    $mtambatra = mysqli_query(connex(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}



function maka_albums_retra()
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT * FROM albums ORDER BY title ASC" ;
    $mtambatra = mysqli_query(connex(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}


function maka_hira_retra()
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT * FROM songs ORDER BY title ASC" ;
    $mtambatra = mysqli_query(connex(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}




?>