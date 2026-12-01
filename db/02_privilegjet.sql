-- =====================================================================
-- DominuBank – privilegjet minimale (Pjesa B, para v2)
-- Ekzekutohet si root i MySQL:   sudo mysql < db/02_privilegjet.sql
--
-- Aplikacioni duhet vetëm të lexojë dhe të përditësojë përdoruesit.
-- Nuk i duhet të fshijë tabela, të krijojë databaza apo të shohë databaza të tjera.
-- Nëse dikush gjen një dobësi në aplikacion, merr vetëm këto të drejta.
-- =====================================================================

REVOKE ALL PRIVILEGES ON dominusoft_bank.* FROM 'bankuser'@'localhost';
GRANT SELECT, INSERT, UPDATE ON dominusoft_bank.users TO 'bankuser'@'localhost';

-- Kontrollo:
SHOW GRANTS FOR 'bankuser'@'localhost';
