
<?php

class Book
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Add new book and create book copies
    public function addBook($title, $author, $isbn, $category, $initialCopies)
    {
        // Start transaction
        mysqli_begin_transaction($this->conn);

        try {

            // 1. Insert book information
            $sql = "INSERT INTO book
                    (title, author, isbn, category)
                    VALUES (?, ?, ?, ?)";

            $stmt = mysqli_prepare($this->conn, $sql);

            if (!$stmt) {
                throw new Exception(mysqli_error($this->conn));
            }

            mysqli_stmt_bind_param(
                $stmt,
                "ssss",
                $title,
                $author,
                $isbn,
                $category
            );

            if (!mysqli_stmt_execute($stmt)) {
                throw new Exception(mysqli_stmt_error($stmt));
            }

            // Get newly created book ID
            $bookId = mysqli_insert_id($this->conn);

            mysqli_stmt_close($stmt);


            // 2. Create initial book copies
            $sqlCopy = "INSERT INTO book_copy
                        (book_id, status)
                        VALUES (?, 'Available')";

            $stmtCopy = mysqli_prepare($this->conn, $sqlCopy);

            if (!$stmtCopy) {
                throw new Exception(mysqli_error($this->conn));
            }

            for ($i = 0; $i < $initialCopies; $i++) {

                mysqli_stmt_bind_param(
                    $stmtCopy,
                    "i",
                    $bookId
                );

                if (!mysqli_stmt_execute($stmtCopy)) {
                    throw new Exception(mysqli_stmt_error($stmtCopy));
                }
            }

            mysqli_stmt_close($stmtCopy);


            // 3. Save all changes
            mysqli_commit($this->conn);

            return true;

        } catch (Exception $e) {

            mysqli_rollback($this->conn);

            error_log("Add Book Error: " . $e->getMessage());

            return false;
        }
    }
}
