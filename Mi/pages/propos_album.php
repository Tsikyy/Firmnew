<?php 
include('../inc/fonction_maka_ray.php');
include('../inc/fonction_liste_artiste.php');

$one_album= maka_album_ray($_GET['album_ho_getena']) ;

$albumm_all =  maka_albums_retra();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>A propos de l' album :</h1>

<br>
<table border="1">

<tr>
    <td>Id</td>
    <td>Nom</td>
    <td>Id de l'artiste</td>
    <td>Annee de realisation</td>
</tr>

    
                    <tr>
                         <td> <?php   echo $one_album['id'];  ?></td>
                        <td>  <?php   echo $one_album['title'];  ?> </td>
                        <td>  <?php   echo $one_album['artist_id'];  ?> </td>
                        <td>  <?php   echo $one_album['release_year'];  ?> </td>
                    </tr>
                     
                    
</table>

    <input type="hidden" value="  <?php   echo $one_album['id'];  ?> " >
    
   
    <select >

            <!-- ole mipoitra avy eo ivelany -->
                <option value="  <?php echo $one_album['title'] ?>  ">  <?php echo $one_album['title'] ?>  </option>
            <!-- anatin'le liste deroulante retaretra -->
                <?php foreach($albumm_all as $ligne) {
                    ?> 
                    <option value="<?php   echo $ligne['title'];  ?>">  <b> <?php   echo $ligne['title'];  ?>  </b></option>
                <?php } ?>
    
    </select>

    <input type="hidden" value="  <?php   echo $one_album['artist_id'];  ?> " >
       
    <input type="number" value=<?php   echo $one_album['release_year'];  ?>  >    

    <input type="submit" value="Modifier" >

</body>
</html>