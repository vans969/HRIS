-- Run once for an existing tb_assignment_letter table.
ALTER TABLE tb_assignment_letter
    ADD COLUMN assignment_letter_id VARCHAR(50) NULL AFTER id_assignment,
    ADD UNIQUE KEY uq_assignment_letter_id (assignment_letter_id);

CREATE TABLE IF NOT EXISTS tb_assignment_letter_sequence (
    assignment_year SMALLINT UNSIGNED NOT NULL,
    last_number INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (assignment_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Existing letters need a one-time number assignment in chronological order.
-- Set last_number for each existing year to its highest assigned sequence.
