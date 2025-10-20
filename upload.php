<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if ($_FILES['file']['error'] === 0) {
    $file = $_FILES['file']['tmp_name'];
    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    $guests = [];

    foreach (array_slice($rows, 1) as $row) {
        $nama = trim($row[0] ?? '');
        $alamat = trim($row[1] ?? '');

        if ($nama !== '') {
            // 🔹 Biarkan huruf besar tetap
            // Ganti spasi jadi '-', hapus karakter simbol yang tidak perlu
            $slug = preg_replace('/[^A-Za-z0-9\- ]+/', '', $nama);
            $slug = str_replace(' ', '-', $slug);
            $slug = trim($slug, '-');

            // Simpan sesuai format aslinya
            $guests[$slug] = [
                'nama'   => $nama,
                'alamat' => $alamat,
            ];
        }
    }

    // Simpan hasil ke JSON
    file_put_contents('data/guests.json', json_encode($guests, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    header('Location: admin.php');
    exit;
} else {
    echo "Gagal upload file.";
}
