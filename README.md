🗳️ VoteSphere – Online Voting System
📖 Overview

VoteSphere is a secure and dynamic Online Voting Management System designed to simplify and digitize the election process.
It enables administrators to create and manage elections, candidates, and results — while voters can register, log in, and cast their votes easily from anywhere.

Built with PHP, MySQL, Bootstrap, and JavaScript, VoteSphere ensures transparency, efficiency, and accessibility in every election process.

⚙️ Features
👨‍💼 Admin Panel

Secure admin login/logout system

Create, edit, and delete elections

Manage candidates for each election

Control voting duration (start & end dates)

Automatic election status update (Active, Inactive, Completed)

View election and candidate details in structured tables

🧑‍💻 Voter Panel

User registration (sign-up) and login system

Secure session-based authentication

Access to ongoing and upcoming elections

Cast votes with a single click

View confirmation and election details

🧩 System Features

Dynamic date-based status update for elections

Image upload system for candidate photos

Validation for image type and size

Separate logout functionality for Admin and Voters

Clean and responsive Bootstrap UI

Prevents exceeding candidate limits per election

🛠️ Tech Stack
Component	Technology
Frontend	HTML, CSS, Bootstrap, JavaScript
Backend	PHP (Procedural)
Database	MySQL
Server	XAMPP / WAMP / LAMP
Styling	Bootstrap 5
Scripting	jQuery
🚀 How to Run the Project

Clone or Download the project files.

Move the folder into your local server directory:

htdocs (for XAMPP)

www (for WAMP)

Import the provided database file (votesphere.sql) into phpMyAdmin.

Start Apache and MySQL from your XAMPP/WAMP control panel.

Open your browser and visit:

http://localhost/VoteSphere/


Login as:

Admin – manage elections and candidates

Voter – participate and vote

🔒 Login Credentials (Demo)

Admin

Contact No: 9999999999
Password: admin123


Voter

Sign up manually through the registration form.

🌟 Future Enhancements

Encrypted password storage (using password_hash)

Email verification for voters

Real-time vote counting and results dashboard

Graphical analytics for election outcomes

Multi-admin support and audit logs





🗃️ votesphere.sql
-- --------------------------------------------------------
-- Database: `onlinevoting`
-- --------------------------------------------------------
CREATE DATABASE IF NOT EXISTS `onlinevoting`;
USE `onlinevoting`;

-- --------------------------------------------------------
-- Table structure for table `users`
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `contact_no` VARCHAR(20) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `user_role` ENUM('Admin', 'voter') NOT NULL DEFAULT 'voter',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin account
INSERT INTO `users` (`username`, `contact_no`, `password`, `user_role`) VALUES
('Admin', '9999999999', 'admin123', 'Admin');

-- --------------------------------------------------------
-- Table structure for table `elections`
-- --------------------------------------------------------
CREATE TABLE `elections` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `election_topic` VARCHAR(255) NOT NULL,
  `no_of_candidates` INT(11) NOT NULL,
  `starting_date` DATE NOT NULL,
  `ending_date` DATE NOT NULL,
  `status` ENUM('Inactive', 'Active', 'Completed', 'Expired') DEFAULT 'Inactive',
  `inserted_on` DATE DEFAULT CURRENT_DATE(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `candidate_details`
-- --------------------------------------------------------
CREATE TABLE `candidate_details` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `election_id` INT(11) NOT NULL,
  `candidate_name` VARCHAR(150) NOT NULL,
  `candidate_details` TEXT NOT NULL,
  `candidate_photo` VARCHAR(255) NOT NULL,
  `inserted_by` VARCHAR(100) NOT NULL,
  `inserted_on` DATE DEFAULT CURRENT_DATE(),
  PRIMARY KEY (`id`),
  FOREIGN KEY (`election_id`) REFERENCES `elections`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for table `votings`
-- --------------------------------------------------------
CREATE TABLE `votings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `voter_id` INT(11) NOT NULL,
  `candidate_id` INT(11) NOT NULL,
  `election_id` INT(11) NOT NULL,
  `voted_on` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`voter_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`candidate_id`) REFERENCES `candidate_details`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`election_id`) REFERENCES `elections`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Default Data for Testing
-- --------------------------------------------------------
INSERT INTO `elections` (`election_topic`, `no_of_candidates`, `starting_date`, `ending_date`, `status`, `inserted_on`)
VALUES ('Class Representative Election', 3, '2025-11-05', '2025-11-10', 'Active', CURRENT_DATE());

INSERT INTO `candidate_details` (`election_id`, `candidate_name`, `candidate_details`, `candidate_photo`, `inserted_by`)
VALUES
(1, 'John Doe', 'Focused on student welfare and campus facilities.', '../assets/images/candidate_photos/sample1.jpg', 'Admin'),
(1, 'Jane Smith', 'Promotes events and cultural programs.', '../assets/images/candidate_photos/sample2.jpg', 'Admin');


✅ How to Import

Open phpMyAdmin





👨‍💻 Developed By

Your Name
📧 Ravish kumar singh
💼 VoteSphere – Empowering Digital Democracy


