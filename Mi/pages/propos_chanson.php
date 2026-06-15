<?php 
include('../inc/fonction_maka_ray.php');
include('../inc/fonction_liste_artiste.php');

$one_song= maka_hira_ray($_GET['hira_ho_getena']) ;

$chanson_all =  maka_hira_retra();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>A propos de la chanson :</h1>

<br>
<table border="1">

<tr>
    <td>Id</td>
    <td>Nom</td>
    <td>duration</td>
    <td>Id de l'artiste</td>
    <td>Id de l'album de la chanson</td>
</tr>

    
                    <tr>
                         <td> <?php   echo $one_song['id'];  ?></td>
                        <td>  <?php   echo $one_song['title'];  ?> </td>
                        <td>  <?php   echo $one_song['duration'];  ?> </td>
                        <td>  <?php   echo $one_song['artist_id'];  ?> </td>
                        <td>  <?php   echo $one_song['album_id'];  ?> </td>
                    </tr>
                     
                    
</table>

    <input type="hidden" value="  <?php   echo $one_song['id'];  ?> " >
    
   
    <select >

            <!-- ole mipoitra avy eo ivelany -->
                <option value="  <?php echo $one_song['title'] ?>  ">  <?php echo $one_song['title'] ?>  </option>
            <!-- anatin'le liste deroulante retaretra -->
                <?php foreach($chanson_all as $ligne) {
                    ?> 
                    <option value="<?php   echo $ligne['title'];  ?>">  <b> <?php   echo $ligne['title'];  ?>  </b></option>
                <?php } ?>
    
    </select>
    <input type="text" value="  <?php   echo $one_song['duration'];  ?> " >

    <input type="hidden" value="  <?php   echo $one_song['artist_id'];  ?> " >

    <input type="hidden" value="  <?php   echo $one_song['album_id'];  ?> " >
       

    <input type="submit" value="Modifier" >

</body>
</html>