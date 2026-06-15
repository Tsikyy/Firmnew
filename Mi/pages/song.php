<?php

include("../inc/fonct.php");
// // $bus = mysqli_c
session_start();
$b = $_GET['sot'];


$resu =  l_id_de_l_artiste_en_question($b);

$maka_sary = sary_hira($b);
?>
<?php
include("../inc/fonction_all_album_hira.php");

$hira_mm_album =  all_hira_Id_album_q_la_chanson ($b);
foreach ($hira_mm_album as $ito){
echo $ito['chapitre'];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blinding Lights — Deezer</title>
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
        <?php echo $_SESSION['user'] ?>
      </div>
    </div>

    <!-- Hero -->
    <div class="hero">
      <div class="hero-bg" style="background-image:url('../asset/imagesong-bg.jpg');"></div>
      <div class="hero-overlay"></div>
      <div class="hero-inner">
        <div class="hero-cover">
          <img src="../asset/image/<?php echo $maka_sary ?>"/>
        </div>
        <div class="hero-info">
          <div class="hero-type">Chanson</div>
          <h1 class="hero-title"><?php echo $b ?></h1>
          <div class="hero-meta">
            <?php foreach($resu as $fr ){
              ?>
            <span><a href="artist.php?art=<?php echo $fr['name'] ?>"><?php echo $fr['name'] ?></a></span>
            &nbsp;·&nbsp; Album : <span><a href="album.php?albumm=<?php echo $fr['albumm'] ?>"><?php echo $fr['albumm'] ?></a></span>
            &nbsp;·&nbsp; <?php echo $fr['release_year'] ?> &nbsp;·&nbsp; <?php echo $fr['duration'] ?>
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
      <button class="btn-action liked" title="Favori">♥</button>
      <!-- <a href="ts_Ma_playlist.php"> -->
        <button class="btn-action" title="Ajouter à une playlist">＋</button>
      <!-- </a> -->
      <button class="btn-action" title="Partager">⤴</button>
      <button class="btn-action" title="Plus d'options">•••</button>
    </div>

    <div class="main-inner">

      <!-- Infos détaillées -->
      <?php foreach($resu as $fo){ 
      ?>
      <div class="detail-info-grid">
        <div class="detail-info-item">
          <div class="label">Artiste</div>
          <div class="value"><a href="artist.php?art=<?php echo $fo['name'] ?>"><?php echo $fo['name'] ?></a></div>
        </div>
        <div class="detail-info-item">
          <div class="label">Album</div>
          <div class="value"><a href="album.php?name=<?php echo $fo['albumm'] ?>"><?php echo $fo['albumm'] ?></a></div>
        </div>
        <div class="detail-info-item">
          <div class="label">Durée</div>
          <div class="value"><?php echo $fo['duration'] ?></div>
        </div>
        <div class="detail-info-item">
          <div class="label">Année</div>
          <div class="value"><?php echo $fo['release_year'] ?></div>
        </div>
        <div class="detail-info-item">
          <div class="label">Écoutes</div>
          <div class="value">4,2 milliards</div>
        </div>
        <div class="detail-info-item">
          <div class="label">Statut</div>
          <div class="value"><span class="chip" style="color:var(--orange); border-color:var(--orange);">♥ Aimé</span></div>
        </div>
        <?php }
        ?>

        </div>
      <!-- Autres titres de l'album -->
      <div class="section-header">
        <h3 class="section-title">Autres titres de l'album</h3>
        <a href="album.html" class="section-link">Voir l'album</a>
      </div>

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

          <tr style="background:var(--bg-card);">
        <?php foreach($hira_mm_album as $beeee) { ?>

            <td class="song-num" style="background:var(--gradient-deezer); -webkit-background-clip:text; -webkit-text-fill-color:transparent; font-weight:800;">▶</td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="../asset/image/<?php echo $beeee['sary'] ?>" alt="" /></div>
                <div class="song-title-col">
                  <div class="title" style="background:var(--gradient-deezer); -webkit-background-clip:text; -webkit-text-fill-color:transparent;"><?php echo $beeee['chapitre'] ?></div>
                  <!-- <br> -->
                  <div class="artist"> <?php echo $beeee['anarana'] ?> </div>
                </div>
              </div>
            </td>
            <td class="song-duration">3:20</td>
            <td><button class="song-like-btn liked">♥</button></td>
            <?php } ?>
          
          </tr>
        </tbody>
      </table>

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
        <button class="player-btn play-pause">⏸</button>
        <button class="player-btn">⏭</button>
        <button class="player-btn">↻</button>
      </div>
      <div class="player-progress">
        <span class="player-time">1:04</span>
        <div class="progress-bar"><div class="progress-fill"></div></div>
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
