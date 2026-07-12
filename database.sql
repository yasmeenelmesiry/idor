CREATE DATABASE employee_db;

USE employee_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    username VARCHAR(50),
    password VARCHAR(255),
    email VARCHAR(100)
);

INSERT INTO users (name, username, password, email) VALUES
('Administrator', 'admin', '123', 'admin@gmail.com'),
('Yasmeen', 'yasmeen', '123', 'yasmeen@gmail.com'),
('Ahmed', 'ahmed', '123', 'ahmed@gmail.com'),
('Sara', 'sara', '123', 'sara@gmail.com'),
('Omar', 'omar', '123', 'omar@gmail.com');