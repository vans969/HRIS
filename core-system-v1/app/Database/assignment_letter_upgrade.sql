-- Run once when tb_assignment_letter already exists without these columns.
ALTER TABLE tb_assignment_letter
    ADD COLUMN itinerary_name VARCHAR(255) NULL AFTER itinerary,
    ADD COLUMN transportation_mode VARCHAR(100) NULL AFTER return_date;
