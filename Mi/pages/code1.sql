SELECT * FROM playlists JOIN playlist_songs ON playlists.id=playlist_songs.playlist_id;
SELECT id,name,user_id,playlist_id,song_id,added_at FROM playlists JOIN playlist_songs ON playlists.id=playlist_songs.playlist_id;

SELECT id,name,user_id,playlist_id,song_id,added_at FROM playlists JOIN playlist_songs ON playlists.id=playlist_songs.playlist_id WHERE user_id='';

SELECT * FROM playlist_songs WHERE playlist_id='' ;

SELECT * FROM playlists JOIN users ON users.id=playlists.user_id where user_id='';

SELECT * FROM artists JOIN songs ON artists.id=songs.artist_id JOIN albums ON albums.artist_id=artists.id WHERE name='Taylor Swift' ; 
(SELECT name FROM artists WHERE  artists.name LIKE 'Taylor Swift') UNION (SELECT title as anarana FROM albums ) UNION (SELECT title as anarana FROM songs) ;
SELECT name FROM artists WHERE  artists.name LIKE 'Taylor Swift' UNION SELECT title as anarana FROM albums UNION SELECT title as anarana FROM songs ;

SELECT artists.name AS anarana, albums.title AS titre_album, songs.title AS titre_chanson FROM artists INNER JOIN albums ON albums.artist_id=artists.id INNER JOIN songs ON artists.id=songs.artist_id WHERE name='Taylor Swift';

SELECT songs.title FROM albums JOIN songs ON albums.id=songs.album_id WHERE albums.title= '' ;