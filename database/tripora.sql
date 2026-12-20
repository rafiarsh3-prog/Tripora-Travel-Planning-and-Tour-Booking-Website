-- =====================================================================
--  TRIPORA  -  database script  (import this in phpMyAdmin)
--  XAMPP: Start Apache + MySQL -> http://localhost/phpmyadmin
--  -> "Import" tab -> choose this file -> Go
-- =====================================================================
CREATE DATABASE IF NOT EXISTS tripora_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tripora_db;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS routes, vehicles, rooms, hotels, tour_notes, guide_availability,
                     reviews, itineraries, bookings, site_info, announcements,
                     packages, destinations, users;
SET FOREIGN_KEY_CHECKS = 1;

-- ---------------------------------------------------------------------
-- ADMINISTRATOR tables : users, destinations, packages, announcements, site_info
-- ---------------------------------------------------------------------
CREATE TABLE users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(120) NOT NULL UNIQUE,
  phone      VARCHAR(20)  NOT NULL,
  password   VARCHAR(255) NOT NULL,            -- stored as a password_hash()
  role       ENUM('Traveler','Administrator','Tour Guide','Hotel Manager','Transport Provider') NOT NULL,
  active     TINYINT(1)   NOT NULL DEFAULT 1,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE destinations (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  location    VARCHAR(120) NOT NULL,
  description TEXT         NOT NULL,
  image_url   VARCHAR(500) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE packages (
  id             INT AUTO_INCREMENT PRIMARY KEY,
  title          VARCHAR(120) NOT NULL,
  destination_id INT          NOT NULL,
  days           INT          NOT NULL,
  price          INT          NOT NULL,
  inclusions     VARCHAR(255) NOT NULL,
  FOREIGN KEY (destination_id) REFERENCES destinations(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE announcements (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  message    VARCHAR(255) NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE site_info (
  id            TINYINT PRIMARY KEY,
  contact_email VARCHAR(120) NOT NULL,
  contact_phone VARCHAR(30)  NOT NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TRAVELER tables : bookings, itineraries, reviews
-- ---------------------------------------------------------------------
CREATE TABLE bookings (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  traveler_id INT         NOT NULL,
  package_id  INT         NOT NULL,
  travel_date DATE        NOT NULL,
  people      INT         NOT NULL,
  note        VARCHAR(500) NOT NULL DEFAULT '',
  status      ENUM('Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Pending',
  guide_id    INT         NULL,
  tour_status VARCHAR(20) NOT NULL DEFAULT '',   -- '', Assigned, Ongoing, Completed
  created_at  TIMESTAMP   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (traveler_id) REFERENCES users(id)    ON DELETE CASCADE,
  FOREIGN KEY (package_id)  REFERENCES packages(id) ON DELETE RESTRICT,
  FOREIGN KEY (guide_id)    REFERENCES users(id)    ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE itineraries (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  traveler_id INT          NOT NULL,
  title       VARCHAR(150) NOT NULL,
  plan_date   DATE         NOT NULL,
  note        VARCHAR(255) NOT NULL DEFAULT '',
  FOREIGN KEY (traveler_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE reviews (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  traveler_id INT        NOT NULL,
  booking_id  INT        NOT NULL UNIQUE,
  rating      TINYINT    NOT NULL,
  review_text VARCHAR(500) NOT NULL,
  created_at  TIMESTAMP  NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (traveler_id) REFERENCES users(id)    ON DELETE CASCADE,
  FOREIGN KEY (booking_id)  REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TOUR GUIDE tables : guide_availability, tour_notes
-- ---------------------------------------------------------------------
CREATE TABLE guide_availability (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  guide_id   INT  NOT NULL,
  avail_date DATE NOT NULL,
  UNIQUE KEY one_date_per_guide (guide_id, avail_date),
  FOREIGN KEY (guide_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tour_notes (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  booking_id INT          NOT NULL,
  guide_id   INT          NOT NULL,
  note       VARCHAR(500) NOT NULL,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE,
  FOREIGN KEY (guide_id)   REFERENCES users(id)    ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- HOTEL MANAGER tables : hotels, rooms
-- ---------------------------------------------------------------------
CREATE TABLE hotels (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  owner_id    INT          NOT NULL UNIQUE,
  name        VARCHAR(120) NOT NULL DEFAULT '',
  address     VARCHAR(200) NOT NULL DEFAULT '',
  phone       VARCHAR(20)  NOT NULL DEFAULT '',
  description VARCHAR(500) NOT NULL DEFAULT '',
  FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE rooms (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  hotel_id  INT         NOT NULL,
  room_type VARCHAR(80) NOT NULL,
  capacity  INT         NOT NULL,
  price     INT         NOT NULL,
  available TINYINT(1)  NOT NULL DEFAULT 1,
  FOREIGN KEY (hotel_id) REFERENCES hotels(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- TRANSPORT PROVIDER tables : vehicles, routes
-- ---------------------------------------------------------------------
CREATE TABLE vehicles (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  owner_id  INT         NOT NULL,
  type      VARCHAR(60) NOT NULL,
  capacity  INT         NOT NULL,
  plate     VARCHAR(60) NOT NULL,
  available TINYINT(1)  NOT NULL DEFAULT 1,
  FOREIGN KEY (owner_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE routes (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  owner_id    INT         NOT NULL,
  origin      VARCHAR(80) NOT NULL,
  destination VARCHAR(80) NOT NULL,
  fare        INT         NOT NULL,
  vehicle_id  INT         NOT NULL,
  FOREIGN KEY (owner_id)   REFERENCES users(id)    ON DELETE CASCADE,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- STARTING DATA
-- ---------------------------------------------------------------------
-- The system needs ONE administrator to be able to log in the first time.
-- (Password is stored hashed. Change it from phpMyAdmin or the admin can
--  create further accounts. Nothing is displayed on the website.)
INSERT INTO users (name, email, phone, password, role, active) VALUES
 ('Site Administrator', 'admin@tripora.com', '01700000000', '$2y$12$levKIJt5EeD6ec0qTxvw5uFEJG0vpzQ9jH/E9k3Is0nkk92L9C8ka', 'Administrator', 1);

INSERT INTO destinations (name, location, description, image_url) VALUES
 ('Cox''s Bazar', 'Chattogram', 'Enjoy the sea and the long sandy beach.', 'https://images.unsplash.com/photo-1518509562904-e7ef99cdcc86?w=700'),
 ('Bandarban', 'Chattogram Hill Tracts', 'Discover hills and green landscapes.', 'https://images.unsplash.com/photo-1544735716-392fe2489ffa?w=700'),
 ('Sundarbans', 'Khulna', 'Experience the mangrove forest.', 'https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?w=700');

INSERT INTO packages (title, destination_id, days, price, inclusions) VALUES
 ('Cox''s Bazar Tour', 1, 3, 5000, 'Hotel, breakfast, sightseeing'),
 ('Bandarban Tour',   2, 2, 4000, 'Hill trek, local guide, meals'),
 ('Sundarbans Tour',  3, 3, 6500, 'Boat, forest permit, meals');

INSERT INTO announcements (message) VALUES ('Winter tour packages are now open for booking!');
INSERT INTO site_info (id, contact_email, contact_phone) VALUES (1, 'info@tripora.com', '+880 1700-000000');
