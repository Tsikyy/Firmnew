<?php 
include("../inc/fonction.php");

$trano = $_GET['ito'];
$fonction = employe_par_depart ($trano);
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
<body style="background:#f4f7fb">
    
<div class="container py-5">
    <div class="card shadow mx-auto"  style="width: 1000px;">
    
        <div class="card-header  bg-primary text-white  text-center">
        Liste des employes </div>

<table class="table table-stripped table-hover table-bordered">

<thead class="table-dark">

<tr>
    <td>Departement</td>
    <td>Nom Employe</td>
   
</tr>
</thead>

<tbody>
    
        <?php foreach($fonction as $answer)
                    {
                    ?>
                    <tr>
                        <td><?php echo $answer['nom_departement'];  ?></td>
                        <td><a href="propos_employe.php?izy=<?php echo $answer['num'];  ?>">  <?php echo $answer['nom'];  ?> </a> </td>


                    </tr>
                     
                    
                    <?php
                    } ?>
</tbody>    
</table>
</div></div>

</body>
</html>

