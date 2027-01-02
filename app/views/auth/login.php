<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - LTN Library</title>
    <link rel="stylesheet" href="/LTN_Library_Management_System/public/assets/css/login.css">
</head>
<body>
    <main class="login-card">
        <header class="login-header">
            <div class="brand">
                <strong>LTN</strong>
                <span>Library Management</span>
            </div>
            <a class="back-link" href="index.php?url=home/index"> &larr;&nbsp; Back to library</a>
        </header>

        <h1>Welcome back</h1>
        <p class="subtitle">Sign in to your library workspace.</p>

        <?php if (!empty($error)): ?>
            <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="post" action="index.php?url=auth/login">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required autofocus
                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">

            <label for="password">Password *</label>
            <div class="password-field">
                <input type="password" id="password" name="password" required>
                <button type="button" id="toggle" aria-label="Show password" aria-pressed="false">
                    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                </button>
            </div>

            <button type="submit" class="login-button">Login</button>
        </form>
    </main>

    <script>
        const toggle = document.getElementById('toggle');
        const password = document.getElementById('password');
        toggle.addEventListener('click', () => {
            const show = password.type === 'password';
            password.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show);
            toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    </script>
</body>
</html>