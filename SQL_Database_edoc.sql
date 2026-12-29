
SET NAMES utf8mb4;
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";



DROP TABLE IF EXISTS `admin`;
CREATE TABLE IF NOT EXISTS `admin` (
  `aemail` varchar(255) NOT NULL,
  `apassword` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`aemail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



INSERT INTO `admin` (`aemail`, `apassword`) VALUES
('admin@edoc.com', '$2y$10$Nl8TZP48WrDTuOTggZsO/OM3icZTb6YihgEjOP8IToyeBwaV/URKS');


DROP TABLE IF EXISTS `appointment`;
CREATE TABLE IF NOT EXISTS `appointment` (
  `appoid` int(11) NOT NULL AUTO_INCREMENT,
  `pid` int(10) DEFAULT NULL,
  `apponum` int(3) DEFAULT NULL,
  `scheduleid` int(10) DEFAULT NULL,
  `appodate` date DEFAULT NULL,
  PRIMARY KEY (`appoid`),
  KEY `pid` (`pid`),
  KEY `scheduleid` (`scheduleid`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;


INSERT INTO `appointment` (`appoid`, `pid`, `apponum`, `scheduleid`, `appodate`) VALUES
(1, 1, 1, 1, '2022-06-03');


DROP TABLE IF EXISTS `doctor`;
CREATE TABLE IF NOT EXISTS `doctor` (
  `docid` int(11) NOT NULL AUTO_INCREMENT,
  `docemail` varchar(255) DEFAULT NULL,
  `docname` varchar(255) DEFAULT NULL,
  `docpassword` varchar(255) DEFAULT NULL,
  `docnic` varchar(15) DEFAULT NULL,
  `doctel` varchar(15) DEFAULT NULL,
  `specialties` int(2) DEFAULT NULL,
  PRIMARY KEY (`docid`),
  KEY `specialties` (`specialties`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4;

INSERT INTO `doctor` (`docid`, `docemail`, `docname`, `docpassword`, `docnic`, `doctel`, `specialties`) VALUES
(1, 'doctor@edoc.com', 'Тестов лекар', '$2y$10$Nl8TZP48WrDTuOTggZsO/OM3icZTb6YihgEjOP8IToyeBwaV/URKS', '000000000', '0110000000', 1);
DROP TABLE IF EXISTS `patient`;
CREATE TABLE IF NOT EXISTS `patient` (
  `pid` int(11) NOT NULL AUTO_INCREMENT,
  `pemail` varchar(255) DEFAULT NULL,
  `pname` varchar(255) DEFAULT NULL,
  `ppassword` varchar(255) DEFAULT NULL,
  `paddress` varchar(255) DEFAULT NULL,
  `pnic` varchar(15) DEFAULT NULL,
  `pdob` date DEFAULT NULL,
  `ptel` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`pid`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4;



INSERT INTO `patient` (`pid`, `pemail`, `pname`, `ppassword`, `paddress`, `pnic`, `pdob`, `ptel`) VALUES
(1, 'patient@edoc.com', 'Тестов пациент', '$2y$10$Nl8TZP48WrDTuOTggZsO/OM3icZTb6YihgEjOP8IToyeBwaV/URKS', 'България', '0000000000', '2000-01-01', '0120000000'),
(2, 'emhashenudara@gmail.com', 'Потребител Тест', '$2y$10$Nl8TZP48WrDTuOTggZsO/OM3icZTb6YihgEjOP8IToyeBwaV/URKS', 'България', '0110000000', '2022-06-03', '0700000000');



DROP TABLE IF EXISTS `schedule`;
CREATE TABLE IF NOT EXISTS `schedule` (
  `scheduleid` int(11) NOT NULL AUTO_INCREMENT,
  `docid` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `scheduledate` date DEFAULT NULL,
  `scheduletime` time DEFAULT NULL,
  `nop` int(4) DEFAULT NULL,
  PRIMARY KEY (`scheduleid`),
  KEY `docid` (`docid`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4;



INSERT INTO `schedule` (`scheduleid`, `docid`, `title`, `scheduledate`, `scheduletime`, `nop`) VALUES
(1, '1', 'Тестова сесия', '2050-01-01', '18:00:00', 50),
(2, '1', '1', '2022-06-10', '20:36:00', 1),
(3, '1', '12', '2022-06-10', '20:33:00', 1),
(4, '1', '1', '2022-06-10', '12:32:00', 1),
(5, '1', '1', '2022-06-10', '20:35:00', 1),
(6, '1', '12', '2022-06-10', '20:35:00', 1),
(7, '1', '1', '2022-06-24', '20:36:00', 1),
(8, '1', '12', '2022-06-10', '13:33:00', 1);


DROP TABLE IF EXISTS `specialties`;
CREATE TABLE IF NOT EXISTS `specialties` (
  `id` int(2) NOT NULL,
  `sname` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;



INSERT INTO `specialties` (`id`, `sname`) VALUES
(1, 'Спешна медицина'),
(2, 'Алергология'),
(3, 'Анестезиология'),
(4, 'Биологична хематология'),
(5, 'Кардиология'),
(6, 'Детска психиатрия'),
(7, 'Клинична биология'),
(8, 'Клинична химия'),
(9, 'Клинична неврофизиология'),
(10, 'Клинична радиология'),
(11, 'Дентална, орална и лицево-челюстна хирургия'),
(12, 'Дермато-венерология'),
(13, 'Дерматология'),
(14, 'Ендокринология'),
(15, 'Гастроентерологична хирургия'),
(16, 'Гастроентерология'),
(17, 'Обща хематология'),
(18, 'Обща практика'),
(19, 'Обща хирургия'),
(20, 'Гериатрия'),
(21, 'Имунология'),
(22, 'Инфекциозни болести'),
(23, 'Вътрешни болести'),
(24, 'Лабораторна медицина'),
(25, 'Лицево-челюстна хирургия'),
(26, 'Микробиология'),
(27, 'Нефрология'),
(28, 'Невропсихиатрия'),
(29, 'Неврология'),
(30, 'Неврохирургия'),
(31, 'Нуклеарна медицина'),
(32, 'Акушерство и гинекология'),
(33, 'Трудова медицина'),
(34, 'Офталмология'),
(35, 'Ортопедия'),
(36, 'Оториноларингология'),
(37, 'Детска хирургия'),
(38, 'Педиатрия'),
(39, 'Патология'),
(40, 'Фармакология'),
(41, 'Физикална медицина и рехабилитация'),
(42, 'Пластична хирургия'),
(43, 'Подиатрична медицина'),
(44, 'Подиатрична хирургия'),
(45, 'Психиатрия'),
(46, 'Обществено здраве и профилактична медицина'),
(47, 'Радиология'),
(48, 'Лъчетерапия'),
(49, 'Белодробни болести'),
(50, 'Ревматология'),
(51, 'Стоматология'),
(52, 'Гръдна хирургия'),
(53, 'Тропическа медицина'),
(54, 'Урология'),
(55, 'Съдова хирургия'),
(56, 'Венерология');



DROP TABLE IF EXISTS `webuser`;
CREATE TABLE IF NOT EXISTS `webuser` (
  `email` varchar(255) NOT NULL,
  `usertype` char(1) DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

START TRANSACTION;

INSERT INTO `webuser` (`email`, `usertype`) VALUES
('admin@edoc.com', 'a'),
('doctor@edoc.com', 'd'),
('patient@edoc.com', 'p'),
('emhashenudara@gmail.com', 'p');
COMMIT;

