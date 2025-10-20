<?php
header('Content-Type: application/json');

// OPTIONAL: Tambahkan autentikasi admin di sini
// session_start();
// if (!isset($_SESSION['admin_logged_in'])) {
//     echo json_encode(['success' => false, 'message' => 'Unauthorized']);
//     exit;
// }

// Path ke file JSON
$dataFile = '../data/rsvp.json';

// Validasi request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Ambil ID yang akan dihapus
$id = isset($_POST['id']) ? trim($_POST['id']) : '';

if (empty($id)) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

// Baca data existing
if (!file_exists($dataFile)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
    exit;
}

$jsonContent = file_get_contents($dataFile);
$data = json_decode($jsonContent, true);

if ($data === null || !isset($data['ucapan']) || !is_array($data['ucapan'])) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid']);
    exit;
}

// Cari dan hapus ucapan berdasarkan ID
$found = false;
$newUcapan = [];

foreach ($data['ucapan'] as $ucapan) {
    if (isset($ucapan['id']) && $ucapan['id'] === $id) {
        $found = true;
        // Skip item ini (tidak dimasukkan ke array baru = dihapus)
        continue;
    }
    $newUcapan[] = $ucapan;
}

if (!$found) {
    echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan']);
    exit;
}

// Update data
$data['ucapan'] = $newUcapan;

// Simpan ke file
$jsonData = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
$saved = file_put_contents($dataFile, $jsonData);

if ($saved === false) {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus data']);
    exit;
}

// Response sukses
echo json_encode([
    'success' => true,
    'message' => 'Data berhasil dihapus'
]);
