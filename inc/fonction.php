<?php 
  function dbconnect() {
    static $connect = null;
    if($connect == null) {
        $connect = mysqli_connect('localhost','root','','employees');
        if(!$connect) {
            die('Error of connexion to the base'.mysqli_connect_error());
        }
        mysqli_set_charset($connect,'utf8mb4');
    }
    return $connect;
}



function maka_departemts_retra()
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT * FROM departments" ;
    $mtambatra = mysqli_query(dbconnect(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}




?>