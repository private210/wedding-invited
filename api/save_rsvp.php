<?php
header('Content-Type: application/json');

// Path ke file JSON
$dataFile = '../data/rsvp.json';

// Pastikan direktori data ada
if (!file_exists('../data')) {
    mkdir('../data', 0777, true);
}

// Validasi input
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Ambil data dari form
$nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
$ucapan = isset($_POST['ucapan']) ? trim($_POST['ucapan']) : '';
$kehadiran = isset($_POST['kehadiran']) ? trim($_POST['kehadiran']) : '';

// Validasi data wajib
if (empty($nama) || empty($ucapan) || empty($kehadiran)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

// Validasi status kehadiran
$validStatus = ['hadir', 'tidak', 'ragu'];
if (!in_array($kehadiran, $validStatus)) {
    echo json_encode(['success' => false, 'message' => 'Status kehadiran tidak valid']);
    exit;
}

// Sanitasi input
$nama = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
$ucapan = htmlspecialchars($ucapan, ENT_QUOTES, 'UTF-8');

// Baca data existing
$data = [];
if (file_exists($dataFile)) {
    $jsonContent = file_get_contents($dataFile);
    $data = json_decode($jsonContent, true);

    if ($data === null || !is_array($data)) {
        $data = ['ucapan' => []];
    }
}

// Pastikan array ucapan ada
if (!isset($data['ucapan']) || !is_array($data['ucapan'])) {
    $data['ucapan'] = [];
}

// Buat data ucapan baru
$newUcapan = [
    'id' => uniqid('rsvp_', true), // ID unik untuk setiap ucapan
    'nama' => $nama,
    'ucapan' => $ucapan,
    'kehadiran' => $kehadiran,
    'tanggal' => date('Y-m-d H:i:s'),
    'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown' // Untuk tracking (opsional)
];

// Tambahkan ke array ucapan (di awal array agar yang baru muncul pertama)
array_unshift($data['ucapan'], $newUcapan);

// TIDAK PERLU UPDATE STATS MANUAL
// Stats akan dihitung otomatis oleh get_rsvp.php
// Tapi kita bisa tetap menyimpan struktur stats kosong untuk kompatibilitas
if (!isset($data['stats'])) {
    $data['stats'] = [
        'hadir' => 0,
        'tidak' => 0,
        'ragu' => 0
    ];
}

// Simpan ke file
$jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
$saved = file_put_contents($dataFile, $jsonData);

if ($saved === false) {
    echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data']);
    exit;
}

// Response sukses
echo json_encode([
    'success' => true,
    'message' => 'Ucapan berhasil disimpan',
    'data' => $newUcapan
]);
