CREATE DATABASE IF NOT EXISTS student_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE student_portal;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS activity_logs,faculty_availability,attendance,grades,course_prerequisites,registrations,holds,course_sections,courses,majors,departments,semesters,students,users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY, email VARCHAR(190) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL,
 role ENUM('student','faculty','admin','stat_department') NOT NULL, full_name VARCHAR(190) NOT NULL,
 address VARCHAR(255), phone VARCHAR(40), failed_attempts TINYINT NOT NULL DEFAULT 0, locked_until DATETIME NULL,
 last_login DATETIME NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE departments(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL UNIQUE);
CREATE TABLE majors(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120) NOT NULL,department_id INT NOT NULL,FOREIGN KEY(department_id) REFERENCES departments(id));
CREATE TABLE semesters(
 id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(60) NOT NULL,start_date DATE NOT NULL,end_date DATE NOT NULL,
 registration_open DATETIME NOT NULL,registration_close DATETIME NOT NULL,drop_deadline DATETIME NOT NULL,
 attendance_open DATETIME NOT NULL,attendance_close DATETIME NOT NULL,grade_open DATETIME NOT NULL,grade_close DATETIME NOT NULL,is_active TINYINT(1) DEFAULT 0
);
CREATE TABLE students(
 user_id INT PRIMARY KEY,student_number VARCHAR(40) NOT NULL UNIQUE,academic_level ENUM('undergraduate','graduate') NOT NULL DEFAULT 'undergraduate',
 study_load ENUM('full_time','part_time') NOT NULL DEFAULT 'full_time',gender VARCHAR(40),date_of_birth DATE,major VARCHAR(120),
 department_id INT,expected_graduation DATE,credits_completed DECIMAL(5,1) DEFAULT 0,credits_required DECIMAL(5,1) DEFAULT 120,
 FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(department_id) REFERENCES departments(id)
);
CREATE TABLE courses(id INT AUTO_INCREMENT PRIMARY KEY,course_code VARCHAR(30) NOT NULL UNIQUE,title VARCHAR(190) NOT NULL,credits TINYINT NOT NULL,level ENUM('undergraduate','graduate') NOT NULL,department_id INT NOT NULL,FOREIGN KEY(department_id) REFERENCES departments(id));
CREATE TABLE course_sections(
 id INT AUTO_INCREMENT PRIMARY KEY,course_id INT NOT NULL,semester_id INT NOT NULL,faculty_user_id INT NOT NULL,class_number VARCHAR(30) NOT NULL UNIQUE,
 day_of_week ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') NOT NULL,start_time TIME NOT NULL,end_time TIME NOT NULL,building VARCHAR(100),room VARCHAR(50),capacity SMALLINT NOT NULL DEFAULT 30,status ENUM('open','closed','cancelled') DEFAULT 'open',
 FOREIGN KEY(course_id) REFERENCES courses(id),FOREIGN KEY(semester_id) REFERENCES semesters(id),FOREIGN KEY(faculty_user_id) REFERENCES users(id)
);
CREATE TABLE registrations(id INT AUTO_INCREMENT PRIMARY KEY,student_id INT NOT NULL,course_section_id INT NOT NULL,status ENUM('enrolled','dropped') DEFAULT 'enrolled',registered_at DATETIME, dropped_at DATETIME NULL,UNIQUE KEY one_registration(student_id,course_section_id),FOREIGN KEY(student_id) REFERENCES users(id),FOREIGN KEY(course_section_id) REFERENCES course_sections(id));
CREATE TABLE holds(id INT AUTO_INCREMENT PRIMARY KEY,student_id INT NOT NULL,reason VARCHAR(255) NOT NULL,active TINYINT(1) DEFAULT 1,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(student_id) REFERENCES users(id));
CREATE TABLE course_prerequisites(course_id INT NOT NULL,prerequisite_course_id INT NOT NULL,PRIMARY KEY(course_id,prerequisite_course_id),FOREIGN KEY(course_id) REFERENCES courses(id),FOREIGN KEY(prerequisite_course_id) REFERENCES courses(id));
CREATE TABLE grades(id INT AUTO_INCREMENT PRIMARY KEY,student_id INT NOT NULL,course_id INT NOT NULL,course_section_id INT NOT NULL,final_grade VARCHAR(3) NOT NULL,semester_label VARCHAR(60),recorded_by INT NOT NULL,UNIQUE KEY student_section_grade(student_id,course_section_id),FOREIGN KEY(student_id) REFERENCES users(id),FOREIGN KEY(course_id) REFERENCES courses(id),FOREIGN KEY(course_section_id) REFERENCES course_sections(id),FOREIGN KEY(recorded_by) REFERENCES users(id));
CREATE TABLE attendance(id INT AUTO_INCREMENT PRIMARY KEY,course_section_id INT NOT NULL,student_id INT NOT NULL,class_date DATE NOT NULL,status ENUM('present','absent','tardy') NOT NULL,recorded_by INT NOT NULL,UNIQUE KEY one_attendance(course_section_id,student_id,class_date),FOREIGN KEY(course_section_id) REFERENCES course_sections(id),FOREIGN KEY(student_id) REFERENCES users(id),FOREIGN KEY(recorded_by) REFERENCES users(id));
CREATE TABLE faculty_availability(id INT AUTO_INCREMENT PRIMARY KEY,faculty_user_id INT NOT NULL,available_date DATE NOT NULL,start_time TIME NOT NULL,end_time TIME NOT NULL,location VARCHAR(190),notes VARCHAR(255),FOREIGN KEY(faculty_user_id) REFERENCES users(id));
CREATE TABLE activity_logs(id BIGINT AUTO_INCREMENT PRIMARY KEY,user_id INT NULL,action VARCHAR(80) NOT NULL,details TEXT,ip_address VARCHAR(45),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL);
-- Demo accounts: password for all is PortalDemo!2026. Change immediately after first login.
INSERT INTO departments(name) VALUES ('Computer Science'),('Business'),('Nursing'),('Psychology');
INSERT INTO majors(name,department_id) VALUES ('Computer Science',1),('Information Systems',1),('Business Administration',2),('Accounting',2),('Nursing',3),('Psychology',4);
INSERT INTO users(email,password_hash,role,full_name) VALUES
('admin@northfieldstate.edu','$2y$10$wH2i0lL7X6J6u9J2k1h0yeaP9z0q2hM8j4G3rJ1L8s6P3x5d7c9aK','admin','Northfield Administrator'),
('professor@northfieldstate.edu','$2y$10$wH2i0lL7X6J6u9J2k1h0yeaP9z0q2hM8j4G3rJ1L8s6P3x5d7c9aK','faculty','Northfield Faculty Demo'),
('student@northfieldstate.edu','$2y$10$wH2i0lL7X6J6u9J2k1h0yeaP9z0q2hM8j4G3rJ1L8s6P3x5d7c9aK','student','Kevin Smith'),
('stats@northfieldstate.edu','$2y$10$wH2i0lL7X6J6u9J2k1h0yeaP9z0q2hM8j4G3rJ1L8s6P3x5d7c9aK','stat_department','Northfield Statistical Department');
-- Replace demo password hashes with a hash generated by setup.php before using the demo accounts.
INSERT INTO students(user_id,student_number,academic_level,study_load,gender,date_of_birth,major,department_id,expected_graduation,credits_completed,credits_required)
SELECT id,'S10001','undergraduate','full_time','Not specified','2005-01-01','Computer Science',1,'2027-05-20',90,120 FROM users WHERE email='student@northfieldstate.edu';
