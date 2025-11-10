CREATE DATABASE db_absensi;
USE db_absensi;

-- Tabel user untuk login
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('siswa', 'guru') NOT NULL
);

-- Tabel absensi
CREATE TABLE absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    status ENUM('Hadir','Izin','Sakit','Alpa') NOT NULL,
    keterangan TEXT,
    waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tambahkan contoh user
-- Passwordnya: 123456
INSERT INTO users (username, password, role) 
VALUES ('Aisyah Rizki Jauziah', '10233903', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Andina Huwaidah', '10233916', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Claerin Aziimata Prasetyo', '10233927', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Djovita Asmara', '10233935', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Fitri Nur Jannah', '10233950', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Kamiliya Zalfa', '10233960', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Karina Catur Aryani', '10233961', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Kayla Musharrifa', '10233962', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Keisha Nur Azizah', '10233963', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Milfa Arfatu Rohmah', '10233970', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Nazla Jahratu Sita', '10234002', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Nazwa Karlima Lita', '10234003', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Nizma Nurul Safitri', '10234004', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Nureta Eka Suciati', '10234007', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Nurul Jihan Rumasera', '10234008', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Raisya Aziza Pramesthi', '10234014', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Ramayanti Manik Sejati', '10234015', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Rani Tri Wahyu Ningsih', '10234016', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Salsabila Fatimah Azzahra', '10234024', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Seroza Anasya Chaniago', '10234026', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Syaima Zahidah', '10234032', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Syakira Rizkiansyah', '10234033', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Unaisah Azzahra', '10234036', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Wilujeng Setyo Rahayu', '10234040', 'siswa');

INSERT INTO users (username, password, role) 
VALUES ('Zulaihah Isnaini Hasna Ramadhani', '10234043', 'siswa');

-- Passwordnya: admin123
INSERT INTO users (username, password, role) 
VALUES ('admin', '12345', 'guru');

INSERT INTO users (username, password, role) 
VALUES ('guru', 'guest123', 'guru');