<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include gallery data
require_once '../data/galeri.php';

// Handle form actions
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'tambah') {
        // Add new gallery item
        $data = [
            'judul' => $_POST['judul'] ?? '',
            'deskripsi' => $_POST['deskripsi'] ?? '',
            'kategori' => $_POST['kategori'] ?? '',
            'file' => $_POST['file'] ?? 'gambar1.png'
        ];
        
        if (empty($data['judul']) || empty($data['kategori'])) {
            $message = 'Judul dan kategori wajib diisi!';
            $messageType = 'error';
        } else {
            // Handle simple file upload if provided
            if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
                // Simple file upload logic
                $uploadDir = '../assets/img/';
                $fileName = $_FILES['gambar']['name'];
                $fileTmp = $_FILES['gambar']['tmp_name'];
                $fileSize = $_FILES['gambar']['size'];
                $fileType = $_FILES['gambar']['type'];
                
                // Validate file type
                $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
                if (in_array($fileType, $allowedTypes)) {
                    // Validate file size (max 2MB)
                    if ($fileSize <= 2 * 1024 * 1024) {
                        // Generate unique filename
                        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
                        $newFileName = 'upload_' . time() . '_' . uniqid() . '.' . $fileExt;
                        $destination = $uploadDir . $newFileName;
                        
                        if (move_uploaded_file($fileTmp, $destination)) {
                            $data['file'] = $newFileName;
                        }
                    }
                }
            }
            
            $newId = addGaleriItem($data);
            $message = 'Gambar berhasil ditambahkan!';
            $messageType = 'success';
        }
    } elseif ($action === 'edit') {
        // Edit gallery item
        $id = $_POST['id'] ?? 0;
        $data = [
            'judul' => $_POST['judul'] ?? '',
            'deskripsi' => $_POST['deskripsi'] ?? '',
            'kategori' => $_POST['kategori'] ?? '',
            'file' => $_POST['file'] ?? 'gambar1.png'
        ];
        
        // Handle file upload for edit
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === 0) {
            // Simple file upload logic
            $uploadDir = '../assets/img/';
            $fileName = $_FILES['gambar']['name'];
            $fileTmp = $_FILES['gambar']['tmp_name'];
            $fileSize = $_FILES['gambar']['size'];
            $fileType = $_FILES['gambar']['type'];
            
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/jpg'];
            if (in_array($fileType, $allowedTypes)) {
                // Validate file size (max 2MB)
                if ($fileSize <= 2 * 1024 * 1024) {
                    // Generate unique filename
                    $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
                    $newFileName = 'upload_' . time() . '_' . uniqid() . '.' . $fileExt;
                    $destination = $uploadDir . $newFileName;
                    
                    if (move_uploaded_file($fileTmp, $destination)) {
                        $data['file'] = $newFileName;
                    }
                }
            }
        }
        
        if (updateGaleriItem($id, $data)) {
            $message = 'Gambar berhasil diperbarui!';
            $messageType = 'success';
        } else {
            $message = 'Gagal memperbarui gambar!';
            $messageType = 'error';
        }
    } elseif ($action === 'hapus') {
        // Delete gallery item
        $id = $_POST['id'] ?? 0;
        
        if (deleteGaleriItem($id)) {
            $message = 'Gambar berhasil dihapus!';
            $messageType = 'success';
        } else {
            $message = 'Gagal menghapus gambar!';
            $messageType = 'error';
        }
    }
}

// Get all gallery items
$galeriItems = getAllGaleri();
$categories = getGaleriCategories();

// Get action from URL
$urlAction = $_GET['action'] ?? '';
$editId = $_GET['edit'] ?? 0;
$editItem = $editId ? getGaleriById($editId) : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Admin Sekolah Republik</title>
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
        
        /* File Upload Simple */
        .file-upload-simple {
            border: 2px dashed var(--gray-light);
            border-radius: 10px;
            padding: 1.5rem;
            text-align: center;
            background-color: var(--secondary);
            transition: var(--transition);
        }
        
        .file-upload-simple:hover {
            border-color: var(--primary);
        }
        
        .file-upload-simple label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-weight: 500;
        }
        
        .file-upload-simple input[type="file"] {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid var(--gray-light);
            border-radius: 5px;
            background: white;
        }
        
        .file-info {
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: var(--gray);
        }
        
        .file-preview {
            margin-top: 1rem;
            text-align: center;
        }
        
        .file-preview img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 5px;
            box-shadow: var(--shadow);
        }
        
        /* Table Styles */
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
            animation: fadeIn 0.3s ease;
        }
        
        .table-header {
            padding: 1.5rem;
            background-color: var(--dark);
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-header h3 {
            color: white;
            margin: 0;
            font-size: 1.25rem;
        }
        
        .search-box {
            display: flex;
            align-items: center;
            background: white;
            border-radius: 5px;
            padding: 0.5rem;
            min-width: 250px;
        }
        
        .search-box input {
            border: none;
            padding: 0.5rem;
            outline: none;
            width: 100%;
            font-family: 'Poppins', sans-serif;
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
        
        /* Image in Table */
        .table-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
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
            
            .table-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
            
            .search-box {
                min-width: 100%;
            }
            
            .table {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons-sm {
                flex-direction: column;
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
                        <li><a href="guru.php">👨‍🏫 Kelola Guru</a></li>
                        <li><a href="berita.php">📰 Kelola Berita</a></li>
                        <li><a href="galeri.php" class="active">🖼️ Kelola Galeri</a></li>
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
                <a href="logout.php" class="logout-btn">🚪 Logout</a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-main">
            <header class="admin-header">
                <div>
                    <h2>Kelola Galeri Foto</h2>
                    <p style="color: var(--gray); margin-top: 0.25rem;">Upload dan kelola gambar galeri sekolah</p>
                </div>
                <div class="action-buttons">
                    <?php if($urlAction !== 'tambah' && !$editItem): ?>
                    <a href="?action=tambah" class="btn btn-primary">
                        <span>📷</span> Tambah Gambar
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
                <h3 class="form-title"><?php echo $editItem ? 'Edit Gambar' : 'Tambah Gambar Baru'; ?></h3>
                <form method="POST" action="" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?php echo $editItem ? 'edit' : 'tambah'; ?>">
                    <?php if($editItem): ?>
                    <input type="hidden" name="id" value="<?php echo $editItem['id']; ?>">
                    <?php endif; ?>
                    
                    <!-- File Upload Section -->
                    <div class="form-group">
                        <div class="file-upload-simple">
                            <label>Upload Gambar</label>
                            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.gif">
                            <div class="file-info">
                                Format: JPG, PNG, GIF (Max: 2MB)
                            </div>
                            
                            <?php if($editItem): ?>
                            <div class="file-preview">
                                <p style="margin-bottom: 0.5rem; color: var(--gray);">Gambar saat ini:</p>
                                <img src="../assets/img/<?php echo $editItem['file']; ?>" 
                                     alt="<?php echo htmlspecialchars($editItem['judul']); ?>">
                                <p style="margin-top: 0.5rem; font-size: 0.9rem; color: var(--gray);">
                                    Kosongkan jika tidak ingin mengganti gambar
                                </p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Existing File Selection (fallback) -->
                    <div class="form-group">
                        <label for="file">Atau pilih file yang sudah ada</label>
                        <select id="file" name="file" class="form-control">
                            <option value="gambar1.png" <?php echo ($editItem && $editItem['file'] == 'gambar1.png') ? 'selected' : ''; ?>>gambar1.png</option>
                            <option value="gambar2.png" <?php echo ($editItem && $editItem['file'] == 'gambar2.png') ? 'selected' : ''; ?>>gambar2.png</option>
                            <option value="gambar3.png" <?php echo ($editItem && $editItem['file'] == 'gambar3.png') ? 'selected' : ''; ?>>gambar3.png</option>
                            <option value="gambar4.png" <?php echo ($editItem && $editItem['file'] == 'gambar4.png') ? 'selected' : ''; ?>>gambar4.png</option>
                            <!-- Option untuk file upload akan ditambahkan via JavaScript -->
                        </select>
                    </div>
                    
                    <!-- Form Fields -->
                    <div class="form-group">
                        <label for="judul">Judul Gambar *</label>
                        <input type="text" id="judul" name="judul" class="form-control" 
                               value="<?php echo $editItem ? htmlspecialchars($editItem['judul']) : ''; ?>" 
                               required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="kategori">Kategori *</label>
                            <select id="kategori" name="kategori" class="form-control" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach($categories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" 
                                    <?php echo ($editItem && $editItem['kategori'] == $cat) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi</label>
                        <textarea id="deskripsi" name="deskripsi" class="form-control" rows="4"><?php echo $editItem ? htmlspecialchars($editItem['deskripsi']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editItem ? '💾 Update Gambar' : '📤 Simpan Gambar'; ?>
                        </button>
                        <a href="galeri.php" class="btn btn-secondary">❌ Batal</a>
                    </div>
                </form>
            </div>
            <?php else: ?>
            <!-- Gallery List -->
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3>Daftar Gambar Galeri</h3>
                        <p style="color: rgba(255, 255, 255, 0.8); margin-top: 0.25rem; font-size: 0.9rem;">
                            Total: <?php echo count($galeriItems); ?> gambar
                        </p>
                    </div>
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Cari gambar...">
                        <span style="color: var(--gray); margin-left: 0.5rem;">🔍</span>
                    </div>
                </div>
                
                <?php if(count($galeriItems) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>File</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($galeriItems as $item): ?>
                        <tr>
                            <td>
                                <img src="../assets/img/<?php echo $item['file']; ?>" 
                                     alt="<?php echo htmlspecialchars($item['judul']); ?>" 
                                     class="table-img">
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($item['judul']); ?></strong><br>
                                <small style="color: var(--gray); font-size: 0.85rem;">
                                    <?php echo date('d M Y', strtotime($item['tanggal'])); ?>
                                </small>
                            </td>
                            <td>
                                <span class="badge badge-primary"><?php echo $item['kategori']; ?></span>
                            </td>
                            <td>
                                <code style="font-size: 0.8rem; background: var(--secondary); padding: 0.25rem 0.5rem; border-radius: 3px;">
                                    <?php echo $item['file']; ?>
                                </code>
                                <?php 
                                $filePath = '../assets/img/' . $item['file'];
                                if (file_exists($filePath)): 
                                ?>
                                <br>
                                <small style="color: var(--gray); font-size: 0.8rem;">
                                    <?php echo round(filesize($filePath) / 1024, 2); ?> KB
                                </small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-buttons-sm">
                                    <a href="?edit=<?php echo $item['id']; ?>" class="btn-sm btn-edit" title="Edit">
                                        ✏️ Edit
                                    </a>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Hapus gambar ini?')">
                                        <input type="hidden" name="action" value="hapus">
                                        <input type="hidden" name="id" value="<?php echo $item['id']; ?>">
                                        <button type="submit" class="btn-sm btn-delete" title="Hapus">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                    <a href="../galeri.php" target="_blank" class="btn-sm btn-view" title="Lihat">
                                        👁️ Lihat
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php else: ?>
                <div class="no-data">
                    <p style="font-size: 1.5rem; margin-bottom: 1rem;">📷</p>
                    <p>Tidak ada gambar dalam galeri.</p>
                    <a href="?action=tambah" class="btn btn-primary" style="margin-top: 1rem;">Tambah Gambar Pertama</a>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script>
        // Search functionality
        document.getElementById('searchInput')?.addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
        
        // File upload preview and filename update
        document.querySelector('input[name="gambar"]')?.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Update select option
                const select = document.getElementById('file');
                const fileName = file.name;
                
                // Cari apakah option dengan nama file ini sudah ada
                let existingOption = null;
                for (let i = 0; i < select.options.length; i++) {
                    if (select.options[i].value === fileName) {
                        existingOption = select.options[i];
                        break;
                    }
                }
                
                // Jika belum ada, tambahkan option baru
                if (!existingOption) {
                    const newOption = document.createElement('option');
                    newOption.value = fileName;
                    newOption.textContent = fileName + ' (upload)';
                    select.appendChild(newOption);
                }
                
                // Pilih file yang baru diupload
                select.value = fileName;
            }
        });
        
        // Form validation
        const form = document.querySelector('form[enctype="multipart/form-data"]');
        if (form) {
            form.addEventListener('submit', function(e) {
                const fileInput = document.querySelector('input[name="gambar"]');
                const selectedFile = document.getElementById('file').value;
                
                // Jika ada file yang dipilih untuk upload
                if (fileInput.files.length > 0) {
                    const file = fileInput.files[0];
                    
                    // Validasi tipe file
                    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
                    if (!allowedTypes.includes(file.type)) {
                        e.preventDefault();
                        alert('Format file tidak didukung. Harap pilih file JPG, PNG, atau GIF.');
                        return;
                    }
                    
                    // Validasi ukuran file
                    if (file.size > 2 * 1024 * 1024) {
                        e.preventDefault();
                        alert('Ukuran file terlalu besar. Maksimal 2MB.');
                        return;
                    }
                }
                
                // Validasi judul dan kategori
                const judul = document.getElementById('judul').value.trim();
                const kategori = document.getElementById('kategori').value;
                
                if (!judul || !kategori) {
                    e.preventDefault();
                    alert('Judul dan kategori wajib diisi.');
                    return;
                }
            });
        }
    </script>
</body>
</html>