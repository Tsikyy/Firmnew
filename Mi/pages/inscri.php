<?php

include("../inc/fonct.php");

?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Inscription — Deezer</title>
  <link rel="stylesheet" href="../asset/style.css" />
</head>
<body class="auth-page">
  <div class="auth-card">

    <div class="auth-logo">
      <div class="auth-logo-icon">🎵</div>
      <div class="auth-logo-text">Deezer</div>
    </div>

    <h1 class="auth-title">Créer un compte gratuit</h1>

    <form class="auth-form" action="../inc/traite2.php" method="post">
      <div class="form-group">
        <label for="username">Nom d'utilisateur</label>
        <input type="text" id="username" name="username" placeholder="Votre pseudo" required />
      </div>
      <div class="form-group">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" placeholder="votre@email.com" required />
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Min. 8 caractères" required />
      </div>
      <div class="form-group">
        <label for="confirm">Confirmer le mot de passe</label>
        <input type="password" id="confirm" name="confirm" placeholder="Répétez votre mot de passe" required />
      </div>

      <p style="font-size:12px; color:var(--text-secondary); line-height:1.6;">
        En créant un compte, vous acceptez les
        <a href="#" style="color:var(--purple-light);">Conditions d'utilisation</a>
        et la
        <a href="#" style="color:var(--purple-light);">Politique de confidentialité</a> de Deezer.
      </p>

      <button type="submit" class="btn-primary">Créer mon compte</button>
    </form>

    <hr class="auth-divider" />

    <p class="auth-footer">
      Déjà membre ?
      <a href="index.php">Se connecter</a>
    </p>
  </div>
</body>
</html>
