-- Complete Database Schema for Job Tracker System
-- Run this in phpMyAdmin to set up the database

-- Create database if not exists
CREATE DATABASE IF NOT EXISTS job_tracker;
USE job_tracker;

-- ============================================
-- 1. USERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_admin (is_admin)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 2. JOB VACANCIES TABLE (Admin creates these)
-- ============================================
CREATE TABLE IF NOT EXISTS job_vacancies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    company_name VARCHAR(200) NOT NULL,
    job_title VARCHAR(200) NOT NULL,
    job_description TEXT NOT NULL,
    location VARCHAR(200) NOT NULL,
    salary_range VARCHAR(100),
    job_type ENUM('Full-time', 'Part-time', 'Contract', 'Internship') DEFAULT 'Full-time',
    requirements TEXT,
    posted_date DATE NOT NULL,
    deadline_date DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_active (is_active),
    INDEX idx_posted_date (posted_date),
    INDEX idx_admin (admin_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 3. JOB APPLICATIONS TABLE (Users apply)
-- ============================================
CREATE TABLE IF NOT EXISTS job_applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    job_vacancy_id INT NOT NULL,
    cover_letter TEXT,
    status ENUM('Pending', 'Accepted', 'Rejected', 'Interview Scheduled') DEFAULT 'Pending',
    admin_response TEXT,
    interview_date DATE NULL,
    interview_time TIME NULL,
    applied_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (job_vacancy_id) REFERENCES job_vacancies(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_job_id (job_vacancy_id),
    INDEX idx_status (status),
    UNIQUE KEY unique_application (user_id, job_vacancy_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================
-- 4. CREATE DEFAULT ADMIN ACCOUNT
-- ============================================
-- Email: admin@jobtracker.com
-- Password: Admin@123
INSERT INTO users (name, email, password, is_admin) 
VALUES (
    'Website Administrator', 
    'admin@jobtracker.com', 
    '$2y$10$L8EwqMztknPbsH0l5ohncOMcPf12B9IQvvxF/v3aVMQkLbzYsLjFG',
    1
) ON DUPLICATE KEY UPDATE is_admin = 1;

-- ============================================
-- 5. SAMPLE JOB VACANCIES (Optional - for testing)
-- ============================================
-- Note: admin_id = 1 assumes the admin user above has id = 1
-- Adjust if needed

INSERT INTO job_vacancies (admin_id, company_name, job_title, job_description, location, salary_range, job_type, requirements, posted_date, deadline_date, is_active) VALUES
(1, 'TechCorp Solutions', 'Senior Software Engineer', 'We are seeking an experienced software engineer to join our development team. You will work on cutting-edge web applications using modern technologies.', 'San Francisco, CA', '$120,000 - $180,000', 'Full-time', 
'• 5+ years of experience in software development
• Strong knowledge of PHP, JavaScript, and MySQL
• Experience with modern frameworks (Laravel, React, Vue)
• Excellent problem-solving skills
• Bachelor degree in Computer Science or related field', 
DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_ADD(CURDATE(), INTERVAL 25 DAY), 1),

(1, 'Digital Marketing Pro', 'Marketing Manager', 'Join our dynamic marketing team to lead campaigns and drive business growth. Perfect opportunity for creative and data-driven professionals.', 'New York, NY', '$80,000 - $120,000', 'Full-time',
'• 3+ years in digital marketing
• Experience with SEO, SEM, and social media marketing
• Strong analytical skills
• Excellent communication skills
• Experience with Google Analytics and marketing tools',
DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_ADD(CURDATE(), INTERVAL 20 DAY), 1),

(1, 'DesignHub Inc', 'UI/UX Designer', 'Create beautiful and intuitive user experiences for our web and mobile applications. Work with a talented team of designers and developers.', 'Remote', '$70,000 - $110,000', 'Full-time',
'• 3+ years of UI/UX design experience
• Proficiency in Figma, Adobe XD, or Sketch
• Strong portfolio demonstrating design skills
• Understanding of user-centered design principles
• Experience with responsive design',
DATE_SUB(CURDATE(), INTERVAL 7 DAY), DATE_ADD(CURDATE(), INTERVAL 15 DAY), 1),

(1, 'DataViz Analytics', 'Data Analyst', 'Analyze complex datasets and provide actionable insights to drive business decisions. Great opportunity for analytical minds.', 'Chicago, IL', '$65,000 - $95,000', 'Full-time',
'• Bachelor degree in Statistics, Mathematics, or related field
• Proficiency in SQL and Excel
• Experience with data visualization tools (Tableau, Power BI)
• Strong analytical and problem-solving skills
• Python or R knowledge is a plus',
DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_ADD(CURDATE(), INTERVAL 30 DAY), 1),

(1, 'CloudTech Services', 'DevOps Engineer', 'Manage and optimize our cloud infrastructure. Work with modern DevOps tools and practices to ensure reliable deployments.', 'Austin, TX', '$100,000 - $150,000', 'Full-time',
'• 4+ years of DevOps experience
• Strong knowledge of AWS/Azure/GCP
• Experience with Docker, Kubernetes
• Proficiency in CI/CD pipelines
• Scripting skills (Python, Bash)',
CURDATE(), DATE_ADD(CURDATE(), INTERVAL 28 DAY), 1);

-- ============================================
-- 6. VERIFY SETUP
-- ============================================
-- Check admin user
SELECT id, name, email, is_admin FROM users WHERE is_admin = 1;

-- Check job vacancies
SELECT id, company_name, job_title, posted_date FROM job_vacancies ORDER BY posted_date DESC;

-- Show table structure
SHOW TABLES;
