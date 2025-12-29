<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include guru data
require_once '../data/guru.php';

// Handle form actions
$message = '';
$messageType = '';

// Get all staff data
$allGuru = getAllStaff();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'tambah') {
        // Add new guru
        $newGuru = [
            'nama' => $_POST['nama'] ?? '',
            'jabatan' => $_POST['jabatan'] ?? '',
            'bidang' => $_POST['bidang'] ?? '',
            'pendidikan' => $_POST['pendidikan'] ?? '',
            'kategori' => $_POST['kategori'] ?? 'guru'
        ];
        
        // Add to data array
        global $guruData;
        $guruData[$newGuru['kategori']][] = $newGuru;
        
        $message = 'Guru/Staff berhasil ditambahkan!';
        $messageType = 'success';
    } elseif ($action === 'hapus') {
        // Delete guru
        $id = $_POST['id'] ?? '';
        list($category, $index) = explode('-', $id);
        
        global $guruData;
        if (isset($guruData[$category][$index])) {
            unset($guruData[$category][$index]);
            $guruData[$category] = array_values($guruData[$category]);
            
            $message = 'Guru/Staff berhasil dihapus!';
            $messageType = 'success';
        } else {
            $message = 'Guru/Staff tidak ditemukan!';
            $messageType = 'error';
        }
    }
}

// Get action from URL
$urlAction = $_GET['action'] ?? '';
$editId = $_GET['edit'] ?? '';
$editItem = null;

// Find guru to edit
if ($editId) {
    list($category, $index) = explode('-', $editId);
    global $guruData;
    
    if (isset($guruData[$category][$index])) {
        $editItem = $guruData[$category][$index];
        $editItem['category'] = $category;
        $editItem['index'] = $index;
    }
}

// Categories for dropdown
$kategoriOptions = [
    'kepala_sekolah' => 'Kepala Sekolah',
    'wakil_kepala' => 'Wakil Kepala',
    'guru' => 'Guru',
    'staff' => 'Staff'
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Guru - Admin Sekolah Republik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Reuse styles from berita.php */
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
        
        .user-info {
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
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
            font-size: 1.75rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 1rem;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background-color: var(--secondary);
            color: var(--dark);
            border: 1px solid var(--gray-light);
        }
        
        .btn-secondary:hover {
            background-color: var(--gray-light);
            transform: translateY(-2px);
        }
        
        /* Messages */
        .message {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1.5rem;
            font-weight: 500;
        }
        
        .message-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .message-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* Form Styles */
        .form-container {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
            animation: fadeIn 0.3s ease;
        }
        
        .form-title {
            margin-bottom: 1.5rem;
            color: var(--dark);
            font-size: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: var(--dark);
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid var(--gray-light);
            border-radius: 5px;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
            font-size: 0.95rem;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.1);
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .form-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid var(--gray-light);
        }
        
        /* Tabs */
        .tabs-container {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 2rem;
        }
        
        .tabs-header {
            padding: 1.5rem;
            background-color: var(--dark);
            color: white;
        }
        
        .tabs-header h3 {
            color: white;
            margin: 0;
            font-size: 1.25rem;
        }
        
        .tabs-header p {
            color: rgba(255, 255, 255, 0.8);
            margin-top: 0.25rem;
            font-size: 0.9rem;
        }
        
        .tabs-navigation {
            display: flex;
            background-color: var(--secondary);
            border-bottom: 1px solid var(--gray-light);
        }
        
        .tab-btn {
            padding: 1rem 1.5rem;
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
            color: var(--gray);
            transition: var(--transition);
            border-bottom: 3px solid transparent;
            flex: 1;
            text-align: center;
        }
        
        .tab-btn:hover,
        .tab-btn.active {
            color: var(--primary);
            border-bottom-color: var(--primary);
            background-color: white;
        }
        
        .tab-content {
            display: none;
            padding: 1.5rem;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
            margin-bottom: 1rem;
        }
        
        .table-header {
            padding: 1.25rem 1.5rem;
            background-color: var(--dark);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-header h4 {
            color: white;
            margin: 0;
            font-size: 1.1rem;
        }
        
        .badge-count {
            background-color: var(--primary);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--gray-light);
            vertical-align: middle;
        }
        
        .table th {
            background-color: var(--secondary);
            font-weight: 600;
            color: var(--dark);
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            transition: var(--transition);
        }
        
        .table tbody tr:hover {
            background-color: var(--secondary);
        }
        
        /* Guru Card in Table */
        .guru-card {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .guru-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 3px solid var(--primary);
        }
        
        .guru-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .guru-info h4 {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.25rem;
            font-size: 1rem;
        }
        
        .guru-info p {
            color: var(--gray);
            font-size: 0.85rem;
            margin-bottom: 0.25rem;
        }
        
        .guru-meta {
            display: flex;
            gap: 0.75rem;
            font-size: 0.8rem;
            color: var(--accent);
        }
        
        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .badge-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .badge-secondary {
            background-color: var(--accent);
            color: white;
        }
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-warning {
            background-color: #ffc107;
            color: #212529;
        }
        
        /* Action Buttons */
        .action-buttons-sm {
            display: flex;
            gap: 0.5rem;
        }
        
        .btn-sm {
            padding: 0.35rem 0.75rem;
            font-size: 0.85rem;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }
        
        .btn-edit {
            background-color: var(--accent);
            color: white;
        }
        
        .btn-edit:hover {
            background-color: #2a6ea5;
            transform: translateY(-1px);
        }
        
        .btn-delete {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-delete:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
        }
        
        .btn-view {
            background-color: var(--secondary);
            color: var(--dark);
            border: 1px solid var(--gray-light);
        }
        
        .btn-view:hover {
            background-color: var(--gray-light);
            transform: translateY(-1px);
        }
        
        /* No Data */
        .no-data {
            text-align: center;
            padding: 3rem;
            color: var(--gray);
        }
        
        .no-data p {
            margin-bottom: 1rem;
        }
        
        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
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
                padding: 1.5rem;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .tabs-navigation {
                flex-direction: column;
            }
            
            .tab-btn {
                padding: 0.75rem;
                text-align: left;
                border-bottom: 1px solid var(--gray-light);
                border-left: 3px solid transparent;
            }
            
            .tab-btn.active {
                border-left-color: var(--primary);
                border-bottom-color: var(--gray-light);
            }
            
            .guru-card {
                flex-direction: column;
                text-align: center;
            }
            
            .guru-avatar {
                width: 80px;
                height: 80px;
            }
            
            .action-buttons-sm {
                flex-direction: column;
            }
            
            .btn-sm {
                justify-content: center;
            }
        }
        
        @media (max-width: 576px) {
            .admin-main {
                padding: 1rem;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
            
            .action-buttons {
                width: 100%;
                justify-content: space-between;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
            
            .form-container {
                padding: 1.5rem;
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
                        <li><a href="dashboard.php">🏠 Dashboard</a></li>
                        <li><a href="guru.php" class="active">👨‍🏫 Kelola Guru</a></li>
                        <li><a href="berita.php">📰 Kelola Berita</a></li>
                        <li><a href="galeri.php">🖼️ Kelola Galeri</a></li>
                    </ul>
                </div>
                
                <div class="nav-section">
                    <h3>Website</h3>
                    <ul class="nav-links">
                        <li><a href="../index.php" target="_blank">🌐 Lihat Website</a></li>
                        <li><a href="../guru-staff.php" target="_blank">👥 Guru & Staff</a></li>
                        <li><a href="../berita.php" target="_blank">📝 Berita</a></li>
                    </ul>
                </div>
            </nav>
            
            <div class="user-info">
                <p><strong>Admin:</strong> <?php echo htmlspecialchars($_SESSION['admin_username']); ?></p>
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h2>Kelola Guru & Staff</h2>
                    <p style="color: var(--gray); margin-top: 0.25rem;">Kelola data guru dan tenaga kependidikan</p>
                </div>
                <div class="action-buttons">
                    <?php if($urlAction !== 'tambah' && !$editItem): ?>
                    <a href="?action=tambah" class="btn btn-primary">
                        <span>➕</span> Tambah Baru
                    </a>
                    <?php endif; ?>
                    <a href="dashboard.php" class="btn btn-secondary">
                        ← Kembali
                    </a>
                </div>
            </header>
            
            <?php if($message): ?>
            <div class="message message-<?php echo $messageType; ?>">
                <?php echo $message; ?>
            </div>
            <?php endif; ?>
            
            <!-- Add/Edit Form -->
            <?php if($urlAction === 'tambah' || $editItem): ?>
            <div class="form-container">
                <h3 class="form-title"><?php echo $editItem ? 'Edit Data' : 'Tambah Guru/Staff Baru'; ?></h3>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?php echo $editItem ? 'edit' : 'tambah'; ?>">
                    <?php if($editItem): ?>
                    <input type="hidden" name="id" value="<?php echo $editItem['category'] . '-' . $editItem['index']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="nama">Nama Lengkap *</label>
                        <input type="text" id="nama" name="nama" class="form-control" 
                               value="<?php echo $editItem ? htmlspecialchars($editItem['nama']) : ''; ?>" 
                               placeholder="Masukkan nama lengkap" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="jabatan">Jabatan *</label>
                            <input type="text" id="jabatan" name="jabatan" class="form-control" 
                                   value="<?php echo $editItem ? htmlspecialchars($editItem['jabatan']) : ''; ?>" 
                                   placeholder="Contoh: Guru Matematika" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="kategori">Kategori *</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($kategoriOptions as $key => $label): ?>
                                <option value="<?php echo $key; ?>" 
                                    <?php echo ($editItem && $editItem['category'] == $key) ? 'selected' : ''; ?>>
                                    <?php echo $label; ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="bidang">Bidang</label>
                            <input type="text" id="bidang" name="bidang" class="form-control" 
                                   value="<?php echo $editItem ? htmlspecialchars($editItem['bidang']) : ''; ?>" 
                                   placeholder="Contoh: Matematika">
                        </div>
                        
                        <div class="form-group">
                            <label for="pendidikan">Pendidikan</label>
                            <input type="text" id="pendidikan" name="pendidikan" class="form-control" 
                                   value="<?php echo $editItem ? htmlspecialchars($editItem['pendidikan']) : ''; ?>" 
                                   placeholder="Contoh: S1 Pendidikan Matematika">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Foto Profil</label>
                        <div style="background-color: var(--secondary); padding: 1rem; border-radius: 5px; text-align: center;">
                            <div style="width: 100px; height: 100px; border-radius: 50%; overflow: hidden; margin: 0 auto 1rem;">
                                <img src="../assets/img/profileguru.png" alt="Foto Profil" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <p style="color: var(--gray); font-size: 0.9rem;">Semua profil menggunakan foto default</p>
                        </div>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editItem ? '💾 Update Data' : '➕ Simpan Data'; ?>
                        </button>
                        <a href="guru.php" class="btn btn-secondary">❌ Batal</a>
                    </div>
                </form>
            </div>
            <?php else: ?>
            <!-- Tabs Interface -->
            <div class="tabs-container">
                <div class="tabs-header">
                    <h3>Data Guru & Staff</h3>
                    <p>Kelola data berdasarkan kategori</p>
                </div>
                
                <div class="tabs-navigation">
                    <button class="tab-btn active" onclick="showTab('semua')">Semua</button>
                    <button class="tab-btn" onclick="showTab('kepala')">Kepala Sekolah</button>
                    <button class="tab-btn" onclick="showTab('wakil')">Wakil Kepala</button>
                    <button class="tab-btn" onclick="showTab('guru')">Guru</button>
                    <button class="tab-btn" onclick="showTab('staff')">Staff</button>
                </div>
                
                <!-- Tab: Semua -->
                <div id="semua" class="tab-content active">
                    <div class="table-container">
                        <div class="table-header">
                            <h4>Semua Guru & Staff</h4>
                            <span class="badge-count"><?php echo count($allGuru); ?> orang</span>
                        </div>
                        
                        <?php if(count($allGuru) > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 40%;">Guru/Staff</th>
                                    <th>Jabatan</th>
                                    <th>Kategori</th>
                                    <th style="width: 150px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $counter = 0;
                                foreach($allGuru as $guru): 
                                    $category = $guru['kategori'];
                                    $badgeClass = '';
                                    switch($category) {
                                        case 'kepala_sekolah': $badgeClass = 'badge-primary'; break;
                                        case 'wakil_kepala': $badgeClass = 'badge-success'; break;
                                        case 'guru': $badgeClass = 'badge-warning'; break;
                                        case 'staff': $badgeClass = 'badge-secondary'; break;
                                    }
                                ?>
                                <tr>
                                    <td>
                                        <div class="guru-card">
                                            <div class="guru-avatar">
                                                <img src="../assets/img/profileguru.png" alt="<?php echo htmlspecialchars($guru['nama']); ?>">
                                            </div>
                                            <div class="guru-info">
                                                <h4><?php echo htmlspecialchars($guru['nama']); ?></h4>
                                                <p><?php echo htmlspecialchars($guru['pendidikan']); ?></p>
                                                <div class="guru-meta">
                                                    <span>📚 <?php echo htmlspecialchars($guru['bidang']); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($guru['jabatan']); ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $badgeClass; ?>">
                                            <?php 
                                            echo match($category) {
                                                'kepala_sekolah' => 'Kepala Sekolah',
                                                'wakil_kepala' => 'Wakil Kepala',
                                                'guru' => 'Guru',
                                                'staff' => 'Staff',
                                                default => $category
                                            };
                                            ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="action-buttons-sm">
                                            <a href="?edit=<?php echo $category . '-' . $counter; ?>" class="btn-sm btn-edit" title="Edit">
                                                ✏️ Edit
                                            </a>
                                            <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Hapus data ini?')">
                                                <input type="hidden" name="action" value="hapus">
                                                <input type="hidden" name="id" value="<?php echo $category . '-' . $counter; ?>">
                                                <button type="submit" class="btn-sm btn-delete" title="Hapus">
                                                    🗑️ Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php 
                                $counter++;
                                endforeach; 
                                ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="no-data">
                            <p style="font-size: 1.5rem; margin-bottom: 1rem;">👨‍🏫</p>
                            <p>Tidak ada data guru/staff yang ditemukan.</p>
                            <a href="?action=tambah" class="btn btn-primary" style="margin-top: 1rem;">Tambah Data Pertama</a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Tab: Kepala Sekolah -->
                <div id="kepala" class="tab-content">
                    <div class="table-container">
                        <div class="table-header">
                            <h4>Kepala Sekolah</h4>
                            <span class="badge-count"><?php echo count($guruData['kepala_sekolah']); ?> orang</span>
                        </div>
                        
                        <?php if(count($guruData['kepala_sekolah']) > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 40%;">Kepala Sekolah</th>
                                    <th>Jabatan</th>
                                    <th>Pendidikan</th>
                                    <th style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($guruData['kepala_sekolah'] as $index => $guru): ?>
                                <tr>
                                    <td>
                                        <div class="guru-card">
                                            <div class="guru-avatar">
                                                <img src="../assets/img/profileguru.png" alt="<?php echo htmlspecialchars($guru['nama']); ?>">
                                            </div>
                                            <div class="guru-info">
                                                <h4><?php echo htmlspecialchars($guru['nama']); ?></h4>
                                                <p>👑 Kepala Sekolah</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($guru['jabatan']); ?></td>
                                    <td><?php echo htmlspecialchars($guru['pendidikan']); ?></td>
                                    <td>
                                        <div class="action-buttons-sm">
                                            <a href="?edit=kepala_sekolah-<?php echo $index; ?>" class="btn-sm btn-edit">Edit</a>
                                            <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Hapus data ini?')">
                                                <input type="hidden" name="action" value="hapus">
                                                <input type="hidden" name="id" value="kepala_sekolah-<?php echo $index; ?>">
                                                <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="no-data">
                            <p>Belum ada data kepala sekolah.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Tab: Wakil Kepala -->
                <div id="wakil" class="tab-content">
                    <div class="table-container">
                        <div class="table-header">
                            <h4>Wakil Kepala Sekolah</h4>
                            <span class="badge-count"><?php echo count($guruData['wakil_kepala']); ?> orang</span>
                        </div>
                        
                        <?php if(count($guruData['wakil_kepala']) > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 40%;">Wakil Kepala</th>
                                    <th>Jabatan</th>
                                    <th>Bidang</th>
                                    <th style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($guruData['wakil_kepala'] as $index => $guru): ?>
                                <tr>
                                    <td>
                                        <div class="guru-card">
                                            <div class="guru-avatar">
                                                <img src="../assets/img/profileguru.png" alt="<?php echo htmlspecialchars($guru['nama']); ?>">
                                            </div>
                                            <div class="guru-info">
                                                <h4><?php echo htmlspecialchars($guru['nama']); ?></h4>
                                                <p>👨‍💼 Wakil Kepala</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($guru['jabatan']); ?></td>
                                    <td><?php echo htmlspecialchars($guru['bidang']); ?></td>
                                    <td>
                                        <div class="action-buttons-sm">
                                            <a href="?edit=wakil_kepala-<?php echo $index; ?>" class="btn-sm btn-edit">Edit</a>
                                            <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Hapus data ini?')">
                                                <input type="hidden" name="action" value="hapus">
                                                <input type="hidden" name="id" value="wakil_kepala-<?php echo $index; ?>">
                                                <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="no-data">
                            <p>Belum ada data wakil kepala sekolah.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Tab: Guru -->
                <div id="guru" class="tab-content">
                    <div class="table-container">
                        <div class="table-header">
                            <h4>Guru</h4>
                            <span class="badge-count"><?php echo count($guruData['guru']); ?> orang</span>
                        </div>
                        
                        <?php if(count($guruData['guru']) > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 40%;">Guru</th>
                                    <th>Mata Pelajaran</th>
                                    <th>Pendidikan</th>
                                    <th style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($guruData['guru'] as $index => $guru): ?>
                                <tr>
                                    <td>
                                        <div class="guru-card">
                                            <div class="guru-avatar">
                                                <img src="../assets/img/profileguru.png" alt="<?php echo htmlspecialchars($guru['nama']); ?>">
                                            </div>
                                            <div class="guru-info">
                                                <h4><?php echo htmlspecialchars($guru['nama']); ?></h4>
                                                <p>📚 Guru</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($guru['bidang']); ?></td>
                                    <td><?php echo htmlspecialchars($guru['pendidikan']); ?></td>
                                    <td>
                                        <div class="action-buttons-sm">
                                            <a href="?edit=guru-<?php echo $index; ?>" class="btn-sm btn-edit">Edit</a>
                                            <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Hapus data ini?')">
                                                <input type="hidden" name="action" value="hapus">
                                                <input type="hidden" name="id" value="guru-<?php echo $index; ?>">
                                                <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="no-data">
                            <p>Belum ada data guru.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Tab: Staff -->
                <div id="staff" class="tab-content">
                    <div class="table-container">
                        <div class="table-header">
                            <h4>Staff & Karyawan</h4>
                            <span class="badge-count"><?php echo count($guruData['staff']); ?> orang</span>
                        </div>
                        
                        <?php if(count($guruData['staff']) > 0): ?>
                        <table class="table">
                            <thead>
                                <tr>
                                    <th style="width: 40%;">Staff/Karyawan</th>
                                    <th>Jabatan</th>
                                    <th>Bidang</th>
                                    <th style="width: 120px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($guruData['staff'] as $index => $staff): ?>
                                <tr>
                                    <td>
                                        <div class="guru-card">
                                            <div class="guru-avatar">
                                                <img src="../assets/img/profileguru.png" alt="<?php echo htmlspecialchars($staff['nama']); ?>">
                                            </div>
                                            <div class="guru-info">
                                                <h4><?php echo htmlspecialchars($staff['nama']); ?></h4>
                                                <p>💼 Staff</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($staff['jabatan']); ?></td>
                                    <td><?php echo htmlspecialchars($staff['bidang']); ?></td>
                                    <td>
                                        <div class="action-buttons-sm">
                                            <a href="?edit=staff-<?php echo $index; ?>" class="btn-sm btn-edit">Edit</a>
                                            <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Hapus data ini?')">
                                                <input type="hidden" name="action" value="hapus">
                                                <input type="hidden" name="id" value="staff-<?php echo $index; ?>">
                                                <button type="submit" class="btn-sm btn-delete">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <div class="no-data">
                            <p>Belum ada data staff/karyawan.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script>
        // Tab functionality
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Remove active class from all tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Show selected tab
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
        
        // Search functionality for "Semua" tab
        const searchInput = document.querySelector('#semua .search-box input');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const rows = document.querySelectorAll('#semua tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>