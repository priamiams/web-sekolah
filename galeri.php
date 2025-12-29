<?php
include 'data/galeri.php';
$pageTitle = "Galeri Foto";
include 'partials/header.php';

// Get categories
$categories = getGaleriCategories();

// Filter by category if selected
$selectedCategory = isset($_GET['kategori']) ? $_GET['kategori'] : null;
$galeriItems = $selectedCategory 
    ? getGaleriByCategory($selectedCategory)
    : getAllGaleri();
?>
<main>
    <section class="hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Galeri Foto</h1>
                <p class="tagline">"Momen Berharga di Sekolah Republik"</p>
            </div>
        </div>
        <div class="hero-image">
            <img src="assets/img/halamanutama.png" alt="Galeri Foto Sekolah">
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Koleksi Foto Sekolah</h2>
            
            <!-- Gallery Filters -->
            <div class="gallery-filters">
                <div class="filter-buttons">
                    <button class="filter-btn <?php echo !$selectedCategory ? 'active' : ''; ?>" 
                            onclick="window.location.href='galeri.php'">
                        Semua
                    </button>
                    <?php foreach($categories as $category): ?>
                    <button class="filter-btn <?php echo $selectedCategory == $category ? 'active' : ''; ?>" 
                            onclick="window.location.href='galeri.php?kategori=<?php echo urlencode($category); ?>'">
                        <?php echo htmlspecialchars($category); ?>
                    </button>
                    <?php endforeach; ?>
                </div>
                
                <?php if($selectedCategory): ?>
                <div class="current-filter">
                    <p>Menampilkan: <strong><?php echo htmlspecialchars($selectedCategory); ?></strong></p>
                    <a href="galeri.php" class="clear-filter">× Hapus Filter</a>
                </div>
                <?php endif; ?>
            </div>

            <!-- Gallery Grid -->
            <?php if(count($galeriItems) > 0): ?>
            <div class="gallery-grid" id="galleryGrid">
                <?php foreach($galeriItems as $item): ?>
                <div class="gallery-item" data-id="<?php echo $item['id']; ?>">
                    <div class="gallery-image">
                        <img src="assets/img/<?php echo $item['file']; ?>" 
                             alt="<?php echo htmlspecialchars($item['judul']); ?>"
                             loading="lazy"
                             width="400"
                             height="300">
                        <div class="gallery-overlay">
                            <div class="overlay-content">
                                <h3><?php echo htmlspecialchars($item['judul']); ?></h3>
                                <p><?php echo htmlspecialchars($item['deskripsi']); ?></p>
                                <span class="image-category"><?php echo $item['kategori']; ?></span>
                                <span class="image-date"><?php echo date('d M Y', strtotime($item['tanggal'])); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div class="no-images">
                <p>Tidak ada gambar dalam kategori ini.</p>
                <a href="galeri.php" class="btn">Lihat Semua Gambar</a>
            </div>
            <?php endif; ?>

            <!-- Gallery Stats -->
            <div class="gallery-stats">
                <p>Total: <strong><?php echo count($galeriItems); ?></strong> gambar 
                   <?php if($selectedCategory): ?>dalam kategori <strong><?php echo htmlspecialchars($selectedCategory); ?></strong><?php endif; ?>
                </p>
            </div>
        </div>
    </section>

    <!-- Lightbox Modal -->
    <div id="lightbox" class="lightbox">
        <div class="lightbox-content">
            <button class="lightbox-close" onclick="closeLightbox()">×</button>
            <button class="lightbox-nav prev" onclick="changeImage(-1)">❮</button>
            <button class="lightbox-nav next" onclick="changeImage(1)">❯</button>
            
            <div class="lightbox-image-container">
                <img id="lightboxImage" src="" alt="">
                <div class="lightbox-info">
                    <h3 id="lightboxTitle"></h3>
                    <p id="lightboxDescription"></p>
                    <div class="lightbox-meta">
                        <span id="lightboxCategory"></span>
                        <span id="lightboxDate"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<style>
/* Gallery Grid - Updated for smaller images */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.gallery-item {
    position: relative;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: var(--shadow);
    cursor: pointer;
    transition: transform 0.3s ease;
    aspect-ratio: 4/3;
    background-color: #f8f9fa;
}

.gallery-item:hover {
    transform: translateY(-5px);
}

.gallery-image {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
}

.gallery-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.gallery-item:hover .gallery-image img {
    transform: scale(1.05);
}

.gallery-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
    opacity: 0;
    transition: opacity 0.3s ease;
    display: flex;
    align-items: flex-end;
    padding: 1rem;
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

.overlay-content {
    color: white;
    transform: translateY(20px);
    transition: transform 0.3s ease;
    width: 100%;
}

.gallery-item:hover .overlay-content {
    transform: translateY(0);
}

.overlay-content h3 {
    font-size: 1rem;
    margin-bottom: 0.5rem;
    color: white;
    line-height: 1.3;
}

.overlay-content p {
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
    opacity: 0.9;
    line-height: 1.4;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.image-category {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background-color: var(--primary);
    color: white;
    border-radius: 15px;
    font-size: 0.75rem;
    font-weight: 500;
    margin-right: 0.5rem;
}

.image-date {
    display: inline-block;
    font-size: 0.75rem;
    color: rgba(255, 255, 255, 0.8);
}

/* Gallery Filters */
.gallery-filters {
    margin-bottom: 2rem;
}

.filter-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-bottom: 1rem;
}

.filter-btn {
    padding: 0.5rem 1.5rem;
    background-color: var(--secondary);
    border: 2px solid var(--gray-light);
    border-radius: 25px;
    color: var(--dark);
    cursor: pointer;
    transition: var(--transition);
    font-family: 'Poppins', sans-serif;
    font-size: 0.9rem;
    font-weight: 500;
}

.filter-btn:hover,
.filter-btn.active {
    background-color: var(--primary);
    color: white;
    border-color: var(--primary);
}

.current-filter {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem;
    background-color: var(--secondary);
    border-radius: 5px;
    margin-bottom: 1rem;
}

.clear-filter {
    color: var(--primary);
    text-decoration: none;
    font-weight: 500;
    padding: 0.25rem 0.5rem;
    border-radius: 3px;
    transition: var(--transition);
}

.clear-filter:hover {
    background-color: var(--primary);
    color: white;
}

/* No Images */
.no-images {
    text-align: center;
    padding: 3rem;
    background: white;
    border-radius: 10px;
    box-shadow: var(--shadow);
    margin: 2rem 0;
}

/* Gallery Stats */
.gallery-stats {
    text-align: center;
    padding: 1rem;
    background-color: var(--secondary);
    border-radius: 5px;
}

/* Lightbox Modal */
.lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.9);
    z-index: 10000;
    padding: 1rem;
    animation: fadeIn 0.3s ease;
}

.lightbox.active {
    display: flex;
    align-items: center;
    justify-content: center;
}

.lightbox-content {
    position: relative;
    max-width: 90%;
    max-height: 90%;
    width: 800px;
}

.lightbox-close {
    position: absolute;
    top: -40px;
    right: 0;
    background: none;
    border: none;
    color: white;
    font-size: 2rem;
    cursor: pointer;
    z-index: 10001;
    transition: color 0.3s ease;
}

.lightbox-close:hover {
    color: var(--primary);
}

.lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.2);
    border: none;
    color: white;
    padding: 0.75rem;
    cursor: pointer;
    font-size: 1.5rem;
    transition: background-color 0.3s ease;
    border-radius: 50%;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.lightbox-nav:hover {
    background-color: var(--primary);
}

.lightbox-nav.prev {
    left: -50px;
}

.lightbox-nav.next {
    right: -50px;
}

.lightbox-image-container {
    position: relative;
    border-radius: 10px;
    overflow: hidden;
    background: black;
}

#lightboxImage {
    width: 100%;
    height: auto;
    max-height: 70vh;
    object-fit: contain;
    display: block;
}

.lightbox-info {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
    color: white;
    padding: 1.5rem;
}

.lightbox-info h3 {
    color: white;
    margin-bottom: 0.5rem;
    font-size: 1.25rem;
}

.lightbox-info p {
    margin-bottom: 0.5rem;
    opacity: 0.9;
    font-size: 0.95rem;
}

.lightbox-meta {
    display: flex;
    gap: 1rem;
    margin-top: 0.5rem;
}

.lightbox-meta span {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    background-color: var(--primary);
    color: white;
    border-radius: 15px;
    font-size: 0.8rem;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Responsive */
@media (max-width: 768px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1rem;
    }
    
    .lightbox-nav {
        position: fixed;
        bottom: 20px;
        top: auto;
        transform: none;
    }
    
    .lightbox-nav.prev {
        left: 20px;
    }
    
    .lightbox-nav.next {
        right: 20px;
    }
    
    .lightbox-close {
        top: 20px;
        right: 20px;
    }
    
    .lightbox-info {
        padding: 1rem;
    }
    
    .lightbox-info h3 {
        font-size: 1rem;
    }
    
    .lightbox-info p {
        font-size: 0.85rem;
    }
}

@media (max-width: 576px) {
    .gallery-grid {
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1rem;
    }
    
    .filter-buttons {
        justify-content: center;
    }
    
    .gallery-item {
        aspect-ratio: 1/1;
    }
    
    .overlay-content h3 {
        font-size: 0.9rem;
    }
    
    .overlay-content p {
        font-size: 0.8rem;
        -webkit-line-clamp: 3;
    }
}

@media (max-width: 400px) {
    .gallery-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
let currentImages = <?php echo json_encode($galeriItems); ?>;
let currentIndex = 0;

// Open lightbox with specific image
function openLightbox(index) {
    currentIndex = index;
    const image = currentImages[index];
    
    document.getElementById('lightboxImage').src = `assets/img/${image.file}`;
    document.getElementById('lightboxTitle').textContent = image.judul;
    document.getElementById('lightboxDescription').textContent = image.deskripsi;
    document.getElementById('lightboxCategory').textContent = image.kategori;
    document.getElementById('lightboxDate').textContent = formatDate(image.tanggal);
    
    document.getElementById('lightbox').classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Close lightbox
function closeLightbox() {
    document.getElementById('lightbox').classList.remove('active');
    document.body.style.overflow = 'auto';
}

// Change image in lightbox
function changeImage(direction) {
    currentIndex = (currentIndex + direction + currentImages.length) % currentImages.length;
    const image = currentImages[currentIndex];
    
    document.getElementById('lightboxImage').src = `assets/img/${image.file}`;
    document.getElementById('lightboxTitle').textContent = image.judul;
    document.getElementById('lightboxDescription').textContent = image.deskripsi;
    document.getElementById('lightboxCategory').textContent = image.kategori;
    document.getElementById('lightboxDate').textContent = formatDate(image.tanggal);
}

// Format date
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { day: 'numeric', month: 'long', year: 'numeric' };
    return date.toLocaleDateString('id-ID', options);
}

// Add click event to gallery items
document.addEventListener('DOMContentLoaded', function() {
    const galleryItems = document.querySelectorAll('.gallery-item');
    galleryItems.forEach((item, index) => {
        item.addEventListener('click', () => openLightbox(index));
    });
    
    // Close lightbox on ESC key
    document.addEventListener('keydown', function(e) {
        if(e.key === 'Escape') {
            closeLightbox();
        }
        if(document.getElementById('lightbox').classList.contains('active')) {
            if(e.key === 'ArrowLeft') changeImage(-1);
            if(e.key === 'ArrowRight') changeImage(1);
        }
    });
    
    // Close lightbox when clicking outside image
    document.getElementById('lightbox').addEventListener('click', function(e) {
        if(e.target === this) {
            closeLightbox();
        }
    });
    
    // Preload images for better performance
    function preloadImages() {
        currentImages.forEach(image => {
            const img = new Image();
            img.src = `assets/img/${image.file}`;
        });
    }
    
    // Start preloading after page loads
    window.addEventListener('load', preloadImages);
});
</script>

<?php include 'partials/footer.php'; ?>