CREATE DATABASE clinica_medicala;
     USE clinica_medicala;

     CREATE TABLE specializari (
         id INT AUTO_INCREMENT PRIMARY KEY,
         nume unique VARCHAR(100) NOT NULL
     );

     CREATE TABLE servicii_medicale (
         id INT AUTO_INCREMENT PRIMARY KEY,
         specializare_id INT,
         nume unique VARCHAR(100) NOT NULL,
         descriere TEXT,
         pret DECIMAL(10, 2),
         FOREIGN KEY (specializare_id) REFERENCES specializari(id) ON DELETE CASCADE
     );

     CREATE TABLE medici (
         id INT AUTO_INCREMENT PRIMARY KEY,
         nume VARCHAR(100) NOT NULL,
         specializare VARCHAR(100) NOT NULL,
         descriere TEXT
     );

     CREATE TABLE users (
         id INT AUTO_INCREMENT PRIMARY KEY,
         username VARCHAR(50) NOT NULL UNIQUE,
         password VARCHAR(255) NOT NULL
     );

     INSERT INTO specializari (nume) VALUES ('Cardiologie'), ('Ortopedie');
     INSERT INTO servicii_medicale (specializare_id, nume, descriere, pret) VALUES
     (1, 'Consultatie cardiologie', 'Consultatie completa', 150.00),
     (1, 'EKG', 'Electrocardiograma', 50.00),
     (2, 'Consultatie ortopedie', 'Evaluare ortopedica', 200.00);
     INSERT INTO medici (nume, specializare, descriere) VALUES
     ('Dr. Popescu Ion', 'Cardiologie', 'Specialist cu 20 ani experienta'),
     ('Dr. Ionescu Maria', 'Ortopedie', 'Expert in chirurgie ortopedica');
     INSERT INTO users (username, password) VALUES ('admin', '$2y$10$R8QHMeOGmb1XRjk/nwsnX.aIj3dthfn/olJjIW3kcgc3f9tQbNpVS');