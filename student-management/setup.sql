CREATE DATABASE IF NOT EXISTS student_db;
USE student_db;

CREATE TABLE IF NOT EXISTS students (
    roll INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    gender VARCHAR(10),
    age INT,
    city VARCHAR(50)
);

INSERT INTO students VALUES 
(101, 'John Doe', 'Male', 20, 'New York'),
(102, 'Jane Smith', 'Female', 19, 'Los Angeles'),
(103, 'Mike Johnson', 'Male', 21, 'Chicago');
