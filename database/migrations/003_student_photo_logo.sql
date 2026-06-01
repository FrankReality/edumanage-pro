-- ============================================================
-- MIGRATION 003: Student photo + public uploads support
-- Run once in phpMyAdmin against school_db
-- ============================================================

ALTER TABLE `students`
    ADD COLUMN IF NOT EXISTS `photo` VARCHAR(255) DEFAULT NULL AFTER `gender`;

-- schools.logo already exists from 001; ensure it's present
ALTER TABLE `schools`
    ADD COLUMN IF NOT EXISTS `logo` VARCHAR(255) DEFAULT NULL AFTER `address`;
