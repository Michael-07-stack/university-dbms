CREATE DATABASE University_DB;
use University_DB;

CREATE TABLE Students(
	 matric_no VARCHAR(20) PRIMARY KEY,
	 first_name VARCHAR(100) NOT NULL,
	 last_name VARCHAR(100) NOT NULL,
	 department VARCHAR(150) NOT NULL,
	 level VARCHAR(50) NOT NULL,
	 email NVARCHAR(255) NOT NULL UNIQUE,
	 phone VARCHAR(20),
	 date_of_birth DATE,
	 created_at DATETIME DEFAULT GETDATE()
);


-- INSERT INTO Students (first_name, last_name, department, level, email, phone, date_of_birth)
-- VALUES 
-- 	('Michael', 'Duruaku', 'Software Engineering', 300, 'duruakumichael07@gmail.com', '08137186488', '2007-09-29')
-- 	('Divine', 'Christoper', 'Software Engineering', 300, 'divinechristopher@gmail.com', '07067678425', '2007-06-15')

CREATE TABLE Admins(
	username VARCHAR(50),
	password VARCHAR(50),
);

INSERT INTO Admins
VALUES 
	('Admin1.bu', 'BlueTiger#42'),
	('Admin2.bu', 'SunnyDay!89'),
	('Admin3.bu', 'CoffeeBean@77')

SELECT * FROM Admins;

DROP TABLE Students

SELECT * FROM Students

