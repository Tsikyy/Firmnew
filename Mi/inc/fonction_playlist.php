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


function get_users(){
    $sql="SELECT * FROM users";
    $news_req = mysqli_query(dbconnect(),$sql);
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

function all_playlist ($le_olona) {

    $id = id_user($le_olona);
    $requete = "SELECT * FROM playlists JOIN users ON users.id=playlists.user_id where user_id='$id' ";
    // $requete = " SELECT id,name,user_id,playlist_id,song_id,added_at FROM playlists JOIN playlist_songs ON playlists.id=playlist_songs.playlist_id WHERE user_id='$id'  ";
    $mampiditra = mysqli_query (dbconnect(), $requete );

    $tableau = array();
    while ( $valiny = mysqli_fetch_assoc($mampiditra) ) {
        $tableau[] = $valiny ;
    } 
    mysqli_free_result($mampiditra);
    return $tableau ;

}

function get_playlist(){
    $sql="SELECT * FROM playlists";
    $news_req = mysqli_query(dbconnect(),$sql);
    $resultat = array();
    while($news = mysqli_fetch_assoc($news_req)){
        $resultat[] = $news;
    }
    mysqli_free_result($news_req);
    return $resultat;
}

function id_playlist($playlist){
    $liste_playlis =get_playlist();
    $count=0;
    foreach($liste_playlis as $ligne){
        if($ligne['name']==$playlist){
            return $ligne['id'];
        }
    }
    // return $count;
}


function hira_du_playlist ($le_playlist){

    $id = id_playlist($le_playlist);
    $requete = " SELECT * FROM playlist_songs WHERE playlist_id='$id'  ";
    
    $mampiditra = mysqli_query (dbconnect(), $requete );
    $tableau = array();
    while ( $valiny = mysqli_fetch_assoc($mampiditra) ) {
        $tableau[] = $valiny ;
    } 
    mysqli_free_result($mampiditra);
    return $tableau ;

}

function get_songs () {
    $sql="SELECT * FROM songs";
    $news_req = mysqli_query(dbconnect(),$sql);
    $resultat = array();
    while($news = mysqli_fetch_assoc($news_req)){
        $resultat[] = $news;
    }
    mysqli_free_result($news_req);
    return $resultat;

}

function nom_hira ($id_hira) {

    $liste_hira =get_songs();
    $count=0;
    foreach($liste_hira as $ligne){
        if($ligne['id']==$id_hira){
            return $ligne['title'];
        }
    }

}
?>