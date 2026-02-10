-- ================================================
-- HOSTELS MODULE - DATABASE TABLES
-- ================================================

-- Hostel Users Table (Login)
CREATE TABLE IF NOT EXISTS `hostel_users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `hostel` VARCHAR(50) NOT NULL,
  `full_name` VARCHAR(100),
  `role` VARCHAR(50) DEFAULT 'user',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hostel Students Table
CREATE TABLE IF NOT EXISTS `hostel_students` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `registration_no` VARCHAR(50) NOT NULL UNIQUE,
  `hostel` VARCHAR(50) NOT NULL,
  `email` VARCHAR(100),
  `phone` VARCHAR(20),
  `room_no` VARCHAR(10),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hostel Attendance Table
CREATE TABLE IF NOT EXISTS `hostel_attendance` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `student_name` VARCHAR(100),
  `registration_no` VARCHAR(50),
  `hostel` VARCHAR(50) NOT NULL,
  `date` DATE NOT NULL,
  `status` VARCHAR(20),
  `absent_reason` TEXT,
  `recorded_by` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `hostel_students` (`id`)
);

-- Mass Readings Table
CREATE TABLE IF NOT EXISTS `hostel_mass_readings` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `date` DATE NOT NULL,
  `hostel` VARCHAR(50) NOT NULL,
  `first_reading` TEXT,
  `psalm` TEXT,
  `second_reading` TEXT,
  `gospel` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_date_hostel` (`date`, `hostel`)
);

-- Mass Timing Table
CREATE TABLE IF NOT EXISTS `hostel_mass_timing` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `hostel` VARCHAR(50) NOT NULL,
  `day` VARCHAR(20) NOT NULL,
  `mass_time` TIME NOT NULL,
  `priest_name` VARCHAR(100),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_hostel_day` (`hostel`, `day`)
);

-- Mass Choir Table
CREATE TABLE IF NOT EXISTS `hostel_mass_choir` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `hostel` VARCHAR(50) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `dept` VARCHAR(100),
  `song` VARCHAR(255),
  `active` TINYINT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Hostel Dashboard Stats Table (for tracking)
CREATE TABLE IF NOT EXISTS `hostel_dashboard_stats` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `hostel` VARCHAR(50) NOT NULL,
  `total_students` INT DEFAULT 0,
  `present_today` INT DEFAULT 0,
  `absent_today` INT DEFAULT 0,
  `choir_members` INT DEFAULT 0,
  `last_updated` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY `unique_hostel` (`hostel`)
);

-- Sample Data Insertion
-- Insert sample hostel users
INSERT INTO `hostel_users` (`username`, `password`, `hostel`, `full_name`, `role`) VALUES
('guezou_admin', 'admin123', 'Guezou', 'Guezou Hostel Admin', 'admin'),
('rinaldi_admin', 'admin123', 'Rinaldi', 'Rinaldi Hostel Admin', 'admin'),
('murphy_admin', 'admin123', 'Murphy', 'Murphy Hostel Admin', 'admin'),
('amalgam_admin', 'admin123', 'Amalgam', 'Amalgam Hostel Admin', 'admin');

-- Insert sample students
INSERT INTO `hostel_students` (`name`, `registration_no`, `hostel`, `email`, `phone`, `room_no`) VALUES
('John Doe', 'REG001', 'Guezou', 'john@example.com', '9876543210', 'A101'),
('Jane Smith', 'REG002', 'Guezou', 'jane@example.com', '9876543211', 'A102'),
('Michael Brown', 'REG003', 'Rinaldi', 'michael@example.com', '9876543212', 'B101'),
('Sarah Johnson', 'REG004', 'Rinaldi', 'sarah@example.com', '9876543213', 'B102'),
('David Wilson', 'REG005', 'Murphy', 'david@example.com', '9876543214', 'C101'),
('Emma Davis', 'REG006', 'Murphy', 'emma@example.com', '9876543215', 'C102'),
('Robert Martinez', 'REG007', 'Amalgam', 'robert@example.com', '9876543216', 'D101'),
('Lisa Anderson', 'REG008', 'Amalgam', 'lisa@example.com', '9876543217', 'D102');

-- Insert sample mass timings
INSERT INTO `hostel_mass_timing` (`hostel`, `day`, `mass_time`, `priest_name`) VALUES
('Guezou', 'Sunday', '07:00:00', 'Fr. Praveen Peter'),
('Guezou', 'Monday', '06:30:00', 'Fr. Praveen Peter'),
('Guezou', 'Wednesday', '06:30:00', 'Fr. Joseph'),
('Rinaldi', 'Sunday', '07:30:00', 'Fr. Thomas'),
('Rinaldi', 'Monday', '07:00:00', 'Fr. Thomas'),
('Murphy', 'Sunday', '08:00:00', 'Fr. Sebastian'),
('Murphy', 'Tuesday', '06:30:00', 'Fr. Sebastian'),
('Amalgam', 'Sunday', '07:30:00', 'Fr. Praveen Peter'),
('Amalgam', 'Friday', '06:30:00', 'Fr. Joseph');

-- Insert sample choir members
INSERT INTO `hostel_mass_choir` (`hostel`, `name`, `voice_type`, `phone`, `email`, `active`) VALUES
('Guezou', 'Alice Kumar', 'Soprano', '9876543220', 'alice@example.com', 1),
('Guezou', 'Robert Thomas', 'Bass', '9876543221', 'robert@example.com', 1),
('Rinaldi', 'Catherine Rose', 'Alto', '9876543222', 'catherine@example.com', 1),
('Rinaldi', 'James Wilson', 'Tenor', '9876543223', 'james@example.com', 1),
('Murphy', 'Diana Prince', 'Soprano', '9876543224', 'diana@example.com', 1),
('Murphy', 'Peter Parker', 'Tenor', '9876543225', 'peter@example.com', 1),
('Amalgam', 'Mary Jane', 'Soprano', '9876543226', 'mary@example.com', 1),
('Amalgam', 'Tony Stark', 'Bass', '9876543227', 'tony@example.com', 1);

-- Insert sample mass readings
INSERT INTO `hostel_mass_readings` (`date`, `hostel`, `first_reading`, `psalm`, `second_reading`, `gospel`) VALUES
('2026-01-25', 'Guezou', 'Genesis 1:1-5', 'Psalm 23', 'Romans 3:21-25', 'John 1:1-18'),
('2026-01-26', 'Guezou', 'Exodus 3:1-8', 'Psalm 42', '1 Corinthians 1:18-25', 'Matthew 5:1-12'),
('2026-01-25', 'Rinaldi', 'Isaiah 40:21-31', 'Psalm 91', 'Hebrews 12:1-3', 'Luke 4:1-13'),
('2026-01-26', 'Rinaldi', 'Jeremiah 1:4-10', 'Psalm 139', 'Colossians 1:15-20', 'Mark 1:21-28'),
('2026-01-25', 'Murphy', '1 Kings 17:8-16', 'Psalm 30', '1 Peter 1:3-9', 'Matthew 14:13-21'),
('2026-01-26', 'Murphy', '2 Samuel 12:1-7', 'Psalm 51', '2 Corinthians 5:17-21', 'Luke 15:1-7'),
('2026-01-25', 'Amalgam', 'Leviticus 19:1-2', 'Psalm 119', 'James 1:22-27', 'Matthew 5:38-48'),
('2026-01-26', 'Amalgam', 'Daniel 3:24-25', 'Psalm 148', 'Revelation 1:4-8', 'John 3:16-18');

-- Create indices for performance
CREATE INDEX idx_hostel_attendance ON `hostel_attendance` (`hostel`, `date`);
CREATE INDEX idx_student_hostel ON `hostel_students` (`hostel`);
CREATE INDEX idx_choir_hostel ON `hostel_mass_choir` (`hostel`);
CREATE INDEX idx_readings_hostel_date ON `hostel_mass_readings` (`hostel`, `date`);
CREATE INDEX idx_timing_hostel ON `hostel_mass_timing` (`hostel`);

-- ================================================
-- END OF HOSTELS MODULE DATABASE SETUP
-- ================================================
