<?php

function connexion() {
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

function historique_poste ($id) {

    $requete = "SELECT * FROM titles WHERE emp_no='$id' ORDER BY  from_date " ;
    $mtambatra = mysqli_query(connexion(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}
function historique_salaire ($id) {

    $requete = "SELECT * FROM salaries WHERE emp_no='$id' ORDER BY from_date " ;
    $mtambatra = mysqli_query(connexion(), $requete);

    $result = array();

        while ($vao = mysqli_fetch_assoc($mtambatra))
        {
            $result[]= $vao;
        }

    mysqli_free_result($mtambatra);

    return $result;
}






?>