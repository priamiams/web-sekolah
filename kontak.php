<?php
$pageTitle = "Kontak Kami";
include 'partials/header.php';

// Process contact form submission
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    // Basic validation
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $errorMessage = 'Harap isi semua field yang wajib diisi.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMessage = 'Format email tidak valid.';
    } else {
        // Simulate sending email (in a real application, you would use mail() function)
        $to = "info@sekolahrepublik.sch.id";
        $headers = "From: $email\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";
        
        $emailBody = "Nama: $name\n";
        $emailBody .= "Email: $email\n";
        $emailBody .= "Telepon: $phone\n";
        $emailBody .= "Subjek: $subject\n\n";
        $emailBody .= "Pesan:\n$message\n";
        
        // In a real application, you would use:
        // mail($to, $subject, $emailBody, $headers);
        
        $successMessage = 'Terima kasih! Pesan Anda telah berhasil dikirim. Kami akan menghubungi Anda segera.';
        
        // Clear form
        $_POST = [];
    }
}
?>
<main>
    <section class="hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Kontak Kami</h1>
                <p class="tagline">"Siap Melayani dan Berkomunikasi"</p>
            </div>
        </div>
        <div class="hero-image">
            <img src="assets/img/halamanutama.png" alt="Kontak Sekolah">
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="contact-container">
                <div class="contact-info">
                    <h2 class="section-title">Informasi Kontak</h2>
                    
                    <div class="contact-details">
                        <div class="contact-item">
                            <div class="contact-icon">📍</div>
                            <div class="contact-text">
                                <h3>Alamat Sekolah</h3>
                                <p>Jl. Pendidikan No. 123<br>
                                Jakarta Pusat 10110<br>
                                DKI Jakarta, Indonesia</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">📞</div>
                            <div class="contact-text">
                                <h3>Telepon & Fax</h3>
                                <p>Telepon: (021) 1234-5678<br>
                                Fax: (021) 1234-5679<br>
                                Hotline: 0812-3456-7890</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">✉️</div>
                            <div class="contact-text">
                                <h3>Email</h3>
                                <p>Informasi: info@sekolahrepublik.sch.id<br>
                                Pendaftaran: ppdb@sekolahrepublik.sch.id<br>
                                Humas: humas@sekolahrepublik.sch.id</p>
                            </div>
                        </div>
                        
                        <div class="contact-item">
                            <div class="contact-icon">⏰</div>
                            <div class="contact-text">
                                <h3>Jam Operasional</h3>
                                <p>Senin - Jumat: 07:00 - 16:00 WIB<br>
                                Sabtu: 08:00 - 14:00 WIB<br>
                                Minggu & Hari Libur: Tutup</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="contact-map">
                        <h3>Lokasi Sekolah</h3>
                        <div class="map-placeholder">
                            <div class="map-mockup">
                                <div class="map-pin">📍</div>
                                <p>Peta Lokasi Sekolah Republik</p>
                                <p class="map-note">[Google Maps akan ditampilkan di sini]</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="contact-form-container">
                    <h2 class="section-title">Kirim Pesan</h2>
                    
                    <?php if($successMessage): ?>
                    <div class="alert alert-success">
                        <?php echo $successMessage; ?>
                    </div>
                    <?php endif; ?>
                    
                    <?php if($errorMessage): ?>
                    <div class="alert alert-error">
                        <?php echo $errorMessage; ?>
                    </div>
                    <?php endif; ?>
                    
                    <form id="contactForm" method="POST" action="" class="contact-form">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Nama Lengkap *</label>
                                <input type="text" id="name" name="name" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>" 
                                       required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">Alamat Email *</label>
                                <input type="email" id="email" name="email" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" 
                                       required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Nomor Telepon</label>
                                <input type="tel" id="phone" name="phone" class="form-control" 
                                       value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="subject">Subjek *</label>
                                <select id="subject" name="subject" class="form-control" required>
                                    <option value="">Pilih Subjek</option>
                                    <option value="Informasi Sekolah" <?php echo ($_POST['subject'] ?? '') == 'Informasi Sekolah' ? 'selected' : ''; ?>>Informasi Sekolah</option>
                                    <option value="Pendaftaran Siswa Baru" <?php echo ($_POST['subject'] ?? '') == 'Pendaftaran Siswa Baru' ? 'selected' : ''; ?>>Pendaftaran Siswa Baru</option>
                                    <option value="Kemitraan" <?php echo ($_POST['subject'] ?? '') == 'Kemitraan' ? 'selected' : ''; ?>>Kemitraan</option>
                                    <option value="Keluhan" <?php echo ($_POST['subject'] ?? '') == 'Keluhan' ? 'selected' : ''; ?>>Keluhan</option>
                                    <option value="Lainnya" <?php echo ($_POST['subject'] ?? '') == 'Lainnya' ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="message">Pesan Anda *</label>
                            <textarea id="message" name="message" class="form-control" rows="6" 
                                      required><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                            <div class="char-count">
                                <span id="charCount">0</span> / 1000 karakter
                            </div>
                        </div>
                        
                        <div class="form-footer">
                            <button type="submit" class="btn btn-submit">Kirim Pesan</button>
                            <button type="reset" class="btn btn-reset">Reset Form</button>
                        </div>
                        
                        <div class="form-note">
                            <p>* Field wajib diisi</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-light">
        <div class="container">
            <h2 class="section-title">Frequently Asked Questions (FAQ)</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <button class="faq-question">Bagaimana cara mendaftar menjadi siswa baru?</button>
                    <div class="faq-answer">
                        <p>Pendaftaran dapat dilakukan secara online melalui website kami atau datang langsung ke sekolah. Persyaratan lengkap dapat dilihat di halaman Penerimaan Siswa Baru.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">Apakah ada program beasiswa?</button>
                    <div class="faq-answer">
                        <p>Ya, kami menyediakan berbagai program beasiswa untuk siswa berprestasi baik akademik maupun non-akademik. Informasi detail dapat menghubungi bagian kesiswaan.</p>
                    </div>
                </div>
                
                <div class="faq-item">
                    <button class="faq-question">Jam berapa sekolah buka untuk kunjungan orang tua?</button>
                    <div class="faq-answer">
                        <p>Sekolah menerima kunjungan orang tua setiap hari kerja pukul 09:00 - 15:00 WIB. Untuk kunjungan di luar jam tersebut, harap membuat janji terlebih dahulu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
.contact-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    margin-top: 2rem;
}

.contact-info {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.contact-details {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.contact-item {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    padding: 1rem;
    background: white;
    border-radius: 10px;
    box-shadow: var(--shadow);
    transition: var(--transition);
}

.contact-item:hover {
    transform: translateX(5px);
}

.contact-icon {
    font-size: 2rem;
    min-width: 60px;
    height: 60px;
    background-color: var(--secondary);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.contact-text h3 {
    margin-bottom: 0.5rem;
    color: var(--dark);
}

.contact-text p {
    color: var(--gray);
    line-height: 1.6;
}

.contact-map {
    margin-top: 1rem;
}

.map-placeholder {
    margin-top: 1rem;
    background-color: var(--secondary);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow);
}

.map-mockup {
    padding: 2rem;
    text-align: center;
    background: linear-gradient(135deg, var(--secondary), var(--gray-light));
}

.map-pin {
    font-size: 3rem;
    margin-bottom: 1rem;
}

.map-mockup p {
    margin-bottom: 0.5rem;
    color: var(--dark);
}

.map-note {
    font-size: 0.9rem;
    color: var(--gray);
    font-style: italic;
}

.contact-form-container {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: var(--shadow);
}

.alert {
    padding: 1rem;
    border-radius: 5px;
    margin-bottom: 1.5rem;
    font-weight: 500;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}

.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.contact-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1rem;
}

.form-group {
    margin-bottom: 0;
}

.char-count {
    text-align: right;
    font-size: 0.8rem;
    color: var(--gray);
    margin-top: 0.25rem;
}

.form-footer {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.btn-submit {
    background-color: var(--primary);
    color: white;
    padding: 0.75rem 2rem;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 500;
    transition: var(--transition);
    flex: 1;
}

.btn-submit:hover {
    background-color: var(--primary-dark);
}

.btn-reset {
    background-color: var(--gray-light);
    color: var(--dark);
    padding: 0.75rem 2rem;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: 500;
    transition: var(--transition);
    flex: 1;
}

.btn-reset:hover {
    background-color: var(--gray);
    color: white;
}

.form-note {
    text-align: center;
    color: var(--gray);
    font-size: 0.9rem;
    margin-top: 1rem;
}

.faq-container {
    max-width: 800px;
    margin: 0 auto;
}

.faq-item {
    margin-bottom: 1rem;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: var(--shadow);
}

.faq-question {
    width: 100%;
    padding: 1.5rem;
    background-color: white;
    border: none;
    text-align: left;
    font-family: 'Poppins', sans-serif;
    font-size: 1.1rem;
    font-weight: 500;
    color: var(--dark);
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: var(--transition);
}

.faq-question:hover {
    background-color: var(--secondary);
}

.faq-question::after {
    content: '▼';
    font-size: 0.8rem;
    transition: transform 0.3s ease;
}

.faq-question.active::after {
    transform: rotate(180deg);
}

.faq-answer {
    padding: 0;
    background-color: white;
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease, padding 0.3s ease;
}

.faq-answer.active {
    padding: 1.5rem;
    max-height: 500px;
    border-top: 1px solid var(--gray-light);
}

.faq-answer p {
    margin: 0;
    color: var(--gray);
    line-height: 1.6;
}

@media (max-width: 992px) {
    .contact-container {
        grid-template-columns: 1fr;
    }
    
    .form-row {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .contact-form-container {
        padding: 1.5rem;
    }
    
    .form-footer {
        flex-direction: column;
    }
}
</style>

<script>
// Character counter for message textarea
document.addEventListener('DOMContentLoaded', function() {
    const messageTextarea = document.getElementById('message');
    const charCount = document.getElementById('charCount');
    
    if(messageTextarea && charCount) {
        charCount.textContent = messageTextarea.value.length;
        
        messageTextarea.addEventListener('input', function() {
            charCount.textContent = this.value.length;
            
            if(this.value.length > 1000) {
                charCount.style.color = 'var(--primary)';
            } else {
                charCount.style.color = 'var(--gray)';
            }
        });
    }
    
    // FAQ functionality
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const isActive = answer.classList.contains('active');
            
            // Close all answers
            document.querySelectorAll('.faq-answer').forEach(a => {
                a.classList.remove('active');
                a.previousElementSibling.classList.remove('active');
            });
            
            // Open current if it was closed
            if(!isActive) {
                answer.classList.add('active');
                this.classList.add('active');
            }
        });
    });
    
    // Form validation
    const contactForm = document.getElementById('contactForm');
    if(contactForm) {
        contactForm.addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            const email = document.getElementById('email').value.trim();
            const subject = document.getElementById('subject').value;
            const message = document.getElementById('message').value.trim();
            
            let isValid = true;
            let errorMessage = '';
            
            // Reset previous errors
            document.querySelectorAll('.form-control').forEach(input => {
                input.classList.remove('error');
            });
            
            // Validate name
            if(!name) {
                document.getElementById('name').classList.add('error');
                isValid = false;
                errorMessage = 'Nama harus diisi';
            }
            
            // Validate email
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if(!email) {
                document.getElementById('email').classList.add('error');
                isValid = false;
                errorMessage = 'Email harus diisi';
            } else if(!emailPattern.test(email)) {
                document.getElementById('email').classList.add('error');
                isValid = false;
                errorMessage = 'Format email tidak valid';
            }
            
            // Validate subject
            if(!subject) {
                document.getElementById('subject').classList.add('error');
                isValid = false;
                errorMessage = 'Subjek harus dipilih';
            }
            
            // Validate message
            if(!message) {
                document.getElementById('message').classList.add('error');
                isValid = false;
                errorMessage = 'Pesan harus diisi';
            } else if(message.length > 1000) {
                document.getElementById('message').classList.add('error');
                isValid = false;
                errorMessage = 'Pesan maksimal 1000 karakter';
            }
            
            if(!isValid) {
                e.preventDefault();
                alert(errorMessage);
            }
        });
    }
});

// Add error class style
const style = document.createElement('style');
style.textContent = `
    .form-control.error {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.1) !important;
    }
`;
document.head.appendChild(style);
</script>

<?php include 'partials/footer.php'; ?>