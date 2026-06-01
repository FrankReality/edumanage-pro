-- ============================================================
-- MIGRATION 002: Payment Gateway Support
-- Run ONCE against school_db in phpMyAdmin
-- ============================================================
SET FOREIGN_KEY_CHECKS = 0;

-- Add Paystack gateway columns to existing payments table
ALTER TABLE payments
    ADD COLUMN IF NOT EXISTS gateway        ENUM('manual','paystack') NOT NULL DEFAULT 'manual' AFTER notes,
    ADD COLUMN IF NOT EXISTS gateway_ref    VARCHAR(100) DEFAULT NULL AFTER gateway,
    ADD COLUMN IF NOT EXISTS gateway_status VARCHAR(20)  DEFAULT NULL AFTER gateway_ref,
    ADD COLUMN IF NOT EXISTS verified_at    TIMESTAMP    NULL DEFAULT NULL AFTER gateway_status;

-- Log of all SaaS subscription payments (schools paying for plans)
CREATE TABLE IF NOT EXISTS subscription_payments (
    id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    school_id    INT UNSIGNED  NOT NULL,
    plan_id      INT UNSIGNED  NOT NULL,
    amount       DECIMAL(10,2) NOT NULL,
    currency     VARCHAR(3)    NOT NULL DEFAULT 'GHS',
    paystack_ref VARCHAR(100)  NOT NULL,
    status       VARCHAR(20)   NOT NULL DEFAULT 'pending',
    months       TINYINT       NOT NULL DEFAULT 1,
    paid_at      TIMESTAMP     NULL DEFAULT NULL,
    created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_sp_ref (paystack_ref),
    KEY idx_sp_school (school_id),
    CONSTRAINT fk_sp_school FOREIGN KEY (school_id) REFERENCES schools(id) ON DELETE CASCADE,
    CONSTRAINT fk_sp_plan   FOREIGN KEY (plan_id)   REFERENCES plans(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
