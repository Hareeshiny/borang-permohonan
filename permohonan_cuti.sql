CREATE DATABASE politeknik_cuti;

USE politeknik_cuti;

CREATE TABLE permohonan_cuti (
    id INT NOT NULL AUTO_INCREMENT,
    nama VARCHAR(100) DEFAULT NULL,
    no_matrik VARCHAR(30) DEFAULT NULL,
    jabatan VARCHAR(100) DEFAULT NULL,
    tarikh_mula DATE DEFAULT NULL,
    tarikh_akhir DATE DEFAULT NULL,
    sebab TEXT,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;