<?php

include('fonct_efface_artiste.php');

supprime_song ($_GET['le_album_hofafana']);

header("location:../pages/liste_hira.php");


?>