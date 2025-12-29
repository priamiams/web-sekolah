<?php
// Data Berita Sekolah - Simpan sebagai array PHP
$beritaData = [
    [
        'id' => 1,
        'judul' => 'Sekolah Republik Raih Akreditasi A',
        'slug' => 'sekolah-republik-raih-akreditasi-a',
        'isi' => 'Sekolah Republik dengan bangga mengumumkan bahwa kami telah meraih akreditasi A dari Badan Akreditasi Nasional. Penilaian ini merupakan bukti komitmen kami dalam menyelenggarakan pendidikan berkualitas tinggi.',
        'ringkasan' => 'Sekolah Republik meraih akreditasi A, menandakan kualitas pendidikan terbaik.',
        'tanggal' => '2024-03-15',
        'penulis' => 'Tim Humas',
        'kategori' => 'Prestasi',
        'gambar' => 'gambar1.png'
    ],
    [
        'id' => 2,
        'judul' => 'Peringatan Hari Pendidikan Nasional 2024',
        'slug' => 'peringatan-hari-pendidikan-nasional-2024',
        'isi' => 'Sekolah Republik menggelar serangkaian acara untuk memperingati Hari Pendidikan Nasional. Acara diisi dengan berbagai lomba, pentas seni, dan seminar pendidikan untuk meningkatkan kesadaran akan pentingnya pendidikan.',
        'ringkasan' => 'Berbagai kegiatan dilaksanakan dalam rangka memperingati Hardiknas 2024.',
        'tanggal' => '2024-05-02',
        'penulis' => 'Siti Nurhaliza',
        'kategori' => 'Kegiatan',
        'gambar' => 'gambar2.png'
    ],
    [
        'id' => 3,
        'judul' => 'Peluncuran Laboratorium Teknologi Terbaru',
        'slug' => 'peluncuran-laboratorium-teknologi-terbaru',
        'isi' => 'Laboratorium teknologi baru telah resmi dibuka dengan fasilitas terkini termasuk komputer terbaru, perangkat robotika, dan peralatan digital lainnya. Laboratorium ini akan mendukung program pembelajaran berbasis teknologi.',
        'ringkasan' => 'Laboratorium teknologi dengan fasilitas modern resmi beroperasi.',
        'tanggal' => '2024-02-28',
        'penulis' => 'Andi Prakoso',
        'kategori' => 'Fasilitas',
        'gambar' => 'gambar3.png'
    ],
    [
        'id' => 4,
        'judul' => 'Siswa Sekolah Republik Juara Olimpiade Matematika',
        'slug' => 'siswa-sekolah-republik-juara-olimpiade-matematika',
        'isi' => 'Dua siswa Sekolah Republik berhasil meraih juara pertama dan kedua dalam Olimpiade Matematika tingkat kota. Prestasi ini menunjukkan kualitas pembelajaran matematika di sekolah kami.',
        'ringkasan' => 'Siswa berprestasi meraih juara dalam kompetisi matematika.',
        'tanggal' => '2024-04-10',
        'penulis' => 'Budi Santoso',
        'kategori' => 'Prestasi',
        'gambar' => 'gambar4.png'
    ],
    [
        'id' => 5,
        'judul' => 'Workshop Parenting untuk Orang Tua Siswa',
        'slug' => 'workshop-parenting-untuk-orang-tua-siswa',
        'isi' => 'Sekolah mengadakan workshop parenting dengan tema "Mendampingi Anak di Era Digital". Workshop ini dihadiri oleh ratusan orang tua siswa dan menghadirkan pakar parenting ternama.',
        'ringkasan' => 'Workshop parenting sukses dilaksanakan dengan antusiasme tinggi.',
        'tanggal' => '2024-03-20',
        'penulis' => 'Rina Lestari',
        'kategori' => 'Parenting',
        'gambar' => 'gambar1.png'
    ],
    [
        'id' => 6,
        'judul' => 'Penerimaan Siswa Baru Tahun Ajaran 2024/2025',
        'slug' => 'penerimaan-siswa-baru-tahun-ajaran-2024-2025',
        'isi' => 'Pendaftaran siswa baru untuk tahun ajaran 2024/2025 telah dibuka. Terdapat beberapa jalur penerimaan termasuk prestasi akademik, non-akademik, dan reguler. Kuota terbatas untuk setiap kelas.',
        'ringkasan' => 'Pendaftaran siswa baru tahun ajaran 2024/2025 telah dimulai.',
        'tanggal' => '2024-01-15',
        'penulis' => 'Tim Penerimaan',
        'kategori' => 'Pengumuman',
        'gambar' => 'gambar2.png'
    ]
];

// Function to get all news
function getAllBerita() {
    global $beritaData;
    return $beritaData;
}

// Function to get news by ID
function getBeritaById($id) {
    global $beritaData;
    foreach($beritaData as $berita) {
        if($berita['id'] == $id) {
            return $berita;
        }
    }
    return null;
}

// Function to get news by category
function getBeritaByCategory($category) {
    global $beritaData;
    $filtered = array_filter($beritaData, function($berita) use ($category) {
        return $berita['kategori'] == $category;
    });
    return array_values($filtered);
}

// Function to get latest news
function getLatestBerita($limit = 3) {
    global $beritaData;
    $sorted = $beritaData;
    usort($sorted, function($a, $b) {
        return strtotime($b['tanggal']) - strtotime($a['tanggal']);
    });
    return array_slice($sorted, 0, $limit);
}

// Function to get categories
function getCategories() {
    global $beritaData;
    $categories = [];
    foreach($beritaData as $berita) {
        if(!in_array($berita['kategori'], $categories)) {
            $categories[] = $berita['kategori'];
        }
    }
    return $categories;
}
?>