

-- ========================================
-- TABLE : users
-- ========================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE,
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================
-- TABLE : artists
-- ========================================
CREATE TABLE artists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

-- ========================================
-- TABLE : albums
-- ========================================
CREATE TABLE albums (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    artist_id INT,
    release_year YEAR
);

-- ========================================
-- TABLE : songs
-- ========================================
CREATE TABLE songs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    duration INT,
    artist_id INT,
    album_id INT
);

-- ========================================
-- TABLE : playlists
-- ========================================
CREATE TABLE playlists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    user_id INT
);

-- ========================================
-- TABLE : playlist_songs
-- ========================================
CREATE TABLE playlist_songs (
    playlist_id INT,
    song_id INT,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (playlist_id, song_id)
);

-- ========================================
-- TABLE : likes (optionnel)
-- ========================================
CREATE TABLE likes (
    user_id INT,
    song_id INT,
    PRIMARY KEY (user_id, song_id)
);

-- ========================================
-- TABLE : history (optionnel)
-- ========================================
CREATE TABLE history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    song_id INT,
    listened_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

