<?php
function hiconnectiavana()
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

function get_users(){
    $sql="SELECT * FROM users";
    $news_req = mysqli_query(hiconnectiavana(),$sql);
    $resultat = array();
    while($news = mysqli_fetch_assoc($news_req)){
        $resultat[] = $news;
    }
    mysqli_free_result($news_req);
    return $resultat;
}

function id_user($user){
    $liste_users=get_users();
    $count=0;
    foreach($liste_users as $ligne){
        if($ligne['username']==$user){
            return $ligne['id'];
        }
    }
    // return $count;
}

function add_playlist ($playplay, $utilisteur) {

    $hi_connectiavana = hiconnectiavana();

        $requete_ts_artsites = "SELECT * FROM playlists WHERE name= '$playplay' ";
        $fanatsofohana = mysqli_query ($hi_connectiavana , $requete_ts_artsites) ;

    $playlist_dj_existant = mysqli_fetch_assoc ($fanatsofohana) ;

    if($playlist_dj_existant){

        return "efa misy an le artiste compose io";
    }

    else{

        $id = id_user($utilisteur);
        $insetion_nouv_donnees = " INSERT INTO playlists (id , name , user_id ) VALUES ( NULL , '$playplay' , '$id' ) " ;
        mysqli_query ($hi_connectiavana , $insetion_nouv_donnees);
        
//   return "mbola tsisy";
        return "efa misy an le artiste compose io";
  
    }
}
?>