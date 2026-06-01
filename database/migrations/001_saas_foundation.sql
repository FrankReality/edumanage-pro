-- ============================================================
-- MIGRATION 001: SaaS Foundation
-- Run ONCE against school_db. Safe: existing data maps to school_id=1
-- ============================================================
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS schools (
    id         INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name       VARCHAR(150)  NOT NULL,
    slug       VARCHAR(100)  NOT NULL,
    email      VARCHAR(100)  NOT NULL,
    phone      VARCHAR(20)   DEFAULT NULL,
    address    TEXT          DEFAULT NULL,
    logo       VARCHAR(255)  DEFAULT NULL,
    status     ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_school_slug  (slug),
    UNIQUE KEY uq_school_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO schools (id, name, slug, email, status)
VALUES (1, 'Default School', 'default-school', 'admin@school.local', 'active');

CREATE TABLE IF NOT EXISTS plans (
    id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    name          VARCHAR(50)   NOT NULL,
    slug          VARCHAR(50)   NOT NULL,
    price_monthly DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    price_yearly  DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    max_students  INT           NOT NULL DEFAULT 50,
    max_teachers  INT           NOT NULL DEFAULT 10,
    max_classes   INT           NOT NULL DEFAULT 5,
    features      JSON          DEFAULT NULL,
    is_active     TINYINT(1)    NOT NULL DEFAULT 1,
    created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_plan_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO plans (id,name,slug,price_monthly,price_yearly,max_students,max_teachers,max_classes,features) VALUES
(1,'Trial','trial',0.00,0.00,30,5,3,'{"attendance":true,"fees":false,"exams":false}'),
(2,'Starter','starter',99.00,990.00,100,15,10,'{"attendance":true,"fees":true,"exams":false}'),
(3,'Standard','standard',199.00,1990.00,300,30,20,'{"attendance":true,"fees":true,"exams":true,"reports":true}'),
(4,'Premium','premium',349.00,3490.00,999,99,99,'{"attendance":true,"fees":true,"exams":true,"reports":true,"api":true}');

CREATE TABLE IF NOT EXISTS subscriptions (
    id         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    school_id  INT UNSIGNED NOT NULL,
    plan_id    INT UNSIGNED NOT NULL,
    status     ENUM('trial','active','expired','cancelled') NOT NULL DEFAULT 'trial',
    start_date DATE         NOT NULL,
    end_date   DATE         NOT NULL,
    created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_sub_school (school_id),
    CONSTRAINT fk_sub_school FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    CONSTRAINT fk_sub_plan   FOREIGN KEY (plan_id)   REFERENCES plans(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO subscriptions (id,school_id,plan_id,status,start_date,end_date)
VALUES (1,1,3,'active',CURDATE(),DATE_ADD(CURDATE(),INTERVAL 1 YEAR));

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED DEFAULT NULL AFTER id,
    ADD INDEX  IF NOT EXISTS idx_users_school (school_id);

UPDATE users SET school_id=1 WHERE school_id IS NULL;

ALTER TABLE users
    MODIFY COLUMN role ENUM('superadmin','admin','teacher','student','parent') NOT NULL;

ALTER TABLE academic_years ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_ay_school (school_id);
ALTER TABLE classes         ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_classes_school (school_id);
ALTER TABLE subjects        ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_subjects_school (school_id);
ALTER TABLE class_subjects  ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_cs_school (school_id);
ALTER TABLE teachers        ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_teachers_school (school_id);
ALTER TABLE teacher_subjects ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_ts_school (school_id);
ALTER TABLE parents         ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_parents_school (school_id);
ALTER TABLE students        ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_students_school (school_id);
ALTER TABLE attendance      ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_att_school (school_id);
ALTER TABLE fee_structures  ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_fs_school (school_id);
ALTER TABLE student_fees    ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_sf_school (school_id);
ALTER TABLE payments        ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_pay_school (school_id);
ALTER TABLE exams           ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_exams_school (school_id);
ALTER TABLE results         ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_results_school (school_id);
ALTER TABLE timetable       ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_tt_school (school_id);
ALTER TABLE notifications   ADD COLUMN IF NOT EXISTS school_id INT UNSIGNED NOT NULL DEFAULT 1 AFTER id, ADD INDEX IF NOT EXISTS idx_notif_school (school_id);

INSERT IGNORE INTO users (school_id,username,email,password_hash,role,full_name,status)
VALUES (NULL,'superadmin','superadmin@platform.com',
'$2y$12$5L39xFsxA7kOS61Xe9YM5uPYf4isAQ8ehSkW/B6S83Q38.xiiJ2EK',
'superadmin','Platform Super Admin','active');

SET FOREIGN_KEY_CHECKS = 1;