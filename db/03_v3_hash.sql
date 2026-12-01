-- =====================================================================
-- DominuBank – përgatitja për v3 (Pjesa B)
-- Ekzekutohet si root i MySQL:   sudo mysql < db/03_v3_hash.sql
--
-- 1. Një hash bcrypt ka 60 karaktere; VARCHAR(50) nuk mjafton.
--    255 lë vend edhe për algoritme të ardhshme (argon2).
-- 2. Emri i përdoruesit duhet të jetë unik (kujto dy herë 'mario').
--
-- Pas këtij skedari, fjalëkalimet kthehen në hash me:
--    php db/hash_passwords.php
-- =====================================================================

USE dominusoft_bank;

ALTER TABLE users MODIFY password VARCHAR(255) NOT NULL;

-- Hiq dublikatat e emrit të përdoruesit (mban rreshtin me id më të vogël)
DELETE u1 FROM users u1
JOIN users u2 ON u1.username = u2.username AND u1.id > u2.id;

ALTER TABLE users ADD UNIQUE (username);

SELECT id, username, role FROM users;
