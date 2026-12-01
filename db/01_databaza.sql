-- =====================================================================
-- DominuBank – databaza e trajnimit (Pjesa B, hapi 1)
-- Ekzekutohet si root i MySQL:   sudo mysql < db/01_databaza.sql
-- Studentët i shkruajnë këto komanda me dorë gjatë orës.
-- Ky skedar shërben vetëm për ata që ngelen pas ose duan të rinisin nga e para.
-- =====================================================================

DROP DATABASE IF EXISTS dominusoft_bank;
CREATE DATABASE dominusoft_bank;
USE dominusoft_bank;

-- Përdoruesi i aplikacionit.
-- KUJDES: në versionin v1 i japim ALL PRIVILEGES (si në mësim).
-- Në v2 ia kufizojmë (shih 02_privilegjet.sql).
DROP USER IF EXISTS 'bankuser'@'localhost';
CREATE USER 'bankuser'@'localhost' IDENTIFIED BY 'bankpass';
GRANT ALL PRIVILEGES ON dominusoft_bank.* TO 'bankuser'@'localhost';

-- Tabela e përdoruesve.
-- KUJDES: fjalëkalimet ruhen si tekst i thjeshtë. Kjo është me qëllim (v1).
-- Në v3 kolona zgjerohet dhe fjalëkalimet kthehen në hash (03_v3_hash.sql).
CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(50),
    role     VARCHAR(20)
);

INSERT INTO users (username, password, role) VALUES
    ('admin',   'admin123',   'admin'),
    ('student', 'student123', 'user'),
    ('test',    'test',       'user'),
    ('bledi',   'idelb',      'user'),
    ('mario',   'qwerty',     'admin'),
    ('altea',   'Alban!a123', 'student'),
    ('mario',   'HACK',       'student');
