<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include data files
require_once '../data/guru.php';
require_once '../data/berita.php';
require_once '../data/galeri.php';

// Get statistics
$totalGuru = count(getAllStaff());
$totalBerita = count(getAllBerita());
$totalGaleri = count(getAllGaleri());
$categories = getCategories();

// Get latest data
$latestBerita = getLatestBerita(3);
$latestGaleri = array_slice(getAllGaleri(), 0, 3);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sekolah Republik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        :root {
            --primary: #e63946;
            --primary-dark: #c1121f;
            --secondary: #f1faee;
            --accent: #457b9d;
            --dark: #1d3557;
            --light: #f8f9fa;
            --gray: #6c757d;
            --gray-light: #e9ecef;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
        }
        
        .admin-container {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        .admin-sidebar {
            width: 250px;
            background-color: var(--dark);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: var(--transition);
        }
        
        .sidebar-header {
            padding: 1.5rem;
            background-color: var(--primary);
            text-align: center;
        }
        
        .sidebar-header h1 {
            font-size: 1.25rem;
            color: white;
            margin-bottom: 0.25rem;
        }
        
        .sidebar-header p {
            font-size: 0.8rem;
            opacity: 0.9;
        }
        
        .sidebar-nav {
            padding: 1.5rem 0;
        }
        
        .nav-section {
            margin-bottom: 1.5rem;
        }
        
        .nav-section h3 {
            padding: 0 1.5rem;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.7;
            margin-bottom: 0.5rem;
        }
        
        .nav-links {
            list-style: none;
        }
        
        .nav-links li {
            margin-bottom: 0.25rem;
        }
        
        .nav-links a {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: var(--transition);
        }
        
        .nav-links a:hover,
        .nav-links a.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .nav-links a i {
            margin-right: 0.75rem;
            width: 20px;
            text-align: center;
        }
        
        .user-info {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }
        
        .user-info p {
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }
        
        .logout-btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: var(--primary);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        
        .logout-btn:hover {
            background-color: var(--primary-dark);
        }
        
        /* Main Content */
        .admin-main {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
        }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--gray-light);
        }
        
        .admin-header h2 {
            color: var(--dark);
        }
        
        .welcome-message {
            color: var(--gray);
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            transition: var(--transition);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            background-color: var(--secondary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
            font-size: 1.5rem;
        }
        
        .stat-info h3 {
            font-size: 0.9rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: 600;
            color: var(--dark);
        }
        
        .stat-change {
            font-size: 0.8rem;
            margin-top: 0.25rem;
        }
        
        .positive {
            color: #28a745;
        }
        
        /* Recent Activity */
        .recent-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .recent-card {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        
        .recent-header {
            padding: 1.25rem 1.5rem;
            background-color: var(--dark);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .recent-header h3 {
            color: white;
            margin: 0;
        }
        
        .view-all {
            color: white;
            text-decoration: none;
            font-size: 0.85rem;
            opacity: 0.8;
            transition: var(--transition);
        }
        
        .view-all:hover {
            opacity: 1;
        }
        
        .recent-list {
            padding: 1.5rem;
        }
        
        .recent-item {
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-light);
            display: flex;
            align-items: center;
        }
        
        .recent-item:last-child {
            border-bottom: none;
        }
        
        .recent-icon {
            width: 40px;
            height: 40px;
            background-color: var(--secondary);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1rem;
        }
        
        .recent-content h4 {
            font-size: 0.95rem;
            margin-bottom: 0.25rem;
        }
        
        .recent-content p {
            font-size: 0.85rem;
            color: var(--gray);
        }
        
        /* Quick Actions */
        .quick-actions {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 1.5rem;
        }
        
        .quick-actions h3 {
            margin-bottom: 1.5rem;
            color: var(--dark);
        }
        
        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }
        
        .action-btn {
            padding: 1rem;
            background-color: var(--secondary);
            border: 2px solid var(--gray-light);
            border-radius: 8px;
            text-decoration: none;
            color: var(--dark);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            transition: var(--transition);
        }
        
        .action-btn:hover {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateY(-2px);
        }
        
        .action-icon {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .admin-sidebar {
                width: 200px;
            }
            
            .admin-main {
                margin-left: 200px;
            }
        }
        
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            
            .admin-sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .admin-main {
                margin-left: 0;
            }
            
            .recent-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .admin-main {
                padding: 1rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div class="sidebar-header">
                <h1>Admin Panel</h1>
                <p>Sekolah Republik</p>
            </div>
            
            <nav class="sidebar-nav">
                <div class="nav-section">
                    <h3>Menu Utama</h3>
                    <ul class="nav-links">
                        <li><a href="dashboard.php" class="active">🏠 Dashboard</a></li>
                        <li><a href="guru.php">👨‍🏫 Kelola Guru</a></li>
                        <li><a href="berita.php">📰 Kelola Berita</a></li>
                        <li><a href="galeri.php">🖼️ Kelola Galeri</a></li>
                    </ul>
                </div>
                
                <div class="nav-section">
                    <h3>Website</h3>
                    <ul class="nav-links">
                        <li><a href="../index.php" target="_blank">🌐 Lihat Website</a></li>
                        <li><a href="../galeri.php" target="_blank">📷 Galeri</a></li>
                        <li><a href="../berita.php" target="_blank">📝 Berita</a></li>
                    </ul>
                </div>
            </nav>
            
            <div class="user-info">
                <p><strong>Admin:</strong> <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
                <p><small>Login: <?php echo date('d M Y H:i', $_SESSION['admin_login_time']); ?></small></p>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h2>Dashboard Admin</h2>
                    <p class="welcome-message">Selamat datang, <?php echo htmlspecialchars($_SESSION['admin_username']); ?>!</p>
                </div>
                <div class="current-time">
                    <?php echo date('l, d F Y H:i:s'); ?>
                </div>
            </header>
            
            <!-- Stats Overview -->
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">👨‍🏫</div>
                    <div class="stat-info">
                        <h3>Total Guru & Staff</h3>
                        <div class="stat-number"><?php echo $totalGuru; ?></div>
                        <div class="stat-change positive">+2 bulan ini</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📰</div>
                    <div class="stat-info">
                        <h3>Total Berita</h3>
                        <div class="stat-number"><?php echo $totalBerita; ?></div>
                        <div class="stat-change positive">+3 bulan ini</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🖼️</div>
                    <div class="stat-info">
                        <h3>Total Gambar Galeri</h3>
                        <div class="stat-number"><?php echo $totalGaleri; ?></div>
                        <div class="stat-change positive">+4 bulan ini</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">📊</div>
                    <div class="stat-info">
                        <h3>Kategori Berita</h3>
                        <div class="stat-number"><?php echo count($categories); ?></div>
                        <div class="stat-change">Aktif semua</div>
                    </div>
                </div>
            </section>
            
            <!-- Recent Activity -->
            <section class="recent-grid">
                <div class="recent-card">
                    <div class="recent-header">
                        <h3>Berita Terbaru</h3>
                        <a href="berita.php" class="view-all">Lihat Semua →</a>
                    </div>
                    <div class="recent-list">
                        <?php foreach($latestBerita as $berita): ?>
                        <div class="recent-item">
                            <div class="recent-icon">📰</div>
                            <div class="recent-content">
                                <h4><?php echo htmlspecialchars($berita['judul']); ?></h4>
                                <p><?php echo date('d M Y', strtotime($berita['tanggal'])); ?> • Oleh: <?php echo $berita['penulis']; ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="recent-card">
                    <div class="recent-header">
                        <h3>Galeri Terbaru</h3>
                        <a href="galeri.php" class="view-all">Lihat Semua →</a>
                    </div>
                    <div class="recent-list">
                        <?php foreach($latestGaleri as $item): ?>
                        <div class="recent-item">
                            <div class="recent-icon">🖼️</div>
                            <div class="recent-content">
                                <h4><?php echo htmlspecialchars($item['judul']); ?></h4>
                                <p><?php echo date('d M Y', strtotime($item['tanggal'])); ?> • Kategori: <?php echo $item['kategori']; ?></p>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
            
            <!-- Quick Actions -->
            <section class="quick-actions">
                <h3>Aksi Cepat</h3>
                <div class="action-buttons">
                    <a href="guru.php?action=tambah" class="action-btn">
                        <span class="action-icon">➕</span>
                        <span>Tambah Guru Baru</span>
                    </a>
                    
                    <a href="berita.php?action=tambah" class="action-btn">
                        <span class="action-icon">📝</span>
                        <span>Tulis Berita Baru</span>
                    </a>
                    
                    <a href="galeri.php?action=tambah" class="action-btn">
                        <span class="action-icon">📷</span>
                        <span>Upload Gambar Baru</span>
                    </a>
                    
                    <a href="../index.php" target="_blank" class="action-btn">
                        <span class="action-icon">👁️</span>
                        <span>Preview Website</span>
                    </a>
                </div>
            </section>
        </main>
    </div>
    
    <script>
        // Update time every second
        function updateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            const timeString = now.toLocaleDateString('id-ID', options);
            document.querySelector('.current-time').textContent = timeString;
        }
        
        // Initial call
        updateTime();
        
        // Update every second
        setInterval(updateTime, 1000);
    </script>
</body>
</html>