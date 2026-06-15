<?php 

include('../inc/fonction_liste_artiste.php');

$ts_artiste = maka_artistes_retra();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>La liste de tous les artistes :</h1>

<br>
<table border="1">

<tr>
    <td>Id</td>
    <td>Nom</td>
</tr>

    
        <?php foreach($ts_artiste as $answer)
                    {
                    ?>
                    <tr>
                        <td> <?php   echo $answer['id'];  ?></td>
                        <td>  <?php   echo $answer['name'];  ?> </td>
                        <td> <a href="propos_artiste.php?id_any=<?php   echo $answer['id'];  ?>"> Voir </a> </td>
                        <td> <a href="../inc/traitement_efface_artiste.php?le_artiste_hofafana=<?php   echo $answer['name'];  ?>" ><button type="button"> Supprimer </button> </a></td>
                    </tr>
                     
                    
                    <?php
                    } ?>
    
</table>

</body>
</html>