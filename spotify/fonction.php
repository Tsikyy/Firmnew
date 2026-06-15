<?php
function dbconnect()
{
    static $connect = null;
    if($connect === null){
        $connect = mysqli_connect('localhost','root','','tp_music');

        if (!$connect){
            die('Ereur de connexion a la base de donnes: ' . mysqli_connect_error());
        }
        mysqli_set_charset($connect, 'utf8ab4');
    }
    return $connect;
}
function lg1(){
    $sql = "SELECT * FROM users";
    echo $sql;
    $nes = mysqli_query(dbconnect(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

}
