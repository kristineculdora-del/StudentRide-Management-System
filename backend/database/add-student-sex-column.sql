-- Run once in phpMyAdmin (SQL tab) with the StudentRide database selected.
ALTER TABLE students ADD COLUMN IF NOT EXISTS sex ENUM('Female','Male') NULL;
ALTER TABLE registrations ADD COLUMN IF NOT EXISTS sex ENUM('Female','Male') NULL;
