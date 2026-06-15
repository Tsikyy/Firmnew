<?php 
  function dbconnect() {
    static $connect = null;
    if($connect == null) {
        $connect = mysqli_connect('localhost','root','','tp_music');
        if(!$connect) {
            die('Error of connexion to the base'.mysqli_connect_error());
        }
        mysqli_set_charset($connect,'utf8mb4');
    }
    return $connect;
}

function Artiste($mpihira){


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
function misy_artiste($artiste){
    $liste_artists=get_artiste();
    $count=0;
    foreach($liste_artists as $ligne){
        if($ligne['name']==$artiste){
            $count=$count+1;
        }
    }
    return $count;
}

function add_artists($artiste){
    $misy_ve= misy_artiste($artiste);
    if($misy_ve==0){
        $connect = dbconnect();
    $sql="INSERT INTO artists VALUES(NULL,$artists)";
    // echo $sql;
    $news_req = mysqli_query(dbconnect(),$sql);

    }
    }
function mampiditra($artiste){
$misy_ve=misy_artiste($artiste);
if($misy_ve==0){

}

}
function id_artiste($artiste){
    $liste_artists=get_artiste();
    $count=0;
    foreach($liste_artists as $ligne){
        if($ligne['name']==$artiste){
            return $ligne['id'];
        }
    }
    // return $count;
}

function add_song($song,$artiste ,$duration){
    $connect = dbconnect();

    $requete_ts_artsites = "SELECT * FROM artists WHERE name= '$artiste' ";
    $fanatsofohana = mysqli_query (dbconnect() , $requete_ts_artsites) ;
    $mpihira_dj_existant = mysqli_fetch_assoc ($fanatsofohana) ;

if($mpihira_dj_existant){
            
        $id= id_artiste($artiste);
        $sql="INSERT INTO songs(id,title,duration,artist_id,album_id) VALUES(NULL,'$song','$duration','$id',NULL)";
        // echo $sql;
        $news_req = mysqli_query(dbconnect(),$sql);
    
} 
else{

    $insetion_nouv_donnees = " INSERT INTO artists (id , name ) VALUES ( NULL , '$artiste' ) " ;
    mysqli_query (dbconnect() , $insetion_nouv_donnees);

        $id= id_artiste($artiste);
        $sql="INSERT INTO songs(id,title,duration,artist_id,album_id) VALUES(NULL,'$song','$duration','$id',NULL)";
        // echo $sql;
        $news_req = mysqli_query(dbconnect(),$sql);

    }

}


?>