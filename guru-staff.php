<?php
include 'data/guru.php';
$pageTitle = "Guru & Staff";
include 'partials/header.php';
?>

<main>
    <section class="hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Guru & Staff Sekolah Republik</h1>
                <p class="tagline">Tim Pendidik dan Tenaga Kependidikan yang Profesional</p>
            </div>
        </div>
        <div class="hero-image">
            <img src="assets/img/halamanutama.png" alt="Guru & Staff">
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Kepala Sekolah</h2>
            <div class="staff-leader">
                <?php $kepalaSekolah = $guruData['kepala_sekolah'][0]; ?>
                <div class="leader-card">
                    <div class="leader-img">
                        <img src="assets/img/profileguru.png" alt="<?php echo $kepalaSekolah['nama']; ?>">
                    </div>
                    <div class="leader-info">
                        <h3><?php echo $kepalaSekolah['nama']; ?></h3>
                        <p class="position"><?php echo $kepalaSekolah['jabatan']; ?></p>
                        <p><strong>Pendidikan:</strong> <?php echo $kepalaSekolah['pendidikan']; ?></p>
                        <p><strong>Bidang:</strong> <?php echo $kepalaSekolah['bidang']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <h2 class="section-title">Wakil Kepala Sekolah</h2>
            <div class="staff-grid">
                <?php foreach($guruData['wakil_kepala'] as $wakil): ?>
                <div class="staff-card">
                    <div class="staff-img">
                        <img src="assets/img/profileguru.png" alt="<?php echo $wakil['nama']; ?>">
                    </div>
                    <div class="staff-info">
                        <h3><?php echo $wakil['nama']; ?></h3>
                        <p class="position"><?php echo $wakil['jabatan']; ?></p>
                        <p><strong>Pendidikan:</strong> <?php echo $wakil['pendidikan']; ?></p>
                        <p><strong>Bidang:</strong> <?php echo $wakil['bidang']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <h2 class="section-title">Guru</h2>
            <div class="staff-grid">
                <?php foreach($guruData['guru'] as $guru): ?>
                <div class="staff-card">
                    <div class="staff-img">
                        <img src="assets/img/profileguru.png" alt="<?php echo $guru['nama']; ?>">
                    </div>
                    <div class="staff-info">
                        <h3><?php echo $guru['nama']; ?></h3>
                        <p class="position"><?php echo $guru['jabatan']; ?></p>
                        <p><strong>Pendidikan:</strong> <?php echo $guru['pendidikan']; ?></p>
                        <p><strong>Bidang:</strong> <?php echo $guru['bidang']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <h2 class="section-title">Staff & Karyawan</h2>
            <div class="staff-grid">
                <?php foreach($guruData['staff'] as $staff): ?>
                <div class="staff-card">
                    <div class="staff-img">
                        <img src="assets/img/profileguru.png" alt="<?php echo $staff['nama']; ?>">
                    </div>
                    <div class="staff-info">
                        <h3><?php echo $staff['nama']; ?></h3>
                        <p class="position"><?php echo $staff['jabatan']; ?></p>
                        <p><strong>Pendidikan:</strong> <?php echo $staff['pendidikan']; ?></p>
                        <p><strong>Bidang:</strong> <?php echo $staff['bidang']; ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<?php include 'partials/footer.php'; ?>