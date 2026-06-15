<?php 

include('../inc/fonction.php');
$tous_depart = maka_departemts_retra();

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

    <div class="card border-0 shadow-lg rounded-4">

        <div class="card-header border-0 rounded-top-4 p-4" style="background:linear-gradient(135deg,#0d6efd,#4f8cff);">

            <h2 class="text-white text-center fw-bold">
                <i class="bi bi-buildings-fill"></i>  Liste des departements </h2>

        </div>

    <div class="card-body p-4">
         <table class="table align-middle table-hover">

                <thead>

                    <tr class="text-secondary">

                        <th>Numero du departement</th>
                        <th>Departement</th>
                        <th>Manager</th>
                        </tr>

                </thead>
<tbody>

<?php foreach($tous_depart as $answer)
                    {
                    ?>
                    <tr class="shadow-sm">
                        <td class="fw-fold"><?php   echo $answer['Numero_Dept'];  ?></td>

                        <td>  <a href="propos.php?ito=<?php   echo $answer['Numero_Dept'];  ?> "  class="btn-primary rounded-pill px-4">
                             <?php   echo $answer['Nom_Depart'];  ?>  </a> </td>
                        <td> <span class="text-muted"> <?php   echo $answer['Nom_Manager'];  ?>  </span> </td>

                    </tr>              
                    <?php
                    } ?>

</tbody>
        </table>
</div>
    </div>

    <!-- <footer>
        <div class="rounded-5 bg-success p-3">
        <!-- <div class="mt-3 py-5"> -->
            <p class="text-white text-center"> ..... </p>
        <!-- </div> -->
        </div>
        </footer> -->


    </div>
    


</body>
</html>