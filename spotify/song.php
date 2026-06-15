<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blinding Lights — Spotifiy</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<div class="app-layout">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <svg viewBox="0 0 24 24"><path d="M12 0C5.372 0 0 5.372 0 12s5.372 12 12 12 12-5.372 12-12S18.628 0 12 0zm5.52 17.28a.747.747 0 01-1.03.248c-2.822-1.726-6.376-2.116-10.562-1.16a.748.748 0 01-.333-1.458c4.578-1.046 8.504-.596 11.676 1.34a.748.748 0 01.248 1.03zm1.472-3.276a.935.935 0 01-1.287.308c-3.23-1.984-8.152-2.56-11.972-1.4a.936.936 0 01-.543-1.79c4.36-1.322 9.784-.682 13.494 1.596a.935.935 0 01.308 1.286zm.126-3.41c-3.872-2.3-10.26-2.51-13.953-1.39a1.122 1.122 0 01-.65-2.148C9.238 5.754 16.25 5.99 20.65 8.628a1.122 1.122 0 01-1.532 1.966z"/></svg>
      Spotifiy
    </div>

    <div class="sidebar-section">
      <nav class="sidebar-nav">
        <a href="index.php">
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
        <a href="index.php" class="topbar-btn">&#8592;</a>
        <button class="topbar-btn">&#8594;</button>
      </div>
      <div class="topbar-user">
        <div class="topbar-avatar">U</div>
        Utilisateur
      </div>
    </div>

    <!-- Hero -->
    <div class="hero">
      <div class="hero-cover">
        <img src="image/album1.jpg" alt="Blinding Lights" />
      </div>
      <div class="hero-info">
        <div class="hero-type">Chanson</div>
        <h1 class="hero-title">Blinding Lights</h1>
        <div class="hero-meta">
          <span><a href="artist.php">The Weeknd</a></span> &nbsp;·&nbsp;
          Album : <span><a href="album.php">After Hours</a></span> &nbsp;·&nbsp;
          2020 &nbsp;·&nbsp; 3 min 20 s
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="hero-actions">
      <button class="btn-play-big" title="Lire">▶</button>
      <button class="btn-action liked" title="J'aime cette chanson">♥</button>
      <button class="btn-action" title="Ajouter à une playlist">＋</button>
      <button class="btn-action" title="Plus d'options">•••</button>
    </div>

    <div class="main-inner">

      <!-- Infos détaillées -->
      <div class="song-page-info">
        <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:24px;">
          <div>
            <div class="label">Artiste</div>
            <div class="value"><a href="artist.php" style="color:var(--green);">The Weeknd</a></div>
          </div>
          <div>
            <div class="label">Album</div>
            <div class="value"><a href="album.php" style="color:var(--green);">After Hours</a></div>
          </div>
          <div>
            <div class="label">Durée</div>
            <div class="value">3:20</div>
          </div>
          <div>
            <div class="label">Année de sortie</div>
            <div class="value">2020</div>
          </div>
          <div>
            <div class="label">ID (songs.id)</div>
            <div class="value">1</div>
          </div>
          <div>
            <div class="label">Statut</div>
            <div class="value"><span class="chip">♥ Aimé</span></div>
          </div>
        </div>
      </div>

      <!-- Autres chansons de l'album -->
      <div class="section-header" style="margin-top:32px;">
        <h3 class="section-title">Autres titres de l'album</h3>
        <a href="album.php" class="section-link">Voir l'album</a>
      </div>

      <table class="songs-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Titre</th>
            <th>⏱</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr style="background:rgba(255,255,255,.05);">
            <td class="song-num" style="color:var(--green);">▶</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album1.jpg" alt="Blinding Lights" /></div>
                <div class="song-title-col">
                  <div class="title" style="color:var(--green);">Blinding Lights</div>
                  <div class="artist">The Weeknd</div>
                </div>
              </div>
            </td>
            <td class="song-duration">3:20</td>
            <td><button class="song-like-btn liked">♥</button></td>
          </tr>
          <tr>
            <td class="song-num">2</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album1.jpg" alt="In Your Eyes" /></div>
                <div class="song-title-col">
                  <div class="title">In Your Eyes</div>
                  <div class="artist">The Weeknd</div>
                </div>
              </div>
            </td>
            <td class="song-duration">3:58</td>
            <td><button class="song-like-btn">♡</button></td>
          </tr>
          <tr>
            <td class="song-num">3</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album1.jpg" alt="Save Your Tears" /></div>
                <div class="song-title-col">
                  <div class="title">Save Your Tears</div>
                  <div class="artist">The Weeknd</div>
                </div>
              </div>
            </td>
            <td class="song-duration">3:35</td>
            <td><button class="song-like-btn">♡</button></td>
          </tr>
          <tr>
            <td class="song-num">4</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album1.jpg" alt="Heartless" /></div>
                <div class="song-title-col">
                  <div class="title">Heartless</div>
                  <div class="artist">The Weeknd</div>
                </div>
              </div>
            </td>
            <td class="song-duration">3:18</td>
            <td><button class="song-like-btn">♡</button></td>
          </tr>
        </tbody>
      </table>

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
      <button class="player-heart" style="color:var(--green);">♥</button>
    </div>

    <div class="player-controls">
      <div class="player-btns">
        <button class="player-btn">⇄</button>
        <button class="player-btn">⏮</button>
        <button class="player-btn play-pause" style="background:var(--green);">⏸</button>
        <button class="player-btn">⏭</button>
        <button class="player-btn">↻</button>
      </div>
      <div class="player-progress">
        <span class="player-time">1:04</span>
        <div class="progress-bar"><div class="progress-fill" style="background:var(--green); width:32%;"></div></div>
        <span class="player-time right">3:20</span>
      </div>
    </div>

    <div class="player-extra">
      <button class="player-extra-btn">☰</button>
      <button class="player-extra-btn">🔊</button>
      <div class="volume-bar"><div class="volume-fill"></div></div>
    </div>
  </footer>

</div>
</body>
</html>
