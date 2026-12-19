CREATE DATABASE IF NOT EXISTS smart_home;
USE smart_home;

CREATE TABLE IF NOT EXISTS supervisor (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    dob VARCHAR(30) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address VARCHAR(255) NOT NULL,
    service_type VARCHAR(100) NOT NULL,
    experience VARCHAR(50) NOT NULL,
    service_area VARCHAR(100) NOT NULL,
    portfolio VARCHAR(255) NOT NULL,
    profile_photo VARCHAR(255) NOT NULL,
    nid_certificate VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id VARCHAR(50) NOT NULL,
    customer VARCHAR(100) NOT NULL,
    service VARCHAR(100) NOT NULL,
    provider VARCHAR(100) DEFAULT '',
    booking_date VARCHAR(30) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'New'
);

CREATE TABLE IF NOT EXISTS service_providers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    service_area VARCHAR(100) NOT NULL,
    availability VARCHAR(30) NOT NULL DEFAULT 'Available'
);

INSERT INTO bookings (booking_id, customer, service, provider, booking_date, status)
SELECT * FROM (
    SELECT 'REQ-1024', 'John Doe', 'Plumbing', '', '2026-12-18', 'New'
    UNION ALL SELECT 'REQ-1025', 'Mary Lim', 'Electrical', '', '2026-12-19', 'New'
    UNION ALL SELECT 'REQ-1026', 'David Tan', 'AC Service', '', '2026-12-20', 'New'
    UNION ALL SELECT 'BK-3051', 'Alice Wong', 'Plumbing', 'Mark Lee', '2026-12-18', 'In Progress'
    UNION ALL SELECT 'BK-3052', 'Ben Kumar', 'Electrical', 'Siti Rahman', '2026-12-18', 'In Progress'
    UNION ALL SELECT 'BK-3053', 'Lim Wei', 'AC Service', 'James Choo', '2026-12-17', 'Completed'
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM bookings LIMIT 1);

INSERT INTO service_providers (name, service_area, availability)
SELECT * FROM (
    SELECT 'Mark Lee', 'Plumbing', 'Available'
    UNION ALL SELECT 'Siti Rahman', 'Electrical', 'Available'
    UNION ALL SELECT 'James Choo', 'AC Service', 'Busy'
) AS tmp
WHERE NOT EXISTS (SELECT 1 FROM service_providers LIMIT 1);
