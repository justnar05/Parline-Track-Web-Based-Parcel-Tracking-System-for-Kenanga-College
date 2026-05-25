-- Parline Track Database - Kenanga College, UNIMAS
-- Import this file into phpMyAdmin: create database 'parlinetrack' first, then import

SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `parlinetrack`;
USE `parlinetrack`;

-- Drop existing tables (for clean re-import)
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS `tbladmin`;
DROP TABLE IF EXISTS `tblstaff`;
DROP TABLE IF EXISTS `tblcourier`;
DROP TABLE IF EXISTS `tblcouriertracking`;
DROP TABLE IF EXISTS `tblcontact`;
DROP TABLE IF EXISTS `tblpage`;
SET FOREIGN_KEY_CHECKS=1;

-- ─── tbladmin ────────────────────────────────────────────────────────────────
CREATE TABLE `tbladmin` (
  `ID`        int(11)      NOT NULL AUTO_INCREMENT,
  `AdminName` varchar(100) DEFAULT NULL,
  `UserName`  varchar(50)  DEFAULT NULL,
  `Email`     varchar(120) DEFAULT NULL,
  `Password`  varchar(120) DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default: username=admin, password=admin
INSERT INTO `tbladmin` (`AdminName`,`UserName`,`Email`,`Password`) VALUES
('Admin Kenanga','admin','admin@kenanga.unimas.my','21232f297a57a5a743894a0e4a801fc3');

-- ─── tblstaff ────────────────────────────────────────────────────────────────
CREATE TABLE `tblstaff` (
  `ID`                int(10)      NOT NULL AUTO_INCREMENT,
  `StaffID`           varchar(20)  DEFAULT NULL,
  `StaffName`         varchar(120) DEFAULT NULL,
  `StaffMobilenumber` varchar(15)  DEFAULT NULL,
  `StaffEmail`        varchar(120) DEFAULT NULL,
  `StaffPassword`     varchar(120) DEFAULT NULL,
  `StaffPosition`     varchar(100) DEFAULT NULL,
  `StaffRegdate`      timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status`            int(1)       DEFAULT 1,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default staff: password=12345 (stored as md5)
INSERT INTO `tblstaff` (`StaffID`,`StaffName`,`StaffMobilenumber`,`StaffEmail`,`StaffPassword`,`StaffPosition`,`status`) VALUES
('KGN001','Aisyah','0123456781','aisyah@kenanga.unimas.my','827ccb0eea8a706c4c34a16891f84e7b','Parcel Hub Staff',1),
('KGN002','Arina','0123456782','arina@kenanga.unimas.my','827ccb0eea8a706c4c34a16891f84e7b','Parcel Hub Staff',1),
('KGN003','Razi','0123456783','razi@kenanga.unimas.my','827ccb0eea8a706c4c34a16891f84e7b','Parcel Hub Staff',1),
('KGN004','Apiz','0123456784','apiz@kenanga.unimas.my','827ccb0eea8a706c4c34a16891f84e7b','Parcel Hub Staff',1),
('KGN005','Aqil','0123456785','aqil@kenanga.unimas.my','827ccb0eea8a706c4c34a16891f84e7b','Parcel Hub Staff',1);

-- ─── tblcourier ──────────────────────────────────────────────────────────────
CREATE TABLE `tblcourier` (
  `ID`                   int(11)      NOT NULL AUTO_INCREMENT,
  `TrackNumber`          varchar(120) DEFAULT NULL,
  `SenderID`             varchar(20)  DEFAULT NULL,
  `SenderName`           varchar(120) DEFAULT NULL,
  `SenderContactnumber`  varchar(15)  DEFAULT NULL,
  `SenderPosition`       varchar(100) DEFAULT NULL,
  `RecipientName`        varchar(120) DEFAULT NULL,
  `RecipientContactnumber` varchar(15) DEFAULT NULL,
  `RecipientRoom`        varchar(20)  DEFAULT NULL,
  `CourierCompany`       varchar(100) DEFAULT NULL,
  `Status`               varchar(50)  DEFAULT '',
  `CourierDate`          timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `RecipientType`        varchar(20)  DEFAULT NULL,
  `RecipientCategory`    varchar(50)  DEFAULT NULL,
  `RecipientGender`      varchar(10)  DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── tblcouriertracking ──────────────────────────────────────────────────────
CREATE TABLE `tblcouriertracking` (
  `ID`         int(11)     NOT NULL AUTO_INCREMENT,
  `CourierId`  int(11)     DEFAULT NULL,
  `remark`     text        DEFAULT NULL,
  `status`     varchar(50) DEFAULT NULL,
  `StatusDate` timestamp   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── tblcontact ──────────────────────────────────────────────────────────────
CREATE TABLE `tblcontact` (
  `ID`           int(10)      NOT NULL AUTO_INCREMENT,
  `Name`         varchar(200) DEFAULT NULL,
  `MobileNumber` varchar(15)  DEFAULT NULL,
  `Email`        varchar(200) DEFAULT NULL,
  `Message`      mediumtext   DEFAULT NULL,
  `MsgDate`      timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `IsRead`       int(5)       DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ─── tblpage ─────────────────────────────────────────────────────────────────
CREATE TABLE `tblpage` (
  `ID`              int(5)       NOT NULL AUTO_INCREMENT,
  `PageType`        varchar(50)  DEFAULT NULL,
  `PageTitle`       varchar(255) DEFAULT NULL,
  `PageDescription` mediumtext   DEFAULT NULL,
  `Email`           varchar(120) DEFAULT NULL,
  `MobileNumber`    varchar(15)  DEFAULT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `tblpage` (`PageType`,`PageTitle`,`PageDescription`,`Email`,`MobileNumber`) VALUES
('aboutus','About Parline Track',
 'Parline Track is a web-based parcel tracking system developed for Kenanga College, Universiti Malaysia Sarawak (UNIMAS). The system helps students track their parcels and enables staff to manage parcel records efficiently, reducing manual workload and improving communication between staff and students at Kenanga College.',
 'kenanga@unimas.my','082583000'),
('contactus','Contact Us',
 'Kolej Kenanga, Jln Datuk Mohammad Musa, 94300 Kota Samarahan, Sarawak, Malaysia.',
 'kenanga@unimas.my','082-673 990');


-- ─── Sample parcel data: February – April 2026 ───────────────────────────────
-- Couriers: mix of J&T, Pos Laju, Shopee Express, Ninja Van, DHL
-- Status: '' = New, 'Delivered' = Delivered, 'Parcel Pickup' = Picked up

INSERT INTO `tblcourier` (`TrackNumber`,`SenderID`,`SenderName`,`SenderContactnumber`,`SenderPosition`,`RecipientName`,`RecipientContactnumber`,`RecipientRoom`,`CourierCompany`,`Status`,`CourierDate`,`RecipientType`,`RecipientCategory`,`RecipientGender`) VALUES
-- February 2026 (18 parcels)
('JT2026020001','KGN001','Aisyah','0123456781','Parcel Hub Staff','Nurul Ain Binti Razak','0112345001','A1-101','J&T Express','Parcel Pickup','2026-02-03 09:15:00','Student','Palapes Darat','Male'),
('PL2026020002','KGN002','Arina','0123456782','Parcel Hub Staff','Muhammad Iqbal Bin Hassan','0112345002','B2-204','Pos Laju','Parcel Pickup','2026-02-03 10:30:00','Student','Foundation','Female'),
('SE2026020003','KGN003','Razi','0123456783','Parcel Hub Staff','Siti Hajar Binti Mohd','0112345003','C3-301','Shopee Express','Parcel Pickup','2026-02-04 08:45:00','Student','Suksis','Female'),
('NV2026020004','KGN004','Apiz','0123456784','Parcel Hub Staff','Amirul Hakim Bin Zulkifli','0112345004','A2-105','Ninja Van','Parcel Pickup','2026-02-05 09:00:00','Student','Palapes Udara','Male'),
('JT2026020005','KGN005','Aqil','0123456785','Parcel Hub Staff','Noor Farah Binti Jamil','0112345005','B1-102','J&T Express','Parcel Pickup','2026-02-06 10:15:00','Student','Awam','Female'),
('SE2026020006','KGN001','Aisyah','0123456781','Parcel Hub Staff','Haziq Bin Sulaiman','0112345006','D4-401','Shopee Express','Parcel Pickup','2026-02-07 11:00:00','Student','Palapes Darat','Male'),
('DH2026020007','KGN002','Arina','0123456782','Parcel Hub Staff','Izzatul Fikri Binti Rodzi','0112345007','C1-201','DHL','Parcel Pickup','2026-02-10 09:30:00','Student','Foundation','Female'),
('PL2026020008','KGN003','Razi','0123456783','Parcel Hub Staff','Zulhilmi Bin Kamaruddin','0112345008','A3-302','Pos Laju','Parcel Pickup','2026-02-10 10:45:00','Staff','Staff','Male'),
('JT2026020009','KGN004','Apiz','0123456784','Parcel Hub Staff','Nur Hidayah Binti Osman','0112345009','B3-305','J&T Express','Parcel Pickup','2026-02-11 08:30:00','Student','Suksis','Female'),
('NV2026020010','KGN005','Aqil','0123456785','Parcel Hub Staff','Faiz Asyraf Bin Nordin','0112345010','D2-202','Ninja Van','Parcel Pickup','2026-02-12 09:15:00','Student','Awam','Male'),
('SE2026020011','KGN001','Aisyah','0123456781','Parcel Hub Staff','Marsya Izzati Binti Khalid','0112345011','A4-404','Shopee Express','Parcel Pickup','2026-02-13 10:00:00','Student','Foundation','Female'),
('JT2026020012','KGN002','Arina','0123456782','Parcel Hub Staff','Hafizuddin Bin Ramli','0112345012','B4-402','J&T Express','Parcel Pickup','2026-02-14 11:30:00','Student','Palapes Darat','Male'),
('PL2026020013','KGN003','Razi','0123456783','Parcel Hub Staff','Afiqah Binti Azman','0112345013','C2-205','Pos Laju','Parcel Pickup','2026-02-17 09:00:00','Student','Suksis','Female'),
('SE2026020014','KGN004','Apiz','0123456784','Parcel Hub Staff','Ridhwan Bin Abdullah','0112345014','A1-103','Shopee Express','Parcel Pickup','2026-02-18 10:30:00','Student','Palapes Udara','Male'),
('JT2026020015','KGN005','Aqil','0123456785','Parcel Hub Staff','Nursyafiqah Binti Ismail','0112345015','D3-303','J&T Express','Parcel Pickup','2026-02-19 09:45:00','Student','Foundation','Female'),
('DH2026020016','KGN001','Aisyah','0123456781','Parcel Hub Staff','Aizat Bin Md Yusoff','0112345016','B2-206','DHL','Parcel Pickup','2026-02-20 08:15:00','Staff','Staff','Male'),
('NV2026020017','KGN002','Arina','0123456782','Parcel Hub Staff','Liyana Binti Roslan','0112345017','C4-405','Ninja Van','Parcel Pickup','2026-02-24 10:00:00','Student','Awam','Female'),
('SE2026020018','KGN003','Razi','0123456783','Parcel Hub Staff','Muhd Syahmi Bin Ghazali','0112345018','A2-107','Shopee Express','Parcel Pickup','2026-02-25 11:15:00','Student','Palapes Darat','Male'),

-- March 2026 (22 parcels)
('JT2026030001','KGN004','Apiz','0123456784','Parcel Hub Staff','Nur Aisyah Binti Hamid','0112345019','B1-104','J&T Express','Parcel Pickup','2026-03-02 09:00:00','Student','Foundation','Female'),
('PL2026030002','KGN005','Aqil','0123456785','Parcel Hub Staff','Irfan Bin Mohd Salleh','0112345020','D1-101','Pos Laju','Parcel Pickup','2026-03-03 10:15:00','Student','Suksis','Male'),
('SE2026030003','KGN001','Aisyah','0123456781','Parcel Hub Staff','Fatin Nadhirah Binti Aziz','0112345021','C3-303','Shopee Express','Parcel Pickup','2026-03-04 08:45:00','Student','Palapes Udara','Female'),
('NV2026030004','KGN002','Arina','0123456782','Parcel Hub Staff','Khalid Bin Jaafar','0112345022','A3-304','Ninja Van','Parcel Pickup','2026-03-05 09:30:00','Student','Awam','Male'),
('JT2026030005','KGN003','Razi','0123456783','Parcel Hub Staff','Sofea Binti Mohd Zin','0112345023','B4-403','J&T Express','Parcel Pickup','2026-03-06 10:45:00','Student','Foundation','Female'),
('DH2026030006','KGN004','Apiz','0123456784','Parcel Hub Staff','Nazrin Bin Azhar','0112345024','C1-203','DHL','Parcel Pickup','2026-03-09 09:00:00','Staff','Staff','Male'),
('SE2026030007','KGN005','Aqil','0123456785','Parcel Hub Staff','Nurul Izzah Binti Ibrahim','0112345025','D4-403','Shopee Express','Parcel Pickup','2026-03-10 11:00:00','Student','Palapes Darat','Female'),
('PL2026030008','KGN001','Aisyah','0123456781','Parcel Hub Staff','Hazwan Bin Hamzah','0112345026','A2-109','Pos Laju','Parcel Pickup','2026-03-11 08:30:00','Student','Awam','Male'),
('JT2026030009','KGN002','Arina','0123456782','Parcel Hub Staff','Amilyna Binti Zainuddin','0112345027','B3-307','J&T Express','Parcel Pickup','2026-03-12 09:15:00','Student','Foundation','Female'),
('NV2026030010','KGN003','Razi','0123456783','Parcel Hub Staff','Farhan Bin Saifuddin','0112345028','C4-407','Ninja Van','Parcel Pickup','2026-03-13 10:00:00','Student','Suksis','Male'),
('SE2026030011','KGN004','Apiz','0123456784','Parcel Hub Staff','Wani Binti Zulkarnain','0112345029','D2-204','Shopee Express','Parcel Pickup','2026-03-16 08:45:00','Student','Palapes Udara','Female'),
('JT2026030012','KGN005','Aqil','0123456785','Parcel Hub Staff','Azri Bin Noh','0112345030','A4-406','J&T Express','Parcel Pickup','2026-03-17 11:30:00','Student','Awam','Male'),
('PL2026030013','KGN001','Aisyah','0123456781','Parcel Hub Staff','Irdina Binti Hamdan','0112345031','B1-106','Pos Laju','Parcel Pickup','2026-03-18 09:30:00','Student','Palapes Darat','Female'),
('DH2026030014','KGN002','Arina','0123456782','Parcel Hub Staff','Syazwan Bin Roshdi','0112345032','C2-207','DHL','Parcel Pickup','2026-03-19 10:15:00','Staff','Staff','Male'),
('SE2026030015','KGN003','Razi','0123456783','Parcel Hub Staff','Nabilah Binti Yusof','0112345033','D3-305','Shopee Express','Parcel Pickup','2026-03-20 08:00:00','Student','Foundation','Female'),
('NV2026030016','KGN004','Apiz','0123456784','Parcel Hub Staff','Hakimi Bin Wahab','0112345034','A1-105','Ninja Van','Parcel Pickup','2026-03-23 09:45:00','Student','Suksis','Male'),
('JT2026030017','KGN005','Aqil','0123456785','Parcel Hub Staff','Syafiqa Binti Rusli','0112345035','B2-208','J&T Express','Parcel Pickup','2026-03-24 10:30:00','Student','Palapes Udara','Female'),
('SE2026030018','KGN001','Aisyah','0123456781','Parcel Hub Staff','Ezzat Bin Ramzi','0112345036','C3-305','Shopee Express','Parcel Pickup','2026-03-25 11:00:00','Student','Awam','Male'),
('PL2026030019','KGN002','Arina','0123456782','Parcel Hub Staff','Husna Binti Che Ghani','0112345037','D1-103','Pos Laju','Parcel Pickup','2026-03-26 09:00:00','Student','Foundation','Female'),
('JT2026030020','KGN003','Razi','0123456783','Parcel Hub Staff','Fariq Bin Zainal','0112345038','A3-306','J&T Express','Parcel Pickup','2026-03-27 10:00:00','Staff','Staff','Male'),
('NV2026030021','KGN004','Apiz','0123456784','Parcel Hub Staff','Sabrina Binti Sazali','0112345039','B4-405','Ninja Van','Parcel Pickup','2026-03-30 08:30:00','Student','Palapes Darat','Female'),
('SE2026030022','KGN005','Aqil','0123456785','Parcel Hub Staff','Aliff Bin Arshad','0112345040','C1-205','Shopee Express','Parcel Pickup','2026-03-31 09:15:00','Student','Suksis','Male'),

-- April 2026 (16 parcels — mix of all statuses including New)
('JT2026040001','KGN001','Aisyah','0123456781','Parcel Hub Staff','Raihana Binti Mohd Noor','0112345041','D4-405','J&T Express','Delivered','2026-04-01 09:00:00','Student','Awam','Female'),
('PL2026040002','KGN002','Arina','0123456782','Parcel Hub Staff','Muhaimin Bin Zahari','0112345042','A2-111','Pos Laju','Delivered','2026-04-02 10:15:00','Student','Foundation','Male'),
('SE2026040003','KGN003','Razi','0123456783','Parcel Hub Staff','Zulaika Binti Idris','0112345043','B3-309','Shopee Express','Delivered','2026-04-03 08:30:00','Student','Palapes Darat','Female'),
('DH2026040004','KGN004','Apiz','0123456784','Parcel Hub Staff','Naim Bin Mustaffa','0112345044','C2-209','DHL','Delivered','2026-04-04 09:45:00','Staff','Staff','Male'),
('JT2026040005','KGN005','Aqil','0123456785','Parcel Hub Staff','Aina Binti Kamaludin','0112345045','D1-105','J&T Express','Delivered','2026-04-07 10:00:00','Student','Suksis','Female'),
('NV2026040006','KGN001','Aisyah','0123456781','Parcel Hub Staff','Hazim Bin Rosdi','0112345046','A4-408','Ninja Van','Delivered','2026-04-07 11:15:00','Student','Foundation','Male'),
('SE2026040007','KGN002','Arina','0123456782','Parcel Hub Staff','Farhana Binti Mazlan','0112345047','B1-108','Shopee Express','Delivered','2026-04-08 09:00:00','Student','Awam','Female'),
('PL2026040008','KGN003','Razi','0123456783','Parcel Hub Staff','Aiman Bin Zulkiflee','0112345048','C4-409','Pos Laju','Delivered','2026-04-09 10:30:00','Student','Palapes Udara','Male'),
('JT2026040009','KGN004','Apiz','0123456784','Parcel Hub Staff','Nadiah Binti Saad','0112345049','D3-307','J&T Express','Delivered','2026-04-10 08:45:00','Student','Foundation','Female'),
('DH2026040010','KGN005','Aqil','0123456785','Parcel Hub Staff','Zikri Bin Mohd Fauzi','0112345050','A1-107','DHL','Delivered','2026-04-11 09:30:00','Student','Suksis','Male'),
('SE2026040011','KGN001','Aisyah','0123456781','Parcel Hub Staff','Ayuni Binti Harun','0112345051','B2-210','Shopee Express','Delivered','2026-04-14 10:00:00','Student','Palapes Darat','Female'),
('NV2026040012','KGN002','Arina','0123456782','Parcel Hub Staff','Hazwan Bin Shafiq','0112345052','C3-307','Ninja Van','Delivered','2026-04-15 11:00:00','Staff','Staff','Male'),
('JT2026040013','KGN003','Razi','0123456783','Parcel Hub Staff','Umi Kalsum Binti Roslan','0112345053','D2-206','J&T Express','','2026-04-16 09:00:00','Student','Awam','Female'),
('PL2026040014','KGN004','Apiz','0123456784','Parcel Hub Staff','Danial Bin Shamsul','0112345054','A3-308','Pos Laju','','2026-04-16 10:15:00','Student','Foundation','Male'),
('SE2026040015','KGN005','Aqil','0123456785','Parcel Hub Staff','Maisarah Binti Fadzil','0112345055','B4-407','Shopee Express','','2026-04-17 09:30:00','Student','Palapes Udara','Female'),
('NV2026040016','KGN001','Aisyah','0123456781','Parcel Hub Staff','Afiq Bin Hairudin','0112345056','C1-207','Ninja Van','','2026-04-18 08:45:00','Student','Suksis','Male');

-- ─── Tracking history for all parcels with 'Parcel Pickup' or 'Delivered' ────
INSERT INTO `tblcouriertracking` (`CourierId`,`remark`,`status`,`StatusDate`) VALUES
-- Feb parcels (ID 1-18) all Parcel Pickup: 2 rows each (Delivered then Pickup)
(1,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-03 09:15:00'),
(1,'Parcel collected by recipient','Parcel Pickup','2026-02-04 14:20:00'),
(2,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-03 10:30:00'),
(2,'Parcel collected by recipient','Parcel Pickup','2026-02-05 11:00:00'),
(3,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-04 08:45:00'),
(3,'Parcel collected by recipient','Parcel Pickup','2026-02-06 09:30:00'),
(4,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-05 09:00:00'),
(4,'Parcel collected by recipient','Parcel Pickup','2026-02-07 10:00:00'),
(5,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-06 10:15:00'),
(5,'Parcel collected by recipient','Parcel Pickup','2026-02-08 11:30:00'),
(6,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-07 11:00:00'),
(6,'Parcel collected by recipient','Parcel Pickup','2026-02-10 09:00:00'),
(7,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-10 09:30:00'),
(7,'Parcel collected by recipient','Parcel Pickup','2026-02-12 10:15:00'),
(8,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-10 10:45:00'),
(8,'Parcel collected by recipient','Parcel Pickup','2026-02-12 14:00:00'),
(9,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-11 08:30:00'),
(9,'Parcel collected by recipient','Parcel Pickup','2026-02-13 09:45:00'),
(10,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-12 09:15:00'),
(10,'Parcel collected by recipient','Parcel Pickup','2026-02-14 10:30:00'),
(11,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-13 10:00:00'),
(11,'Parcel collected by recipient','Parcel Pickup','2026-02-16 11:00:00'),
(12,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-14 11:30:00'),
(12,'Parcel collected by recipient','Parcel Pickup','2026-02-16 14:15:00'),
(13,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-17 09:00:00'),
(13,'Parcel collected by recipient','Parcel Pickup','2026-02-19 10:00:00'),
(14,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-18 10:30:00'),
(14,'Parcel collected by recipient','Parcel Pickup','2026-02-20 11:30:00'),
(15,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-19 09:45:00'),
(15,'Parcel collected by recipient','Parcel Pickup','2026-02-21 09:00:00'),
(16,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-20 08:15:00'),
(16,'Parcel collected by recipient','Parcel Pickup','2026-02-23 10:00:00'),
(17,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-24 10:00:00'),
(17,'Parcel collected by recipient','Parcel Pickup','2026-02-26 11:15:00'),
(18,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-25 11:15:00'),
(18,'Parcel collected by recipient','Parcel Pickup','2026-02-27 14:00:00'),

-- March parcels ID 19-40
-- ID 19-36 = Parcel Pickup (2 rows each)
(19,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-02 09:00:00'),
(19,'Parcel collected by recipient','Parcel Pickup','2026-03-04 10:30:00'),
(20,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-03 10:15:00'),
(20,'Parcel collected by recipient','Parcel Pickup','2026-03-05 11:00:00'),
(21,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-04 08:45:00'),
(21,'Parcel collected by recipient','Parcel Pickup','2026-03-06 09:15:00'),
(22,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-05 09:30:00'),
(22,'Parcel collected by recipient','Parcel Pickup','2026-03-07 10:00:00'),
(23,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-06 10:45:00'),
(23,'Parcel collected by recipient','Parcel Pickup','2026-03-09 11:30:00'),
(24,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-09 09:00:00'),
(24,'Parcel collected by recipient','Parcel Pickup','2026-03-11 10:15:00'),
(25,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-10 11:00:00'),
(25,'Parcel collected by recipient','Parcel Pickup','2026-03-12 14:00:00'),
(26,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-11 08:30:00'),
(26,'Parcel collected by recipient','Parcel Pickup','2026-03-13 09:30:00'),
(27,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-12 09:15:00'),
(27,'Parcel collected by recipient','Parcel Pickup','2026-03-14 10:45:00'),
(28,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-13 10:00:00'),
(28,'Parcel collected by recipient','Parcel Pickup','2026-03-16 11:00:00'),
(29,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-16 08:45:00'),
(29,'Parcel collected by recipient','Parcel Pickup','2026-03-18 09:00:00'),
(30,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-17 11:30:00'),
(30,'Parcel collected by recipient','Parcel Pickup','2026-03-19 14:30:00'),
(31,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-18 09:30:00'),
(31,'Parcel collected by recipient','Parcel Pickup','2026-03-20 10:00:00'),
(32,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-19 10:15:00'),
(32,'Parcel collected by recipient','Parcel Pickup','2026-03-21 11:15:00'),
(33,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-20 08:00:00'),
(33,'Parcel collected by recipient','Parcel Pickup','2026-03-23 09:30:00'),
(34,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-23 09:45:00'),
(34,'Parcel collected by recipient','Parcel Pickup','2026-03-25 10:00:00'),
(35,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-24 10:30:00'),
(35,'Parcel collected by recipient','Parcel Pickup','2026-03-26 11:00:00'),
(36,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-25 11:00:00'),
(36,'Parcel collected by recipient','Parcel Pickup','2026-03-27 14:00:00'),
-- ID 37-40 = Delivered only (1 row each)
(37,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-26 09:00:00'),
(38,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-27 10:00:00'),
(39,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-30 08:30:00'),
(40,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-31 09:15:00'),

-- April parcels ID 41-56
-- ID 41-44 = Parcel Pickup (2 rows each)
(41,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-01 09:00:00'),
(41,'Parcel collected by recipient','Parcel Pickup','2026-04-03 10:15:00'),
(42,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-02 10:15:00'),
(42,'Parcel collected by recipient','Parcel Pickup','2026-04-04 11:30:00'),
(43,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-03 08:30:00'),
(43,'Parcel collected by recipient','Parcel Pickup','2026-04-05 09:00:00'),
(44,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-04 09:45:00'),
(44,'Parcel collected by recipient','Parcel Pickup','2026-04-07 10:00:00'),
-- ID 45-52 = Delivered only (1 row each)
(45,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-07 10:00:00'),
(46,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-07 11:15:00'),
(47,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-08 09:00:00'),
(48,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-09 10:30:00'),
(49,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-10 08:45:00'),
(50,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-11 09:30:00'),
(51,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-14 10:00:00'),
(52,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-15 11:00:00');
-- ID 53-56 = New (empty status — no tracking rows yet)

-- ─── Enquiry data: mix of read and unread ────────────────────────────────────
-- IsRead = 1 (Read), IsRead = NULL (Unread)
INSERT INTO `tblcontact` (`Name`,`MobileNumber`,`Email`,`Message`,`MsgDate`,`IsRead`) VALUES
-- Read enquiries
('Nurul Ain Binti Razak','0112345001','nurulain@student.unimas.my','Hi, I would like to know what happens if I cannot collect my parcel within 14 days. Will it be returned to sender?','2026-02-05 10:00:00',1),
('Muhammad Iqbal Bin Hassan','0112345002','iqbal@student.unimas.my','Salam, I tracked my parcel and it shows Delivered but I have not received any notification. Can you please check parcel JT2026020005?','2026-02-08 14:30:00',1),
('Siti Hajar Binti Mohd','0112345003','sitihajar@student.unimas.my','Good morning. I would like to ask about the operating hours during public holidays. Will the parcel counter be open?','2026-02-10 09:15:00',1),
('Amirul Hakim Bin Zulkifli','0112345004','amirulhakim@student.unimas.my','My parcel tracking shows New status but I sent it more than a week ago. Is there a delay?','2026-02-14 11:00:00',1),
('Noor Farah Binti Jamil','0112345005','noorfarah@student.unimas.my','Hello, I accidentally gave the wrong room number when my parcel was registered. How can I correct it? The parcel number is SE2026020006.','2026-02-19 15:00:00',1),
('Haziq Bin Sulaiman','0112345006','haziq@student.unimas.my','Can I authorise someone else to collect my parcel on my behalf? What documents are needed?','2026-02-25 10:30:00',1),
('Izzatul Fikri Binti Rodzi','0112345007','izzatul@student.unimas.my','I received an SMS saying my parcel arrived but when I went to the counter it was not there. Please help.','2026-03-04 08:45:00',1),
('Zulhilmi Bin Kamaruddin','0112345008','zulhilmi@student.unimas.my','Is there a size or weight limit for parcels that can be stored at the Kenanga Parcel Hub?','2026-03-09 13:00:00',1),
('Nur Hidayah Binti Osman','0112345009','nurhidayah@student.unimas.my','My parcel status has been on Delivered for 5 days. I came to collect it yesterday but the staff said they could not find it. Please look into this.','2026-03-12 09:30:00',1),
('Faiz Asyraf Bin Nordin','0112345010','faizasyraf@student.unimas.my','Good afternoon. I would like to suggest that the system send an automatic WhatsApp or SMS notification when a parcel arrives. It would help students collect parcels faster.','2026-03-16 14:15:00',1),
('Marsya Izzati Binti Khalid','0112345011','marsya@student.unimas.my','The tracking page says I need to collect before 29 March but I am going back to my hometown. Can the deadline be extended?','2026-03-22 10:00:00',1),
('Hafizuddin Bin Ramli','0112345012','hafizuddin@student.unimas.my','Salam. My name is Hafizuddin from D2-202. I have been waiting for my Shopee parcel for over 2 weeks. The tracking number is SE2026030011. Please check.','2026-03-28 08:30:00',1),
-- Unread enquiries (IsRead = NULL)
('Afiqah Binti Azman','0112345013','afiqah@student.unimas.my','Hi, I would like to report that the parcel I collected had damage to the packaging. The item inside was broken. Parcel number PL2026040002. Please advise.','2026-04-04 11:00:00',NULL),
('Ridhwan Bin Abdullah','0112345014','ridhwan@student.unimas.my','Good morning. I checked the opening hours on the website and it says closed on Saturday. However I urgently need to collect a parcel this weekend. Is there any alternative?','2026-04-07 09:15:00',NULL),
('Nursyafiqah Binti Ismail','0112345015','nursyafiqah@student.unimas.my','I would like to ask if the Parline Track system has a mobile app. The QR code on the website seems to lead to an app download. Can you share more information?','2026-04-10 14:00:00',NULL),
('Aizat Bin Md Yusoff','0112345016','aizat@student.unimas.my','My parcel JT2026040009 shows Delivered status since 10 April but I have not been able to go to the counter yet. Will it still be there after the 14-day period?','2026-04-12 10:30:00',NULL),
('Liyana Binti Roslan','0112345017','liyana@student.unimas.my','Assalamualaikum. I submitted an enquiry last week but have not received any reply. My question was about authorising a friend to collect my parcel. Please respond.','2026-04-14 08:45:00',NULL),
('Muhd Syahmi Bin Ghazali','0112345018','syahmi@student.unimas.my','Hi team, I noticed there is no email notification when my parcel status changes. It would be very helpful if the system sends an email when the parcel is ready for collection.','2026-04-16 13:00:00',NULL),
('Umi Kalsum Binti Roslan','0112345019','umikalsum@student.unimas.my','Good afternoon. I am a new student and just registered. I want to know how to track my parcel using this system. Is there a guide available?','2026-04-17 09:00:00',NULL),
('Danial Bin Shamsul','0112345020','danial@student.unimas.my','My parcel was registered under the wrong room number B4-407 but my actual room is B4-409. Can the staff update it? Tracking number is SE2026040015.','2026-04-18 08:30:00',NULL);

-- ─── Additional parcels (all 5 staff assigned) ──────────────────────────────
INSERT INTO `tblcourier` (`TrackNumber`,`SenderID`,`SenderName`,`SenderContactnumber`,`SenderPosition`,`RecipientName`,`RecipientContactnumber`,`RecipientRoom`,`CourierCompany`,`Status`,`CourierDate`,`RecipientType`,`RecipientCategory`,`RecipientGender`) VALUES
('JT2026NEW001','KGN001','Aisyah','0123456781','Parcel Hub Staff','Amirul Haziq Bin Salleh','0112346001','A1-201','J&T Express','Parcel Pickup','2026-02-06 08:00:00','Student','Palapes Darat','Male'),
('PL2026NEW002','KGN002','Arina','0123456782','Parcel Hub Staff','Nur Syafiqah Binti Rosli','0112346002','B2-305','Pos Laju','Parcel Pickup','2026-02-11 10:07:00','Student','Palapes Udara','Female'),
('SE2026NEW003','KGN003','Razi','0123456783','Parcel Hub Staff','Hafiz Bin Mohd Zain','0112346003','C3-102','Shopee Express','Parcel Pickup','2026-02-13 12:14:00','Student','Suksis','Male'),
('NV2026NEW004','KGN004','Apiz','0123456784','Parcel Hub Staff','Siti Mariam Binti Kadir','0112346004','D1-204','Ninja Van','Parcel Pickup','2026-02-17 14:21:00','Student','Foundation','Female'),
('DH2026NEW005','KGN005','Aqil','0123456785','Parcel Hub Staff','Luqman Hakim Bin Yusof','0112346005','A4-401','DHL','Parcel Pickup','2026-02-20 08:28:00','Student','Civilian','Male'),
('LZ2026NEW006','KGN001','Aisyah','0123456781','Parcel Hub Staff','Fatin Izzati Binti Hamid','0112346006','B1-203','Lazada Express','Parcel Pickup','2026-02-24 10:35:00','Student','Palapes Darat','Female'),
('JT2026NEW007','KGN002','Arina','0123456782','Parcel Hub Staff','Zulaikha Binti Ahmad','0112346007','C2-301','J&T Express','Parcel Pickup','2026-02-26 12:42:00','Student','Palapes Udara','Male'),
('PL2026NEW008','KGN003','Razi','0123456783','Parcel Hub Staff','Arif Bin Othman','0112346008','D3-103','Pos Laju','Parcel Pickup','2026-02-28 14:49:00','Student','Suksis','Female'),
('SE2026NEW009','KGN004','Apiz','0123456784','Parcel Hub Staff','Nurul Hana Binti Ismail','0112346009','A2-302','Shopee Express','Parcel Pickup','2026-03-03 08:56:00','Student','Foundation','Male'),
('NV2026NEW010','KGN005','Aqil','0123456785','Parcel Hub Staff','Hazim Bin Bakar','0112346010','B3-204','Ninja Van','Parcel Pickup','2026-03-06 10:03:00','Student','Civilian','Female'),
('DH2026NEW011','KGN001','Aisyah','0123456781','Parcel Hub Staff','Syaza Nadhirah Binti Wan','0112346011','C4-402','DHL','Parcel Pickup','2026-03-10 12:10:00','Student','Palapes Darat','Male'),
('LZ2026NEW012','KGN002','Arina','0123456782','Parcel Hub Staff','Iqbal Bin Harun','0112346012','D2-301','Lazada Express','Parcel Pickup','2026-03-13 14:17:00','Student','Palapes Udara','Female'),
('JT2026NEW013','KGN003','Razi','0123456783','Parcel Hub Staff','Arina Binti Sulaiman','0112346013','A3-103','J&T Express','Parcel Pickup','2026-03-16 08:24:00','Student','Suksis','Male'),
('PL2026NEW014','KGN004','Apiz','0123456784','Parcel Hub Staff','Farid Bin Mansor','0112346014','B4-404','Pos Laju','Parcel Pickup','2026-03-20 10:31:00','Student','Foundation','Female'),
('SE2026NEW015','KGN005','Aqil','0123456785','Parcel Hub Staff','Nabilah Binti Zulkifli','0112346015','C1-202','Shopee Express','Parcel Pickup','2026-03-24 12:38:00','Student','Civilian','Male'),
('NV2026NEW016','KGN001','Aisyah','0123456781','Parcel Hub Staff','Harith Bin Ramlan','0112346016','D4-304','Ninja Van','Parcel Pickup','2026-03-27 14:45:00','Student','Palapes Darat','Female'),
('DH2026NEW017','KGN002','Arina','0123456782','Parcel Hub Staff','Anis Binti Mohd Noor','0112346017','A1-403','DHL','Parcel Pickup','2026-03-31 08:52:00','Student','Palapes Udara','Male'),
('LZ2026NEW018','KGN003','Razi','0123456783','Parcel Hub Staff','Razif Bin Azizi','0112346018','B2-102','Lazada Express','Parcel Pickup','2026-04-02 10:59:00','Student','Suksis','Female'),
('JT2026NEW019','KGN004','Apiz','0123456784','Parcel Hub Staff','Syuhada Binti Latif','0112346019','C3-203','J&T Express','Parcel Pickup','2026-04-06 12:06:00','Student','Foundation','Male'),
('PL2026NEW020','KGN005','Aqil','0123456785','Parcel Hub Staff','Danish Bin Zainal','0112346020','D1-401','Pos Laju','Parcel Pickup','2026-04-08 14:13:00','Student','Civilian','Female'),
('SE2026NEW021','KGN001','Aisyah','0123456781','Parcel Hub Staff','Izzah Binti Hasrul','0112346021','A2-204','Shopee Express','Parcel Pickup','2026-04-10 08:20:00','Student','Palapes Darat','Male'),
('NV2026NEW022','KGN002','Arina','0123456782','Parcel Hub Staff','Faizal Bin Nordin','0112346022','B1-304','Ninja Van','Parcel Pickup','2026-04-13 10:27:00','Student','Palapes Udara','Female'),
('DH2026NEW023','KGN003','Razi','0123456783','Parcel Hub Staff','Umairah Binti Shafie','0112346023','C4-101','DHL','Parcel Pickup','2026-04-15 12:34:00','Student','Suksis','Male'),
('LZ2026NEW024','KGN004','Apiz','0123456784','Parcel Hub Staff','Nazlan Bin Che Soh','0112346024','D3-402','Lazada Express','Parcel Pickup','2026-04-16 14:41:00','Student','Foundation','Female'),
('JT2026NEW025','KGN005','Aqil','0123456785','Parcel Hub Staff','Hanis Binti Mazlan','0112346025','A4-103','J&T Express','Parcel Pickup','2026-04-17 08:48:00','Student','Civilian','Male'),
('PL2026NEW026','KGN001','Aisyah','0123456781','Parcel Hub Staff','Syafiq Bin Rusli','0112346026','B3-403','Pos Laju','','2026-04-18 10:55:00','Student','Palapes Darat','Female'),
('SE2026NEW027','KGN002','Arina','0123456782','Parcel Hub Staff','Nadia Binti Johari','0112346027','C2-104','Shopee Express','','2026-04-19 12:02:00','Student','Palapes Udara','Male'),
('NV2026NEW028','KGN003','Razi','0123456783','Parcel Hub Staff','Azwan Bin Khalil','0112346028','D2-203','Ninja Van','','2026-04-21 14:09:00','Student','Suksis','Female'),
('DH2026NEW029','KGN004','Apiz','0123456784','Parcel Hub Staff','Farhana Binti Zamri','0112346029','A3-302','DHL','','2026-04-22 08:16:00','Student','Foundation','Male'),
('LZ2026NEW030','KGN005','Aqil','0123456785','Parcel Hub Staff','Irfan Bin Samsudin','0112346030','B4-101','Lazada Express','','2026-04-23 10:23:00','Student','Civilian','Female');

-- ─── Tracking history for additional parcels ─────────────────────────────────
INSERT INTO `tblcouriertracking` (`CourierId`,`remark`,`status`,`StatusDate`) VALUES
(57,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-06 08:00:00'),
(57,'Parcel collected by recipient','Parcel Pickup','2026-02-08 10:00:00'),
(58,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-11 10:07:00'),
(58,'Parcel collected by recipient','Parcel Pickup','2026-02-13 10:00:00'),
(59,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-13 12:14:00'),
(59,'Parcel collected by recipient','Parcel Pickup','2026-02-15 10:00:00'),
(60,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-17 14:21:00'),
(60,'Parcel collected by recipient','Parcel Pickup','2026-02-19 10:00:00'),
(61,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-20 08:28:00'),
(61,'Parcel collected by recipient','Parcel Pickup','2026-02-22 10:00:00'),
(62,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-24 10:35:00'),
(62,'Parcel collected by recipient','Parcel Pickup','2026-02-26 10:00:00'),
(63,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-26 12:42:00'),
(63,'Parcel collected by recipient','Parcel Pickup','2026-02-28 10:00:00'),
(64,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-02-28 14:49:00'),
(64,'Parcel collected by recipient','Parcel Pickup','2026-02-30 10:00:00'),
(65,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-03 08:56:00'),
(65,'Parcel collected by recipient','Parcel Pickup','2026-03-05 10:00:00'),
(66,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-06 10:03:00'),
(66,'Parcel collected by recipient','Parcel Pickup','2026-03-08 10:00:00'),
(67,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-10 12:10:00'),
(67,'Parcel collected by recipient','Parcel Pickup','2026-03-12 10:00:00'),
(68,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-13 14:17:00'),
(68,'Parcel collected by recipient','Parcel Pickup','2026-03-15 10:00:00'),
(69,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-16 08:24:00'),
(69,'Parcel collected by recipient','Parcel Pickup','2026-03-18 10:00:00'),
(70,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-20 10:31:00'),
(70,'Parcel collected by recipient','Parcel Pickup','2026-03-22 10:00:00'),
(71,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-24 12:38:00'),
(71,'Parcel collected by recipient','Parcel Pickup','2026-03-26 10:00:00'),
(72,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-27 14:45:00'),
(72,'Parcel collected by recipient','Parcel Pickup','2026-03-29 10:00:00'),
(73,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-03-31 08:52:00'),
(73,'Parcel collected by recipient','Parcel Pickup','2026-03-33 10:00:00'),
(74,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-02 10:59:00'),
(74,'Parcel collected by recipient','Parcel Pickup','2026-04-04 10:00:00'),
(75,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-06 12:06:00'),
(75,'Parcel collected by recipient','Parcel Pickup','2026-04-08 10:00:00'),
(76,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-08 14:13:00'),
(76,'Parcel collected by recipient','Parcel Pickup','2026-04-10 10:00:00'),
(77,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-10 08:20:00'),
(78,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-13 10:27:00'),
(79,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-15 12:34:00'),
(80,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-16 14:41:00'),
(81,'Parcel has arrived at Kenanga Parcel Hub counter','Delivered','2026-04-17 08:48:00');
