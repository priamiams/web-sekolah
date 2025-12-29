<?php
// Set judul halaman
$pageTitle = "Beranda - Sekolah Republik";
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <?php include 'partials/header.php'; ?>
</head>
<body>
    <?php include 'partials/header.php'; ?>
    
    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-overlay">
                <div class="hero-content">
                    <h1>SEKOLAH REPUBLIK</h1>
                    <p class="tagline">"Membentuk Generasi Cerdas, Berkarakter, dan Berdaya Saing Global"</p>
                    <a href="#tentang" class="btn-hero">Jelajahi Sekolah Kami</a>
                </div>
            </div>
            <div class="hero-image">
                <img src="assets/img/halamanutama.png" alt="Sekolah Republik">
            </div>
        </section>

        <!-- Tentang Sekolah -->
        <section id="tentang" class="section about">
            <div class="container">
                <h2 class="section-title">Tentang Sekolah Republik</h2>
                <div class="about-content">
                    <p>SEKOLAH REPUBLIK adalah sekolah menengah fiktif yang berkomitmen pada pendidikan berkualitas, pembentukan karakter, dan pemanfaatan teknologi modern untuk mencetak generasi berdaya saing global.</p>
                    <div class="motto">
                        <h3>Motto Kami</h3>
                        <p class="quote">"Belajar dengan Integritas, Berkarya untuk Negeri."</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Visi & Misi -->
        <section class="section vision-mission">
            <div class="container">
                <div class="grid-2">
                    <div class="vision">
                        <h2>Visi</h2>
                        <p>"Menjadi lembaga pendidikan unggulan yang menghasilkan generasi berkarakter, berprestasi, dan siap menghadapi tantangan global dengan berlandaskan nilai kebangsaan."</p>
                    </div>
                    <div class="mission">
                        <h2>Misi</h2>
                        <ol>
                            <li>Menyelenggarakan pendidikan berkualitas dan berkarakter</li>
                            <li>Mengintegrasikan teknologi dalam pembelajaran</li>
                            <li>Menanamkan nilai disiplin, integritas, dan tanggung jawab</li>
                            <li>Mengembangkan potensi akademik dan non-akademik</li>
                            <li>Membangun budaya kolaborasi dan kepedulian sosial</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <!-- Nilai Sekolah -->
        <section class="section values">
            <div class="container">
                <h2 class="section-title">Nilai Sekolah</h2>
                <div class="value-cards">
                    <div class="value-card">
                        <div class="value-icon">I</div>
                        <h3>Integritas</h3>
                        <p>Bertindak sesuai dengan nilai-nilai moral dan etika</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">D</div>
                        <h3>Disiplin</h3>
                        <p>Konsisten dalam penerapan aturan dan tanggung jawab</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">I</div>
                        <h3>Inovasi</h3>
                        <p>Terus berinovasi dalam proses pembelajaran</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">K</div>
                        <h3>Kolaborasi</h3>
                        <p>Bekerja sama untuk mencapai tujuan bersama</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">N</div>
                        <h3>Nasionalisme</h3>
                        <p>Cinta tanah air dan bangga sebagai bangsa Indonesia</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Program Unggulan -->
        <section class="section programs">
            <div class="container">
                <h2 class="section-title">Program Unggulan</h2>
                <div class="program-cards">
                    <div class="program-card">
                        <h3>Program Bilingual</h3>
                        <p>Pembelajaran dalam dua bahasa untuk persiapan global</p>
                    </div>
                    <div class="program-card">
                        <h3>Teknologi Pendidikan</h3>
                        <p>Integrasi teknologi dalam setiap aspek pembelajaran</p>
                    </div>
                    <div class="program-card">
                        <h3>Pengembangan Karakter</h3>
                        <p>Program khusus untuk pembentukan karakter siswa</p>
                    </div>
                    <div class="program-card">
                        <h3>Ekstrakurikuler Lengkap</h3>
                        <p>Beragam kegiatan untuk pengembangan bakat dan minat</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <?php include 'partials/footer.php'; ?>
</body>
</html>