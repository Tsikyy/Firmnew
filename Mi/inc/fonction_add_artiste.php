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

function add_mphira ($artist) {

    $hi_connectiavana = dbconnect();

        $requete_ts_artsites = "SELECT * FROM artists WHERE name= '$artist' ";
        $fanatsofohana = mysqli_query ($hi_connectiavana , $requete_ts_artsites) ;

    $mpihira_dj_existant = mysqli_fetch_assoc ($fanatsofohana) ;

    if($mpihira_dj_existant){

        return "efa misy an le artiste compose io";
    }

    else{

        //raha zao de tode le erreur sans inserer dans database no ataony
//             return "mbola tsisy";
// //fa voa hampidirina etsy ambany

//         $insetion_nouv_donnees = " INSERT INTO artists (id , name ) VALUES ( NULL , '$artist' ) " ;
//         mysqli_query ($hi_connectiavana , $insetion_nouv_donnees);


        //raha zao ;
        //tode ajouteny lon zay izy  voa mitsofoka acceuil

        $insetion_nouv_donnees = " INSERT INTO artists (id , name ) VALUES ( NULL , '$artist' ) " ;
        mysqli_query ($hi_connectiavana , $insetion_nouv_donnees);
        
//   return "mbola tsisy";
        return "efa misy an le artiste compose io";
  
    }
}


?>