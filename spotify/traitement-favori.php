<?php
include_once 'inc/functions.php';
session_start();
if (!isset($_SESSION['user_id'])) { 
     header('Location: index.php');
     exit();
 }
manage_favorite($_SESSION['user_id'], $_GET['song_id'], $_GET['action']);
header('Location: home.php');
exit();
?>