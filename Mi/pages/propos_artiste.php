<?php 
include('../inc/fonction_maka_ray.php');
include('../inc/fonction_liste_artiste.php');

$one_artiste= maka_artiste_ray($_GET['id_any']) ;

$ts_mpihira = maka_artistes_retra() ;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h1>A propos de l' artiste :</h1>

<br>
<table border="1">

<tr>
    <td>Id</td>
    <td>Nom</td>
</tr>

    
                    <tr>
                        <td> <?php   echo $one_artiste['id'];  ?></td>
                        <td>  <?php   echo $one_artiste['name'];  ?> </td>
                    </tr>
                     
                    
</table>

    <input type="hidden" name="id_artiste" id="" value="<?php   echo $one_artiste['id'];  ?>" >
        <select name="id_art" >

        <option value=""> <?php echo $one_artiste['name'] ?> </option>
        <!-- <option value=""> Choisir </option> -->
    <?php foreach($ts_mpihira as $ligne) {
                ?> 
                <option value="<?php   echo $ligne['id'];  ?>">  <b> <?php   echo $ligne['name'];  ?>  </b></option>
            <?php } ?>
        </select>


    <input type="button" value="Modifier">

</body>
</html>