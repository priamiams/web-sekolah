<?php
include 'data/berita.php';

// Get news ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$berita = getBeritaById($id);

if(!$berita) {
    header('Location: berita.php');
    exit;
}

$pageTitle = $berita['judul'];
include 'partials/header.php';

// Get related news
$relatedNews = getBeritaByCategory($berita['kategori']);
$relatedNews = array_filter($relatedNews, function($item) use ($id) {
    return $item['id'] != $id;
});
$relatedNews = array_slice($relatedNews, 0, 2);
?>
<main>
    <section class="hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1><?php echo htmlspecialchars($berita['judul']); ?></h1>
                <p class="tagline">Berita Terkini dari Sekolah Republik</p>
            </div>
        </div>
        <div class="hero-image">
            <img src="assets/img/<?php echo $berita['gambar']; ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="news-detail-container">
                <article class="news-detail">
                    <div class="news-header">
                        <div class="news-meta-detail">
                            <span class="news-category-badge"><?php echo $berita['kategori']; ?></span>
                            <span class="news-date"><?php echo date('l, d F Y', strtotime($berita['tanggal'])); ?></span>
                            <span class="news-author">Ditulis oleh: <?php echo $berita['penulis']; ?></span>
                        </div>
                        <h1 class="news-title-detail"><?php echo htmlspecialchars($berita['judul']); ?></h1>
                    </div>
                    
                    <div class="news-content-detail">
                        <div class="news-image-detail">
                            <img src="assets/img/<?php echo $berita['gambar']; ?>" alt="<?php echo htmlspecialchars($berita['judul']); ?>">
                        </div>
                        
                        <div class="news-body">
                            <?php 
                            // Split content into paragraphs for better presentation
                            $paragraphs = explode("\n", $berita['isi']);
                            foreach($paragraphs as $paragraph):
                                if(trim($paragraph)):
                            ?>
                            <p><?php echo htmlspecialchars($paragraph); ?></p>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                    </div>
                    
                    <div class="news-share">
                        <p>Bagikan berita ini:</p>
                        <div class="share-buttons">
                            <button class="share-btn" onclick="shareToFacebook()">Facebook</button>
                            <button class="share-btn" onclick="shareToTwitter()">Twitter</button>
                            <button class="share-btn" onclick="shareToWhatsApp()">WhatsApp</button>
                            <button class="share-btn" onclick="copyLink()">Salin Link</button>
                        </div>
                    </div>
                </article>
                
                <aside class="news-sidebar">
                    <?php if(count($relatedNews) > 0): ?>
                    <div class="sidebar-widget">
                        <h3>Berita Terkait</h3>
                        <?php foreach($relatedNews as $related): ?>
                        <div class="related-news-item">
                            <a href="detail-berita.php?id=<?php echo $related['id']; ?>">
                                <div class="related-image">
                                    <img src="assets/img/<?php echo $related['gambar']; ?>" alt="<?php echo htmlspecialchars($related['judul']); ?>">
                                </div>
                                <div class="related-content">
                                    <h4><?php echo htmlspecialchars($related['judul']); ?></h4>
                                    <span class="related-date"><?php echo date('d M Y', strtotime($related['tanggal'])); ?></span>
                                </div>
                            </a>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                    
                    <div class="sidebar-widget">
                        <h3>Kategori</h3>
                        <ul class="category-list">
                            <?php $categories = getCategories(); ?>
                            <?php foreach($categories as $cat): ?>
                            <li>
                                <a href="berita.php?kategori=<?php echo urlencode($cat); ?>">
                                    <?php echo $cat; ?>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    
                    <div class="sidebar-widget">
                        <h3>Navigasi</h3>
                        <div class="navigation-buttons">
                            <a href="berita.php" class="btn btn-outline">← Kembali ke Berita</a>
                            <a href="index.php" class="btn">🏠 Beranda</a>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</main>

<style>
.news-detail-container {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 3rem;
    margin-top: 2rem;
}

.news-detail {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: var(--shadow);
}

.news-header {
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid var(--gray-light);
}

.news-meta-detail {
    display: flex;
    gap: 1rem;
    align-items: center;
    margin-bottom: 1rem;
    flex-wrap: wrap;
}

.news-category-badge {
    background-color: var(--primary);
    color: white;
    padding: 0.25rem 1rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 500;
}

.news-date,
.news-author {
    color: var(--gray);
    font-size: 0.9rem;
}

.news-title-detail {
    font-size: 2rem;
    line-height: 1.3;
    color: var(--dark);
}

.news-content-detail {
    margin-bottom: 2rem;
}

.news-image-detail {
    margin-bottom: 2rem;
    border-radius: 10px;
    overflow: hidden;
}

.news-image-detail img {
    width: 100%;
    height: auto;
    display: block;
}

.news-body {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #444;
}

.news-body p {
    margin-bottom: 1.5rem;
    text-align: justify;
}

.news-share {
    padding-top: 2rem;
    border-top: 2px solid var(--gray-light);
    margin-top: 2rem;
}

.news-share p {
    margin-bottom: 1rem;
    font-weight: 500;
}

.share-buttons {
    display: flex;
    gap: 0.5rem;
    flex-wrap: wrap;
}

.share-btn {
    padding: 0.5rem 1rem;
    background-color: var(--secondary);
    border: 1px solid var(--gray-light);
    border-radius: 5px;
    color: var(--dark);
    cursor: pointer;
    transition: var(--transition);
    font-family: 'Poppins', sans-serif;
    font-size: 0.9rem;
}

.share-btn:hover {
    background-color: var(--primary);
    color: white;
    border-color: var(--primary);
}

.related-news-item {
    margin-bottom: 1rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--gray-light);
}

.related-news-item:last-child {
    margin-bottom: 0;
    padding-bottom: 0;
    border-bottom: none;
}

.related-news-item a {
    display: grid;
    grid-template-columns: 80px 1fr;
    gap: 1rem;
    text-decoration: none;
    color: var(--dark);
}

.related-image {
    width: 80px;
    height: 80px;
    border-radius: 5px;
    overflow: hidden;
}

.related-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.related-content h4 {
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
    line-height: 1.4;
    transition: var(--transition);
}

.related-news-item a:hover h4 {
    color: var(--primary);
}

.related-date {
    font-size: 0.8rem;
    color: var(--gray);
}

.navigation-buttons {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

@media (max-width: 992px) {
    .news-detail-container {
        grid-template-columns: 1fr;
    }
    
    .news-title-detail {
        font-size: 1.75rem;
    }
}

@media (max-width: 576px) {
    .news-detail {
        padding: 1.5rem;
    }
    
    .news-title-detail {
        font-size: 1.5rem;
    }
    
    .news-meta-detail {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.5rem;
    }
}
</style>

<script>
function shareToFacebook() {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent('<?php echo addslashes($berita['judul']); ?>');
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${url}&t=${title}`, '_blank');
}

function shareToTwitter() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('<?php echo addslashes($berita['judul']); ?>');
    window.open(`https://twitter.com/intent/tweet?url=${url}&text=${text}`, '_blank');
}

function shareToWhatsApp() {
    const url = encodeURIComponent(window.location.href);
    const text = encodeURIComponent('<?php echo addslashes($berita['judul']); ?>');
    window.open(`https://wa.me/?text=${text}%20${url}`, '_blank');
}

function copyLink() {
    const url = window.location.href;
    navigator.clipboard.writeText(url).then(() => {
        alert('Link berhasil disalin!');
    }).catch(err => {
        alert('Gagal menyalin link.');
    });
}
</script>

<?php include 'partials/footer.php'; ?>