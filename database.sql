-- Hostel Management System Database
-- Create tables for the application

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `full_name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(50) UNIQUE NOT NULL,
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(15),
  `role` ENUM('admin', 'warden', 'student') DEFAULT 'student',
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `profile_pic` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rooms table
CREATE TABLE IF NOT EXISTS `rooms` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `room_number` VARCHAR(50) UNIQUE NOT NULL,
  `type` VARCHAR(50) DEFAULT 'single',
  `capacity` INT DEFAULT 1,
  `current_occupancy` INT DEFAULT 0,
  `status` ENUM('available', 'occupied', 'maintenance') DEFAULT 'available',
  `floor` VARCHAR(50),
  `image` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Complaints table
CREATE TABLE IF NOT EXISTS `complaints` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `status` ENUM('pending', 'in_progress', 'resolved') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `resolved_at` TIMESTAMP NULL,
  `resolved_by` INT,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`resolved_by`) REFERENCES `users`(`id`) ON DELETE SET NULL
);

-- Fees table
CREATE TABLE IF NOT EXISTS `fees` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `amount` DECIMAL(10, 2) NOT NULL,
  `due_date` DATE NOT NULL,
  `description` VARCHAR(255),
  `status` ENUM('pending', 'paid') DEFAULT 'pending',
  `paid_date` TIMESTAMP NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Student Leaves table
CREATE TABLE IF NOT EXISTS `student_leaves` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `leave_type` VARCHAR(100) NOT NULL,
  `start_date` DATETIME NOT NULL,
  `end_date` DATETIME NOT NULL,
  `reason` TEXT,
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Emergency Alerts table
CREATE TABLE IF NOT EXISTS `emergency_alerts` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `warden_id` INT NOT NULL,
  `message` TEXT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`warden_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Announcements table
CREATE TABLE IF NOT EXISTS `announcements` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `created_by` INT NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`created_by`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Announcement read tracking table (per student)
CREATE TABLE IF NOT EXISTS `announcement_reads` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `announcement_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `read_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_announcement_student` (`announcement_id`, `student_id`),
  FOREIGN KEY (`announcement_id`) REFERENCES `announcements`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
);

-- Room allocations table (used by current PHP pages)
CREATE TABLE IF NOT EXISTS `room_allocations` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `room_id` INT NOT NULL,
  `allocated_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('active', 'released') DEFAULT 'active',
  `released_date` TIMESTAMP NULL,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
);

-- Backward-compatible legacy table name (optional compatibility)
CREATE TABLE IF NOT EXISTS `room_assignments` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `room_id` INT NOT NULL,
  `assigned_date` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `assignment_status` ENUM('active', 'inactive') DEFAULT 'active',
  FOREIGN KEY (`student_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`room_id`) REFERENCES `rooms`(`id`) ON DELETE CASCADE
);

-- Insert a default admin user (username: admin, password: admin123)
INSERT IGNORE INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `phone`, `role`, `status`)
VALUES (1, 'Admin User', 'admin', 'admin@hostel.com', '$2y$10$rIR6xEBLaUKvWl6yfQS3dOLCZvLp2sV9xhjjPPfUBJ/FCqNqQGmG.', '0000000000', 'admin', 'active');

-- Insert a default warden user (username: warden, password: warden123)
INSERT IGNORE INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `phone`, `role`, `status`)
VALUES (2, 'Warden User', 'warden', 'warden@hostel.com', '$2y$10$YjK7qL4mN5oP6rS7tU8vVOa9bBcDeFgHiJkLmNoPqRsT5uVwXyZ1e', '1111111111', 'warden', 'active');
