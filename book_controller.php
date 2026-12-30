
public function edit($id) {
    // Lấy thông tin sách từ Model
    $book = $this->bookModel->getBookById($id);

    if (!$book) {
        die("Book not found!");
    }

    require_once __DIR__ . '/../views/books/edit.php';
}

public function update() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = $_POST['id'];

        $data = [
            'title'       => trim($_POST['title']),
            'author'      => trim($_POST['author']),
            'isbn'        => trim($_POST['isbn']),
            'category'    => trim($_POST['category']),
            'description' => trim($_POST['description'])
        ];

        $this->bookModel->updateBook($id, $data);

        header("Location: index.php?controller=book&action=index");
        exit;
    }
}
