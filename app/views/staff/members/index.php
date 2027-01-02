<?php
$formAction = $_SERVER['PHP_SELF'];
?>

<link rel="stylesheet" href="/LTN_Library_Management_System/public/assets/css/staff/register.css">

<div class="member-modal-backdrop" id="memberModal">

    <section class="member-modal">

        <!-- Tiêu đề -->
        <header class="member-modal__header">
            <h1>Register New Member</h1>

            <button class="member-modal__close" type="button" id="closeModal">
                &times;
            </button>
        </header>

        <!-- Form đăng ký -->
        <form class="member-form" action="<?php echo htmlspecialchars($formAction); ?>" method="post">

            <!-- Họ tên -->
            <div class="member-form__field">
                <label for="fullName">Full Name *</label>
                <input type="text" id="fullName" name="full_name" required>
            </div>

            <!-- Email -->
            <div class="member-form__field">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required>
            </div>

            <!-- Số điện thoại -->
            <div class="member-form__field">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone">
            </div>

            <!-- Mật khẩu -->
            <div class="member-form__field">
                <label for="password">Initial Password *</label>

                <div class="member-form__password">
                    <input type="password" id="password" name="password" required>

                    <button type="button" id="togglePassword">
                        <svg viewBox="0 0 24 24">
                            <path d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"></path>
                            <circle cx="12" cy="12" r="2.5"></circle>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Nút chức năng -->
            <footer class="member-form__actions">

                <button class="member-button member-button--cancel" type="button" id="cancelButton">
                    Cancel
                </button>

                <button class="member-button member-button--submit" type="submit">
                    Register Member
                </button>

            </footer>

        </form>

    </section>
</div>

<script>
// Đóng form
const modal = document.getElementById('memberModal');

document.getElementById('closeModal').onclick = function () {
    modal.style.display = 'none';
};

document.getElementById('cancelButton').onclick = function () {
    modal.style.display = 'none';
};

// Hiện hoặc ẩn mật khẩu
document.getElementById('togglePassword').onclick = function () {

    const password = document.getElementById('password');

    if (password.type === 'password') {
        password.type = 'text';
    } else {
        password.type = 'password';
    }

};
</script>
