<?php
include 'data/berita.php';
$pageTitle = "Berita & Artikel";
include 'partials/header.php';

// Get category filter if exists
$categoryFilter = isset($_GET['kategori']) ? $_GET['kategori'] : null;
$beritaToShow = $categoryFilter ? getBeritaByCategory($categoryFilter) : getAllBerita();
$categories = getCategories();
?>
<main>
    <section class="hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Berita & Artikel</h1>
                <p class="tagline">"Informasi Terkini dari Sekolah Republik"</p>
            </div>
        </div>
        <div class="hero-image">
            <img src="assets/img/halamanutama.png" alt="Berita Sekolah">
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="news-container">
                <div class="news-sidebar">
                    <div class="sidebar-widget">
                        <h3>Kategori Berita</h3>
                        <ul class="category-list">
                            <li><a href="berita.php" class="<?php echo !$categoryFilter ? 'active' : ''; ?>">Semua Berita</a></li>
                            <?php foreach($categories as $cat): ?>
                            <li>
                                <a href="berita.php?kategori=<?php echo urlencode($cat); ?>" 
                                   class="<?php echo $categoryFilter == $cat ? 'active' : ''; ?>">
                                    <?php echo $cat; ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="sidebar-widget">
                        <h3>Berita Terbaru</h3>
                        <?php $latestNews = getLatestBerita(3); ?>
                        <?php foreach($latestNews as $latest): ?>
                        <div class="recent-news-item">
                            <a href="detail-berita.php?id=<?php echo $latest['id']; ?>">
                                <h4><?php echo $latest['judul']; ?></h4>
                                <span class="news-date"><?php echo date('d M Y', strtotime($latest['tanggal'])); ?></span>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="sidebar-widget">
                        <h3>Kontak Informasi</h3>
                        <p>Untuk informasi lebih lanjut, hubungi:</p>
                        <p><strong>Humas Sekolah Republik</strong><br>
                        Email: humas@sekolahrepublik.sch.id<br>
                        Telp: (021) 1234-5678 ext. 123</p>
                    </div>
                </div>
                
                <div class="news-main">
                    <?php if($categoryFilter): ?>
                    <div class="category-filter">
                        <h2>Berita Kategori: <?php echo htmlspecialchars($categoryFilter); ?></h2>
                        <a href="berita.php" class="btn btn-outline">Lihat Semua Berita</a>
                    </div>
                    <?php else: ?>
                    <h2 class="section-title">Berita Terkini</h2>
                    <?php endif; ?>
                    
                    <?php if(count($beritaToShow) > 0): ?>
                    <div class="news-grid">
                        <?php foreach($beritaToShow as $berita): ?>
                        <article class="news-card">
                            <div class="news-image">
                                <img src="assets/img/<?php echo $berita['gambar']; ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
                                <span class="news-category"><?php echo $berita['kategori']; ?></span>
                            </div>
                            <div class="news-content">
                                <div class="news-meta">
                                    <span class="news-date"><?php echo date('d F Y', strtotime($berita['tanggal'])); ?></span>
                                    <span class="news-author">Oleh: <?php echo $berita['penulis']; ?></span>
                                </div>
                                <h3 class="news-title">
                                    <a href="detail-berita.php?id=<?php echo $berita['id']; ?>">
                                        <?php echo htmlspecialchars($berita['judul']); ?>
                                    </a>
                                </h3>
                                <p class="news-excerpt"><?php echo $berita['ringkasan']; ?></p>
                                <a href="detail-berita.php?id=<?php echo $berita['id']; ?>" class="read-more">Baca Selengkapnya →</a>
                            </div>
                        </article>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                    <div class="no-news">
                        <h3>Tidak ada berita dalam kategori ini.</h3>
                        <a href="berita.php" class="btn">Lihat Semua Berita</a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.news-container {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 3rem;
    margin-top: 2rem;
}

.news-sidebar {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.sidebar-widget {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    box-shadow: var(--shadow);
}

.sidebar-widget h3 {
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--primary);
}

.category-list {
    list-style: none;
    padding: 0;
}

.category-list li {
    margin-bottom: 0.5rem;
}

.category-list a {
    display: block;
    padding: 0.5rem 1rem;
    color: var(--dark);
    text-decoration: none;
    border-radius: 5px;
    transition: var(--transition);
}

.category-list a:hover,
.category-list a.active {
    background-color: var(--primary);
    color: white;
}

.recent-news-item {
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--gray-light);
}

.recent-news-item:last-child {
    border-bottom: none;
}

.recent-news-item a {
    text-decoration: none;
    color: var(--dark);
    display: block;
}

.recent-news-item h4 {
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
    transition: var(--transition);
}

.recent-news-item a:hover h4 {
    color: var(--primary);
}

.news-date {
    font-size: 0.8rem;
    color: var(--gray);
}

.category-filter {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--primary);
}

.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 2rem;
}

.news-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.news-image {
    position: relative;
    height: 200px;
    overflow: hidden;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.news-card:hover .news-image img {
    transform: scale(1.05);
}

.news-category {
    position: absolute;
    top: 1rem;
    right: 1rem;
    background-color: var(--primary);
    color: white;
    padding: 0.25rem 0.75rem;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.news-content {
    padding: 1.5rem;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.75rem;
    font-size: 0.85rem;
    color: var(--gray);
}

.news-title {
    font-size: 1.25rem;
    margin-bottom: 1rem;
    line-height: 1.4;
}

.news-title a {
    color: var(--dark);
    text-decoration: none;
    transition: var(--transition);
}

.news-title a:hover {
    color: var(--primary);
}

.news-excerpt {
    color: var(--gray);
    margin-bottom: 1rem;
    line-height: 1.6;
}

.read-more {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    transition: var(--transition);
}

.read-more:hover {
    gap: 1rem;
}

.no-news {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 10px;
    box-shadow: var(--shadow);
}

.no-news h3 {
    margin-bottom: 1.5rem;
    color: var(--gray);
}

@media (max-width: 992px) {
    .news-container {
        grid-template-columns: 1fr;
    }
    
    .news-sidebar {
        order: 2;
    }
    
    .news-main {
        order: 1;
    }
}

@media (max-width: 576px) {
    .news-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include 'partials/footer.php'; ?>