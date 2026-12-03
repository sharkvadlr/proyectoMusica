DROP TABLE IF EXISTS `artist`;
CREATE TABLE `artist` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `artist` VALUES
(1,'Joji','DARK RIDER'),
(2,'Gustavo Cerati','Bocanadaaaa');

DROP TABLE IF EXISTS `song`;
CREATE TABLE `song` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `song` VALUES
(2,'Bohemian Rhapsody','Queen - Álbum A Night at the Opera (1975)'),
(4,'Billie Jean','Michael Jackson - Álbum Thriller (1982)'),
(6,'Don\'t Stop Me Now','Queen - Álbum Jazz (1978)'),
(7,'De música ligera','Soda Stereo - Álbum Canción Animal (1990)'),
(9,'Thriller','Michael Jackson - Álbum Thriller (1982)'),
(10,'La ingrata','Café Tacvba - Álbum Re (1994)'),
(11,'Hips Don\'t Lie','Shakira - Álbum Oral Fixation Vol. 2 (2005)'),
(12,'Get Lucky','Daft Punk - Álbum Random Access Memories (2013)'),
(13,'One More Time','Daft Punk - Álbum Discovery (2001)');

DROP TABLE IF EXISTS `user`;
CREATE TABLE `user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `user` VALUES
(1,'Arturo','123456789','adminpapu@gmail.com','$2y$12$by6fVzz0dsDNZu70AF6Za.hy6utspM0PuwhcWE/7I6Z1aRW/809uy'),
(2,'Pablo','7779423923','pablo@gmail.com','$2y$12$EMxCbP1S2ibP39ysuy4YzeSWT/XIgM7sCnIG8FCG5K/GMBks1qa3a');