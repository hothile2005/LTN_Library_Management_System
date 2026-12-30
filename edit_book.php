
<?php
// Dữ liệu sách được truyền từ Controller
$book = $book ?? [];

function escape($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<link rel="stylesheet" href="/LTN_Library_Management_System/public/assets/css/staff/book_form.css">

<div class="edit-book-overlay">
    <div class="edit-book-modal">

        <div class="modal-header">
            <h2>Edit Book Information</h2>

            <a href="index.php?controller=book&action=index"
                class="close-btn">&times;</a>
        </div>

        <form method="POST" action="">
            <input type="hidden" name="id"
                    value="<?= escape($book['id'] ?? '') ?>">

            <div class="form-body">

                <div class="form-group">
                    <label>Title <span>*</span></label>
                    <input type="text" name="title"
                        value="<?= escape($book['title'] ?? '') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Author <span>*</span></label>
                    <input type="text" name="author"
                        value="<?= escape($book['author'] ?? '') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>ISBN</label>
                    <input type="text" name="isbn"
                        value="<?= escape($book['isbn'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Category <span>*</span></label>
                    <input type="text" name="category"
                        value="<?= escape($book['category'] ?? '') ?>"
                        required>
                </div>

                <div class="form-group">
                    <label>Book Description</label>
                    <textarea name="description" rows="4"><?= escape($book['description'] ?? '') ?></textarea>
                </div>

            </div>

            <div class="form-footer">
                <a href="index.php?controller=book&action=index"
                    class="btn-cancel">
                    Cancel
                </a>

                <button type="submit" name="update_book"
                        class="btn-save">
                    Save Book
                </button>
            </div>

        </form>
    </div>
</div>
