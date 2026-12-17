-- check if the db exists and drop it if it does
DROP DATABASE IF EXISTS beatstore;
-- create the database
CREATE DATABASE beatstore;
-- use the database
USE beatstore;
-- create the beats table
CREATE TABLE beats (
    -- create the id and auto increment it
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- title column
    title VARCHAR(100) NOT NULL,
    --  genre column
    genre VARCHAR(50) NOT NULL,
    -- bpm column
    bpm INT NOT NULL,
    -- music key column
    music_key VARCHAR(20) NOT NULL,
    -- price column
    price DECIMAL(6,2) NOT NULL
);
-- create the messages table
CREATE TABLE messages (
    -- create the id and auto increment it
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- name column
    name VARCHAR(100) NOT NULL,
    -- email column
    email VARCHAR(150) NOT NULL,
    -- message column
    message TEXT NOT NULL
);
-- these are placeholders
INSERT INTO beats (title, genre, bpm, music_key, price) VALUES
('Late Night Soul', 'Boom Bap', 88, 'C minor', 29.99),
('Golden Hour', 'Boom Bap', 92, 'F major', 29.99),
('Metro Lines', 'Trap', 140, 'G minor', 34.99),
('Velvet Rain', 'R&B', 75, 'A minor', 29.99),
('Neon Drift', 'Trap', 145, 'E minor', 34.99),
('Pressure', 'Drill', 142, 'G minor', 34.99);