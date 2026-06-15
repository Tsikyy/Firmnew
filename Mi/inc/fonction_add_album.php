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

function maka_anarana_artiste_ray($name)
{
    // $result = mysqli_query($base, 'select * from CATEGORIES' );
    $requete = "SELECT * FROM artists WHERE name='%s'" ;
    $requete = sprintf($requete, $name );

    $mtambatra = mysqli_query(dbconnect(), $requete);

    $vao = mysqli_fetch_assoc($mtambatra);
        
    mysqli_free_result($mtambatra);

    return $vao['name'];
}

function add_album ($album_a_ajouter , $artiste_mifanaraka_am_le_album) {

    $hi_connectiavana = dbconnect();

        $requete_ts_albums = "SELECT * FROM albums WHERE title= '$album_a_ajouter' ";
        $fanatsofohana = mysqli_query ($hi_connectiavana , $requete_ts_albums) ;
        $albums_dj_existant = mysqli_fetch_assoc ($fanatsofohana) ;
    
            $requete_ts_artsites = "SELECT * FROM artists WHERE name= '$artiste_mifanaraka_am_le_album' ";
            $fanatsofohana = mysqli_query (dbconnect() , $requete_ts_artsites) ;
            $mpihira_dj_existant = mysqli_fetch_assoc ($fanatsofohana) ;

    $son_id = id_artiste($artiste_mifanaraka_am_le_album);

    //sady efa misy le album no misy le mpihira
    if( $albums_dj_existant && $mpihira_dj_existant ) {
    
            $sql="INSERT INTO albums (id , title , artist_id , release_year ) VALUES ( NULL , '$album_a_ajouter' , '$son_id', 2026 );";
            $news_req = mysqli_query(dbconnect(),$sql);
            return "efa misy an le album compose io";
        }
    //raha mbola tsy mi-existe le mpihira
    if (!$mpihira_dj_existant && !$albums_dj_existant) {
            
        $insetion_nouv_donnees = " INSERT INTO artists (id , name ) VALUES ( NULL , '$artiste_mifanaraka_am_le_album' ) " ;
        mysqli_query (dbconnect() , $insetion_nouv_donnees);
        $ito = maka_anarana_artiste_ray($artiste_mifanaraka_am_le_album);
        echo $ito;  
        $id = id_artiste($ito);
        $insetion_nouv_donnees = " INSERT INTO albums (id , title , artist_id , release_year ) VALUES ( NULL , '$album_a_ajouter' , '$id' , 2026 ) " ;
        mysqli_query ($hi_connectiavana , $insetion_nouv_donnees);

    }
    
        //efa misy le mphiria fa vaovao le album
    else{
 
        $insetion_nouv_donnees = " INSERT INTO albums (id , title , artist_id , release_year ) VALUES ( NULL , '$album_a_ajouter' , '$son_id' , 2026 ) " ;
        mysqli_query ($hi_connectiavana , $insetion_nouv_donnees);
  
    }
}


?>