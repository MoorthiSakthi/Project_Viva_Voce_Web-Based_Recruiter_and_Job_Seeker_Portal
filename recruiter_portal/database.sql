-- Web-Based Recruiter and Job Seeker Portal : database schema
CREATE DATABASE IF NOT EXISTS recruiter_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recruiter_portal;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20),
  role ENUM('jobseeker','recruiter','admin') NOT NULL,
  status ENUM('active','blocked') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE jobseeker_profiles (
  user_id INT PRIMARY KEY,
  qualification VARCHAR(150),
  skills VARCHAR(255),
  experience VARCHAR(50),
  location VARCHAR(100),
  resume VARCHAR(255),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE recruiter_profiles (
  user_id INT PRIMARY KEY,
  company_name VARCHAR(150),
  website VARCHAR(150),
  location VARCHAR(100),
  about TEXT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  recruiter_id INT NOT NULL,
  title VARCHAR(150) NOT NULL,
  category VARCHAR(80),
  description TEXT NOT NULL,
  skills VARCHAR(255),
  location VARCHAR(100),
  job_type ENUM('Full-time','Part-time','Internship','Contract') DEFAULT 'Full-time',
  salary VARCHAR(60),
  deadline DATE,
  status ENUM('pending','approved','rejected','closed') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (recruiter_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  job_id INT NOT NULL,
  seeker_id INT NOT NULL,
  cover_letter TEXT,
  status ENUM('applied','shortlisted','rejected','hired') NOT NULL DEFAULT 'applied',
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY one_application (job_id, seeker_id),
  FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
  FOREIGN KEY (seeker_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Default administrator  (email: admin@portal.com  /  password: Admin@123)
INSERT INTO users (name,email,password,phone,role) VALUES
('Portal Admin','admin@portal.com','$2y$10$XJ0D8IgPG2Ly8Hnyb4lrTuv1pRRPppYWylhmB544Z3bBaPVbICkaS','9999999999','admin');
