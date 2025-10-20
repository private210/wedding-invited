<?php
header('Content-Type: application/json');

// Path ke file JSON
$dataFile = '../data/rsvp.json';

// Default data
$defaultData = [
    'ucapan' => [],
    'stats' => [
        'hadir' => 0,
        'tidak' => 0,
        'ragu' => 0
    ]
];

// Baca data dari file
if (file_exists($dataFile)) {
    $jsonContent = file_get_contents($dataFile);
    $data = json_decode($jsonContent, true);

    // Jika data tidak valid, gunakan default
    if ($data === null || !is_array($data)) {
        $data = $defaultData;
    }

    // Pastikan struktur data lengkap
    if (!isset($data['ucapan']) || !is_array($data['ucapan'])) {
        $data['ucapan'] = [];
    }

    // HITUNG ULANG STATISTIK SECARA OTOMATIS DARI DATA UCAPAN
    // Ini memastikan stats selalu akurat
    $calculatedStats = [
        'hadir' => 0,
        'tidak' => 0,
        'ragu' => 0
    ];

    foreach ($data['ucapan'] as $ucapan) {
        if (isset($ucapan['kehadiran'])) {
            $status = $ucapan['kehadiran'];
            if ($status === 'hadir') {
                $calculatedStats['hadir']++;
            } elseif ($status === 'tidak') {
                $calculatedStats['tidak']++;
            } elseif ($status === 'ragu') {
                $calculatedStats['ragu']++;
            }
        }
    }

    // Gunakan stats yang sudah dihitung ulang
    $data['stats'] = $calculatedStats;
} else {
    $data = $defaultData;
}

// Tambahkan informasi total
$data['stats']['total'] = $data['stats']['hadir'] + $data['stats']['tidak'] + $data['stats']['ragu'];

// Tambahkan timestamp terakhir update
$data['last_update'] = date('Y-m-d H:i:s');

echo json_encode($data);
