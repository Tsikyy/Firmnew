<?php
// Afficher un message d'erreur si la connexion a échoué
if (isset($_GET['error'])) {
    if ($_GET['error'] == 1) {
        $error_message = "E-mail ou mot de passe incorrect.";
    } elseif ($_GET['error'] == 2) {
        $error_message = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion — Spotifiy</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="auth-page">
  <div class="auth-card">

    <!-- Logo -->
    <div class="auth-logo">
      <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path d="M12 0C5.372 0 0 5.372 0 12s5.372 12 12 12 12-5.372 12-12S18.628 0 12 0zm5.52 17.28a.747.747 0 01-1.03.248c-2.822-1.726-6.376-2.116-10.562-1.16a.748.748 0 01-.333-1.458c4.578-1.046 8.504-.596 11.676 1.34a.748.748 0 01.248 1.03zm1.472-3.276a.935.935 0 01-1.287.308c-3.23-1.984-8.152-2.56-11.972-1.4a.936.936 0 01-.543-1.79c4.36-1.322 9.784-.682 13.494 1.596a.935.935 0 01.308 1.286zm.126-3.41c-3.872-2.3-10.26-2.51-13.953-1.39a1.122 1.122 0 01-.65-2.148C9.238 5.754 16.25 5.99 20.65 8.628a1.122 1.122 0 01-1.532 1.966z"/>
      </svg>
    </div>

    <h1 class="auth-title">Se connecter à Spotifiy</h1>

    <hr class="auth-divider" />

    <!-- Afficher le message d'erreur s'il existe -->
    <?php if (isset($error_message)) { ?>
      <div class="auth-error">
        <?php echo htmlspecialchars($error_message); ?>
      </div>
    <?php } ?>

    <form class="auth-form" action="traitement-login.php" method="POST">
      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="text" id="email" name="email" placeholder="E-mail ou nom d'utilisateur"  novalidate />
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="Mot de passe"  />
      </div>
      <button type="submit" class="btn-primary">Se connecter</button>
    </form>

    <hr class="auth-divider" />

    <p class="auth-footer">
      Vous n'avez pas de compte ?
      <a href="register.php">Inscrivez-vous sur Spotifiy</a>
    </p>
  </div>
</body>
</html>
