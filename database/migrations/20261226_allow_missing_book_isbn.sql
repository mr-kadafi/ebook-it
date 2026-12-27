ALTER TABLE buku
    MODIFY COLUMN isbn VARCHAR(30)
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci
    NULL DEFAULT NULL;

UPDATE buku
SET isbn = NULL
WHERE TRIM(isbn) IN ('', '-');
