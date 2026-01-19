CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert some dummy data
INSERT INTO users (name, email) VALUES 
('Jean Dupont', 'jean@example.com'),
('Paul Martin', 'paul@example.com'),
('Alice Wonderland', 'alice@example.com');
