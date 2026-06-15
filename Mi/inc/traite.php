<?php 
include("fonct.php");

session_start();
$_SESSION['mail']=$_POST['email'];
$_SESSION['pass']=$_POST['password'];

$sms=get_user($_SESSION['mail'] , $_SESSION['pass']);

echo $sms;
//zan oe raha mitovy am'le email retourneny:
if($sms==$_SESSION['mail']) {
    header ('location:../pages/acceuil.php');
   } 
if($sms==false) {
    header ('location:../pages/index.php');
}

?>