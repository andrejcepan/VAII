-- Používatelia a výhradne testovacie účty pre školské zadanie.
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    passwordHash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pri opakovanom importe sa existujúce účty ani ich heslá nemenia.
INSERT INTO users (username, passwordHash, role)
SELECT 'admin', '$2y$10$KHewYpuGtNJGmBT7zAY.NekXB1rowm71FZHd6bIBLRr4QUbI6xSQe', 'admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

INSERT INTO users (username, passwordHash, role)
SELECT 'zakaznik', '$2y$10$XtCraq25mgCSU.M5h0qInumljHs/O5GTFHtWs..4d1MG4AiytbQj2', 'customer'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'zakaznik');
