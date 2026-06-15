<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Connexion — Deezer</title>
  <link rel="stylesheet" href="../asset/style.css" />
</head>
<body class="auth-page">
  <div class="auth-card">

    <div class="auth-logo">
      <div class="auth-logo-icon">🎵</div>
      <div class="auth-logo-text">Deezer</div>
    </div>

    <h1 class="auth-title">Connectez-vous à Deezer</h1>

    <form class="auth-form" action="../inc/traite.php" method="post">
      <div class="form-group">
        <label for="email">E-mail</label>
        <input type="email" id="email" name="email" placeholder="votre@email.com" required />
      </div>
      <div class="form-group">
        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required />
      </div>

      <div style="text-align:right; margin-top:-8px;">
        <a href="#" style="font-size:13px; color:var(--text-secondary);">Mot de passe oublié ?</a>
      </div>

      <button type="submit" class="btn-primary">Se connecter</button>
    </form>

    <hr class="auth-divider" />

    <p class="auth-footer">
      Pas encore de compte ?
      <a href="inscri.php">Créer un compte gratuit</a>
    </p>
  </div>
</body>
</html>
