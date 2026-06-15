<?php
include_once 'inc/functions.php';
if (!empty($_POST['email']) && !empty($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // $user peut etre NULL
    $user = checkLogin($email, $password);
    if ($user) {
        //mettre les infos de l'utilisateur dans la session
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        // Connexion réussie, rediriger vers la page d'accueil 
        header('Location: home.php');
        exit();
    } else {
        // Connexion échouée, afficher un message d'erreur
        header('Location: index.php?error=1');
        exit();
    }
} else {
    // Afficher un message d'erreur si les champs ne sont pas remplis
   header('Location: index.php?error=2');
   exit();
}