<?php 

include('../inc/fonction.php');
$tous_depart = maka_departemts_retra();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<h1>Liste de tous departements : </h1>

<br>
<table border="1">

<tr>
    <td>Numero</td>
    <td>Nom</td>
   
</tr>

    
        <?php foreach($tous_depart as $answer)
                    {
                    ?>
                    <tr>
                        <td> <?php   echo $answer['dept_no'];  ?></td>
                        <td>  <?php   echo $answer['dept_name'];  ?> </td>
<!--                 
                        <td> <a href="propos_album.php?album_ho_getena=<?php   echo $answer['id'];  ?>"> Voir </a> </td>
                        <td> <a href="../inc/traitement_efface_album.php?le_album_hofafana=<?php   echo $answer['title'];  ?>" ><button type="button"> Supprimer </button> </a></td> -->

                    </tr>
                     
                    
                    <?php
                    } ?>
    
</table>


</body>
</html>