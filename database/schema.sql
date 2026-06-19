CREATE DATABASE IF NOT EXISTS captureism_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE captureism_db;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS frames (
    id INT AUTO_INCREMENT PRIMARY KEY,
    frame_name VARCHAR(100) NOT NULL,
    frame_file VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS photos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    photo_path VARCHAR(255) NOT NULL,
    frame_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_photos_frames
        FOREIGN KEY (frame_id) REFERENCES frames(id)
);

INSERT INTO frames (frame_name, frame_file)
SELECT 'Classic Frame', 'assets/frames/classic-frame.png'
WHERE NOT EXISTS (SELECT 1 FROM frames WHERE frame_name = 'Classic Frame');

INSERT INTO frames (frame_name, frame_file)
SELECT 'Polaroid Frame', 'assets/frames/polaroid-frame.png'
WHERE NOT EXISTS (SELECT 1 FROM frames WHERE frame_name = 'Polaroid Frame');

INSERT INTO frames (frame_name, frame_file)
SELECT 'Cute Frame', 'assets/frames/cute-frame.png'
WHERE NOT EXISTS (SELECT 1 FROM frames WHERE frame_name = 'Cute Frame');

INSERT INTO frames (frame_name, frame_file)
SELECT 'Minimal Frame', 'assets/frames/minimal-frame.png'
WHERE NOT EXISTS (SELECT 1 FROM frames WHERE frame_name = 'Minimal Frame');

-- Create the first admin manually with a real PHP password_hash() value.
-- Example:
-- php -r "echo password_hash('admin123', PASSWORD_DEFAULT), PHP_EOL;"
-- INSERT INTO admins (username, password) VALUES ('admin', '<generated_hash>');
