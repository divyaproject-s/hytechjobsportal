-- Create the main database if it doesn't exist
CREATE DATABASE IF NOT EXISTS job_portal;
USE job_portal;

-- 1. Users Table (Core Information)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('employee', 'employer') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Employee Details Table (Job Seekers)
-- Note: 'qualification' and 'experience' store JSON strings for dynamic rows
CREATE TABLE employee_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    dob DATE,
    qualification TEXT,          -- JSON: [{"course": "...", "college": "...", "start_year": "...", "end_year": "..."}]
    experience TEXT,             -- JSON: [{"years": "...", "designation": "...", "company": "...", "start_year": "...", "end_year": "..."}] or "Fresher"
    gender VARCHAR(20),
    skills TEXT,                 -- Stores comma-separated values (e.g. "html, css, js")
    city VARCHAR(100),
    state VARCHAR(100),
    country VARCHAR(100),
    year_of_passing INT,         -- Primary passing year (from first qualification)
    mobile VARCHAR(15) UNIQUE,
    college TEXT,                -- Primary school/college (from first qualification)
    resume_path VARCHAR(255),
    profile_img VARCHAR(255),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 3. Employer Details Table (Companies)
CREATE TABLE employer_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    company_name VARCHAR(255),
    company_email VARCHAR(255),
    company_phone VARCHAR(15),
    company_address TEXT,
    company_website VARCHAR(255),
    hr_name VARCHAR(255),
    hr_phone VARCHAR(15),
    hr_email VARCHAR(255),
    company_logo VARCHAR(255),
    company_description TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 4. Jobs Table
CREATE TABLE jobs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  employer_id INT,
  job_title VARCHAR(150),
  job_description TEXT,
  location VARCHAR(100),
  experience VARCHAR(50),
  salary VARCHAR(50),
  vacancy_count INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. Job Applications Table
CREATE TABLE job_applications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  job_id INT,
  employee_id INT,
  applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  status ENUM('pending','approved','rejected') DEFAULT 'pending'
);
