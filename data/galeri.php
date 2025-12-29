<?php
// Data Galeri Sekolah - Simpan sebagai array PHP
$galeriData = [
    [
        'id' => 1,
        'file' => 'gambar6.png',
        'judul' => 'Upacara Bendera',
        'deskripsi' => 'Kegiatan upacara bendera setiap hari Senin',
        'kategori' => 'Kegiatan',
        'tanggal' => '2024-03-01',
        'status' => 'aktif'
    ],
    [
        'id' => 2,
        'file' => 'gambar9.png',
        'judul' => 'Laboratorium Komputer',
        'deskripsi' => 'Siswa belajar di laboratorium komputer modern',
        'kategori' => 'Fasilitas',
        'tanggal' => '2024-02-15',
        'status' => 'aktif'
    ],
    [
        'id' => 3,
        'file' => 'gambar8.png',
        'judul' => 'Perpustakaan Sekolah',
        'deskripsi' => 'Perpustakaan dengan koleksi buku lengkap',
        'kategori' => 'Fasilitas',
        'tanggal' => '2024-02-10',
        'status' => 'aktif'
    ],
    [
        'id' => 4,
        'file' => 'gambar7.png',
        'judul' => 'Ekstrakurikuler Pramuka',
        'deskripsi' => 'Kegiatan kepramukaan di lapangan sekolah',
        'kategori' => 'Ekstrakurikuler',
        'tanggal' => '2024-01-25',
        'status' => 'aktif'
    ],
    [
        'id' => 5,
        'file' => 'gambar4.png',
        'judul' => 'Kegiatan Belajar di Kelas',
        'deskripsi' => 'Suasana pembelajaran yang aktif dan interaktif',
        'kategori' => 'Kegiatan',
        'tanggal' => '2024-01-20',
        'status' => 'aktif'
    ],
    [
        'id' => 6,
        'file' => 'gambar10.png',
        'judul' => 'Laboratorium IPA',
        'deskripsi' => 'Eksperimen sains di laboratorium IPA',
        'kategori' => 'Fasilitas',
        'tanggal' => '2024-01-15',
        'status' => 'aktif'
    ],
    [
        'id' => 7,
        'file' => 'gambar3.png',
        'judul' => 'Lapangan Olahraga',
        'deskripsi' => 'Fasilitas olahraga yang lengkap',
        'kategori' => 'Fasilitas',
        'tanggal' => '2024-01-10',
        'status' => 'aktif'
    ],
    [
        'id' => 8,
        'file' => 'gambar5.png',
        'judul' => 'Pentas Seni',
        'deskripsi' => 'Penampilan siswa dalam pentas seni tahunan',
        'kategori' => 'Kegiatan',
        'tanggal' => '2024-01-05',
        'status' => 'aktif'
    ]
];

// Function to get all gallery items
function getAllGaleri() {
    global $galeriData;
    return $galeriData;
}

// Function to get gallery item by ID
function getGaleriById($id) {
    global $galeriData;
    foreach($galeriData as $item) {
        if($item['id'] == $id) {
            return $item;
        }
    }
    return null;
}

// Function to get gallery items by category
function getGaleriByCategory($category) {
    global $galeriData;
    $filtered = array_filter($galeriData, function($item) use ($category) {
        return $item['kategori'] == $category;
    });
    return array_values($filtered);
}

// Function to get categories
function getGaleriCategories() {
    global $galeriData;
    $categories = [];
    foreach($galeriData as $item) {
        if(!in_array($item['kategori'], $categories)) {
            $categories[] = $item['kategori'];
        }
    }
    return $categories;
}

// Function to add new gallery item
function addGaleriItem($data) {
    global $galeriData;
    
    // Generate new ID
    $newId = count($galeriData) + 1;
    
    $newItem = [
        'id' => $newId,
        'file' => $data['file'] ?? 'gambar1.png',
        'judul' => $data['judul'],
        'deskripsi' => $data['deskripsi'],
        'kategori' => $data['kategori'],
        'tanggal' => date('Y-m-d'),
        'status' => 'aktif'
    ];
    
    $galeriData[] = $newItem;
    return $newId;
}

// Function to update gallery item
function updateGaleriItem($id, $data) {
    global $galeriData;
    
    foreach($galeriData as &$item) {
        if($item['id'] == $id) {
            $item['judul'] = $data['judul'] ?? $item['judul'];
            $item['deskripsi'] = $data['deskripsi'] ?? $item['deskripsi'];
            $item['kategori'] = $data['kategori'] ?? $item['kategori'];
            if(isset($data['file'])) {
                $item['file'] = $data['file'];
            }
            $item['tanggal'] = date('Y-m-d');
            return true;
        }
    }
    
    return false;
}

// Function to delete gallery item
function deleteGaleriItem($id) {
    global $galeriData;
    
    foreach($galeriData as $key => $item) {
        if($item['id'] == $id) {
            unset($galeriData[$key]);
            $galeriData = array_values($galeriData);
            return true;
        }
    }
    
    return false;
}
?>