CREATE DATABASE IF NOT EXISTS student_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE student_db;

CREATE TABLE IF NOT EXISTS students (
    roll INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    gender VARCHAR(20) NOT NULL,
    age INT NOT NULL,
    city VARCHAR(80) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO students (roll, name, gender, age, city) VALUES
    (101, 'John Doe', 'Male', 20, 'New York'),
    (102, 'Jane Smith', 'Female', 19, 'Los Angeles'),
    (103, 'Mike Johnson', 'Male', 21, 'Chicago'),
    (104, 'Amina Rahman', 'Female', 20, 'Dhaka'),
    (105, 'Daniel Park', 'Male', 22, 'Seattle'),
    (106, 'Sofia Alvarez', 'Female', 19, 'Austin');
