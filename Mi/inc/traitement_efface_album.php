<?php

include('fonct_efface_artiste.php');

supprime_album ($_GET['le_album_hofafana']);

header("location:../pages/liste_album.php");


?>