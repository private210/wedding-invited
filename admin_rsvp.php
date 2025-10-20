<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin RSVP Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .table-row:hover {
            background-color: #f8fafc;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-slide-in {
            animation: slideIn 0.5s ease forwards;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-blue-50 to-purple-50 min-h-screen">

    <!-- Header -->
    <header class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        <i class="fas fa-chart-line text-blue-600 mr-3"></i>Admin RSVP Dashboard
                    </h1>
                    <p class="text-gray-600 mt-1">Kelola data kehadiran dan ucapan tamu</p>
                </div>
                <div class="flex gap-3">
                    <button onclick="refreshData()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-sync-alt mr-2"></i>Refresh
                    </button>
                    <button onclick="exportData()" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-download mr-2"></i>Export
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 py-8">

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <!-- Total Tamu -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-6 rounded-xl stat-card animate-slide-in">
                <div class="flex items-center justify-between mb-4">
                    <div class="text-4xl"><i class="fas fa-users"></i></div>
                    <div class="text-right">
                        <div class="text-3xl font-bold" id="totalTamu">0</div>
                        <div class="text-sm opacity-90">Total Tamu</div>
                    </div>
                </div>
                <div class="h-1 bg-white/30 rounded-full mt-2">
                    <div class="h-1 bg-white rounded-full" style="width: 100%"></div>
                </div>
            </div>

            <!-- Hadir -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-6 rounded-xl stat-card animate-slide-in" style="animation-delay: 0.1s">
                <div class="flex items-center justify-between mb-4">
                    <div class="text-4xl"><i class="fas fa-check-circle"></i></div>
                    <div class="text-right">
                        <div class="text-3xl font-bold" id="totalHadir">0</div>
                        <div class="text-sm opacity-90">Hadir</div>
                    </div>
                </div>
                <div class="h-1 bg-white/30 rounded-full mt-2">
                    <div class="h-1 bg-white rounded-full" id="progressHadir" style="width: 0%"></div>
                </div>
            </div>

            <!-- Tidak Hadir -->
            <div class="bg-gradient-to-br from-red-500 to-red-600 text-white p-6 rounded-xl stat-card animate-slide-in" style="animation-delay: 0.2s">
                <div class="flex items-center justify-between mb-4">
                    <div class="text-4xl"><i class="fas fa-times-circle"></i></div>
                    <div class="text-right">
                        <div class="text-3xl font-bold" id="totalTidak">0</div>
                        <div class="text-sm opacity-90">Tidak Hadir</div>
                    </div>
                </div>
                <div class="h-1 bg-white/30 rounded-full mt-2">
                    <div class="h-1 bg-white rounded-full" id="progressTidak" style="width: 0%"></div>
                </div>
            </div>

            <!-- Ragu -->
            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white p-6 rounded-xl stat-card animate-slide-in" style="animation-delay: 0.3s">
                <div class="flex items-center justify-between mb-4">
                    <div class="text-4xl"><i class="fas fa-question-circle"></i></div>
                    <div class="text-right">
                        <div class="text-3xl font-bold" id="totalRagu">0</div>
                        <div class="text-sm opacity-90">Ragu-ragu</div>
                    </div>
                </div>
                <div class="h-1 bg-white/30 rounded-full mt-2">
                    <div class="h-1 bg-white rounded-full" id="progressRagu" style="width: 0%"></div>
                </div>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-search mr-2"></i>Cari Nama/Ucapan
                    </label>
                    <input type="text" id="searchInput" placeholder="Ketik untuk mencari..."
                        class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none transition"
                        onkeyup="filterTable()">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-filter mr-2"></i>Filter Status
                    </label>
                    <select id="filterStatus" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none transition"
                        onchange="filterTable()">
                        <option value="">Semua Status</option>
                        <option value="hadir">Hadir</option>
                        <option value="tidak">Tidak Hadir</option>
                        <option value="ragu">Ragu-ragu</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-sort mr-2"></i>Urutkan
                    </label>
                    <select id="sortOrder" class="w-full px-4 py-2 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:outline-none transition"
                        onchange="filterTable()">
                        <option value="newest">Terbaru</option>
                        <option value="oldest">Terlama</option>
                        <option value="name">Nama (A-Z)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Ucapan Table -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h2 class="text-2xl font-bold text-gray-900">
                    <i class="fas fa-comments text-purple-600 mr-2"></i>Daftar Ucapan & Kehadiran
                    <span class="text-lg font-normal text-gray-600 ml-2">(<span id="displayCount">0</span> data)</span>
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Ucapan</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody" class="divide-y divide-gray-200">
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-spinner fa-spin text-3xl mb-2"></i>
                                <p>Memuat data...</p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </main>

    <script>
        let allData = [];
        let filteredData = [];

        // Load data saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            loadData();
        });

        function loadData() {
            fetch('api/get_rsvp.php')
                .then(response => response.json())
                .then(data => {
                    allData = data.ucapan || [];
                    updateStatistics(data.stats || {});
                    filteredData = [...allData];
                    renderTable();
                })
                .catch(error => {
                    console.error('Error loading data:', error);
                    document.getElementById('tableBody').innerHTML = `
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-red-500">
                                <i class="fas fa-exclamation-triangle text-3xl mb-2"></i>
                                <p>Gagal memuat data</p>
                            </td>
                        </tr>
                    `;
                });
        }

        function updateStatistics(stats) {
            const hadir = stats.hadir || 0;
            const tidak = stats.tidak || 0;
            const ragu = stats.ragu || 0;
            const total = hadir + tidak + ragu;

            document.getElementById('totalTamu').textContent = total;
            document.getElementById('totalHadir').textContent = hadir;
            document.getElementById('totalTidak').textContent = tidak;
            document.getElementById('totalRagu').textContent = ragu;

            // Update progress bars
            if (total > 0) {
                document.getElementById('progressHadir').style.width = ((hadir / total) * 100) + '%';
                document.getElementById('progressTidak').style.width = ((tidak / total) * 100) + '%';
                document.getElementById('progressRagu').style.width = ((ragu / total) * 100) + '%';
            }
        }

        function renderTable() {
            const tbody = document.getElementById('tableBody');
            document.getElementById('displayCount').textContent = filteredData.length;

            if (filteredData.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            <i class="fas fa-inbox text-4xl mb-2"></i>
                            <p>Tidak ada data yang ditampilkan</p>
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = filteredData.map((item, index) => {
                const statusConfig = {
                    hadir: {
                        color: 'bg-green-100 text-green-700',
                        icon: 'check-circle',
                        text: 'Hadir'
                    },
                    tidak: {
                        color: 'bg-red-100 text-red-700',
                        icon: 'times-circle',
                        text: 'Tidak Hadir'
                    },
                    ragu: {
                        color: 'bg-yellow-100 text-yellow-700',
                        icon: 'question-circle',
                        text: 'Ragu-ragu'
                    }
                };

                const status = statusConfig[item.kehadiran] || statusConfig.ragu;

                return `
                    <tr class="table-row">
                        <td class="px-6 py-4 text-sm text-gray-900">${index + 1}</td>
                        <td class="px-6 py-4">
                            <div class="font-semibold text-gray-900">${escapeHtml(item.nama)}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="badge ${status.color}">
                                <i class="fas fa-${status.icon}"></i>
                                ${status.text}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-700 italic">"${escapeHtml(item.ucapan)}"</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">
                            <i class="far fa-clock mr-1"></i>${item.tanggal || 'Baru saja'}
                        </td>
                        <td class="px-6 py-4">
                            <button onclick="viewDetail(${index})" class="text-blue-600 hover:text-blue-800 mr-2" title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button onclick="deleteItem(${index})" class="text-red-600 hover:text-red-800" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('filterStatus').value;
            const sortOrder = document.getElementById('sortOrder').value;

            // Filter
            filteredData = allData.filter(item => {
                const matchSearch = item.nama.toLowerCase().includes(searchTerm) ||
                    item.ucapan.toLowerCase().includes(searchTerm);
                const matchStatus = !statusFilter || item.kehadiran === statusFilter;
                return matchSearch && matchStatus;
            });

            // Sort
            if (sortOrder === 'newest') {
                filteredData.reverse();
            } else if (sortOrder === 'name') {
                filteredData.sort((a, b) => a.nama.localeCompare(b.nama));
            }

            renderTable();
        }

        function viewDetail(index) {
            const item = filteredData[index];
            alert(`Nama: ${item.nama}\nStatus: ${item.kehadiran}\nUcapan: ${item.ucapan}\nTanggal: ${item.tanggal || 'Baru saja'}`);
        }

        function deleteItem(index) {
            const item = filteredData[index];

            if (confirm(`Yakin ingin menghapus ucapan dari "${item.nama}"?`)) {
                // Kirim request delete ke server
                const formData = new FormData();
                formData.append('id', item.id);

                fetch('api/delete_rsvp.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Data berhasil dihapus!');
                            loadData(); // Reload data
                        } else {
                            alert('Gagal menghapus data: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan saat menghapus data');
                    });
            }
        }

        function refreshData() {
            loadData();
            document.getElementById('searchInput').value = '';
            document.getElementById('filterStatus').value = '';
            document.getElementById('sortOrder').value = 'newest';
        }

        function exportData() {
            const csv = convertToCSV(filteredData);
            downloadCSV(csv, 'rsvp_data.csv');
        }

        function convertToCSV(data) {
            const headers = ['No', 'Nama', 'Status Kehadiran', 'Ucapan', 'Tanggal'];
            const rows = data.map((item, index) => [
                index + 1,
                item.nama,
                item.kehadiran,
                item.ucapan,
                item.tanggal || 'Baru saja'
            ]);

            const csvContent = [
                headers.join(','),
                ...rows.map(row => row.map(cell => `"${cell}"`).join(','))
            ].join('\n');

            return csvContent;
        }

        function downloadCSV(csv, filename) {
            const blob = new Blob([csv], {
                type: 'text/csv;charset=utf-8;'
            });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', filename);
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
    </script>

</body>

</html>