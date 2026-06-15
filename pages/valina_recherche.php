<?php

require("../inc/fonctionRecherche.php") ;

//$trano = $_GET['departement'];
$anarana = $_GET['nom'];
$taona_min = $_GET['ageMin'];
$taona_max = $_GET['ageMax'];

$trano = "";
if (isset ($_GET['departement'])){
    $trano =  $_GET['departement'];
}
$page =0 ;
if (isset ($_GET['page'])){
    $page = (int) $_GET['page'];
}
$offset = $page * 20;

$maka_valiny =  recherche ($trano , $anarana, $taona_min, $taona_max, $offset) ;

?>
<br>
<?php
echo $page;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../asset/boots/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../asset/boots/bootstrap/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body  class="bg-light">

    <div class="container  py-5">
        <div class="card shadow">
            <div class="card-header  bg-primary  text-white  ">
                <h3 class="text-center  mb-0"> Résultat de recherche :</h3>
            </div> 

            <div class="card-body">
                <table class="table  table-hover  table-borderded  align-middle  text-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>Numero </th>
                            <th>Nom</th>
                            <th> Prenom</th>
                            <th>Date de naissance </th>
                            <th> Genre </th>
                            <th>Date de recrutement </th>
                            <th>Departement </th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                        foreach ($maka_valiny as $ito ) {  ?>
                            
                            <tr>
                                <td><?php echo $ito['Numero_Employe']   ?></td>
                                <td><?php echo $ito['Prenom']   ?></td>
                                <td><?php echo $ito['nom']   ?></td>
                                <td><?php echo $ito['birth_date']   ?></td>
                                <td><?php echo $ito['Genre']   ?></td>
                                <td><?php echo $ito['hire_date']   ?></td>
                                <td><?php echo $ito['Nom_Departement']   ?></td>
                            </tr>

                        <?php  }
                    ?>
                    </tbody>
                
                </table>


<div class="d-flex  justify-content-between  mt-3">
        
        <?php if ($page >0) { ?>
            <a href="?$departement=<?= $trano ?> &nom=<?= $anarana ?>  &ageMin=<?= $taona_min ?> 
             &ageMaxax=<?= $taona_max ?>  &page=<?= $page-1 ?> "      class="btn  btn-warning">Precedent </a>
            <?php } else {
                echo "<div></div>";
            } ?>
            <a href="?$departement=<?php echo $trano ?> &nom=<?php echo $anarana ?>  &ageMin=<?php echo $taona_min ?> 
             &ageMax=<?php echo $taona_max ?>  &page=<?php echo $page+1 ?>"   class="btn  btn-success">Suivant </a>


</div>



            <div class="text-center  mt-3">
            
    <?php foreach( $maka_valiny as $atao_anaty_lien ){ 
        $izy = $atao_anaty_lien['Numero_Employe'] -6 ;
     }  ?>

     <a href="propos_employe.php?izy=<?php echo $izy ?>" class="btn  btn-secondary">Nouvelle recherche </a>
           
            </div>

            </div>
        </div>
    </div>
    
</body>
</html>