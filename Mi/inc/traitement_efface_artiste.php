<?php

include('fonct_efface_artiste.php');

supprime_artiste ($_GET['le_artiste_hofafana']);

header("location:../pages/liste_artiste.php");


?>