
SELECT * FROM users JOIN likes ON users.id=likes.user_id JOIN songs ON songs.id=likes.user_id;

SELECT users.id as id_utilisateur,song_id, title, duration, artist_id, album_id FROM users JOIN likes ON users.id=likes.user_id JOIN songs ON songs.id=likes.user_id;


INSERT INTO likes (user_id,  song_id ) VALUES ('$id_olona' , '$id_hira' );
INSERT INTO likes (user_id,  song_id ) VALUES (4 , 4 );

SELECT * FROM artists WHERE name= '' ;
INSERT INTO artists (id , name, sary ) VALUES ( 'Camila Cabello' , NULL, 'g (12).jpeg' );
INSERT INTO artists (id , name, sary ) VALUES ( 'Camila Morana' , NULL , 'aa (6).jpeg'  );


-- //join users et albums
-- SELECT * FROM users JOIN songs ON songs WHERE users.id=3 ;

SELECT * FROM albums JOIN artists ON albums.artist_id=artists.id WHERE artists.name LIKE 'Sia'; 

SELECT artists.id AS identifiant_artist,name,title,release_year FROM albums JOIN artists WHERE albums.artist_id=artists.id WHERE artists.name LIKE '$artiste_mifanaraka_am_le_album' ;

SELECT * FROM albums JOIN songs ON songs.album_id=albums.id; 

SELECT * FROM artists JOIN songs ON songs.artist_id=artists.id;

SELECT artists.id as identifiant, name,title,duration,album_id FROM artists JOIN songs ON songs.artist_id=artists.id WHERE songs.title='' AND artists.name='' ;

SELECT artists.id as identifiant, name,songs.title,duration,album_id,albums.title,release_year FROM artists JOIN songs ON songs.artist_id=artists.id  JOIN albums ON albums.artist_id=artists.id ;

SELECT artists.id as identifiant, name,title,duration,album_id FROM artists JOIN songs ON songs.artist_id=artists.id WHERE songs.title='Dynamite' AND artists.name='BTS' AND songs.duration='199';

SELECT artists.id as identifiant, name,songs.title,duration,album_id,albums.title,release_year FROM artists JOIN songs ON songs.artist_id=artists.id  JOIN albums ON albums.artist_id=artists.id WHERE songs.title='Dynamite' AND artists.name='BTS' AND albums.title='BE';

INSERT INTO albums (id , title , artist_id ,release_year,sary, image ) VALUES ( 21 , 'Camila' , 36, 2026 , '' ,'aa (7).jpeg' );
INSERT INTO songs (id , title ,duration, artist_id, album_id ,sary ) VALUES ( 21 , 'Havana' , 190, 36 , 21 ,'aa (4).jpeg' );

UPDATE songs SET album_id=21 WHERE title='Havana';

INSERT INTO albums (id , title , artist_id , release_year, image ) VALUES ( NULL , 'Reflection' , '38', '2015','' );
INSERT INTO songs (id , title ,duration , artist_id , album_id, sary ) VALUES ( NULL , 'I''m In Love With A Monster', '1min 77', '38', '22', '' );


SELECT * FROM artists JOIN albums ON albums.artist_id=artists.id JOIN songs ON songs.artist_id=artists.id WHERE name LIKE '%s' OR albums.title LIKE '%s' OR songs.title LIKE '%s'  ;
 SELECT name as anarana FROM artists WHERE name LIKE '%s' UNION SELECT title as anarana FROM albums WHERE albums.title LIKE '%s'UNION SELECT title as anarana FROM songs WHERE  songs.title LIKE '%s'


DELETE FROM as WHERE name='';

    ALTER TABLE artists ADD sary VARCHAR(100) NOT NULL;
        UPDATE artists SET sary='a9.jpeg' WHERE name='The Weeknd';
        UPDATE artists SET sary='a6.jpeg' WHERE name='Bruno Mars';
        UPDATE artists SET sary='a1.jpeg' WHERE name='Taylor Swift';

        UPDATE artists SET sary='b1.jpeg' WHERE name='Ed Sheeran';
        UPDATE artists SET sary='b2.jpeg' WHERE name='BTS';
        UPDATE artists SET sary='b3.jpeg' WHERE name='Dua Lipa';
        UPDATE artists SET sary='b5.jpeg' WHERE name='Eminem';  
        UPDATE artists SET sary='b6.jpeg' WHERE name='Imagine Dragon';
        UPDATE artists SET sary='b8.jpeg' WHERE name='Kendrick Lamar';
        UPDATE artists SET sary='b7.jpeg' WHERE name='Jaojoby';

        UPDATE artists SET sary='g (1).jpeg' WHERE name='Drake';
        UPDATE artists SET sary='g (2).jpeg' WHERE name='Mahaleo';
        UPDATE artists SET sary='g (3).jpeg' WHERE name='Bodo';
        UPDATE artists SET sary='g (4).jpeg' WHERE name='Njakatiana';
        UPDATE artists SET sary='g (5).jpeg' WHERE name='Coldplay';
        UPDATE artists SET sary='g (6).jpeg' WHERE name='Olivia Rodrigo';
        UPDATE artists SET sary='g (7).jpeg' WHERE name='Travis Scott';
        UPDATE artists SET sary='g (8).jpeg' WHERE name='Sia';
        UPDATE artists SET sary='g (9).jpeg' WHERE name='Shawn Mendes';
        UPDATE artists SET sary='g (10).jpeg' WHERE name='Fifth Harmony';
        UPDATE artists SET sary='g (11).jpeg' WHERE name='Poopy';
        UPDATE artists SET sary='g (12).jpeg' WHERE name='Camila Cabello';
        UPDATE artists SET sary='aa (6).jpeg' WHERE name='Camila Morana';
        UPDATE artists SET sary='g (13).jpeg' WHERE name='One Direction';
        UPDATE artists SET sary='aa (5).jpeg' WHERE name='Maroon 5';

        UPDATE artists SET sary='g (10).jpeg' WHERE name='Maroom 5';

        UPDATE artists SET sary='a4.jpeg' WHERE name='Ariana Grande';
        UPDATE artists SET sary='a5.jpeg' WHERE name='Billie Eilish';
        UPDATE artists SET sary='a7.jpeg' WHERE name='Rihanna';
        UPDATE artists SET sary='a8.jpeg' WHERE name='Justin Bieber';
        UPDATE artists SET sary='a17.jpeg' WHERE name='Rossy';
        UPDATE artists SET sary='a15.jpeg' WHERE name='Tence Mena';
        UPDATE artists SET sary='a14.jpeg' WHERE name='Wawa';
        UPDATE artists SET sary='a13.jpeg' WHERE name='Big MJ';
        UPDATE artists SET sary='b6.jpeg' WHERE name='Imagine Dragons';
        UPDATE artists SET sary='a12.jpeg' WHERE name='Samoela';



ALTER TABLE artists DROP COLUMN sary;

    ALTER TABLE albums ADD sary VARCHAR(100) NOT NULL;
    
ALTER TABLE albums ADD image VARCHAR(100) NOT NULL;
UPDATE albums SET image='c (3).jpeg' WHERE title='1989';
UPDATE albums SET image='c (4).jpeg' WHERE title='Divide';
UPDATE albums SET image='c (2).jpeg' WHERE title='Anti';
UPDATE albums SET image='c (1).jpeg' WHERE title='Salegy Forever';
UPDATE albums SET image='c (6).jpeg' WHERE title='Recovery';
UPDATE albums SET image='c (5).jpeg' WHERE title='Evolve';
UPDATE albums SET image='d (1).jpeg' WHERE title='Sweetener';
UPDATE albums SET image='d (2).jpeg' WHERE title='Happier Than Ever';
UPDATE albums SET image='d (3).jpeg' WHERE title='24K Magic';
UPDATE albums SET image='d (4).jpeg' WHERE title='Justice';

UPDATE albums SET image='e (1).jpeg' WHERE title='Parachutes';
UPDATE albums SET image='e (2).jpeg' WHERE title='BE';

UPDATE albums SET image='a16.jpeg' WHERE title='Tapolaka Glady';
UPDATE albums SET image='e (2).jpeg' WHERE title='Scorpion';
UPDATE albums SET image='e (2).jpeg' WHERE title='Camila';


UPDATE albums SET image='e (1).jpeg' WHERE title='After Hours';
UPDATE albums SET image='e (2).jpeg' WHERE title='DAMN.';
UPDATE albums SET image='e (3).jpg' WHERE title='Future Nostalgia';

UPDATE albums SET image='c (3).jpeg' WHERE title='Best Of Poopy';
UPDATE albums SET image='c (3).jpeg' WHERE title='Mifankatia';
UPDATE albums SET image='aa (7).jpeg' WHERE title='Camila';
UPDATE albums SET image='c (3).jpeg' WHERE title='Mozika Mafana';

        ALTER TABLE songs ADD sary VARCHAR(100) NOT NULL;
UPDATE songs SET sary='f (1).jpeg' WHERE title='God''s Plan';
UPDATE songs SET sary='f (2).jpeg' WHERE title='Shape of You';
UPDATE songs SET sary='f (3).jpeg' WHERE title='Blinding Lights';
UPDATE songs SET sary='f (4).jpeg' WHERE title='No Tears Left To Cry';
UPDATE songs SET sary='f (5).jpeg' WHERE title='Bad Guy';
UPDATE songs SET sary='f (6).jpeg' WHERE title='24K Magic';
UPDATE songs SET sary='f (7).jpeg' WHERE title='Work';
UPDATE songs SET sary='f (8).jpeg' WHERE title='Peaches';


UPDATE songs SET sary='album1.jpg' WHERE title='Malemilemy';
UPDATE songs SET sary='album2.jpg' WHERE title='Samy Zaho';
UPDATE songs SET sary='album3.jpg' WHERE title='Raha Nofiko';
UPDATE songs SET sary='album4.jpg' WHERE title='Tiako Ianao';
UPDATE songs SET sary='album5.jpg' WHERE title='Anao Ny Foko';
UPDATE songs SET sary='album6.jpg' WHERE title='Aza miala';
UPDATE songs SET sary='' WHERE title='Rivotra';
UPDATE songs SET sary='' WHERE title='Isekely';
UPDATE songs SET sary='' WHERE title='Fitiavana';
UPDATE songs SET sary='' WHERE title='Tsy Ho Hadino';

UPDATE songs SET sary='f (9).jpeg' WHERE title='Shake It Off';
UPDATE songs SET sary='' WHERE title='Dynamite';
UPDATE songs SET sary='' WHERE title='Tsy Ho Hadino';


UPDATE songs SET sary='f10 (2).jpeg' WHERE title='Not Afraid';
UPDATE songs SET sary='f10 (3).jpeg' WHERE title='Believer';
UPDATE songs SET sary='f10 (4).jpeg' WHERE title='HUMBLE.';
UPDATE songs SET sary='f10 (1).jpeg' WHERE title='Don''t Start Now ';

UPDATE songs SET sary='aa (2).jpeg' WHERE title='What Makes You Beautiful';
UPDATE songs SET sary='aa (4).jpeg' WHERE title='Havana';
UPDATE songs SET sary='aa (3).jpeg' WHERE title='I ''m In Love With A Monster';
