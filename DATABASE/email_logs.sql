-- ============================================================
-- Table: email_logs
-- Tracks emails sent for maintenance reminders.
-- UNIQUE on sep_septic_task_dates_id prevents duplicate sends.
-- ============================================================
CREATE TABLE IF NOT EXISTS `email_logs` (
    `id`                        INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
    `sep_septic_task_dates_id`  INT(11) UNSIGNED NOT NULL,
    `email`                     VARCHAR(255)     NOT NULL,
    `sent_at`                   DATETIME         NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_sep_septic_task_dates_id` (`sep_septic_task_dates_id`),
    KEY `idx_sent_at` (`sent_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
