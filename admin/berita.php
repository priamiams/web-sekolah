<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Include berita data
require_once '../data/berita.php';

// Handle form actions
$message = '';
$messageType = '';

// Get all berita and categories
$allBerita = getAllBerita();
$categories = getCategories();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'tambah') {
        // Add new berita
        $newId = count($allBerita) + 1;
        $slug = strtolower(str_replace(' ', '-', $_POST['judul'] ?? ''));
        $slug = preg_replace('/[^a-z0-9\-]/', '', $slug);
        
        $newBerita = [
            'id' => $newId,
            'judul' => $_POST['judul'] ?? '',
            'slug' => $slug,
            'isi' => $_POST['isi'] ?? '',
            'ringkasan' => $_POST['ringkasan'] ?? '',
            'tanggal' => date('Y-m-d'),
            'penulis' => $_POST['penulis'] ?? 'Admin',
            'kategori' => $_POST['kategori'] ?? 'Pengumuman',
            'gambar' => $_POST['gambar'] ?? 'gambar1.png'
        ];
        
        // Add to data array
        $allBerita[] = $newBerita;
        
        $message = 'Berita berhasil ditambahkan!';
        $messageType = 'success';
    } elseif ($action === 'hapus') {
        // Delete berita
        $id = $_POST['id'] ?? 0;
        $found = false;
        
        foreach ($allBerita as $key => $berita) {
            if ($berita['id'] == $id) {
                unset($allBerita[$key]);
                $found = true;
                break;
            }
        }
        
        if ($found) {
            $message = 'Berita berhasil dihapus!';
            $messageType = 'success';
        } else {
            $message = 'Berita tidak ditemukan!';
            $messageType = 'error';
        }
    }
}

// Get action from URL
$urlAction = $_GET['action'] ?? '';
$editId = $_GET['edit'] ?? 0;
$editItem = null;

// Find berita to edit
if ($editId) {
    foreach ($allBerita as $berita) {
        if ($berita['id'] == $editId) {
            $editItem = $berita;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin Sekolah Republik</title>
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
            vertical-align: top;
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
        
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        
        .badge-info {
            background-color: #17a2b8;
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
        
        /* Berita Card in Table */
        .berita-card {
            display: flex;
            gap: 1rem;
        }
        
        .berita-image {
            width: 80px;
            height: 80px;
            border-radius: 5px;
            overflow: hidden;
            flex-shrink: 0;
        }
        
        .berita-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .berita-content {
            flex: 1;
        }
        
        .berita-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }
        
        .berita-excerpt {
            color: var(--gray);
            font-size: 0.85rem;
            line-height: 1.4;
            margin-bottom: 0.5rem;
        }
        
        .berita-meta {
            display: flex;
            gap: 1rem;
            font-size: 0.8rem;
            color: var(--gray);
        }
        
        /* Editor Styles */
        .editor-toolbar {
            background-color: var(--secondary);
            padding: 0.5rem;
            border: 1px solid var(--gray-light);
            border-bottom: none;
            border-radius: 5px 5px 0 0;
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        
        .editor-btn {
            padding: 0.25rem 0.5rem;
            background: white;
            border: 1px solid var(--gray-light);
            border-radius: 3px;
            cursor: pointer;
            font-family: 'Poppins', sans-serif;
            transition: var(--transition);
        }
        
        .editor-btn:hover {
            background-color: var(--gray-light);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        #isi {
            min-height: 200px;
        }
        
        .character-count {
            text-align: right;
            font-size: 0.8rem;
            color: var(--gray);
            margin-top: 0.25rem;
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
            
            .berita-card {
                flex-direction: column;
            }
            
            .berita-image {
                width: 100%;
                height: 120px;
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
                        <li><a href="berita.php" class="active">📰 Kelola Berita</a></li>
                        <li><a href="galeri.php">🖼️ Kelola Galeri</a></li>
                    </ul>
                </div>
                
                <div class="nav-section">
                    <h3>Website</h3>
                    <ul class="nav-links">
                        <li><a href="../index.php" target="_blank">🌐 Lihat Website</a></li>
                        <li><a href="../berita.php" target="_blank">📝 Berita</a></li>
                        <li><a href="../galeri.php" target="_blank">📷 Galeri</a></li>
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
                    <h2>Kelola Berita</h2>
                    <p style="color: var(--gray); margin-top: 0.25rem;">Kelola artikel dan berita sekolah</p>
                </div>
                <div class="action-buttons">
                    <?php if($urlAction !== 'tambah' && !$editItem): ?>
                    <a href="?action=tambah" class="btn btn-primary">
                        <span>📝</span> Tulis Berita Baru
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
                <h3 class="form-title"><?php echo $editItem ? 'Edit Berita' : 'Tulis Berita Baru'; ?></h3>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?php echo $editItem ? 'edit' : 'tambah'; ?>">
                    <?php if($editItem): ?>
                    <input type="hidden" name="id" value="<?php echo $editItem['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="judul">Judul Berita *</label>
                        <input type="text" id="judul" name="judul" class="form-control" 
                               value="<?php echo $editItem ? htmlspecialchars($editItem['judul']) : ''; ?>" 
                               placeholder="Masukkan judul berita" required>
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
                        
                        <div class="form-group">
                            <label for="penulis">Penulis *</label>
                            <input type="text" id="penulis" name="penulis" class="form-control" 
                                   value="<?php echo $editItem ? htmlspecialchars($editItem['penulis']) : htmlspecialchars($_SESSION['admin_username']); ?>" 
                                   required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="ringkasan">Ringkasan (Max 200 karakter) *</label>
                        <textarea id="ringkasan" name="ringkasan" class="form-control" rows="3" 
                                  maxlength="200" required placeholder="Ringkasan singkat berita"><?php echo $editItem ? htmlspecialchars($editItem['ringkasan']) : ''; ?></textarea>
                        <div class="character-count">
                            <span id="ringkasanCount"><?php echo $editItem ? strlen($editItem['ringkasan']) : 0; ?></span>/200 karakter
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="isi">Isi Berita *</label>
                        <div class="editor-toolbar">
                            <button type="button" class="editor-btn" onclick="formatText('bold')" title="Bold"><b>B</b></button>
                            <button type="button" class="editor-btn" onclick="formatText('italic')" title="Italic"><i>I</i></button>
                            <button type="button" class="editor-btn" onclick="formatText('underline')" title="Underline"><u>U</u></button>
                        </div>
                        <textarea id="isi" name="isi" class="form-control" rows="10" 
                                  required placeholder="Tulis isi berita lengkap di sini..."><?php echo $editItem ? htmlspecialchars($editItem['isi']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="gambar">Gambar Utama</label>
                        <select id="gambar" name="gambar" class="form-control">
                            <option value="gambar1.png" <?php echo ($editItem && $editItem['gambar'] == 'gambar1.png') ? 'selected' : ''; ?>>gambar1.png</option>
                            <option value="gambar2.png" <?php echo ($editItem && $editItem['gambar'] == 'gambar2.png') ? 'selected' : ''; ?>>gambar2.png</option>
                            <option value="gambar3.png" <?php echo ($editItem && $editItem['gambar'] == 'gambar3.png') ? 'selected' : ''; ?>>gambar3.png</option>
                            <option value="gambar4.png" <?php echo ($editItem && $editItem['gambar'] == 'gambar4.png') ? 'selected' : ''; ?>>gambar4.png</option>
                        </select>
                        <small style="color: var(--gray);">Pilih gambar yang sudah tersedia di folder assets/img</small>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $editItem ? '💾 Update Berita' : '📤 Publikasikan Berita'; ?>
                        </button>
                        <a href="berita.php" class="btn btn-secondary">❌ Batal</a>
                    </div>
                </form>
            </div>
            <?php else: ?>
            <!-- Berita List -->
            <div class="table-container">
                <div class="table-header">
                    <div>
                        <h3>Daftar Berita</h3>
                        <p style="color: rgba(255, 255, 255, 0.8); margin-top: 0.25rem; font-size: 0.9rem;">
                            Total: <?php echo count($allBerita); ?> berita
                        </p>
                    </div>
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Cari berita...">
                        <span style="color: var(--gray); margin-left: 0.5rem;">🔍</span>
                    </div>
                </div>
                
                <?php if(count($allBerita) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 50%;">Berita</th>
                            <th>Kategori</th>
                            <th>Tanggal</th>
                            <th>Penulis</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        // Sort by date (newest first)
                        usort($allBerita, function($a, $b) {
                            return strtotime($b['tanggal']) - strtotime($a['tanggal']);
                        });
                        
                        foreach($allBerita as $berita): 
                        ?>
                        <tr>
                            <td>
                                <div class="berita-card">
                                    <div class="berita-image">
                                        <img src="../assets/img/<?php echo $berita['gambar']; ?>" 
                                             alt="<?php echo htmlspecialchars($berita['judul']); ?>">
                                    </div>
                                    <div class="berita-content">
                                        <div class="berita-title">
                                            <?php echo htmlspecialchars($berita['judul']); ?>
                                        </div>
                                        <div class="berita-excerpt">
                                            <?php echo htmlspecialchars(substr($berita['ringkasan'], 0, 100)); ?>...
                                        </div>
                                        <div class="berita-meta">
                                            <span>📅 <?php echo date('d M Y', strtotime($berita['tanggal'])); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge 
                                    <?php 
                                    switch($berita['kategori']) {
                                        case 'Prestasi': echo 'badge-success'; break;
                                        case 'Kegiatan': echo 'badge-primary'; break;
                                        case 'Fasilitas': echo 'badge-info'; break;
                                        default: echo 'badge-secondary';
                                    }
                                    ?>">
                                    <?php echo $berita['kategori']; ?>
                                </span>
                            </td>
                            <td>
                                <small><?php echo date('d/m/Y', strtotime($berita['tanggal'])); ?></small>
                            </td>
                            <td>
                                <small><?php echo htmlspecialchars($berita['penulis']); ?></small>
                            </td>
                            <td>
                                <div class="action-buttons-sm">
                                    <a href="?edit=<?php echo $berita['id']; ?>" class="btn-sm btn-edit" title="Edit">
                                        ✏️ Edit
                                    </a>
                                    <form method="POST" action="" style="display: inline;" onsubmit="return confirm('Hapus berita ini?')">
                                        <input type="hidden" name="action" value="hapus">
                                        <input type="hidden" name="id" value="<?php echo $berita['id']; ?>">
                                        <button type="submit" class="btn-sm btn-delete" title="Hapus">
                                            🗑️ Hapus
                                        </button>
                                    </form>
                                    <a href="../detail-berita.php?id=<?php echo $berita['id']; ?>" target="_blank" 
                                       class="btn-sm btn-view" title="Lihat">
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
                    <p style="font-size: 1.5rem; margin-bottom: 1rem;">📝</p>
                    <p>Tidak ada berita yang ditemukan.</p>
                    <a href="?action=tambah" class="btn btn-primary" style="margin-top: 1rem;">Tulis Berita Pertama</a>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </main>
    </div>
    
    <script>
        // Character counter for ringkasan
        const ringkasanTextarea = document.getElementById('ringkasan');
        const ringkasanCount = document.getElementById('ringkasanCount');
        
        if (ringkasanTextarea && ringkasanCount) {
            ringkasanTextarea.addEventListener('input', function(e) {
                ringkasanCount.textContent = e.target.value.length;
            });
        }
        
        // Text formatting
        function formatText(command) {
            const textarea = document.getElementById('isi');
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;
            const selectedText = textarea.value.substring(start, end);
            
            if (!selectedText) return;
            
            let formattedText = '';
            switch(command) {
                case 'bold':
                    formattedText = '<b>' + selectedText + '</b>';
                    break;
                case 'italic':
                    formattedText = '<i>' + selectedText + '</i>';
                    break;
                case 'underline':
                    formattedText = '<u>' + selectedText + '</u>';
                    break;
            }
            
            textarea.value = textarea.value.substring(0, start) + 
                            formattedText + 
                            textarea.value.substring(end);
                            
            // Restore cursor position
            textarea.focus();
            textarea.setSelectionRange(start, start + formattedText.length);
        }
        
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const rows = document.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                });
            });
        }
    </script>
</body>
</html>