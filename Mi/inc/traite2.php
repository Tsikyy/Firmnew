<?php

include("fonct.php");

session_start();

$_SESSION['mot_de_passe_confirme']=$_POST['confirm'];
$_SESSION['nom']=$_POST['username'];

 $sms= verifie_inscription($_SESSION['nom'] , $_SESSION['mail'] , $_SESSION['pass'] );
//  $sms= verifie_inscription($_POST['username'] ,$_POST['email'] , $_POST['password']);
 echo $sms;
 //zan oe raha mitovy am'le email retourneny:
 if($sms==true) {
     header ('location:../pages/acceuil.php');
    } 
 if($sms==false) {
     header ('location:../pages/index.php');
 }

?>