-- Sama dengan database milikmu (movie_journal.sql), tidak ada yang diubah
CREATE DATABASE IF NOT EXISTS movie_journal;
USE movie_journal;

CREATE TABLE `user` (
  `id_user` varchar(25) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `journals` (
  `id_journal` varchar(25) NOT NULL,
  `id_user` varchar(25) NOT NULL,
  `title` varchar(100) NOT NULL,
  `cover_style` varchar(30) DEFAULT 'velvet',
  PRIMARY KEY (`id_journal`),
  CONSTRAINT `fk_user` FOREIGN KEY (`id_user`) REFERENCES `user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `riview` (
  `id_riview` varchar(25) NOT NULL,
  `id_journal` varchar(25) NOT NULL,
  `movie_title` varchar(100) NOT NULL,
  `poster_path` varchar(255) NOT NULL,
  `riview_text` text NOT NULL,
  `rating` int(11) DEFAULT NULL,
  PRIMARY KEY (`id_riview`),
  CONSTRAINT `fk_journal` FOREIGN KEY (`id_journal`) REFERENCES `journals` (`id_journal`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
