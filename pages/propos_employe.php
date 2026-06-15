<?php 
include("../inc/fonction.php");
include("../inc/fonctionHistorique.php");

$a = $_GET['izy'];
$fonction = propos_employe  ($a);

$tous_depart = maka_departemts_retra();

?>

    <?php
    foreach($fonction as $answer) { 
        $num_any = $answer['emp_no']; 
    }

    $mombamomba_asa = historique_poste ($num_any) ;
    $mombamomba_karama = historique_salaire ($num_any )  ;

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

    <style>
        body {
            background-color : #f4f6f9;
        }
        .search-card {
            max-width : 700px;
            margin: 50px auto;
            border-radius : 15 px;
            box-shadow: 0 4px 15px rgba(0,0,0,0,1);

        }
        .card-header {
            border-radius: 15px 15px 0 0;
        }
    </style>

</head>
<body style="background:#f4f7fb">
    
<!-- <h1>HEEEE</h1> -->

<div class="container py-5">

        <div class="card search-card">
            <div class="card-header bg-primary text-white text-center"> Rechrche d'employés </div>
            <div class="card-body">
                <form action="valina_recherche.php" method="get">
                    <div class="mb-3">
                        <label class="form-label"> Departements </label> 
                            <select name="departement" id="" class="from-select">

                            <?php foreach ($tous_depart as $ligne) { ?>
                                <option value="<?=$ligne['Nom_Depart'] ?>">
                                <?= $ligne['Nom_Depart'] ?>
                                </option>
                            <?php } ?>
                                <option value=""> </option>

                            </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"> Employe </label>
                        <input type="text" name="nom" class="form-control" placeholder="Entrer un nom"> 
                            
                    </div>

                    <div class="row">
                            <div class="col-md-6  mb-3">
                                    <label class="form-label"> Age minimum </label>
                                    <input type="number" name="ageMin" class="form-control"  min="0">
                            </div>
                            <div class="col-md-6  mb-3">
                                    <label class="form-label"> Age maximum </label>
                                    <input type="number" name="ageMax" class="form-control"  min="0"  max="150">
                            </div>
                    </div>

                    <div class="d-grid">
                                <button class="btn btn-success  btn-lg"  type="submit">  Rechercher </button>
                    </div>
                </form>
            </div>
        </div>

<table class="table table-hover table-bordered  text-center aligned-middle">

<thead class="table-dark">
<tr>
    <td>Numero</td>
    <td>Nom</td>
    <td>Prenom</td>
    <td>date de Naissance</td>
    <td>Genre</td>
    <td>Date de recrutement</td>
   
</tr>
</thead>

<tbody>
        <?php foreach($fonction as $answer)
                    {
                    ?>
                    <tr>
                        <td><?php echo $answer['emp_no'];  ?></td>
                        <td><?php echo $answer['first_name'];  ?></td>
                        <td><?php echo $answer['last_name'];  ?></td>
                        <td><?php echo $answer['birth_date'];  ?></td>
                        <td><?php echo $answer['gender'];  ?></td>
                        <td><?php echo $answer['hire_date'];  ?></td>


                    </tr>
                     
                    
                    <?php
                    } ?>
  </tbody>  
</table>
<br>

<h3 class="mt-4">Historique des emplois </h3>
<?php  echo $num_any ?>
<table class="table  table-borderded">
            <tr>
                    <th>Poste</th>
                    <th>Debut</th>
                    <th>Fin</th>
            </tr>

            <?php foreach($mombamomba_asa as $ligne ) { ?> 
                <tr>
                    <td><?php  echo $ligne['title'] ?></td>
                    <td><?php  echo $ligne['from_date'] ?></td>
                    <td><?php  echo $ligne['to_date'] ?></td>
                </tr>
             <?php  } ?>
</table>
<br>

<h3 class="mt-4">Historique des salaires </h3>
<table class="table  table-success  table-stripped">
<tr>
                    <th>Salaire</th>
                    <th>Debut</th>
                    <th>Fin</th>
            </tr>

            <?php foreach($mombamomba_karama as $ligne ) { ?> 
                <tr>
                    <td><?php  echo $ligne['salary'] ?></td>
                    <td><?php  echo $ligne['from_date'] ?></td>
                    <td><?php  echo $ligne['to_date'] ?></td>
                </tr>
             <?php  } ?>
        </table>
</div>
</body>
</html>