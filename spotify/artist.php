<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>The Weeknd — Spotifiy</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .artist-hero {
      min-height: 320px;
      position: relative;
      display: flex;
      align-items: flex-end;
      padding: 24px;
      gap: 24px;
      overflow: hidden;
    }
    .artist-hero-bg {
      position: absolute;
      inset: 0;
      background-image: url('image/hero-bg.jpg');
      background-size: cover;
      background-position: center;
      filter: brightness(.35) blur(2px);
      transform: scale(1.05);
    }
    .artist-hero-overlay {
      position: absolute;
      inset: 0;
      background: linear-gradient(180deg, transparent 0%, rgba(18,18,18,.9) 100%);
    }
    .artist-avatar {
      position: relative;
      z-index: 2;
      width: 200px; height: 200px;
      border-radius: 50%;
      overflow: hidden;
      flex-shrink: 0;
      box-shadow: 0 16px 48px rgba(0,0,0,.6);
    }
    .artist-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .artist-hero-info {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .artist-verified {
      display: flex; align-items: center; gap: 6px;
      font-size: 13px; font-weight: 600;
      color: var(--text-primary);
    }
    .artist-verified-badge {
      width: 20px; height: 20px;
      background: #3d85c8;
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-size: 11px;
    }
    .artist-name { font-size: 72px; font-weight: 900; line-height: 1; }
    .artist-listeners { font-size: 14px; color: var(--text-secondary); }
  </style>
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
        <a href="#"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M15 15.5c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/><path d="M13 5v8.942a4.5 4.5 0 00-1-.442V3a1 1 0 011.316-.948l6 2A1 1 0 0120 5v7.5a1 1 0 01-2 0V5.677l-5-1.667V5z"/><path d="M9 13.5a4.5 4.5 0 100 9 4.5 4.5 0 000-9zm-2.5 4.5a2.5 2.5 0 115 0 2.5 2.5 0 01-5 0z"/></svg>Titres likés</a>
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
  <main class="main-content" style="background:var(--bg-base);">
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

    <!-- Artist Hero -->
    <div class="artist-hero">
      <div class="artist-hero-bg"></div>
      <div class="artist-hero-overlay"></div>
      <div class="artist-avatar">
        <img src="image/artist1.jpg" alt="The Weeknd" />
      </div>
      <div class="artist-hero-info">
        <div class="artist-verified">
          <div class="artist-verified-badge">✓</div>
          Artiste vérifié
        </div>
        <h1 class="artist-name">The Weeknd</h1>
        <div class="artist-listeners">112 456 789 auditeurs mensuels</div>
      </div>
    </div>

    <!-- Actions -->
    <div class="hero-actions">
      <button class="btn-play-big" title="Lire">▶</button>
      <button class="btn-action" title="Suivre">Suivre</button>
      <button class="btn-action" title="Plus d'options">•••</button>
    </div>

    <div class="main-inner">

      <!-- Titres populaires -->
      <div class="section-header">
        <h3 class="section-title">Titres populaires</h3>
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
          <tr>
            <td class="song-num">1</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album1.jpg" alt="Blinding Lights" /></div>
                <div class="song-title-col">
                  <div class="title"><a href="song.php">Blinding Lights</a></div>
                </div>
              </div>
            </td>
            <td class="song-album"><a href="album.php">After Hours</a></td>
            <td class="song-duration">3:20</td>
            <td><button class="song-like-btn liked">♥</button></td>
          </tr>
          <tr>
            <td class="song-num">2</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album1.jpg" alt="Save Your Tears" /></div>
                <div class="song-title-col">
                  <div class="title"><a href="song.php">Save Your Tears</a></div>
                </div>
              </div>
            </td>
            <td class="song-album"><a href="album.php">After Hours</a></td>
            <td class="song-duration">3:35</td>
            <td><button class="song-like-btn">♡</button></td>
          </tr>
          <tr>
            <td class="song-num">3</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album6.jpg" alt="Starboy" /></div>
                <div class="song-title-col">
                  <div class="title"><a href="song.php">Starboy</a></div>
                </div>
              </div>
            </td>
            <td class="song-album"><a href="album.php">Starboy</a></td>
            <td class="song-duration">3:50</td>
            <td><button class="song-like-btn">♡</button></td>
          </tr>
          <tr>
            <td class="song-num">4</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album1.jpg" alt="In Your Eyes" /></div>
                <div class="song-title-col">
                  <div class="title"><a href="song.php">In Your Eyes</a></div>
                </div>
              </div>
            </td>
            <td class="song-album"><a href="album.php">After Hours</a></td>
            <td class="song-duration">3:58</td>
            <td><button class="song-like-btn">♡</button></td>
          </tr>
          <tr>
            <td class="song-num">5</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="image/album5.jpg" alt="Can't Feel My Face" /></div>
                <div class="song-title-col">
                  <div class="title"><a href="song.php">Can't Feel My Face</a></div>
                </div>
              </div>
            </td>
            <td class="song-album"><a href="album.php">Beauty Behind the Madness</a></td>
            <td class="song-duration">3:34</td>
            <td><button class="song-like-btn">♡</button></td>
          </tr>
        </tbody>
      </table>

      <!-- Discographie -->
      <div class="section-header" style="margin-top:16px;">
        <h3 class="section-title">Discographie</h3>
        <a href="#" class="section-link">Tout afficher</a>
      </div>

      <div class="cards-grid">
        <a href="album.php" class="card">
          <div class="card-cover"><img src="image/album1.jpg" alt="After Hours" /></div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">After Hours</div>
          <div class="card-sub">2020 · Album</div>
        </a>
        <a href="album.php" class="card">
          <div class="card-cover"><img src="image/album6.jpg" alt="Starboy" /></div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Starboy</div>
          <div class="card-sub">2016 · Album</div>
        </a>
        <a href="album.php" class="card">
          <div class="card-cover"><img src="image/album5.jpg" alt="Beauty Behind the Madness" /></div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Beauty Behind the Madness</div>
          <div class="card-sub">2015 · Album</div>
        </a>
        <a href="album.php" class="card">
          <div class="card-cover"><img src="image/album4.jpg" alt="Kiss Land" /></div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Kiss Land</div>
          <div class="card-sub">2013 · Album</div>
        </a>
      </div>

      <!-- Artistes similaires -->
      <div class="section-header" style="margin-top:8px;">
        <h3 class="section-title">Les fans écoutent aussi</h3>
        <a href="#" class="section-link">Tout afficher</a>
      </div>

      <div class="cards-grid">
        <a href="artist.php" class="card">
          <div class="card-cover rounded"><img src="image/artist2.jpg" alt="Drake" /></div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Drake</div>
          <div class="card-sub">Artiste</div>
        </a>
        <a href="artist.php" class="card">
          <div class="card-cover rounded"><img src="image/artist3.jpg" alt="Post Malone" /></div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Post Malone</div>
          <div class="card-sub">Artiste</div>
        </a>
        <a href="artist.php" class="card">
          <div class="card-cover rounded"><img src="image/artist4.jpg" alt="Dua Lipa" /></div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Dua Lipa</div>
          <div class="card-sub">Artiste</div>
        </a>
        <a href="artist.php" class="card">
          <div class="card-cover rounded"><img src="image/artist5.jpg" alt="Ariana Grande" /></div>
          <button class="card-play-btn">▶</button>
          <div class="card-title">Ariana Grande</div>
          <div class="card-sub">Artiste</div>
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
      <button class="player-heart" style="color:var(--green);">♥</button>
    </div>

    <div class="player-controls">
      <div class="player-btns">
        <button class="player-btn">⇄</button>
        <button class="player-btn">⏮</button>
        <button class="player-btn play-pause">▶</button>
        <button class="player-btn">⏭</button>
        <button class="player-btn">↻</button>
      </div>
      <div class="player-progress">
        <span class="player-time">0:00</span>
        <div class="progress-bar"><div class="progress-fill" style="width:0%;"></div></div>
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
