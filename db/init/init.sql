
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO users (username, password) VALUES ('admin','admin123') ON DUPLICATE KEY UPDATE username=username;
INSERT INTO users (username, password) VALUES ('alice','alicepw') ON DUPLICATE KEY UPDATE username=username;
