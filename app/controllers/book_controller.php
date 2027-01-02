
<!-- <?php

require_once __DIR__ . '/../core/connect.php';
require_once __DIR__ . '/../models/Book.php';

$bookModel = new Book($conn);

$error = '';

// Handle Add Book
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_book'])) {

    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $isbn = trim($_POST['isbn'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $initialCopies = (int)($_POST['initial_copies'] ?? 0);

    // Validate required fields
    if (
        $title === '' ||
        $author === '' ||
        $category === '' ||
        $initialCopies < 1
    ) {

        $error = "Please fill in all required fields correctly.";

    } else {

        $result = $bookModel->addBook(
            $title,
            $author,
            $isbn,
            $category,
            $initialCopies
        );

        if ($result) {

            header("Location: /LTN_Library_Management_System/app/views/staff/books/index.php?success=added");
            exit;

        } else {

            $error = "Failed to add book. Please check the database structure.";
        }
    }
}

// Display form
require_once __DIR__ . '/../views/staff/books/create_book.php'; -->
