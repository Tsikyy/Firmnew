<?php
session_start();
include_once 'inc/functions.php';
if (!isset($_SESSION['user_id'])) {
    // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
    header('Location: index.php');
    exit();
}
$songs = get_random_songs(5, $_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Accueil — Spotifiy</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="app-layout">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <svg viewBox="0 0 24 24"><path d="M12 0C5.372 0 0 5.372 0 12s5.372 12 12 12 12-5.372 12-12S18.628 0 12 0zm5.52 17.28a.747.747 0 01-1.03.248c-2.822-1.726-6.376-2.116-10.562-1.16a.748.748 0 01-.333-1.458c4.578-1.046 8.504-.596 11.676 1.34a.748.748 0 01.248 1.03zm1.472-3.276a.935.935 0 01-1.287.308c-3.23-1.984-8.152-2.56-11.972-1.4a.936.936 0 01-.543-1.79c4.36-1.322 9.784-.682 13.494 1.596a.935.935 0 01.308 1.286zm.126-3.41c-3.872-2.3-10.26-2.51-13.953-1.39a1.122 1.122 0 01-.65-2.148C9.238 5.754 16.25 5.99 20.65 8.628a1.122 1.122 0 01-1.532 1.966z"/></svg>
      Spotify
    </div>

    <div class="sidebar-section">
      <nav class="sidebar-nav">
        <a href="index.php" class="active">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.5 3.247a1 1 0 00-1 0L4 7.577V20h4.5v-6a1 1 0 011-1h5a1 1 0 011 1v6H20V7.577l-7.5-4.33zm-2-1.732a3 3 0 013 0l7.5 4.33A2 2 0 0122 7.577V21a1 1 0 01-1 1h-6.5a1 1 0 01-1-1v-6h-3v6a1 1 0 01-1 1H3a1 1 0 01-1-1V7.577a2 2 0 011-1.732l7.5-4.33z"/></svg>
          Accueil
        </a>
        <a href="#">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10.533 1.279c-5.18 0-9.407 4.14-9.407 9.279s4.226 9.279 9.407 9.279c2.234 0 4.29-.77 5.907-2.058l4.353 4.353a1 1 0 101.414-1.414l-4.344-4.344a9.157 9.157 0 002.077-5.816c0-5.14-4.226-9.28-9.407-9.28zm-7.407 9.279c0-4.006 3.302-7.279 7.407-7.279s7.407 3.273 7.407 7.279-3.302 7.279-7.407 7.279-7.407-3.273-7.407-7.279z"/></svg>
          Rechercher
        </a>
      </nav>
    </div>

    <div class="sidebar-section" style="flex:1; overflow-y:auto;">
      <div class="sidebar-label">Bibliothèque</div>
      <nav class="sidebar-nav">
        <a href="#">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M15 15.5c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/><path d="M13 5v8.942a4.5 4.5 0 00-1-.442V3a1 1 0 011.316-.948l6 2A1 1 0 0120 5v7.5a1 1 0 01-2 0V5.677l-5-1.667V5z"/><path d="M9 13.5a4.5 4.5 0 100 9 4.5 4.5 0 000-9zm-2.5 4.5a2.5 2.5 0 115 0 2.5 2.5 0 01-5 0z"/></svg>
          Titres likés
        </a>
      </nav>
      <div class="sidebar-label" style="margin-top:8px;">Playlists</div>
      <a class="sidebar-playlist-item" href="#">
        <div class="pl-cover"><img src="image/album1.jpg" alt="Ma playlist #1" /></div>
        <span>Ma playlist #1</span>
      </a>
      <a class="sidebar-playlist-item" href="#">
        <div class="pl-cover"><img src="image/album2.jpg" alt="Chill vibes" /></div>
        <span>Chill vibes</span>
      </a>
      <a class="sidebar-playlist-item" href="#">
        <div class="pl-cover"><img src="image/album3.jpg" alt="Workout mix" /></div>
        <span>Workout mix</span>
      </a>
    </div>
  </aside>

  <!-- ===== MAIN CONTENT ===== -->
  <main class="main-content">
    <div class="topbar">
      <div class="topbar-nav">
        <button class="topbar-btn">&#8592;</button>
        <button class="topbar-btn">&#8594;</button>
      </div>
      <div class="topbar-user">
        <div class="topbar-avatar">U</div>
        <?= $_SESSION['username'] ?>
      </div>
    </div>

    <div class="main-inner">
      <h2 style="font-size:28px; font-weight:800; margin:24px 0 20px;">Bonjour !</h2>

      <!-- ===== CHANSONS ===== -->
      <div class="section-header">
        <h3 class="section-title">Chansons populaires</h3>
        <a href="#" class="section-link">Tout afficher</a>
      </div>

      <table class="songs-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Album</th>
            <th>⏱</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php
          foreach ($songs as $index => $song) {
          ?>
          <tr>
            <td class="song-num"><?= $index + 1 ?></td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album1.jpg" alt="Blinding Lights" /></div>
                <div class="song-title-col">
                  <div class="title"><a href="song.php"><?= $song['title'] ?></a></div>
                  <div class="artist"><a href="artist.php"><?= $song['artiste'] ?></a></div>
                </div>
              </div>
            </td>
            <td class="song-album"><a href="album.php"><?= $song['album'] ?></a></td>
            <td class="song-duration"><?= $song['duree'] ?></td>
            <td><a href="traitement-favori.php?song_id=<?= $song['id'] ?>&action=<?= $song['liked'] ? 'unlike' : 'like' ?>" class="song-like-btn <?= $song['liked'] ? 'liked' : '' ?>">♡</a></td>
          </tr>
          <?php
          }
          ?>
        </tbody>
      </table>

      <!-- ===== ARTISTES ===== -->
      <div class="section-header">
        <h3 class="section-title">Artistes populaires</h3>
        <a href="#" class="section-link">Tout afficher</a>
      </div>

      <div class="cards-grid" style="margin-bottom:32px;">
        <a href="artist.php" class="card">
          <div class="card-cover rounded">
            <img src="image/artist1.jpg" alt="The Weeknd" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">The Weeknd</div>
          <div class="card-sub">Artiste</div>
        </a>
        <a href="artist.php" class="card">
          <div class="card-cover rounded">
            <img src="image/artist2.jpg" alt="Ed Sheeran" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Ed Sheeran</div>
          <div class="card-sub">Artiste</div>
        </a>
        <a href="artist.php" class="card">
          <div class="card-cover rounded">
            <img src="image/artist3.jpg" alt="Dua Lipa" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Dua Lipa</div>
          <div class="card-sub">Artiste</div>
        </a>
        <a href="artist.php" class="card">
          <div class="card-cover rounded">
            <img src="image/artist4.jpg" alt="Queen" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Queen</div>
          <div class="card-sub">Artiste</div>
        </a>
        <a href="artist.php" class="card">
          <div class="card-cover rounded">
            <img src="image/artist5.jpg" alt="Sam Smith" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Sam Smith</div>
          <div class="card-sub">Artiste</div>
        </a>
      </div>

      <!-- ===== ALBUMS ===== -->
      <div class="section-header">
        <h3 class="section-title">Albums récents</h3>
        <a href="#" class="section-link">Tout afficher</a>
      </div>

      <div class="cards-grid">
        <a href="album.php" class="card">
          <div class="card-cover">
            <img src="image/album1.jpg" alt="After Hours" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">After Hours</div>
          <div class="card-sub">2020 · The Weeknd</div>
        </a>
        <a href="album.php" class="card">
          <div class="card-cover">
            <img src="image/album2.jpg" alt="÷ (Divide)" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">÷ (Divide)</div>
          <div class="card-sub">2017 · Ed Sheeran</div>
        </a>
        <a href="album.php" class="card">
          <div class="card-cover">
            <img src="image/album3.jpg" alt="Future Nostalgia" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Future Nostalgia</div>
          <div class="card-sub">2020 · Dua Lipa</div>
        </a>
        <a href="album.php" class="card">
          <div class="card-cover">
            <img src="image/album4.jpg" alt="A Night at the Opera" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">A Night at the Opera</div>
          <div class="card-sub">1975 · Queen</div>
        </a>
        <a href="album.php" class="card">
          <div class="card-cover">
            <img src="image/album5.jpg" alt="In the Lonely Hour" />
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">In the Lonely Hour</div>
          <div class="card-sub">2014 · Sam Smith</div>
        </a>
      </div>
    </div>
  </main>

  <!-- ===== PLAYER BAR ===== -->
  <footer class="player">
    <div class="player-track">
      <div class="player-thumb"><img src="image/album1.jpg" alt="Blinding Lights" /></div>
      <div class="player-track-info">
        <div class="title">Blinding Lights</div>
        <div class="artist">The Weeknd</div>
      </div>
      <button class="player-heart">♡</button>
    </div>

    <div class="player-controls">
      <div class="player-btns">
        <button class="player-btn" title="Aléatoire">⇄</button>
        <button class="player-btn" title="Précédent">⏮</button>
        <button class="player-btn play-pause" title="Lecture / Pause">▶</button>
        <button class="player-btn" title="Suivant">⏭</button>
        <button class="player-btn" title="Répéter">↻</button>
      </div>
      <div class="player-progress">
        <span class="player-time">1:04</span>
        <div class="progress-bar"><div class="progress-fill"></div></div>
        <span class="player-time right">3:20</span>
      </div>
    </div>

    <div class="player-extra">
      <button class="player-extra-btn" title="File d'attente">☰</button>
      <button class="player-extra-btn" title="Volume">🔊</button>
      <div class="volume-bar"><div class="volume-fill"></div></div>
    </div>
  </footer>

</div>
</body>
</html>
