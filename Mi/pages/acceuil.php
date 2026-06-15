<?php

include("../inc/fonct.php");
session_start();
$singi= les_5_chansons_aleatoires();  
$mpihira = les_5_artistes_aleatoires() ;



?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Accueil — Deezer</title>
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
        <a href="acceuil.php" class="active">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12.5 3.247a1 1 0 00-1 0L4 7.577V20h4.5v-6a1 1 0 011-1h5a1 1 0 011 1v6H20V7.577l-7.5-4.33zm-2-1.732a3 3 0 013 0l7.5 4.33A2 2 0 0122 7.577V21a1 1 0 01-1 1h-6.5a1 1 0 01-1-1v-6h-3v6a1 1 0 01-1 1H3a1 1 0 01-1-1V7.577a2 2 0 011-1.732l7.5-4.33z"/></svg>
          Accueil
        </a>
        <a href="#">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M10.533 1.279c-5.18 0-9.407 4.14-9.407 9.279s4.226 9.279 9.407 9.279c2.234 0 4.29-.77 5.907-2.058l4.353 4.353a1 1 0 101.414-1.414l-4.344-4.344a9.157 9.157 0 002.077-5.816c0-5.14-4.226-9.28-9.407-9.28zm-7.407 9.279c0-4.006 3.302-7.279 7.407-7.279s7.407 3.273 7.407 7.279-3.302 7.279-7.407 7.279-7.407-3.273-7.407-7.279z"/></svg>
          Explorer
        </a>
        <a href="#">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M3 18a1 1 0 100 2h18a1 1 0 100-2H3zm0-7a1 1 0 100 2h18a1 1 0 100-2H3zm0-7a1 1 0 000 2h18a1 1 0 100-2H3z"/></svg>
          Podcasts
        </a>
      </nav>
    </div>

    <div class="sidebar-section">
      <div class="sidebar-label">Ma musique</div>
      <nav class="sidebar-nav">
        <a href="#">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 21.593c-5.63-5.539-11-10.297-11-14.402 0-3.791 3.068-5.191 5.281-5.191 1.312 0 4.151.501 5.719 4.457 1.59-3.968 4.464-4.447 5.726-4.447 2.54 0 5.274 1.621 5.274 5.181 0 4.069-5.136 8.625-11 14.402z"/></svg>
          Titres favoris
        </a>
        <a href="#">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M9 17H7v-7h2v7zm4 0h-2V7h2v10zm4 0h-2v-4h2v4zm2.5 2.1h-15V5h15v14.1zm0-16.1h-15c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h15c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2z"/></svg>
          Historique
        </a>
        <a href="ts_albums.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M15 15.5c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2z"/><path d="M13 5v8.942a4.5 4.5 0 00-1-.442V3a1 1 0 011.316-.948l6 2A1 1 0 0120 5v7.5a1 1 0 01-2 0V5.677l-5-1.667V5z"/></svg>
          Albums
        </a>
        <a href="ts_artistes.php">
          <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5v-9l6 4.5-6 4.5z"/></svg>
          Artistes
        </a>
      </nav>
    </div>

    <div class="sidebar-section" style="flex:1; overflow-y:auto;">
      <div class="sidebar-label">Playlists</div>
      <a class="sidebar-playlist" href="ts_Ma_playlist.php">
        <div class="sidebar-playlist-thumb"><img src="../asset/image/album1.jpg" alt="playlist" /></div>
        <span>Ma playlist #1</span>
      </a>
      <a class="sidebar-playlist" href="#">
        <div class="sidebar-playlist-thumb"><img src="../asset/image/album2.jpg" alt="playlist" /></div>
        <span>Chill vibes</span>
      </a>
      <a class="sidebar-playlist" href="#">
        <div class="sidebar-playlist-thumb"><img src="../asset/image/album3.jpg" alt="playlist" /></div>
        <span>Workout mix</span>
      </a>
      <a class="sidebar-playlist" href="#">
        <div class="sidebar-playlist-thumb"><img src="../asset/image/album4.jpg" alt="playlist" /></div>
        <span>Soirée 2000s</span>
      </a>
    </div>
  </aside>

  <!-- ===== MAIN ===== -->
  <main class="main-content">
    <div class="topbar">
      <div class="topbar-nav">
        <button class="topbar-btn">&#8592;</button>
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
        <!-- < echo var_dump( $_SESSION['user'] ) ?>
        <br> -->
        <?php echo $_SESSION['user'] ?>
        </div>
    </div>

    <div class="main-inner">

      <!-- Bannière hero -->
      <div style="position:relative; border-radius:var(--radius); overflow:hidden; margin-bottom:36px; min-height:200px; display:flex; align-items:flex-end;">
        <div style="position:absolute; inset:0; background-image:url('../asset/image/hero-bg.jpg'); background-size:cover; background-position:center; filter:brightness(.45);"></div>
        <div style="position:absolute; inset:0; background:linear-gradient(90deg, rgba(27,27,46,.95) 30%, transparent 100%);"></div>
        <div style="position:relative; z-index:2; padding:32px;">
          <div style="font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:2px; color:var(--text-secondary); margin-bottom:10px;">Nouveauté</div>
          <h2 style="font-size:36px; font-weight:900; margin-bottom:8px;">After Hours</h2>
          <p style="font-size:14px; color:var(--text-secondary); margin-bottom:20px;">The Weeknd · 2020</p>
          <a href="album.html" class="btn-play-big" style="display:inline-flex;">▶ &nbsp;Écouter</a>
        </div>
      </div>

      <!-- ===== CHANSONS POPULAIRES ===== -->
      <div class="section-header">
        <h3 class="section-title">Titres populaires</h3>
        <a href="ts_hira.php" class="section-link">Tout afficher</a>
      </div>

      <table class="songs-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Titre</th>
            <th>Album</th>
            <th>Durée</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php 
          $r=1;
          foreach($singi as $sis){
            $rec=get_like($sis['son']);
  // $likelike=verifie_like($sis['son'], $id_olona);
            ?>
            <tr>
            <td class="song-num"><?php echo $r ?></td>
            <td>
              <div class="song-info">
                <div class="song-thumb"><img src="../asset/image/<?php echo $sis['sary']; ?>" alt="cover" /></div>
                <div class="song-title-col">
                  <div class="title"><a href="song.php?sot=<?php echo $sis['sing'] ?>"><?php echo $sis['sing'] ?></a></div>
                  <div class="artist"><a href="artist.php?art=<?php echo $sis['name'] ?>"><?php echo $sis['name'] ?></a></div>
                </div>
              </div>
            </td>
            <td class="song-album"><a href="album.php?name=<?php echo $sis['albumm'] ?>"><?php echo $sis['albumm'] ?></a></td>
            <td class="song-duration"><?php echo $sis['duration'] ?></td>
              <?php if($rec == 'y'){
       ?>            
          <td><button class="song-like-btn liked">♥</button></td>

   <?php           }
              else{
        ?>
                <td><button class="song-like-btn liked"></button></td>

         <?php     }
              ?>
          </tr>

          <?php
          $r++;
          }?>  
        </tbody>
      </table>

      <!-- ===== ARTISTES ===== -->
      <div class="section-header">
        <h3 class="section-title">Artistes populaires</h3>
        <a href="ts_artistes.php" class="section-link">Tout afficher</a>
      </div>

      <div class="cards-grid" style="margin-bottom:36px;">
        <?php
        // $f=1;
        foreach($mpihira as $dert){
        ?>
        <a href="artist.php?art=<?php echo $dert['name'] ?>" class="card">
          <div class="card-cover rounded">
              
              <!-- <img src="../asset/image/a10.jpeg" width="100">; -->
              <img src="../asset/image/<?php echo $dert['sary']; ?>" width="100">;
          
          </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title"><?php echo $dert['name']; ?></div>
          <div class="card-sub">Artiste</div>
        </a>
       <?php  
      //  $f++;
       }
       ?>
      </div>

      <!-- ===== ALBUMS ===== -->
      <div class="section-header">
        <h3 class="section-title">Albums récents</h3>
        <a href="ts_albums.php" class="section-link">Tout afficher</a>
      </div>

      <div class="cards-grid"  style="margin-bottom:36px;">
        <?php
        // $f=1;
        foreach($mpihira as $dor){
          // $a = $dor['name'];
        $albumm_rec = l_album_de_l_artiste_en_question($dor['name']);

        foreach($albumm_rec as $dert){
    
        ?>
          <a href="album.php?name=<?php echo $dert['titre'] ?>" class="card" >
          <div class="card-cover">
              <img src="../asset/image/<?php echo $dert['image']; ?>"  width="60" >
            </div>
          <button class="card-play-btn">▶</button>
          <div class="card-title"><?php echo $dert['titre'] ?></div>
          <div class="card-sub"><?php echo $dor['release_year'] ?> · <?php echo $dor['name'] ?></div>
        </a> 
        <?php 
      }  }?>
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
        <button class="player-btn" title="Aléatoire">⇄</button>
        <button class="player-btn" title="Précédent">⏮</button>
        <button class="player-btn play-pause" title="Lecture">▶</button>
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
      <button class="player-extra-btn" title="Paroles">🎤</button>
      <button class="player-extra-btn" title="File d'attente">☰</button>
      <button class="player-extra-btn" title="Volume">🔊</button>
      <div class="volume-bar"><div class="volume-fill"></div></div>
    </div>
  </footer>

</div>
</body>
</html>
