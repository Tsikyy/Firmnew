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


function recherchee ( $le_hotadiavina ) {

    $mot = "%" .$le_hotadiavina. "%" ;
    $requete = " SELECT * FROM artists JOIN albums ON albums.artist_id=artists.id JOIN songs ON songs.artist_id=artists.id
     WHERE name LIKE '%s' OR albums.title LIKE '%s' OR songs.title LIKE '%s'  "  ;
    // $requete = "SELECT * FROM songs WHERE id='%s'" ;
    $requete = sprintf($requete, $mot, $mot, $mot );

    $mtambatra = mysqli_query(dbconnect(), $requete);
    $resultat = array();
    
    while ( $nouv = mysqli_fetch_assoc($mtambatra) ){
        $resultat[] = $nouv ;
    };
    mysqli_free_result($mtambatra);
    return $resultat;

}

function recherche ($trano , $nom, $min, $max, $prec_suiv) {

    $requete = " SELECT e.emp_no AS Numero_Employe, e.first_name AS nom, e.last_name AS Prenom, e.birth_date, e.hire_date, e.gender AS Genre,
    departments.dept_name as Nom_Departement  FROM employees e JOIN dept_emp ON e.emp_no=dept_emp.emp_no JOIN departments ON 
    departments.dept_no=dept_emp.dept_no WHERE 1=1 ";

    if ( $trano != "" ) {
        $requete .= sprintf (" AND departments.dept_name='%s' ", $trano) ;
    }
    if ( $nom != "" ) {
        $requete .= sprintf (" AND  (e.first_name LIKE '%%%s%%' OR e.last_name LIKE '%%%s%%' ) ", $nom , $nom) ;
    }
    if ( $min != "" ) {
        $requete .= sprintf (" AND TIMESTAMPDIFF (YEAR , e.birth_date  , CURDATE() ) >= %d ", $min) ;
    }
    if ( $max != "" ) {
        $requete .= sprintf ("  AND TIMESTAMPDIFF (YEAR , e.birth_date  , CURDATE() ) <= %d ", $max) ;
    }
    $requete .= sprintf(" LIMIT 20 OFFSET %d", $prec_suiv );

echo $requete;
    $mtambatra = mysqli_query(dbconnect(), $requete);
    $resultat = array();
    
    while ( $nouv = mysqli_fetch_assoc($mtambatra) ){
        $resultat[] = $nouv ;
    };
    mysqli_free_result($mtambatra);
    return $resultat;
}


?>