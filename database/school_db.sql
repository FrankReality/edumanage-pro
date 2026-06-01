-- ============================================================
-- school_db.sql
-- Full database schema for EduManage Pro School System
-- Import via: phpMyAdmin > Import > Select this file
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ── Create & select database ──────────────────────────────────
CREATE DATABASE IF NOT EXISTS `school_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `school_db`;

-- ============================================================
-- TABLE: users
-- ============================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `username`      VARCHAR(50)  NOT NULL,
    `email`         VARCHAR(100) NOT NULL,
    `password_hash` VARCHAR(255) NOT NULL,
    `role`          ENUM('admin','teacher','student','parent') NOT NULL,
    `full_name`     VARCHAR(100) NOT NULL,
    `phone`         VARCHAR(20)  DEFAULT NULL,
    `address`       TEXT         DEFAULT NULL,
    `profile_photo` VARCHAR(255) DEFAULT 'default.png',
    `status`        ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
    `created_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_username` (`username`),
    UNIQUE KEY `uq_email`    (`email`),
    KEY `idx_role` (`role`),
    KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: academic_years
-- ============================================================
DROP TABLE IF EXISTS `academic_years`;
CREATE TABLE `academic_years` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `year_label` VARCHAR(20)  NOT NULL,
    `start_date` DATE         NOT NULL,
    `end_date`   DATE         NOT NULL,
    `is_current` TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_year_label` (`year_label`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: classes
-- ============================================================
DROP TABLE IF EXISTS `classes`;
CREATE TABLE `classes` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `class_name`       VARCHAR(50)  NOT NULL,
    `section`          VARCHAR(10)  DEFAULT NULL,
    `academic_year_id` INT UNSIGNED NOT NULL,
    `capacity`         INT          NOT NULL DEFAULT 40,
    `created_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_academic_year` (`academic_year_id`),
    CONSTRAINT `fk_classes_year`
        FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: subjects
-- ============================================================
DROP TABLE IF EXISTS `subjects`;
CREATE TABLE `subjects` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `subject_name` VARCHAR(100) NOT NULL,
    `subject_code` VARCHAR(20)  NOT NULL,
    `description`  TEXT         DEFAULT NULL,
    `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_subject_code` (`subject_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: class_subjects
-- ============================================================
DROP TABLE IF EXISTS `class_subjects`;
CREATE TABLE `class_subjects` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `class_id`   INT UNSIGNED NOT NULL,
    `subject_id` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_class_subject` (`class_id`, `subject_id`),
    CONSTRAINT `fk_cs_class`   FOREIGN KEY (`class_id`)   REFERENCES `classes`  (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cs_subject` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: teachers
-- ============================================================
DROP TABLE IF EXISTS `teachers`;
CREATE TABLE `teachers` (
    `id`             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `user_id`        INT UNSIGNED  NOT NULL,
    `employee_id`    VARCHAR(30)   NOT NULL,
    `qualification`  VARCHAR(100)  DEFAULT NULL,
    `specialization` VARCHAR(100)  DEFAULT NULL,
    `join_date`      DATE          DEFAULT NULL,
    `salary`         DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `created_at`     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_teacher_user`     (`user_id`),
    UNIQUE KEY `uq_teacher_emp_id`   (`employee_id`),
    CONSTRAINT `fk_teacher_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: teacher_subjects
-- ============================================================
DROP TABLE IF EXISTS `teacher_subjects`;
CREATE TABLE `teacher_subjects` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `teacher_id` INT UNSIGNED NOT NULL,
    `subject_id` INT UNSIGNED NOT NULL,
    `class_id`   INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_teacher_subj_class` (`teacher_id`, `subject_id`, `class_id`),
    CONSTRAINT `fk_ts_teacher`  FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ts_subject`  FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_ts_class`    FOREIGN KEY (`class_id`)   REFERENCES `classes`  (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: parents
-- ============================================================
DROP TABLE IF EXISTS `parents`;
CREATE TABLE `parents` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`    INT UNSIGNED NOT NULL,
    `occupation` VARCHAR(100) DEFAULT NULL,
    `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_parent_user` (`user_id`),
    CONSTRAINT `fk_parent_user`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: students
-- ============================================================
DROP TABLE IF EXISTS `students`;
CREATE TABLE `students` (
    `id`             INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id`        INT UNSIGNED NOT NULL,
    `student_id`     VARCHAR(30)  NOT NULL,
    `class_id`       INT UNSIGNED NOT NULL,
    `parent_id`      INT UNSIGNED DEFAULT NULL,
    `date_of_birth`  DATE         DEFAULT NULL,
    `gender`         ENUM('male','female','other') DEFAULT NULL,
    `blood_group`    VARCHAR(5)   DEFAULT NULL,
    `religion`       VARCHAR(50)  DEFAULT NULL,
    `admission_date` DATE         DEFAULT NULL,
    `created_at`     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_student_user`       (`user_id`),
    UNIQUE KEY `uq_student_id_number`  (`student_id`),
    KEY `idx_student_class`  (`class_id`),
    KEY `idx_student_parent` (`parent_id`),
    CONSTRAINT `fk_student_user`
        FOREIGN KEY (`user_id`)   REFERENCES `users`   (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_student_class`
        FOREIGN KEY (`class_id`)  REFERENCES `classes` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_student_parent`
        FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: attendance
-- ============================================================
DROP TABLE IF EXISTS `attendance`;
CREATE TABLE `attendance` (
    `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `student_id` INT UNSIGNED  NOT NULL,
    `class_id`   INT UNSIGNED  NOT NULL,
    `date`       DATE          NOT NULL,
    `status`     ENUM('present','absent','late','excused') NOT NULL,
    `marked_by`  INT UNSIGNED  NOT NULL,
    `remarks`    VARCHAR(255)  DEFAULT NULL,
    `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_attendance_student_date` (`student_id`, `date`),
    KEY `idx_attendance_class` (`class_id`),
    KEY `idx_attendance_date`  (`date`),
    CONSTRAINT `fk_att_student`
        FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_att_class`
        FOREIGN KEY (`class_id`)   REFERENCES `classes`  (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_att_marker`
        FOREIGN KEY (`marked_by`)  REFERENCES `users`    (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: fee_structures
-- ============================================================
DROP TABLE IF EXISTS `fee_structures`;
CREATE TABLE `fee_structures` (
    `id`               INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `class_id`         INT UNSIGNED  NOT NULL,
    `academic_year_id` INT UNSIGNED  NOT NULL,
    `fee_type`         VARCHAR(100)  NOT NULL,
    `amount`           DECIMAL(10,2) NOT NULL,
    `due_date`         DATE          DEFAULT NULL,
    `created_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_fs_class` (`class_id`),
    KEY `idx_fs_year`  (`academic_year_id`),
    CONSTRAINT `fk_fs_class`
        FOREIGN KEY (`class_id`)         REFERENCES `classes`        (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_fs_year`
        FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: student_fees
-- ============================================================
DROP TABLE IF EXISTS `student_fees`;
CREATE TABLE `student_fees` (
    `id`               INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `student_id`       INT UNSIGNED  NOT NULL,
    `fee_structure_id` INT UNSIGNED  NOT NULL,
    `amount_due`       DECIMAL(10,2) NOT NULL,
    `amount_paid`      DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `status`           ENUM('pending','partial','paid','overdue') NOT NULL DEFAULT 'pending',
    `due_date`         DATE          DEFAULT NULL,
    `created_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_sf_student` (`student_id`),
    KEY `idx_sf_status`  (`status`),
    CONSTRAINT `fk_sf_student`
        FOREIGN KEY (`student_id`)       REFERENCES `students`       (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_sf_structure`
        FOREIGN KEY (`fee_structure_id`) REFERENCES `fee_structures` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: payments
-- ============================================================
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
    `id`              INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `student_fee_id`  INT UNSIGNED  NOT NULL,
    `amount`          DECIMAL(10,2) NOT NULL,
    `payment_method`  ENUM('cash','bank_transfer','mobile_money','card','online') NOT NULL,
    `transaction_ref` VARCHAR(100)  DEFAULT NULL,
    `payment_date`    DATE          NOT NULL,
    `received_by`     INT UNSIGNED  NOT NULL,
    `notes`           TEXT          DEFAULT NULL,
    `created_at`      TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pay_fee`         (`student_fee_id`),
    KEY `idx_pay_date`        (`payment_date`),
    KEY `idx_pay_received_by` (`received_by`),
    CONSTRAINT `fk_pay_fee`
        FOREIGN KEY (`student_fee_id`) REFERENCES `student_fees` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_pay_receiver`
        FOREIGN KEY (`received_by`)    REFERENCES `users`        (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: exams
-- ============================================================
DROP TABLE IF EXISTS `exams`;
CREATE TABLE `exams` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `exam_name`        VARCHAR(100) NOT NULL,
    `exam_type`        ENUM('midterm','final','quiz','assignment','mock') NOT NULL,
    `class_id`         INT UNSIGNED NOT NULL,
    `subject_id`       INT UNSIGNED NOT NULL,
    `academic_year_id` INT UNSIGNED NOT NULL,
    `exam_date`        DATE         DEFAULT NULL,
    `total_marks`      INT          NOT NULL DEFAULT 100,
    `pass_marks`       INT          NOT NULL DEFAULT 40,
    `created_by`       INT UNSIGNED NOT NULL,
    `created_at`       TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_exam_class`   (`class_id`),
    KEY `idx_exam_subject` (`subject_id`),
    KEY `idx_exam_year`    (`academic_year_id`),
    CONSTRAINT `fk_exam_class`
        FOREIGN KEY (`class_id`)         REFERENCES `classes`        (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_exam_subject`
        FOREIGN KEY (`subject_id`)       REFERENCES `subjects`       (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_exam_year`
        FOREIGN KEY (`academic_year_id`) REFERENCES `academic_years` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_exam_creator`
        FOREIGN KEY (`created_by`)       REFERENCES `users`          (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: results
-- ============================================================
DROP TABLE IF EXISTS `results`;
CREATE TABLE `results` (
    `id`         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `exam_id`    INT UNSIGNED  NOT NULL,
    `student_id` INT UNSIGNED  NOT NULL,
    `marks`      DECIMAL(6,2)  NOT NULL,
    `grade`      VARCHAR(5)    DEFAULT NULL,
    `remarks`    VARCHAR(255)  DEFAULT NULL,
    `entered_by` INT UNSIGNED  NOT NULL,
    `created_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_result_exam_student` (`exam_id`, `student_id`),
    KEY `idx_result_student` (`student_id`),
    CONSTRAINT `fk_result_exam`
        FOREIGN KEY (`exam_id`)    REFERENCES `exams`    (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_result_student`
        FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_result_entered_by`
        FOREIGN KEY (`entered_by`) REFERENCES `users`    (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: timetable
-- ============================================================
DROP TABLE IF EXISTS `timetable`;
CREATE TABLE `timetable` (
    `id`          INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `class_id`    INT UNSIGNED NOT NULL,
    `subject_id`  INT UNSIGNED NOT NULL,
    `teacher_id`  INT UNSIGNED NOT NULL,
    `day_of_week` ENUM('monday','tuesday','wednesday','thursday','friday','saturday') NOT NULL,
    `start_time`  TIME         NOT NULL,
    `end_time`    TIME         NOT NULL,
    `room`        VARCHAR(50)  DEFAULT NULL,
    `created_at`  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_tt_class`   (`class_id`),
    KEY `idx_tt_teacher` (`teacher_id`),
    CONSTRAINT `fk_tt_class`
        FOREIGN KEY (`class_id`)   REFERENCES `classes`  (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tt_subject`
        FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_tt_teacher`
        FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- TABLE: notifications
-- ============================================================
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
    `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `sender_id`    INT UNSIGNED NOT NULL,
    `recipient_id` INT UNSIGNED DEFAULT NULL,
    `role_target`  ENUM('admin','teacher','student','parent','all') DEFAULT NULL,
    `title`        VARCHAR(150) NOT NULL,
    `message`      TEXT         NOT NULL,
    `type`         ENUM('info','warning','success','danger') NOT NULL DEFAULT 'info',
    `is_read`      TINYINT(1)   NOT NULL DEFAULT 0,
    `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_notif_recipient` (`recipient_id`),
    KEY `idx_notif_role`      (`role_target`),
    KEY `idx_notif_read`      (`is_read`),
    CONSTRAINT `fk_notif_sender`
        FOREIGN KEY (`sender_id`)    REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_notif_recipient`
        FOREIGN KEY (`recipient_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA
-- ============================================================

-- ── Academic Year ─────────────────────────────────────────────
INSERT INTO `academic_years` (`year_label`, `start_date`, `end_date`, `is_current`) VALUES
('2024/2025', '2024-09-01', '2025-07-31', 1),
('2023/2024', '2023-09-01', '2024-07-31', 0);

-- ── Admin user ────────────────────────────────────────────────
-- Password: Admin@1234
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`, `full_name`, `phone`, `status`) VALUES
('admin', 'admin@school.local',
 '$2y$12$eImiTXuWVxfM37uY4JANjQ==tse8Gs07tgCCPfmWGS9BTjTg',
 'admin', 'System Administrator', '0200000000', 'active');

-- ── Sample Classes ────────────────────────────────────────────
INSERT INTO `classes` (`class_name`, `section`, `academic_year_id`, `capacity`) VALUES
('Grade 7',  'A', 1, 35),
('Grade 7',  'B', 1, 35),
('Grade 8',  'A', 1, 35),
('Grade 9',  'A', 1, 35),
('Grade 10', 'A', 1, 35),
('Grade 11', 'A', 1, 35),
('Grade 12', 'A', 1, 30);

-- ── Sample Subjects ───────────────────────────────────────────
INSERT INTO `subjects` (`subject_name`, `subject_code`, `description`) VALUES
('Mathematics',           'MATH101', 'Core Mathematics'),
('English Language',      'ENG101',  'English Language and Literature'),
('Integrated Science',    'SCI101',  'General Science'),
('Social Studies',        'SOC101',  'Social Studies'),
('ICT',                   'ICT101',  'Information & Communication Technology'),
('Religious & Moral Ed.', 'RME101',  'Religious and Moral Education'),
('French',                'FRE101',  'French Language'),
('Physical Education',    'PE101',   'Physical & Health Education'),
('History',               'HIS101',  'History'),
('Economics',             'ECO101',  'Economics');

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- ✅ Import complete.
-- Next step: Update config/config.php with your DB password
-- then visit http://localhost/school to begin.
-- Default login: admin / Admin@1234  ← CHANGE THIS IMMEDIATELY
-- ============================================================
