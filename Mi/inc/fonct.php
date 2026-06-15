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

function get_user($nom,$pass)
{
    $sms="";
    $sql="SELECT * FROM users";
    $user_req = mysqli_query(dbconnect(),$sql);
    $result=array();
    while($user = mysqli_fetch_assoc($user_req)){

        // $_SESSION['user']=$user_req['username'];
        $result[] = $user;

        if($user['email']==$nom && $user['password']==$pass){
            
        session_start();
        $_SESSION['user']=$user['username'];
            mysqli_free_result($user_req);
            return $user['email'];
        }
    }

    mysqli_free_result($user_req);
    return false;
}

function verifie_inscription($usernom , $mail , $motdepasse){

    $connexion=dbconnect();

    $requete="SELECT * FROM users WHERE email= '$mail' AND password='$motdepasse' ";
    $val= mysqli_query($connexion, $requete);

    $utilisateur= mysqli_fetch_assoc($val);

    if ($utilisateur) {
            session_start();
            $_SESSION['user']=$utilisateur['username'];

            // header("location:acceuil.php");
            // exit();
            return "vrai";
    }
    else{
        $insetion_nouv_donnees= "INSERT INTO users (username, email, password) VALUES ('$usernom' , '$mail' , '$motdepasse')" ;
        mysqli_query($connexion , $insetion_nouv_donnees);

        session_start();
            $_SESSION['user']=$usernom;

            // header("location:acceuil.php");
            // exit();
            return "faux";

    }
}


// SELECT users.id as id_utilisateur,song_id, title, duration, artist_id, album_id FROM users JOIN likes ON users.id=likes.user_id JOIN songs ON songs.id=likes.user_id;
function verifie_like($id_hira, $id_olona){

    $connexion=dbconnect();

    $requete=" SELECT users.id as id_utilisateur,likes.song_id as id_music, title, duration, artist_id, album_id FROM users JOIN likes ON users.id=likes.user_id JOIN songs ON songs.id=likes.user_id WHERE songs.id like '$id_hira'  AND users.id='$id_olona' ";
    $val= mysqli_query($connexion, $requete);

    $utilisateur= mysqli_fetch_assoc($val);

    if ($utilisateur) {

            echo $requete;
            return "tsy misy";
    }
    else{
        $insetion_nouv_donnees= "INSERT INTO likes (user_id,  song_id ) VALUES ('$id_olona' , '$id_hira' )" ;
        mysqli_query($connexion , $insetion_nouv_donnees);

            return "efa avy natao anaty base";

    }
}


function les_5_chansons_aleatoires(){

    $sql = "SELECT name,songs.artist_id as num,songs.id as son,songs.title as sing,duration ,album_id,albums.title as albumm,release_year,songs.sary as sary FROM artists join songs on songs.artist_id = artists.id join albums on albums.artist_id = artists.id ORDER BY RAND() LIMIT 5 ";
    // echo $sql;
    $nes = mysqli_query(dbconnect(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

}


function les_5_artistes_aleatoires(){

    $sql = "SELECT name,songs.artist_id as num,songs.id as son,songs.title as sing,duration ,album_id,albums.title as albumm,release_year,artists.sary as sary  FROM artists join songs on songs.artist_id = artists.id join albums on albums.artist_id = artists.id ORDER BY RAND() LIMIT 10 ";
    // echo $sql;
    $nes = mysqli_query(dbconnect(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

}

function l_id_de_l_artiste_en_question($so){

    $sql = "SELECT name,songs.artist_id as num,songs.title as sing,duration ,album_id,albums.title as albumm,release_year FROM artists join songs on songs.artist_id = artists.id join albums on albums.artist_id = artists.id WHERE songs.title = '".$so."'";
    // echo $sql;
    $nes = mysqli_query(dbconnect(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;


}

function l_album_de_l_artiste_en_question($a){

    $sql = "SELECT name,songs.artist_id as num,songs.title as titre,duration ,album_id,albums.title as titre,release_year,image FROM artists join songs on songs.artist_id = artists.id join albums on albums.artist_id = artists.id WHERE name = '".$a."'";
    // echo $sql;
    $nes = mysqli_query(dbconnect(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

}

// function chanson_album_de_l_artiste($a){

//     $sql = "SELECT name,songs.artist_id as num,songs.title as titre,duration ,album_id,albums.title as titre,release_year,image FROM artists join songs on songs.artist_id = artists.id join albums on albums.artist_id = artists.id WHERE name = '".$a."'";
//     // echo $sql;
//     $nes = mysqli_query(dbconnect(),$sql);
//     $result =array();
//     while ($news = mysqli_fetch_assoc($nes)){
//         $result[] = $news;
//     }
//     mysqli_free_result($nes);
//     return $result;

// }



function chanson_album_de_l_artiste($a){

    $sql = "SELECT * FROM artists JOIN albums ON albums.artist_id=artists.id WHERE name = '".$a."' " ;
    $albums = mysqli_query(dbconnect(),$sql) ;

    $sql = "SELECT * FROM artists JOIN songs ON artists.id=songs.artist_id WHERE name = '".$a."' " ;
    $chansons = mysqli_query(dbconnect(),$sql) ;

return array("albums" => $albums ,
             "chansons" => $chansons );

}


function get_like($id){
    $s="SELECT * FROM likes";
    $nes = mysqli_query(dbconnect(),$s);
    while($news = mysqli_fetch_assoc($nes)){
        if($news['song_id']== $id){
            return 'y';
        }
    }
    return 'n';

}





function l_artiste_de_l_artiste_en_question($a){
    $sql = "SELECT name,songs.artist_id as num,songs.title as sing,duration ,album_id,albums.title as albumm,release_year FROM artists join songs on songs.artist_id = artists.id join albums on albums.artist_id = artists.id WHERE albums.title = '".$a."'";

    // echo $sql;
    $nes = mysqli_query(dbconnect(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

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

function sary_artiste($artiste){
    $liste_artists=get_artiste();
    $count=0;
    foreach($liste_artists as $ligne){
        if($ligne['name']==$artiste){
            return $ligne['sary'];
        }
    }
    // return $count;
}


function get_album(){
    $sql="SELECT * FROM albums";
    $news_req = mysqli_query(dbconnect(),$sql);
    $resultat = array();
    while($news = mysqli_fetch_assoc($news_req)){
        $resultat[] = $news;
    }
    mysqli_free_result($news_req);
    return $resultat;
}
function sary_album($album){
    $liste_albums=get_album();
    $count=0;
    foreach($liste_albums as $ligne){
        if($ligne['title']==$album){
            return $ligne['image'];
        }
    }
    // return $count;
}


function get_hira(){
    $sql="SELECT * FROM songs";
    $news_req = mysqli_query(dbconnect(),$sql);
    $resultat = array();
    while($news = mysqli_fetch_assoc($news_req)){
        $resultat[] = $news;
    }
    mysqli_free_result($news_req);
    return $resultat;
}
function sary_hira($son){
    $liste_sons=get_hira();
    $count=0;
    foreach($liste_sons as $ligne){
        if($ligne['title']==$son){
            return $ligne['sary'];
        }
    }
    // return $count;
}


function les_chansons(){

    $sql = "SELECT name,songs.artist_id as num,songs.id as son,songs.title as sing,duration ,album_id,songs.sary as sary FROM artists join songs on songs.artist_id = artists.id";
    // $sql = "SELECT name,songs.artist_id as num,songs.id as son,songs.title as sing,duration ,album_id,albums.title as albumm,release_year,songs.sary as sary FROM artists join songs on songs.artist_id = artists.id join albums on albums.artist_id = artists.id ";
    // echo $sql;
    $nes = mysqli_query(dbconnect(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

}


function les_albums(){

    $sql = "SELECT name,songs.artist_id as num,songs.id as son,songs.title as sing,duration ,album_id,albums.title as albumm,release_year,artists.sary as sary  FROM artists join songs on songs.artist_id = artists.id join albums on albums.artist_id = artists.id";

    // echo $sql;
    $nes = mysqli_query(dbconnect(),$sql);
    $result =array();
    while ($news = mysqli_fetch_assoc($nes)){
        $result[] = $news;
    }
    mysqli_free_result($nes);
    return $result;

}




function id_album($albuma){
    $liste_playlis =get_album();
    $count=0;
    foreach($liste_playlis as $ligne){
        if( $ligne['id']==$albuma ){
            return $ligne['title'];
        }
    }
    // return $count;
}




?>