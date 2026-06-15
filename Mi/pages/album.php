<?php
include("../inc/fonct.php");
include("../inc/fonction_all_album_hira.php");
session_start();
// $bus = mysqli_connect('localhost','root','','tp_php');
$le_album_getena = $_GET['name'];

$le_artiste =  l_artiste_de_l_artiste_en_question($le_album_getena);
$le_artiste_aleatoire = les_5_artistes_aleatoires();

$maka_sary = sary_album($le_album_getena);

$hira_mm_album = all_hira_Id_album ($le_album_getena );
foreach ($hira_mm_album as $ito){
echo $ito['lohateny'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>After Hours — Deezer</title>
  <link rel="stylesheet" href="../asset/style.css" />
</head>
<body>
<div class="app-layout">

  <!-- ===== SIDEBAR ===== -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <div class="sidebar-logo-icon">🎵</div>
      <div class="sidebar-logo-text">Deezer</div>
    </div>
    <div class="sidebar-section">
      <nav class="sidebar-nav">
        <a href="acceuil.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.5 3.247a1 1 0 00-1 0L4 7.577V20h4.5v-6a1 1 0 011-1h5a1 1 0 011 1v6H20V7.577l-7.5-4.33zm-2-1.732a3 3 0 013 0l7.5 4.33A2 2 0 0122 7.577V21a1 1 0 01-1 1h-6.5a1 1 0 01-1-1v-6h-3v6a1 1 0 01-1 1H3a1 1 0 01-1-1V7.577a2 2 0 011-1.732l7.5-4.33z"/></svg>
          Accueil
        </a>
        <a href="#"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M10.533 1.279c-5.18 0-9.407 4.14-9.407 9.279s4.226 9.279 9.407 9.279c2.234 0 4.29-.77 5.907-2.058l4.353 4.353a1 1 0 101.414-1.414l-4.344-4.344a9.157 9.157 0 002.077-5.816c0-5.14-4.226-9.28-9.407-9.28zm-7.407 9.279c0-4.006 3.302-7.279 7.407-7.279s7.407 3.273 7.407 7.279-3.302 7.279-7.407 7.279-7.407-3.273-7.407-7.279z"/></svg>Explorer</a>
      </nav>
    </div>
    <div class="sidebar-section">
      <div class="sidebar-label">Ma musique</div>
      <nav class="sidebar-nav">
        <a href="#"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191 5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968 4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181 0 4.069-5.136 8.625-11 14.402z"/></svg>Titres favoris</a>
        <a href="ts_albums.php"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M15 15.5c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/><path d="M13 5v8.942a4.5 4.5 0 00-1-.442V3a1 1 0 011.316-.948l6 2A1 1 0 0120 5v7.5a1 1 0 01-2 0V5.677l-5-1.667V5z"/></svg>Albums</a>
      </nav>
    </div>
    <div class="sidebar-section" style="flex:1; overflow-y:auto;">
      <div class="sidebar-label">Playlists</div>
      <a class="sidebar-playlist" href="ts_Ma_playlist.php"><div class="sidebar-playlist-thumb"><img src="../asset/image/album1.jpg" alt="" /></div><span>Ma playlist #1</span></a>
      <a class="sidebar-playlist" href="#"><div class="sidebar-playlist-thumb"><img src="../asset/image/album2.jpg" alt="" /></div><span>Chill vibes</span></a>
      <a class="sidebar-playlist" href="#"><div class="sidebar-playlist-thumb"><img src="../asset/image/album3.jpg" alt="" /></div><span>Workout mix</span></a>
    </div>
  </aside>

  <!-- ===== MAIN ===== -->
  <main class="main-content">
    <div class="topbar">
      <div class="topbar-nav">
        <a href="acceuil.php" class="topbar-btn">&#8592;</a>
        <button class="topbar-btn">&#8594;</button>
      </div>
      <form action="../inc/traitement_Recherche.php" method="get">
      <div class="topbar-search">
        <span class="topbar-search-icon">🔍</span>
        <input type="text" placeholder="Artistes, titres, albums…" name="valeur_cherchee" />
      </div>
      </form>
      <div class="topbar-user">
        <div class="topbar-avatar">U</div>
        <?php echo $_SESSION["user"] ?>
      </div>
    </div>

    <!-- Hero -->
    <div class="hero">
      <div class="hero-bg" style="background-image:url('../asset/image/album1.jpg');"></div>
      <div class="hero-overlay"></div>
      <div class="hero-inner">
        <div class="hero-cover">
          <img src="../asset/image/<?php echo $maka_sary ?>"  />
        </div>
        <div class="hero-info">
          <div class="hero-type">Album</div>
          <h1 class="hero-title"><?php echo $le_album_getena ?></h1>
          <div class="hero-meta">
          <?php foreach($le_artiste as $artist ){
              ?>
            <span><a href="artist.php?art=<?php echo $artist['name'] ?>"><?php echo $artist['name'] ?></a></span>
            &nbsp;·&nbsp; <?php echo $artist['release_year'] ?> &nbsp;·&nbsp; 14 titres &nbsp;·&nbsp; <?php echo $artist['duration'] ?>
             <?php
            break;
            } ?>
            
          </div>
        </div>
      </div>
    </div>

    <!-- Actions -->
    <div class="hero-actions">
      <button class="btn-play-big">▶ &nbsp;Lire</button>
      <button class="btn-action" title="Ajouter à ma bibliothèque">♡</button>
      <button class="btn-action" title="Partager">⤴</button>
      <button class="btn-action" title="Plus d'options">•••</button>
    </div>

    <div class="main-inner">

      <!-- Stats album -->
      <div class="detail-info-grid" style="grid-template-columns: repeat(4, 1fr);">
        <div class="detail-info-item">
          <div class="label">Artiste</div>

          <?php foreach($le_artiste as $artist ){
              ?>
          

          <div class="value"><a href="artist.html"> <?php echo $artist['name'] ; ?>  </a></div>
        </div>
        <div class="detail-info-item">
          <div class="label">Année</div>
          <div class="value">  <?php  echo $artist['release_year']; ?> </div>
        </div>
        <div class="detail-info-item">
          <div class="label">Titres</div>
          <!-- <div class="value">14</div> -->
          <div class="value"> <?php echo $le_album_getena ?> </div>
          
        </div>
        <div class="detail-info-item">
          <div class="label">Durée totale</div>
          <div class="value">  <?php  echo $artist['duration']; ?> s </div>
        </div>
      </div>

          <?php } ?>

      <!-- Liste des titres -->
      <table class="songs-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Durée</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <?php
            $numero_kely = 1;
            foreach($hira_mm_album as $ioeeeee){?>
            <td class="song-num"><?php echo $numero_kely ?></td>
            <td>
              <div class="song-info">
                 <div class="song-thumb"><img src="../asset/image/<?php echo $ioeeeee['sary'] ?>" alt="" /></div>
                <div class="song-title-col">
                  <div class="title"><a href="song.php?sot=<?php echo $ioeeeee['lohateny'] ?>"><?php echo $ioeeeee['lohateny'] ?></a></div>
                  <?php foreach ($le_artiste as $izy_ihan) { ?>
                  <div class="artist"><?php echo $izy_ihan['name'] ?></div>
                  <?php } ?>
                </div>
              </div>
            </td>
            <td class="song-duration"><?php echo $ioeeeee['duration'] ?></td>
            <td><button class="song-like-btn">♡</button></td>
          </tr>
          <?php 
            $numero_kely++;
            }
          ?>
        </tbody>
      </table>

      <!-- Pied de page album -->
      <div style="padding:16px 0; color:var(--text-secondary); font-size:13px; border-top:1px solid var(--border); display:flex; gap:12px; flex-wrap:wrap;">
        <span class="chip">2020</span>
        <span class="chip">Republic Records</span>
        <span class="chip">14 titres</span>
        <span class="chip">56 min 12 s</span>
      </div>

    </div>
  </main>

  <!-- ===== PLAYER ===== -->
  <footer class="player">
    <div class="player-track">
      <div class="player-thumb"><img src="../asset/image/album1.jpg" alt="cover" /></div>
      <div class="player-track-info">
        <div class="title">Blinding Lights</div>
        <div class="artist">The Weeknd</div>
      </div>
      <button class="player-heart liked">♥</button>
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
        <div class="progress-bar"><div class="progress-fill" style="width:0%"></div></div>
        <span class="player-time right">3:20</span>
      </div>
    </div>
    <div class="player-extra">
      <button class="player-extra-btn">🎤</button>
      <button class="player-extra-btn">☰</button>
      <button class="player-extra-btn">🔊</button>
      <div class="volume-bar"><div class="volume-fill"></div></div>
    </div>
  </footer>

</div>
</body>
</html>
