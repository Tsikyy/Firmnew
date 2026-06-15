<?php

function connexion() {

    static $connect= null;
    if ($connect==null) {

        $connect==mysql_connect('localhost', 'root','','tp_music');
        if(!$connect) {
            die('Error of connexion to the base'.mysqli_connect_error());
        }
        mysqli_set_charset($connect,'utf8mb4');
    }
    return $connect;
    
}

function get_artiste(){
    $sql="SELECT * FROM artists";
    $news_req = mysqli_query(dbconnect(),$sql);
    $resultat = array();
    while($news = mysqli_fetch_assoc($news_req)){
        $resultat[] = $news;
    }
    mysqli_free_result($news_req);
    return $resultat;
}

function modifier_artiste () {

    $ts_artistes = get_artiste();
    

}


?>