-- HRIS initial schema. Import into the u126464583_supply_chain database.
-- Status codes are nullable until approval and workflow mappings are defined.

CREATE TABLE IF NOT EXISTS tb_manpower_request (
    id_request INT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_id_number VARCHAR(100) NULL,
    job_title TEXT NULL,
    company VARCHAR(255) NULL,
    work_location VARCHAR(255) NULL,
    id_dept INT NULL,
    job_level VARCHAR(100) NULL,
    expected_join DATETIME NULL,
    id_reason INT NULL,
    employee_status TEXT NULL,
    duration VARCHAR(100) NULL,
    gender VARCHAR(50) NULL,
    marital_status VARCHAR(50) NULL,
    minimum_age INT NULL,
    maximum_age INT NULL,
    education VARCHAR(255) NULL,
    major VARCHAR(255) NULL,
    experience_area VARCHAR(255) NULL,
    total_experience VARCHAR(100) NULL,
    additional_requirements TEXT NULL,
    job_description TEXT NULL,
    organitation_chart VARCHAR(255) NULL,
    status_approval INT NULL,
    status_request INT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    created_by VARCHAR(255) NULL,
    update_at TIMESTAMP NULL DEFAULT NULL,
    update_by VARCHAR(255) NULL,
    PRIMARY KEY (id_request),
    KEY idx_manpower_request_number (request_id_number),
    KEY idx_manpower_status (status_request, created_at),
    KEY idx_manpower_department (id_dept),
    KEY idx_manpower_reason (id_reason)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_milestone_manpower_request (
    id_milestone INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_request INT UNSIGNED NULL,
    status_approval INT NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    created_by INT NULL,
    PRIMARY KEY (id_milestone),
    KEY idx_milestone_manpower_request (id_request, created_at),
    CONSTRAINT fk_milestone_manpower_request FOREIGN KEY (id_request)
        REFERENCES tb_manpower_request (id_request)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_milestone_activity_request (
    id_milestone INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_request INT UNSIGNED NULL,
    status_request INT NULL,
    stage VARCHAR(100) NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    created_by INT NULL,
    PRIMARY KEY (id_milestone),
    KEY idx_milestone_activity_request (id_request, created_at),
    CONSTRAINT fk_milestone_activity_request FOREIGN KEY (id_request)
        REFERENCES tb_manpower_request (id_request)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_candidate_manpower (
    id_candidate INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_request INT UNSIGNED NULL,
    name TEXT NULL,
    email VARCHAR(255) NULL,
    phone_number VARCHAR(50) NULL,
    candidate_source VARCHAR(255) NULL,
    cv VARCHAR(255) NULL,
    note TEXT NULL,
    status INT NULL,
    interview_result TEXT NULL,
    join_date DATETIME NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    created_by INT NULL,
    update_at TIMESTAMP NULL DEFAULT NULL,
    update_by INT NULL,
    PRIMARY KEY (id_candidate),
    KEY idx_candidate_request (id_request),
    CONSTRAINT fk_candidate_manpower_request FOREIGN KEY (id_request)
        REFERENCES tb_manpower_request (id_request)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_assignment_letter (
    id_assignment INT UNSIGNED NOT NULL AUTO_INCREMENT,
    assignment_letter_id VARCHAR(50) NULL,
    employee INT NULL,
    division VARCHAR(255) NULL,
    purpose VARCHAR(255) NULL,
    id_project INT NULL,
    Description TEXT NULL,
    itinerary TEXT NULL,
    itinerary_name VARCHAR(255) NULL,
    departure_date DATETIME NULL,
    return_date DATETIME NULL,
    transportation_mode VARCHAR(100) NULL,
    status INT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    created_by INT NULL,
    update_at TIMESTAMP NULL DEFAULT NULL,
    update_by INT NULL,
    PRIMARY KEY (id_assignment),
    UNIQUE KEY uq_assignment_letter_id (assignment_letter_id),
    KEY idx_assignment_employee (employee),
    KEY idx_assignment_project (id_project),
    KEY idx_assignment_status (status, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_assignment_letter_sequence (
    assignment_year SMALLINT UNSIGNED NOT NULL,
    last_number INT UNSIGNED NOT NULL DEFAULT 0,
    PRIMARY KEY (assignment_year)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_milestone_assignment_letter (
    id_milestone INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_assignment INT UNSIGNED NULL,
    status INT NULL,
    note VARCHAR(255) NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    created_by INT NULL,
    PRIMARY KEY (id_milestone),
    KEY idx_milestone_assignment (id_assignment, created_at),
    CONSTRAINT fk_milestone_assignment FOREIGN KEY (id_assignment)
        REFERENCES tb_assignment_letter (id_assignment)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_aditional_assignment (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_assignment INT UNSIGNED NULL,
    aditional_participant INT NULL,
    created_at TIMESTAMP NULL DEFAULT NULL,
    created_by INT NULL,
    update_at TIMESTAMP NULL DEFAULT NULL,
    update_by INT NULL,
    PRIMARY KEY (id),
    KEY idx_aditional_assignment (id_assignment),
    CONSTRAINT fk_aditional_assignment FOREIGN KEY (id_assignment)
        REFERENCES tb_assignment_letter (id_assignment)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
