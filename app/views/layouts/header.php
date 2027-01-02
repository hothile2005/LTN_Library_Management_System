
<?php

// ========================================
// 1. GET USER INFORMATION FROM SESSION
// ========================================

$userRole = $_SESSION['role'] ?? 'Member';
$userName = $_SESSION['full_name'] ?? 'User';

// Normalize role
$userRole = ucfirst(strtolower(trim($userRole)));

// Check user role
$isStaff = ($userRole === 'Staff');

// ========================================
// 2. SET INFORMATION BASED ON ROLE
// ========================================

if ($isStaff) {
    $portalName = 'Staff Portal';
    $userPosition = 'Library Staff';
} else {
    $portalName = 'Member Portal';
    $userPosition = 'Library Member';
}

// ========================================
// 3. GET USER INITIALS
// ========================================

$initials = '';

$nameParts = preg_split('/\s+/', trim($userName));

foreach ($nameParts as $part) {
    if ($part !== '') {
        $initials .= strtoupper(substr($part, 0, 1));
    }
}

// Limit initials to 2 characters
$initials = substr($initials, 0, 2);

// ========================================
// 4. PAGE TITLE
// ========================================

$pageTitle = $pageTitle ?? 'Dashboard';

?>

<header class="top-header">

    <!-- Breadcrumb -->
    <div class="breadcrumb">

        <span>
            <?= htmlspecialchars($portalName) ?>
        </span>

        <span class="breadcrumb-arrow">›</span>

        <strong>
            <?= htmlspecialchars($pageTitle) ?>
        </strong>

    </div>


    <!-- User Profile -->
    <div class="user-profile">

        <button
            type="button"
            class="profile-button"
            id="profileButton"
            aria-expanded="false"
            aria-controls="profileDropdown"
        >

            <!-- Avatar -->
            <div class="user-avatar">
                <?= htmlspecialchars($initials) ?>
            </div>

            <!-- User Information -->
            <div class="user-info">

                <span class="user-name">
                    <?= htmlspecialchars($userName) ?>
                </span>

                <span class="user-position">
                    <?= htmlspecialchars($userPosition) ?>
                </span>

            </div>

            <!-- Dropdown Arrow -->
            <span class="dropdown-arrow" id="dropdownArrow">
                ⌄
            </span>

        </button>


        <!-- Dropdown Menu -->
        <div class="profile-dropdown" id="profileDropdown">

            <a href="index.php?url=auth/logout" class="logout-link">

                <span>↪</span>

                <span>Logout</span>

            </a>

        </div>

    </div>
<link rel="stylesheet"
      href="/LTN_Library_Management_System/public/assets/css/header.css">
<script src="/LTN_Library_Management_System/public/assets/js/header.js"></script>
</header>



<!-- <link rel="stylesheet"
      href="/LTN_Library_Management_System/public/assets/css/header.css">
<script src="/LTN_Library_Management_System/public/assets/js/header.js"></script> -->