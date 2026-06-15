<?php

include('fonct.php');

$sms= verifie_like(22,11);

 echo $sms;

//  //zan oe raha mitovy am'le email retourneny:
 if($sms=="tsy misy") {
     header ('location:../pages/index.php');
    } 
 if($sms=="efa avy natao anaty base") {
     header ('location:../pages/acceuil.php');
 }



?>