<?php
// migrate.php
// Usage: php migrate.php

$dsn = 'mysql:host=127.0.0.1;dbname=air-resrvation;charset=utf8mb4';
$user = 'root';
$pass = '';

$sqls = [];

// DROP dependent tables first (if you want to re-run safely)
$sqls[] = "SET FOREIGN_KEY_CHECKS = 0;";
$sqls[] = "DROP TABLE IF EXISTS `FlightResrvation`;";
$sqls[] = "DROP TABLE IF EXISTS `RoomResrvation`;";
$sqls[] = "DROP TABLE IF EXISTS `Rooms`;";
$sqls[] = "DROP TABLE IF EXISTS `Hotels`;";
$sqls[] = "DROP TABLE IF EXISTS `Booking`;";
$sqls[] = "DROP TABLE IF EXISTS `Flight`;";
$sqls[] = "DROP TABLE IF EXISTS `Users`;";
$sqls[] = "SET FOREIGN_KEY_CHECKS = 1;";

/*
 Create tables
*/

// Users
$sqls[] = <<<SQL
CREATE TABLE IF NOT EXISTS `Users` (
  `User_ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Email` VARCHAR(255) NOT NULL,
  `Password` VARCHAR(255) NOT NULL,
  `Username` VARCHAR(150) NOT NULL,
  `Phone_number` VARCHAR(50) DEFAULT NULL,
  `LastSearch` JSON DEFAULT NULL,
  `Role` VARCHAR(50) NOT NULL DEFAULT 'user',
  PRIMARY KEY (`User_ID`),
  UNIQUE KEY `uniq_users_email` (`Email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

// Hotels
$sqls[] = <<<SQL
CREATE TABLE IF NOT EXISTS `Hotels` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(255) NOT NULL,
  `Address` VARCHAR(255) DEFAULT NULL,
  `ContactNumber` VARCHAR(100) DEFAULT NULL,
  `City` VARCHAR(100) DEFAULT NULL,
  `Country` VARCHAR(100) DEFAULT NULL,
  `PriceRange` VARCHAR(100) DEFAULT NULL,
  `ImageURL` VARCHAR(1024) DEFAULT NULL,
  `StarRating` DECIMAL(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

// Rooms (references Hotels)
$sqls[] = <<<SQL
CREATE TABLE IF NOT EXISTS `Rooms` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `imagesURL` JSON DEFAULT NULL,
  `RoomType` VARCHAR(100) DEFAULT NULL,
  `Size` VARCHAR(100) DEFAULT NULL,
  `PricePerNight` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `Amenities` JSON DEFAULT NULL,
  `DiscountPerc` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `Capacity` INT NOT NULL DEFAULT 1,
  `Hotel_id` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rooms_hotel_id` (`Hotel_id`),
  CONSTRAINT `fk_rooms_hotel` FOREIGN KEY (`Hotel_id`) REFERENCES `Hotels` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

// Flight
$sqls[] = <<<SQL
CREATE TABLE IF NOT EXISTS `Flight` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `AirLineName` VARCHAR(255) DEFAULT NULL,
  `FlightNumber` VARCHAR(100) DEFAULT NULL,
  `DepartureAirport` VARCHAR(100) DEFAULT NULL,
  `ArrivalAirport` VARCHAR(100) DEFAULT NULL,
  `ScheduledDepartureTime` DATETIME DEFAULT NULL,
  `ScheduledArrivalTime` DATETIME DEFAULT NULL,
  `FlightDuration` DECIMAL(10,2) DEFAULT NULL,
  `AircraftType` VARCHAR(100) DEFAULT NULL,
  `Status` INT DEFAULT 0,
  `Price` DECIMAL(10,2) DEFAULT 0.00,
  `DCountry` VARCHAR(100) DEFAULT NULL,
  `DCity` VARCHAR(100) DEFAULT NULL,
  `ACountry` VARCHAR(100) DEFAULT NULL,
  `ACity` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

// Booking (parent for reservations) 
$sqls[] = <<<SQL
CREATE TABLE IF NOT EXISTS `Booking` (
  `BookingID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `User_ID` INT UNSIGNED NOT NULL,
  `BookingType` VARCHAR(50) DEFAULT NULL, -- e.g. 'room' or 'flight'
  `BookingDate` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Status` INT NOT NULL DEFAULT 0,
  PRIMARY KEY (`BookingID`),
  KEY `idx_booking_user_id` (`User_ID`),
  CONSTRAINT `fk_booking_user` FOREIGN KEY (`User_ID`) REFERENCES `Users` (`User_ID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

// RoomResrvation
$sqls[] = <<<SQL
CREATE TABLE IF NOT EXISTS `RoomResrvation` (
  `BookingID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Hotel_ID` INT UNSIGNED DEFAULT NULL,
  `Room_ID` INT UNSIGNED DEFAULT NULL,
  `Room_type` VARCHAR(100) DEFAULT NULL,
  `NumberOfRooms` INT DEFAULT 1,
  `CheckInDate` DATETIME DEFAULT NULL,
  `CheckOutDate` DATETIME DEFAULT NULL,
  `SpecialRequests` TEXT DEFAULT NULL,
  `TotalPrice` DECIMAL(10,2) DEFAULT 0.00,
  `Room_id_fk` INT UNSIGNED DEFAULT NULL,
  `Booking_ref_id` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`BookingID`),
  KEY `idx_rr_hotel_id` (`Hotel_ID`),
  KEY `idx_rr_room_id` (`Room_ID`),
  KEY `idx_rr_booking_ref` (`Booking_ref_id`),
  CONSTRAINT `fk_rr_hotel` FOREIGN KEY (`Hotel_ID`) REFERENCES `Hotels` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_rr_room` FOREIGN KEY (`Room_ID`) REFERENCES `Rooms` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_rr_booking` FOREIGN KEY (`Booking_ref_id`) REFERENCES `Booking` (`BookingID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

// FlightResrvation
$sqls[] = <<<SQL
CREATE TABLE IF NOT EXISTS `FlightResrvation` (
  `BookingID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `Flight_ID` INT UNSIGNED DEFAULT NULL,
  `SeatClass` VARCHAR(100) DEFAULT NULL,
  `SeatNumber` VARCHAR(50) DEFAULT NULL,
  `DepartureDate` DATETIME DEFAULT NULL,
  `ArrivalDate` DATETIME DEFAULT NULL,
  `BaggageAllowance` VARCHAR(100) DEFAULT NULL,
  `MealPreference` VARCHAR(100) DEFAULT NULL,
  `Booking_ref_id` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`BookingID`),
  KEY `idx_fr_flight_id` (`Flight_ID`),
  KEY `idx_fr_booking_ref` (`Booking_ref_id`),
  CONSTRAINT `fk_fr_flight` FOREIGN KEY (`Flight_ID`) REFERENCES `Flight` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_fr_booking` FOREIGN KEY (`Booking_ref_id`) REFERENCES `Booking` (`BookingID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL;

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
    ]);

    foreach ($sqls as $i => $sql) {
        $pdo->exec($sql);
        echo "[" . ($i+1) . "] Executed SQL (starts): " . substr(trim($sql), 0, 60) . "...\n";
    }

    echo "Migration finished successfully.\n";
} catch (PDOException $e) {
    echo "DB error: " . $e->getMessage() . "\n";
    exit(1);
}
