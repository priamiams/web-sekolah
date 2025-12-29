<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set default page title if not set
if (!isset($pageTitle)) {
    $pageTitle = "";
}

// Determine active page
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo !empty($pageTitle) ? $pageTitle . ' - ' : ''; ?>Sekolah Republik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
</head>
<body>
    <!-- Header -->
    <header class="site-header">
        <div class="header-container">
            <div class="logo">
                <div class="logo-img">SR</div>
                <div class="logo-text">
                    <h1>Sekolah Republik</h1>
                    <p>Generasi Cerdas & Berkarakter</p>
                </div>
            </div>
            
            <button class="menu-toggle" aria-label="Toggle menu">☰</button>
            
            <nav class="main-nav">
                <ul>
                    <li><a href="index.php" <?php echo $currentPage == 'index.php' ? 'class="active"' : ''; ?>>Beranda</a></li>
                    <li><a href="profil.php" <?php echo $currentPage == 'profil.php' ? 'class="active"' : ''; ?>>Profil</a></li>
                    <li><a href="akademik.php" <?php echo $currentPage == 'akademik.php' ? 'class="active"' : ''; ?>>Akademik</a></li>
                    <li><a href="guru-staff.php" <?php echo $currentPage == 'guru-staff.php' ? 'class="active"' : ''; ?>>Guru & Staff</a></li>
                    <li><a href="berita.php" <?php echo $currentPage == 'berita.php' ? 'class="active"' : ''; ?>>Berita</a></li>
                    <li><a href="galeri.php" <?php echo $currentPage == 'galeri.php' ? 'class="active"' : ''; ?>>Galeri</a></li>
                    <li><a href="kontak.php" <?php echo $currentPage == 'kontak.php' ? 'class="active"' : ''; ?>>Kontak</a></li>
                    
                    <?php 
                    // Check if admin is logged in
                    $isAdminLoggedIn = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
                    ?>
                    
                    <!-- Admin Link (only shown when admin is logged in) -->
                    <?php if($isAdminLoggedIn): ?>
                    <li class="admin-nav-item">
                        <a href="admin/dashboard.php" class="admin-link">
                            <span class="admin-icon">⚙️</span> Admin Panel
                        </a>
                    </li>
                    <?php else: ?>
                    <!-- Optional: Show login link for non-admin users -->
                    <li class="login-nav-item">
                        <a href="admin/login.php" class="login-link">
                            <span class="login-icon">🔑</span> Login Admin
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>