CREATE TABLE IF NOT EXISTS login_attempts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    attempts INT UNSIGNED NOT NULL DEFAULT 0,
    last_attempt DATETIME NOT NULL,
    blocked_until DATETIME DEFAULT NULL,

    UNIQUE KEY unique_email_ip (email, ip_address)
);