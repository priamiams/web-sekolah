    <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <h3>Sekolah Republik</h3>
                    </div>
                    <p>Membentuk Generasi Cerdas, Berkarakter, dan Berdaya Saing Global</p>
                    <div class="footer-admin-link">
                        <?php if(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in']): ?>
                            <a href="admin/dashboard.php" class="btn-admin">⚙️ Admin Panel</a>
                        <?php else: ?>
                            <a href="admin/login.php" class="btn-login">🔑 Login Admin</a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h4>Menu Utama</h4>
                    <ul>
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="profil.php">Profil Sekolah</a></li>
                        <li><a href="akademik.php">Akademik</a></li>
                        <li><a href="guru-staff.php">Guru & Staff</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Informasi</h4>
                    <ul>
                        <li><a href="berita.php">Berita & Artikel</a></li>
                        <li><a href="galeri.php">Galeri Foto</a></li>
                        <li><a href="kontak.php">Kontak Kami</a></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Kontak</h4>
                    <p>Jl. Pendidikan No. 123<br>
                    Jakarta Pusat, Indonesia</p>
                    <p>Email: info@sekolahrepublik.sch.id</p>
                    <p>Telepon: (021) 1234-5678</p>
                </div>
            </div>
            
            <div class="copyright">
                <p>&copy; <?php echo date('Y'); ?> Sekolah Republik. Hak Cipta Dilindungi.</p>
                <p>Portofolio Priamiams Web Developer - Semua Aset Gambar Dan Nama Hanyalah Fiktif Belaka</p>
                <p style="margin-top: 0.5rem; font-size: 0.9rem; color: var(--gray-light);">
                    <a href="admin/login.php" style="color: var(--gray-light); text-decoration: underline;">
                        Login Admin Demo: admin / admin123
                    </a>
                </p>
            </div>
        </div>
    </footer>
    
    <script src="assets/js/script.js"></script>
</body>
</html>