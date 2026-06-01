-- ============================================================
-- MIGRATION 004: Bursar & Accountant roles
-- Run once in phpMyAdmin against school_db
-- ============================================================

-- 1. Extend users.role to include new roles
ALTER TABLE `users`
    MODIFY COLUMN `role` ENUM('superadmin','admin','teacher','student','parent','bursar','accountant')
        NOT NULL DEFAULT 'student';

-- 2. Salaries — monthly payroll records for teaching/non-teaching staff
CREATE TABLE IF NOT EXISTS `salaries` (
    `id`             INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `school_id`      INT UNSIGNED    NOT NULL,
    `user_id`        INT UNSIGNED    NOT NULL,
    `month`          TINYINT         NOT NULL COMMENT '1-12',
    `year`           SMALLINT        NOT NULL,
    `basic_salary`   DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `allowances`     DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `deductions`     DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `net_salary`     DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `status`         ENUM('pending','paid') NOT NULL DEFAULT 'pending',
    `payment_date`   DATE            NULL DEFAULT NULL,
    `payment_method` ENUM('cash','bank_transfer','mobile_money') NULL DEFAULT NULL,
    `notes`          TEXT            NULL,
    `created_by`     INT UNSIGNED    NULL DEFAULT NULL,
    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_salary` (`school_id`, `user_id`, `month`, `year`),
    KEY `idx_salary_school` (`school_id`),
    KEY `idx_salary_user`   (`user_id`),
    CONSTRAINT `fk_salary_school` FOREIGN KEY (`school_id`) REFERENCES `schools`(`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_salary_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`(`id`)   ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Petty cash — income/expense log for school running costs
CREATE TABLE IF NOT EXISTS `petty_cash` (
    `id`          INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    `school_id`   INT UNSIGNED    NOT NULL,
    `date`        DATE            NOT NULL,
    `description` VARCHAR(255)    NOT NULL,
    `type`        ENUM('income','expense') NOT NULL,
    `amount`      DECIMAL(10,2)   NOT NULL,
    `category`    VARCHAR(100)    NULL DEFAULT NULL,
    `reference`   VARCHAR(100)    NULL DEFAULT NULL,
    `recorded_by` INT UNSIGNED    NULL DEFAULT NULL,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_pc_school` (`school_id`),
    KEY `idx_pc_date`   (`date`),
    CONSTRAINT `fk_pc_school` FOREIGN KEY (`school_id`) REFERENCES `schools`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
