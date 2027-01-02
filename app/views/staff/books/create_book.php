
<?php
$pageTitle = 'Add New Book';
?>

<link rel="stylesheet"
      href="/LTN_Library_Management_System/public/assets/css/staff/books/create.css">

<div class="add-book-overlay" id="addBookModal">

    <div class="add-book-modal">

        <div class="add-book-header">
            <h2>Add New Book</h2>

            <a href="index.php" class="close-btn">&times;</a>
        </div>

        <form action="" method="POST" class="add-book-form">

            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="title">Title <span>*</span></label>
                <input type="text"
                       id="title"
                       name="title"
                       required>
            </div>

            <div class="form-group">
                <label for="author">Author <span>*</span></label>
                <input type="text"
                       id="author"
                       name="author"
                       required>
            </div>

            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text"
                       id="isbn"
                       name="isbn">
            </div>

            <div class="form-group">
                <label for="category">Category <span>*</span></label>
                <input type="text"
                       id="category"
                       name="category"
                       required>
            </div>

            <!-- <div class="form-group">
                <label for="description">Book Description</label>
                <textarea id="description"
                          name="description"
                          rows="4"></textarea>
            </div> -->

            <div class="form-group">
                <label for="initial_copies">
                    Initial Copies <span>*</span>
                </label>

                <input type="number"
                       id="initial_copies"
                       name="initial_copies"
                       min="1"
                       required>
            </div>

            <div class="form-actions">

                <a href="index.php" class="btn-cancel">
                    Cancel
                </a>

                <button type="submit"
                        name="save_book"
                        class="btn-save">
                    Save Book
                </button>

            </div>

        </form>

    </div>

</div>
