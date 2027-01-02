
<?php
$pageTitle = 'Welcome to LTN Library';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <!-- Connect CSS -->
    <link rel="stylesheet" href="/LTN_Library_Management_System/public/assets/css/index.css">
</head>

<body>

    <!-- HEADER -->
    <header class="header">
        <div class="container header-content">

            <a href="index.php" class="brand">
                <div class="brand-icon">📖</div>

                <div class="brand-text">
                    <h2>LTN</h2>
                    <span>Library Management</span>
                </div>
            </a>

            <a href="index.php?url=auth/login" class="login-btn">
                Log in
            </a>

        </div>
    </header>


    <!-- MAIN -->
    <main class="container">

        <!-- HERO SECTION -->
        <section class="hero">

            <!-- LEFT -->
            <div class="hero-left">

                <p class="welcome-text">
                    <span></span>
                    WELCOME TO LTN LIBRARY
                </p>

                <h1>
                    Find your<br>
                    next great<br>
                    read.
                </h1>

                <p class="hero-description">
                    LTN Library helps readers discover books and keep
                    track of what they borrow. Explore the collection
                    and see what's ready to borrow.
                </p>

                <a href="index.php?url=auth/login" class="get-started-btn">
                    Get Started <span>→</span>
                    </a>

            </div>


            <!-- RIGHT: FEATURED BOOKS -->
            <div class="featured-section">

                <div class="featured-header">

                    <h2>Featured books</h2>

                    <div class="featured-icon">📚</div>

                </div>

                <div class="book-list">

                    <!-- BOOK 1 -->
                    <div class="book-item">

                        <div class="book-cover">
                            <img
                                src="/LTN_Library_Management_System/public/assets/images/books/book.png"
                                alt="The Midnight Library">
                        </div>

                        <h3>The Midnight Library</h3>
                        <p>Matt Haig</p>

                    </div>


                    <!-- BOOK 2 -->
                    <div class="book-item">

                        <div class="book-cover">
                            <img
                                src="/LTN_Library_Management_System/public/assets/images/books/book1.png"
                                alt="Atomic Habits">
                        </div>

                        <h3>Atomic Habits</h3>
                        <p>James Clear</p>

                    </div>


                    <!-- BOOK 3 -->
                    <div class="book-item">

                        <div class="book-cover">
                            <img
                                src="/LTN_Library_Management_System/public/assets/images/books/book2.png"
                                alt="Educated">
                        </div>

                        <h3>Educated</h3>
                        <p>Tara Westover</p>

                    </div>

                </div>

            </div>

        </section>


        <!-- LIBRARY SERVICES -->
        <section class="services-section">

            <h2>Library services</h2>

            <div class="services-list">

                <!-- SERVICE 1 -->
                <div class="service-card">

                    <div class="service-icon">▤</div>

                    <div class="service-content">

                        <h3>Browse the catalog</h3>

                        <p>
                            Search by title, author, ISBN, or category
                            and check which copies are available.
                        </p>

                    </div>

                </div>


                <!-- SERVICE 2 -->
                <div class="service-card">

                    <div class="service-icon">◷</div>

                    <div class="service-content">

                        <h3>Keep track of your books</h3>

                        <p>
                            See what you've borrowed, check due dates,
                            and review your borrowing history.
                        </p>

                    </div>

                </div>


                <!-- SERVICE 3 -->
                <div class="service-card">

                    <div class="service-icon">♙</div>

                    <div class="service-content">

                        <h3>Manage the library</h3>

                        <p>
                            Staff can manage books and members and
                            record borrowing and returns in one place.
                        </p>

                    </div>

                </div>

            </div>

        </section>

    </main>

</body>
</html>
