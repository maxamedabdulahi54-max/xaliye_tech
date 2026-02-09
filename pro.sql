CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    price VARCHAR(50) NOT NULL,
    image_url VARCHAR(255),
    beds INT,
    baths INT,
    sqft VARCHAR(50),
    is_featured BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Ku dar xog tijaabo ah
INSERT INTO properties (title, location, price, image_url, beds, baths, sqft, is_featured) VALUES 
('The Azure Modern Villa', 'Beverly Hills, California', '$2,450,000', 'https://images.unsplash.com/photo-1613490493576-7fde63acd811', 5, 4, '4.5k', 1),
('Skyline Penthouse', 'Downtown District', '$850k', 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750', 3, 2, '1.2k', 0),
('Modern Family Home', 'Greenwood Suburb', '$1.2M', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c', 4, 3, '2.1k', 0);