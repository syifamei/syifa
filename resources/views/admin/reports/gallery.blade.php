<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Galeri - {{ $generatedAt }}</title>
    <style>
        /* ========================================
           PROFESSIONAL PDF STYLING - BLUE THEME
           ======================================== */
        
        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            font-size: 10.5px;
            line-height: 1.6;
            color: #333333;
            margin: 0;
            padding: 25px;
            background: #ffffff;
        }
        
        /* Header Section */
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 18px;
            background: #ffffff;
            padding-top: 12px;
        }
        
        .header h1 {
            margin: 0 0 8px 0;
            font-size: 22px;
            font-weight: 700;
            color: #1a2b6b;
            letter-spacing: 0.2px;
        }
        
        .header p {
            margin: 4px 0;
            color: #333333;
            font-size: 10px;
            line-height: 1.6;
        }
        
        .header p strong {
            color: #1a2b6b;
            font-weight: 700;
        }
        
        /* Statistics Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 35px;
        }
        
        .stat-card {
            background: #dbeafe;
            border: 1px solid #93c5fd;
            border-radius: 6px;
            padding: 14px 12px;
            text-align: center;
            box-shadow: none;
        }
        
        .stat-number {
            font-size: 20px;
            font-weight: 700;
            color: #1a2b6b;
            margin-bottom: 5px;
            letter-spacing: -0.2px;
        }
        
        .stat-label {
            font-size: 8px;
            color: #374151;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.4px;
        }
        
        /* Section Styling */
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #1a2b6b;
            margin-bottom: 12px;
            border-bottom: 2px solid #d1d5db;
            padding-bottom: 6px;
        }
        
        .section p {
            margin-bottom: 12px;
            line-height: 1.7;
        }
        
        /* Professional Table Styling - Blue Theme */
        .table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            margin-bottom: 18px;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: none;
        }
        
        .table th,
        .table td {
            border: 1px solid #d1d5db;
            padding: 8px 7px;
            text-align: left;
        }
        
        .table th {
            background: #3b82f6;
            color: #ffffff;
            font-weight: 700;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-color: #3b82f6;
        }
        
        .table tbody tr {
            background: #ffffff;
        }
        
        .table tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        
        .table tbody tr:hover {
            background: #f3f4f6;
        }
        
        .table td {
            font-size: 9px;
            color: #333333;
            border-color: #d1d5db;
        }
        
        .table td strong {
            font-weight: 700;
            color: #1a2b6b;
        }
        
        .table tfoot {
            background: #f3f4f6;
            border-top: 2px solid #d1d5db;
        }
        
        .table tfoot td {
            padding: 10px 7px;
            font-weight: 700;
            color: #1a2b6b;
            font-size: 9px;
            border-color: #d1d5db;
        }
        
        /* Text Alignment */
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        /* Enhanced Badge Styling - Blue Theme */
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 8px;
            font-weight: 700;
            border-radius: 3px;
            color: white;
            letter-spacing: 0.1px;
        }
        
        .badge-success {
            background: #10b981;
        }
        
        .badge-warning {
            background: #f59e0b;
            color: #ffffff;
        }
        
        .badge-info {
            background: #3b82f6;
        }
        
        /* Footer Styling */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8.5px;
            color: #666666;
            border-top: 2px solid #bbdefb;
            padding-top: 12px;
            line-height: 1.7;
        }
        
        .footer p {
            margin: 4px 0;
        }
        
        /* Page Break */
        .page-break {
            page-break-before: always;
        }
        
        /* Typography Enhancements */
        strong {
            font-weight: 700;
            color: #1a2b6b;
        }
        
        /* Spacing & Layout */
        .section p[style*="italic"] {
            padding: 8px 12px;
            background: #dbeafe;
            border-left: 3px solid #3b82f6;
            border-radius: 3px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>
            @if(!empty($kategori))
                Laporan Galeri – Kategori {{ $kategori }}
            @else
                Laporan Galeri Berdasarkan Kategori
            @endif
        </h1>
        <p><strong>SMKN 4 BOGOR</strong></p>
        <p>Laporan Like & Download per Kategori Galeri</p>
        <p>Dibuat pada: {{ $generatedAt }}</p>
        <p>Periode: {{ $period }}</p>
    </div>

    <!-- Statistics Overview -->
    <div class="section">
        <div class="section-title">Ringkasan Statistik</div>
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number">{{ $totalUsers }}</div>
                <div class="stat-label">Total User</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $totalPhotos }}</div>
                <div class="stat-label">Total Foto</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $totalLikes }}</div>
                <div class="stat-label">Total Like</div>
            </div>
            <div class="stat-card">
                <div class="stat-number">{{ $totalDownloads }}</div>
                <div class="stat-label">Total Download</div>
            </div>
        </div>
    </div>

    <!-- Daftar User Terdaftar -->
    <div class="section">
        <div class="section-title">Daftar User yang Sudah Register/Login ({{ $period }})</div>
        <table class="table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Username</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Tanggal Daftar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $index => $user)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $user->username ?? $user->name }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada user pada periode ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Laporan Utama: Statistik per Kategori -->
    <div class="section">
        <div class="section-title">📊 Laporan Like & Download Berdasarkan Kategori</div>
        <p style="margin-bottom: 15px; font-style: italic; color: #4a5568;">
            Laporan ini menampilkan total jumlah like dan download yang dikelompokkan berdasarkan kategori galeri untuk periode: <strong>{{ $period }}</strong>
        </p>
        <table class="table">
            <thead>
                <tr>
                    <th width="8%" class="text-center">No</th>
                    <th width="35%">Kategori</th>
                    <th width="19%" class="text-center">Total Foto</th>
                    <th width="19%" class="text-center">Total Like</th>
                    <th width="19%" class="text-center">Total Download</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoriStats as $index => $stat)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $stat['nama'] }}</strong></td>
                    <td class="text-center">{{ $stat['total_fotos'] }} foto</td>
                    <td class="text-center"><strong style="color: #10b981;">{{ $stat['total_likes'] }}</strong></td>
                    <td class="text-center"><strong style="color: #f59e0b;">{{ $stat['total_downloads'] }}</strong></td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data kategori pada periode ini</td>
                </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2" class="text-right">TOTAL KESELURUHAN:</td>
                    <td class="text-center">{{ $totalPhotos }} foto</td>
                    <td class="text-center">{{ $totalLikes }}</td>
                    <td class="text-center">{{ $totalDownloads }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Laporan ini dibuat secara otomatis oleh sistem manajemen galeri SMKN 4 BOGOR</p>
        <p>Halaman 1 dari 1 | {{ $generatedAt }}</p>
    </div>
</body>
</html>

