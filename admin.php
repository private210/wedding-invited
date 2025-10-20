<?php
$data = [];
if (file_exists('data/guests.json')) {
    $data = json_decode(file_get_contents('data/guests.json'), true);
}

// Nama event diambil dari pasangan pengantin
$eventSlug = "Dima&Rendi";

// URL dasar domain
$baseURL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http");
$baseURL .= "://" . $_SERVER['HTTP_HOST'] . "/";
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Undangan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-blue-50 text-gray-700">
    <div class="max-w-4xl mx-auto py-10 px-4">
        <h1 class="text-2xl font-bold text-center text-blue-700 mb-8">
            Admin Panel - <?= htmlspecialchars(ucwords(str_replace('&', ' & ', $eventSlug))) ?>
        </h1>

        <!-- Upload Excel -->
        <div class="bg-white shadow p-6 rounded-xl mb-10">
            <h2 class="text-lg font-semibold mb-4">Upload Daftar Tamu (Excel)</h2>
            <form action="upload.php" method="post" enctype="multipart/form-data" class="flex gap-4">
                <input type="file" name="file" accept=".xlsx" required class="flex-1 border p-2 rounded">
                <button class="bg-blue-600 text-white px-4 py-2 rounded">Upload</button>
            </form>
        </div>

        <!-- Daftar Link Undangan -->
        <div class="bg-white shadow p-6 rounded-xl">
            <h2 class="text-lg font-semibold mb-4">Daftar Link Undangan</h2>
            <?php if (empty($data)): ?>
                <p class="text-gray-500">Belum ada tamu diunggah.</p>
            <?php else: ?>
                <table class="w-full text-sm border">
                    <thead>
                        <tr class="bg-blue-100">
                            <th class="p-2 border">No</th>
                            <th class="p-2 border">Nama</th>
                            <th class="p-2 border">Alamat</th>
                            <th class="p-2 border">Link Undangan</th>
                            <th class="p-2 border">Salin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1;
                        foreach ($data as $slug => $guest): ?>
                            <?php
                            // Buat link seperti: domain.com/candra&nindya?tamu=NamaTamu
                            $linkPretty = $baseURL . "{$eventSlug}?undangan=" . urlencode($guest['nama']);
                            ?>
                            <tr class="hover:bg-blue-50">
                                <td class="p-2 border text-center"><?= $i++ ?></td>
                                <td class="p-2 border"><?= htmlspecialchars($guest['nama']) ?></td>
                                <td class="p-2 border"><?= htmlspecialchars($guest['alamat'] ?? '-') ?></td>
                                <td class="p-2 border text-blue-600 truncate">
                                    <a href="<?= $linkPretty ?>" target="_blank"><?= $linkPretty ?></a>
                                </td>
                                <td class="p-2 border text-center">
                                    <button onclick="copyLink('<?= $linkPretty ?>')" class="bg-blue-500 text-white px-3 py-1 rounded">Salin</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function copyLink(link) {
            navigator.clipboard.writeText(link);
            alert("Link berhasil disalin: " + link);
        }
    </script>
</body>

</html>