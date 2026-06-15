<?php 

include('../inc/fonction_liste_artiste.php');

$ts_chansons =  maka_hira_retra();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Liste de tous albums : </h1>

<br>
<table border="1">

<tr>
    <td>Id</td>
    <td>Nom</td>
    <td>Duration</td>
    <td>Id de l'artiste</td>
    <td>Id de l'album</td>
</tr>

    
        <?php foreach($ts_chansons as $answer)
                    {
                    ?>
                    <tr>
                        <td> <?php   echo $answer['id'];  ?></td>
                        <td>  <?php   echo $answer['title'];  ?> </td>
                        <td>  <?php   echo $answer['duration'];  ?> </td>
                        <td>  <?php   echo $answer['artist_id'];  ?> </td>
                        <td>  <?php   echo $answer['album_id'];  ?> </td>
                        <td> <a href="propos_chanson.php?hira_ho_getena=<?php   echo $answer['id'];  ?>"> Voir </a> </td>
                        <td> <a href="../inc/traitement_efface_hira.php?le_album_hofafana=<?php   echo $answer['title'];  ?>" ><button type="button"> Supprimer </button> </a></td>

                    </tr>
                     
                    
                    <?php
                    } ?>
    
</table>

</body>
</html>