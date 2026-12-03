CREATE DATABASE IF NOT EXISTS diyar_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE diyar_db;

CREATE TABLE places (
    place_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    area VARCHAR(100),
    latitude DECIMAL(9,6),
    longitude DECIMAL(9,6),
    image_url VARCHAR(255)
);

INSERT INTO places (name, description, category, area, latitude, longitude, image_url) VALUES
('المسجد النبوي', 'من أعظم المعالم الإسلامية في المدينة المنورة.', 'معالم دينية', 'المنطقة المركزية', 24.467035, 39.610947, 'assets/nabawi.jpeg'),
('مسجد قباء', 'أول مسجد بني في الإسلام.', 'معالم دينية', 'قباء', 24.439170, 39.617220, 'assets/quba.jpeg'),
('جبل أحد', 'من أشهر معالم المدينة، ويرتبط بغزوة أحد.', 'معالم تاريخية', 'أحد', 24.510280, 39.613890, 'assets/uhud.jpeg');