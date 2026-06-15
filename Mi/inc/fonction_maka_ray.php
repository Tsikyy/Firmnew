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




function maka_artiste_ray($id)
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT * FROM artists WHERE id='%s'" ;
    $requete = sprintf($requete, $id );

    $mtambatra = mysqli_query(dbconnect(), $requete);

    $vao = mysqli_fetch_assoc($mtambatra);
        
    mysqli_free_result($mtambatra);

    return $vao;
}



function maka_album_ray($id)
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT * FROM albums WHERE id='%s'" ;
    $requete = sprintf($requete, $id );

    $mtambatra = mysqli_query(dbconnect(), $requete);

    $vao = mysqli_fetch_assoc($mtambatra);
        
    mysqli_free_result($mtambatra);

    return $vao;
}


function maka_hira_ray($id)
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT * FROM songs WHERE id='%s'" ;
    $requete = sprintf($requete, $id );

    $mtambatra = mysqli_query(dbconnect(), $requete);

    $vao = mysqli_fetch_assoc($mtambatra);
        
    mysqli_free_result($mtambatra);

    return $vao;
}



?>