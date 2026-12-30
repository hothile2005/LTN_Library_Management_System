-- LIBRARY MANAGEMENT SYSTEM - aligned with supplied ERD
-- MySQL 8.0+
-- ERD tables: users, borrow, borrow_bookcopy, book_copy, book

DROP DATABASE IF EXISTS library_management;
CREATE DATABASE library_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE library_management;

-- 1. USERS
CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. BOOK
CREATE TABLE book (
    book_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    isbn VARCHAR(20),
    category VARCHAR(100),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. BOOK_COPY
CREATE TABLE book_copy (
    book_copy_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    book_id INT UNSIGNED NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Available',
    removal_reason VARCHAR(255) DEFAULT NULL,
    removed_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_book_copy_book FOREIGN KEY (book_id)
        REFERENCES book(book_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 4. BORROW
CREATE TABLE `borrow` (
    borrow_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    borrow_date DATE NOT NULL,
    CONSTRAINT fk_borrow_user FOREIGN KEY (user_id)
        REFERENCES users(user_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. BORROW_BOOKCOPY
CREATE TABLE borrow_bookcopy (
    detail_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    borrow_id INT UNSIGNED NOT NULL,
    book_copy_id INT UNSIGNED NOT NULL,
    due_date DATE NOT NULL,
    return_date DATE DEFAULT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Borrowed',
    CONSTRAINT fk_borrow_bookcopy_borrow FOREIGN KEY (borrow_id)
        REFERENCES `borrow`(borrow_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_borrow_bookcopy_copy FOREIGN KEY (book_copy_id)
        REFERENCES book_copy(book_copy_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 6. USERS DATA: 1 Staff + 9 Members
-- Replace placeholder password strings with password_hash() values for login.
INSERT INTO users (user_id, full_name, email, phone, password, role, created_at) VALUES
(1,'Jamie Morgan','jamie.morgan@ltn.example',NULL,'REPLACE_WITH_PASSWORD_HASH','Staff','2026-12-01 09:00:00'),
(2,'Alex Rivera','alex@ltn.example','202-555-0146','REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 09:00:00'),
(3,'Priya Shah','priya@ltn.example','202-555-0178','REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 09:10:00'),
(4,'Noah Bennett','noah@ltn.example','202-555-0135','REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 09:20:00'),
(5,'Maya Chen','maya@ltn.example',NULL,'REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 09:30:00'),
(6,'Elena Morales','elena.morales@ltn.example','202-555-0112','REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 09:40:00'),
(7,'Marcus Reed','marcus.reed@ltn.example','202-555-0124','REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 09:50:00'),
(8,'Amina Hassan','amina.hassan@ltn.example','202-555-0157','REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 10:00:00'),
(9,'Daniel Park','daniel.park@ltn.example','202-555-0163','REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 10:10:00'),
(10,'Sofia Nguyen','sofia.nguyen@ltn.example','202-555-0191','REPLACE_WITH_PASSWORD_HASH','Member','2026-12-01 10:20:00');

-- 7. BOOK DATA
INSERT INTO book (book_id,title,author,isbn,category,created_at) VALUES
(1,'The Midnight Library','Matt Haig','9780525559474','Literary Fiction','2026-12-01 10:00:00'),
(2,'Atomic Habits','James Clear','9780735211292','Self-Development','2026-12-01 10:05:00'),
(3,'The Creative Act','Rick Rubin','9780593652886','Arts & Creativity','2026-12-01 10:10:00'),
(4,'Educated','Tara Westover','9780399590504','Biography','2026-12-01 10:15:00'),
(5,'The Hidden Life of Trees','Peter Wohlleben','9781771642484','Nature','2026-12-01 10:20:00'),
(6,'Pachinko','Min Jin Lee','9781455563937','Historical Fiction','2026-12-01 10:25:00'),
(7,'The Design of Everyday Things','Don Norman','9780465050659','Design','2026-12-01 10:30:00'),
(8,'A Brief History of Time','Stephen Hawking','9780553380163','Science','2026-12-01 10:35:00'),
(9,'Little Fires Everywhere','Celeste Ng','9780735224292','Literary Fiction','2026-12-01 10:40:00'),
(10,'The Anthropocene Reviewed','John Green','9780525555216','Essays','2026-12-01 10:45:00');

-- 8. CREATE 128 PHYSICAL COPIES. Copy IDs are sequential by book:
-- Book 1: 1-18; Book 2: 19-34; Book 3: 35-48; Book 4: 49-60;
-- Book 5: 61-71; Book 6: 72-84; Book 7: 85-98; Book 8: 99-111;
-- Book 9: 112-125; Book 10: 126-128.
INSERT INTO book_copy (book_id,status,created_at)
WITH RECURSIVE seq(n) AS (
    SELECT 1 UNION ALL SELECT n+1 FROM seq WHERE n < 18
),
book_totals(book_id,total_copies) AS (
    SELECT 1,18 UNION ALL SELECT 2,16 UNION ALL SELECT 3,14
    UNION ALL SELECT 4,12 UNION ALL SELECT 5,11 UNION ALL SELECT 6,13
    UNION ALL SELECT 7,14 UNION ALL SELECT 8,13 UNION ALL SELECT 9,14
    UNION ALL SELECT 10,3
)
SELECT bt.book_id,'Available','2026-12-01 11:00:00'
FROM book_totals bt JOIN seq ON seq.n <= bt.total_copies
ORDER BY bt.book_id,seq.n;

-- 9. BORROW TRANSACTIONS
INSERT INTO `borrow` (borrow_id,user_id,borrow_date) VALUES
(1,2,'2026-12-22'),(2,3,'2026-12-21'),(3,4,'2026-12-20'),
(4,5,'2026-12-19'),(5,2,'2026-12-18'),(6,3,'2026-12-17'),
(7,4,'2026-12-16'),(8,5,'2026-12-15'),(9,2,'2026-12-22'),
(10,3,'2026-12-21'),(11,4,'2026-12-20'),(12,5,'2026-12-19'),
(13,2,'2026-12-18'),(14,6,'2026-12-20'),(15,7,'2026-12-22'),
(16,8,'2026-12-21'),(17,2,'2026-12-22'),(18,9,'2026-12-20'),
(19,10,'2026-12-21'),(20,6,'2026-12-19'),(21,2,'2026-12-18'),
(22,3,'2026-12-22'),(23,4,'2026-12-21'),(24,5,'2026-12-20'),
(25,2,'2026-11-26');

-- 10. BORROW DETAILS: 24 active and 1 returned detail
INSERT INTO borrow_bookcopy
(detail_id,borrow_id,book_copy_id,due_date,return_date,status) VALUES
(1,1,1,'2026-12-29',NULL,'Borrowed'),
(2,2,2,'2026-12-28',NULL,'Borrowed'),
(3,3,3,'2026-12-27',NULL,'Borrowed'),
(4,4,4,'2026-12-26',NULL,'Borrowed'),
(5,5,19,'2026-12-31',NULL,'Borrowed'),
(6,6,20,'2027-01-01',NULL,'Borrowed'),
(7,7,21,'2026-12-30',NULL,'Borrowed'),
(8,8,22,'2026-12-29',NULL,'Borrowed'),
(9,9,35,'2027-01-05',NULL,'Borrowed'),
(10,10,36,'2027-01-04',NULL,'Borrowed'),
(11,11,49,'2027-01-03',NULL,'Borrowed'),
(12,12,50,'2027-01-02',NULL,'Borrowed'),
(13,13,51,'2027-01-01',NULL,'Borrowed'),
(14,14,61,'2027-01-03',NULL,'Borrowed'),
(15,15,72,'2027-01-05',NULL,'Borrowed'),
(16,16,73,'2027-01-04',NULL,'Borrowed'),
(17,17,85,'2027-01-05',NULL,'Borrowed'),
(18,18,86,'2027-01-03',NULL,'Borrowed'),
(19,19,99,'2027-01-04',NULL,'Borrowed'),
(20,20,100,'2027-01-02',NULL,'Borrowed'),
(21,21,112,'2027-01-01',NULL,'Borrowed'),
(22,22,126,'2027-01-05',NULL,'Borrowed'),
(23,23,127,'2027-01-04',NULL,'Borrowed'),
(24,24,128,'2027-01-03',NULL,'Borrowed'),
(25,25,7,'2026-12-10','2026-12-07','Returned');

-- Keep BOOK_COPY.status consistent with active borrowing details
UPDATE book_copy SET status='Borrowed'
WHERE book_copy_id IN
(1,2,3,4,19,20,21,22,35,36,49,50,51,61,72,73,85,86,99,100,112,126,127,128);

-- 11. CHECK DATA
SELECT * FROM users;
SELECT * FROM book;
SELECT * FROM book_copy;
SELECT * FROM `borrow`;
SELECT * FROM borrow_bookcopy;

-- 12. DASHBOARD STATISTICS
SELECT COUNT(*) AS total_books FROM book;
SELECT COUNT(*) AS total_copies FROM book_copy;
SELECT COUNT(*) AS borrowed_copies FROM book_copy WHERE status='Borrowed';
SELECT COUNT(*) AS available_copies FROM book_copy WHERE status='Available';
SELECT COUNT(*) AS total_members FROM users WHERE role='Member';
SELECT COUNT(*) AS active_borrow_details FROM borrow_bookcopy WHERE status='Borrowed';

-- 13. ACTIVE BORROWING LIST
SELECT br.borrow_id,u.user_id,u.full_name AS member_name,
       b.book_id,b.title,bc.book_copy_id,br.borrow_date,bb.due_date,bb.status
FROM borrow_bookcopy bb
JOIN `borrow` br ON bb.borrow_id=br.borrow_id
JOIN users u ON br.user_id=u.user_id
JOIN book_copy bc ON bb.book_copy_id=bc.book_copy_id
JOIN book b ON bc.book_id=b.book_id
WHERE bb.status='Borrowed'
ORDER BY bb.due_date ASC;

-- 14. BORROWING HISTORY
SELECT br.borrow_id,u.full_name AS member_name,b.title,bc.book_copy_id,
       br.borrow_date,bb.due_date,bb.return_date,bb.status
FROM borrow_bookcopy bb
JOIN `borrow` br ON bb.borrow_id=br.borrow_id
JOIN users u ON br.user_id=u.user_id
JOIN book_copy bc ON bb.book_copy_id=bc.book_copy_id
JOIN book b ON bc.book_id=b.book_id
ORDER BY br.borrow_date DESC,bb.detail_id DESC;
-- Không cho trùng email và ISBN
ALTER TABLE users ADD UNIQUE (email);
ALTER TABLE book ADD UNIQUE (isbn);
UPDATE users SET email = 'staff@ltn.example', password = 'staff123' WHERE user_id = 1;
UPDATE users SET password = 'member123' WHERE user_id BETWEEN 2 AND 10;