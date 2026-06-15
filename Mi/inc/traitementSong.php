<?php 
include("fonctionAjouter.php");
$nouveauA=$_GET['mpihira'];
$nouveauHira=$_GET['hira'];
$nouveauD=$_GET['duration'];

$miampy=id_artiste($nouveauA);
$son= add_song($nouveauHira,$nouveauA ,$nouveauD);

echo $nouveauA;
echo $nouveauD;
echo $nouveauHira;


?>