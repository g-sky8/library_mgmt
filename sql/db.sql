CREATE DATABASE lib_db;
USE lib_db;

CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE books (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(255) NOT NULL,
  genre VARCHAR(100) NOT NULL,
  year INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO books (title, author, genre, year) VALUES
('The Design of Everyday Things', 'Don Norman', 'Technology', 2013),
('1984', 'George Orwell', 'Fiction', 1949),
('Clean Code', 'Robert C. Martin', 'Technology', 2008),
('Atomic Habits', 'James Clear', 'Self Help', 2018),
('The Alchemist', 'Paulo Coelho', 'Fiction', 1988);
