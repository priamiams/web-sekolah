<?php
// Data Guru dan Staff - Simpan sebagai array PHP
$guruData = [
    'kepala_sekolah' => [
        [
            'nama' => 'Putri Ayu, S.Pd.',
            'jabatan' => 'Kepala Sekolah',
            'bidang' => 'Manajemen',
            'pendidikan' => 'S1 Pendidikan'
        ]
    ],
    
    'wakil_kepala' => [
        [
            'nama' => 'Ahmad Pratama, M.Pd.',
            'jabatan' => 'Wakil Kepala Kurikulum',
            'bidang' => 'Kurikulum',
            'pendidikan' => 'S2 Pendidikan'
        ],
        [
            'nama' => 'Rina Lestari, S.Pd.',
            'jabatan' => 'Wakil Kepala Kesiswaan',
            'bidang' => 'Kesiswaan',
            'pendidikan' => 'S1 Pendidikan'
        ],
        [
            'nama' => 'Dimas Saputra, S.T.',
            'jabatan' => 'Wakil Kepala Sarana & Prasarana',
            'bidang' => 'Sarana & Prasarana',
            'pendidikan' => 'S1 Teknik'
        ],
        [
            'nama' => 'Siti Nurhaliza, S.I.Kom.',
            'jabatan' => 'Wakil Kepala Humas',
            'bidang' => 'Humas',
            'pendidikan' => 'S1 Ilmu Komunikasi'
        ]
    ],
    
    'guru' => [
        [
            'nama' => 'Budi Santoso, S.Pd.',
            'jabatan' => 'Guru Matematika',
            'bidang' => 'Matematika',
            'pendidikan' => 'S1 Pendidikan Matematika'
        ],
        [
            'nama' => 'Dewi Anggraini, S.Pd.',
            'jabatan' => 'Guru Bahasa Indonesia',
            'bidang' => 'Bahasa Indonesia',
            'pendidikan' => 'S1 Pendidikan Bahasa Indonesia'
        ],
        [
            'nama' => 'Rizky Maulana, S.Pd.',
            'jabatan' => 'Guru Bahasa Inggris',
            'bidang' => 'Bahasa Inggris',
            'pendidikan' => 'S1 Pendidikan Bahasa Inggris'
        ],
        [
            'nama' => 'Nanda Putri, S.Pd.',
            'jabatan' => 'Guru IPA',
            'bidang' => 'IPA',
            'pendidikan' => 'S1 Pendidikan IPA'
        ],
        [
            'nama' => 'Agus Firmansyah, S.Pd.',
            'jabatan' => 'Guru IPS',
            'bidang' => 'IPS',
            'pendidikan' => 'S1 Pendidikan IPS'
        ]
    ],
    
    'staff' => [
        [
            'nama' => 'Fajar Nugroho',
            'jabatan' => 'Kepala Tata Usaha',
            'bidang' => 'Administrasi',
            'pendidikan' => 'D3 Administrasi'
        ],
        [
            'nama' => 'Maya Sari',
            'jabatan' => 'Staf Administrasi',
            'bidang' => 'Administrasi',
            'pendidikan' => 'S1 Manajemen'
        ],
        [
            'nama' => 'Andi Prakoso',
            'jabatan' => 'Staf IT',
            'bidang' => 'Teknologi Informasi',
            'pendidikan' => 'S1 Teknik Informatika'
        ],
        [
            'nama' => 'Lina Rahmawati',
            'jabatan' => 'Petugas Perpustakaan',
            'bidang' => 'Perpustakaan',
            'pendidikan' => 'S1 Ilmu Perpustakaan'
        ],
        [
            'nama' => 'Rudi Hartono',
            'jabatan' => 'Keamanan',
            'bidang' => 'Keamanan',
            'pendidikan' => 'SLTA'
        ],
        [
            'nama' => 'Slamet Riyadi',
            'jabatan' => 'Kebersihan',
            'bidang' => 'Kebersihan',
            'pendidikan' => 'SLTP'
        ]
    ]
];

// Function to get all teachers and staff
function getAllStaff() {
    global $guruData;
    $allStaff = [];
    
    foreach($guruData as $category => $staffList) {
        foreach($staffList as $staff) {
            $staff['kategori'] = $category;
            $allStaff[] = $staff;
        }
    }
    
    return $allStaff;
}

// Function to get staff by category
function getStaffByCategory($category) {
    global $guruData;
    return isset($guruData[$category]) ? $guruData[$category] : [];
}
?>