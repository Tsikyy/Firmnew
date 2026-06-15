<?php 

include('../inc/fonction_liste_artiste.php');

$ts_albums =  maka_albums_retra();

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
    <td>Id de l'artiste</td>
    <td>Annee de realisation</td>
</tr>

    
        <?php foreach($ts_albums as $answer)
                    {
                    ?>
                    <tr>
                        <td> <?php   echo $answer['id'];  ?></td>
                        <td>  <?php   echo $answer['title'];  ?> </td>
                        <td>  <?php   echo $answer['artist_id'];  ?> </td>
                        <td>  <?php   echo $answer['release_year'];  ?> </td>
                        <td> <a href="propos_album.php?album_ho_getena=<?php   echo $answer['id'];  ?>"> Voir </a> </td>
                        <td> <a href="../inc/traitement_efface_album.php?le_album_hofafana=<?php   echo $answer['title'];  ?>" ><button type="button"> Supprimer </button> </a></td>

                    </tr>
                     
                    
                    <?php
                    } ?>
    
</table>

</body>
</html>