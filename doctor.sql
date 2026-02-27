

CREATE TABLE `persons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `sex` varchar(25) NOT NULL,
  `age` varchar(25) NOT NULL,
  `tall` varchar(50) NOT NULL,
  `head` varchar(50) NOT NULL,
  `date` datetime NOT NULL,
  `updatetime` datetime NOT NULL,
  `weigth` varchar(50) NOT NULL,
  `detail` longtext NOT NULL,
  `photo` varchar(100) NOT NULL,
  `detail2` longtext NOT NULL,
  `photo2` varchar(100) NOT NULL,
  `state` longtext NOT NULL,
  `medication` longtext NOT NULL,
  `nots` longtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;






CREATE TABLE `protections` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(32) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO protections VALUES
("2","051bf19aa2834cd64adfd63da6be817b");




CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;


INSERT INTO users VALUES
("1","amal","123");




CREATE TABLE `visitor` (
  `id_visit` int(11) NOT NULL AUTO_INCREMENT,
  `id_person` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `age` varchar(25) NOT NULL,
  `tall` varchar(50) NOT NULL,
  `head` varchar(50) NOT NULL,
  `data` datetime NOT NULL,
  `updatetime` datetime NOT NULL,
  `weigth` varchar(50) NOT NULL,
  `detail` longtext NOT NULL,
  `photo` varchar(100) NOT NULL,
  `detail2` longtext NOT NULL,
  `photo2` varchar(100) NOT NULL,
  `state` longtext NOT NULL,
  `medication` longtext NOT NULL,
  `nots` longtext NOT NULL,
  PRIMARY KEY (`id_visit`),
  KEY `id_person` (`id_person`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;




