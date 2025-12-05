<?php
$db = mysqli_connect("localhost", "root", "", "rumah_impian");

if (!$db) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}

mysqli_set_charset($db, "utf8mb4");

function tableExists(mysqli $db, string $table): bool {
  $safe = mysqli_real_escape_string($db, $table);
  $result = mysqli_query($db, "SHOW TABLES LIKE '{$safe}'");
  $exists = $result && mysqli_num_rows($result) > 0;
  if ($result) {
    mysqli_free_result($result);
  }
  return $exists;
}

function formatRupiah($value): string {
  if ($value === null || $value === '') {
    return '-';
  }
  if (!is_numeric($value)) {
    $value = preg_replace('/[^0-9]/', '', (string)$value);
  }
  $number = (float)$value;
  return 'Rp ' . number_format($number, 0, ',', '.');
}

function formatTanggalIndo(?string $date): string {
  if (!$date || $date === '0000-00-00') {
    return '-';
  }
  $timestamp = strtotime($date);
  if (!$timestamp) {
    return $date;
  }
  $bulan = [
    1 => 'Januari', 'Februari', 'Maret', 'April',
    'Mei', 'Juni', 'Juli', 'Agustus',
    'September', 'Oktober', 'November', 'Desember'
  ];
  $monthIndex = (int)date('n', $timestamp);
  return date('d', $timestamp) . ' ' . $bulan[$monthIndex] . ' ' . date('Y', $timestamp);
}

function statusBadgeClass(string $status): string {
  switch (strtolower($status)) {
    case 'disetujui':
      return 'disetujui';
    case 'ditolak':
      return 'ditolak';
    case 'menunggu':
      return 'menunggu';
    default:
      return 'diproses';
  }
}

function fetchSinglePengajuan(mysqli $db, int $id): ?array {
  if ($id <= 0 || !tableExists($db, 'pengajuan')) {
    return null;
  }

  $stmt = mysqli_prepare($db, "SELECT * FROM pengajuan WHERE id = ?");
  if (!$stmt) {
    return null;
  }

  mysqli_stmt_bind_param($stmt, "i", $id);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $data = $result ? mysqli_fetch_assoc($result) : null;
  if ($result) {
    mysqli_free_result($result);
  }
  mysqli_stmt_close($stmt);

  return $data ?: null;
}

function fetchDokumen(mysqli $db, int $pengajuanId): array {
  if ($pengajuanId <= 0 || !tableExists($db, 'pengajuan_dokumen')) {
    return [];
  }

  $stmt = mysqli_prepare($db, "SELECT nama_dokumen, nama_file, ukuran_file, file_url FROM pengajuan_dokumen WHERE pengajuan_id = ? ORDER BY id ASC");
  if (!$stmt) {
    return [];
  }

  mysqli_stmt_bind_param($stmt, "i", $pengajuanId);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $rows = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
  if ($result) {
    mysqli_free_result($result);
  }
  mysqli_stmt_close($stmt);

  return $rows;
}

function fetchTimeline(mysqli $db, int $pengajuanId): array {
  if ($pengajuanId <= 0 || !tableExists($db, 'pengajuan_timeline')) {
    return [];
  }

  $stmt = mysqli_prepare($db, "SELECT tahap, status, keterangan, tanggal FROM pengajuan_timeline WHERE pengajuan_id = ? ORDER BY tanggal ASC, id ASC");
  if (!$stmt) {
    return [];
  }

  mysqli_stmt_bind_param($stmt, "i", $pengajuanId);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $rows = $result ? mysqli_fetch_all($result, MYSQLI_ASSOC) : [];
  if ($result) {
    mysqli_free_result($result);
  }
  mysqli_stmt_close($stmt);

  return $rows;
}

$pengajuanId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($pengajuanId <= 0 && isset($_POST['pengajuan_id'])) {
  $pengajuanId = (int)$_POST['pengajuan_id'];
}

$errorMessage = '';
$successMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pengajuanId > 0 && tableExists($db, 'pengajuan')) {
  $status = $_POST['status'] ?? '';
  $catatan = $_POST['catatan'] ?? '';

  $stmt = mysqli_prepare($db, "UPDATE pengajuan SET status = ?, catatan_admin = ?, updated_at = NOW() WHERE id = ?");
  if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssi", $status, $catatan, $pengajuanId);
    if (mysqli_stmt_execute($stmt)) {
      mysqli_stmt_close($stmt);
      header("Location: detail_pengajuan.php?id={$pengajuanId}&updated=1");
      exit;
    }
    $errorMessage = "Gagal mengupdate status: " . mysqli_error($db);
    mysqli_stmt_close($stmt);
  } else {
    $errorMessage = "Gagal menyiapkan query update.";
  }
}

if (isset($_GET['updated'])) {
  $successMessage = "Status pengajuan berhasil diperbarui.";
}

$pengajuanData = $pengajuanId > 0 ? fetchSinglePengajuan($db, $pengajuanId) : null;

if (!$pengajuanData && $pengajuanId > 0 && $errorMessage === '') {
  $errorMessage = "Pengajuan dengan ID {$pengajuanId} tidak ditemukan. Menampilkan data contoh.";
}

$samplePengajuan = [
  'id' => 0,
  'kode_pengajuan' => 'KPR-2024-001',
  'nama' => 'Budi Santoso',
  'nik' => '1234567890123456',
  'telepon' => '08123456789',
  'email' => 'budi@mail.com',
  'alamat' => 'Jl. Merdeka No. 123, Jakarta',
  'tanggal_lahir' => '1990-01-15',
  'perusahaan' => 'PT Maju Sejahtera',
  'jabatan' => 'Staff Administrasi',
  'penghasilan' => 6000000,
  'lama_bekerja' => '3 Tahun',
  'produk' => 'KPR Subsidi',
  'harga_rumah' => 160000000,
  'dp' => 20000000,
  'pinjaman' => 140000000,
  'tenor' => 15,
  'angsuran' => 1250000,
  'status' => 'diproses',
  'catatan_admin' => '',
  'catatan' => '',
];

$pengajuan = $pengajuanData ?: $samplePengajuan;

$dokumenList = [];

if ($pengajuanData) {
  $dokumenList = fetchDokumen($db, $pengajuanData['id']);
}

if (!$dokumenList) {
  $dokumenList = [
    ['nama_dokumen' => 'KTP', 'nama_file' => 'KTP_Budi.pdf', 'ukuran_file' => '2.5 MB', 'file_url' => '#'],
    ['nama_dokumen' => 'Slip Gaji (3 bulan)', 'nama_file' => 'Slip_Gaji.pdf', 'ukuran_file' => '5.2 MB', 'file_url' => '#'],
    ['nama_dokumen' => 'Surat Keterangan Kerja', 'nama_file' => 'Surat_Kerja.pdf', 'ukuran_file' => '1.8 MB', 'file_url' => '#'],
  ];
}

$timelineList = [];

if ($pengajuanData) {
  $timelineList = fetchTimeline($db, $pengajuanData['id']);
}

if (!$timelineList) {
  $timelineList = [
    ['tahap' => 'Pengajuan Diterima', 'tanggal' => '2024-01-15 10:30:00', 'status' => 'completed', 'keterangan' => 'Dokumen diterima sistem'],
    ['tahap' => 'Verifikasi Dokumen', 'tanggal' => '2024-01-16 14:20:00', 'status' => 'completed', 'keterangan' => 'Dokumen diverifikasi tim admin'],
    ['tahap' => 'Review oleh Admin', 'tanggal' => null, 'status' => 'process', 'keterangan' => 'Sedang direview'],
    ['tahap' => 'Persetujuan', 'tanggal' => null, 'status' => 'pending', 'keterangan' => 'Menunggu keputusan'],
  ];
}

$statusValue = $pengajuan['status'] ?? 'diproses';
$statusClass = statusBadgeClass($statusValue);
$kodePengajuan = $pengajuan['kode_pengajuan'] ?? ($pengajuanId ? 'KPR-' . str_pad((string)$pengajuanId, 4, '0', STR_PAD_LEFT) : 'KPR-XXXX');

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pengajuan KPR - Rumah Impian</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --border: #e2e8f0;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f1f5 0%, #f9f7fb 100%);
            background-attachment: fixed;
            color: var(--dark);
            min-height: 100vh;
        }
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: #fff;
            padding: 30px 0;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 1000;
        }
        .logo {
            padding: 0 25px;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .logo-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .logo-text {
            font-size: 20px;
            font-weight: 700;
        }
        .sidebar nav ul {
            list-style: none;
            padding: 0 15px;
        }
        .sidebar nav ul li {
            margin-bottom: 8px;
        }
        .sidebar nav ul li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 12px;
            font-size: 15px;
            transition: all 0.3s;
        }
        .sidebar nav ul li a:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }
        .sidebar nav ul li a.active {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: #fff;
        }
        .sidebar nav ul li a.logout {
            background: rgba(239, 68, 68, 0.2);
            margin-top: 20px;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }
        .sidebar nav ul li a.logout:hover {
            background: var(--danger);
        }
        .main-content {
            margin-left: 280px;
            padding: 40px;
            min-height: 100vh;
        }
        .page-header {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 25px 35px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header-left h1 {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 8px;
        }
        .header-left p {
            color: var(--gray);
            font-size: 14px;
        }
        .header-actions {
            display: flex;
            gap: 12px;
        }
        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }
        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #b91c1c;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 30px;
        }
        .card {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border);
        }
        .card-header i {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .card-header h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--dark);
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 18px;
        }
        .info-label {
            color: var(--gray);
            font-size: 14px;
        }
        .info-value {
            font-weight: 600;
            color: var(--dark);
        }
        .status-badge {
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
        }
        .status-badge.disetujui {
            background: rgba(16, 185, 129, 0.2);
            color: #047857;
        }
        .status-badge.ditolak {
            background: rgba(239, 68, 68, 0.2);
            color: #b91c1c;
        }
        .status-badge.menunggu {
            background: rgba(245, 158, 11, 0.15);
            color: #b45309;
        }
        .status-badge.diproses {
            background: rgba(59, 130, 246, 0.15);
            color: #1d4ed8;
        }
        .doc-list {
            list-style: none;
        }
        .doc-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: var(--light);
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.3s;
        }
        .doc-item:hover {
            background: var(--border);
            transform: translateX(5px);
        }
        .doc-icon {
            width: 40px;
            height: 40px;
            background: var(--primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        .doc-info {
            flex: 1;
        }
        .doc-name {
            font-weight: 600;
            color: var(--dark);
            font-size: 14px;
        }
        .doc-size {
            font-size: 12px;
            color: var(--gray);
        }
        .doc-action {
            color: var(--primary);
            cursor: pointer;
        }
        .timeline {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .timeline-item {
            display: flex;
            gap: 15px;
            position: relative;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: -15px;
            width: 2px;
            background: var(--border);
        }
        .timeline-item:last-child::before {
            display: none;
        }
        .timeline-content {
            flex: 1;
            background: var(--light);
            padding: 15px;
            border-radius: 12px;
        }
        .timeline-title {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .timeline-date {
            font-size: 13px;
            color: var(--gray);
        }
        .timeline-item.completed .timeline-content {
            border-left: 4px solid var(--success);
        }
        .timeline-item.process .timeline-content {
            border-left: 4px solid var(--info);
        }
        form .form-group {
            margin-bottom: 18px;
        }
        form label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: var(--gray);
        }
        form select,
        form textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid var(--border);
            font-family: inherit;
        }
        form textarea {
            min-height: 120px;
            resize: vertical;
        }
        .btn {
            padding: 12px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            justify-content: center;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
        }
        .btn-success {
            background: var(--success);
            color: white;
        }
        .btn-danger {
            background: var(--danger);
            color: white;
        }
        .btn-secondary {
            background: var(--light);
            color: var(--dark);
            border: 2px solid var(--border);
        }
        .btn-group {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        @media (max-width: 1200px) {
            .content-wrapper {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 968px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar.active {
                transform: translateX(0);
            }
            .main-content {
                margin-left: 0;
                padding: 20px;
            }
            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            .header-actions {
                width: 100%;
                flex-direction: column;
            }
            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="logo">
            <div class="logo-icon">🏠</div>
            <div class="logo-text">beby_home</div>
        </div>
        <nav>
            <ul>
                <li><a href="admin_dashboard.php" class="active"><i class="fas fa-home"></i> Beranda</a></li>
                <li><a href="data_user.php"><i class="fas fa-users"></i> Data User</a></li>
                <li><a href="detail_pengajuan.php"><i class="fas fa-file-alt"></i> Pengajuan KPR</a></li>
                <li><a href="laporan.php"><i class="fas fa-chart-bar"></i> Laporan</a></li>
                <li><a href="profil.php"><i class="fas fa-user-circle"></i> Profil</a></li>
                <li><a class="logout" href="index.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <div class="header-left">
                <h1><i class="fas fa-file-alt"></i> Detail Pengajuan KPR</h1>
                <p>ID Pengajuan: #<?= htmlspecialchars($kodePengajuan); ?></p>
            </div>
            <div class="header-actions">
                <a href="admin_dashboard.html" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <?php if ($successMessage): ?>
            <div class="alert alert-success"><?= htmlspecialchars($successMessage); ?></div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <div class="alert alert-error"><?= htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>

        <div class="content-wrapper">
            <div>
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-user"></i>
                        <h3>Data Nasabah</h3>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['nama'] ?? '-'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">NIK</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['nik'] ?? $pengajuan['ktp'] ?? '-'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">No. Telepon</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['telepon'] ?? '-'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['email'] ?? '-'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Alamat</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['alamat'] ?? '-'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tanggal Lahir</span>
                        <span class="info-value"><?= htmlspecialchars(formatTanggalIndo($pengajuan['tanggal_lahir'] ?? null)); ?></span>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas qa-briefcase"></i>
                        <h3>Data Pekerjaan</h3>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Perusahaan</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['perusahaan'] ?? '-'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Jabatan</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['jabatan'] ?? $pengajuan['pekerjaan'] ?? '-'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Penghasilan Bulanan</span>
                        <span class="info-value"><?= htmlspecialchars(formatRupiah($pengajuan['penghasilan'] ?? $pengajuan['gaji'] ?? 0)); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Lama Bekerja</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['lama_bekerja'] ?? '-'); ?></span>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-home"></i>
                        <h3>Informasi KPR</h3>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Produk</span>
                        <span class="info-value"><?= htmlspecialchars($pengajuan['produk'] ?? 'KPR'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Harga Rumah</span>
                        <span class="info-value"><?= htmlspecialchars(formatRupiah($pengajuan['harga_rumah'] ?? 0)); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Uang Muka (DP)</span>
                        <span class="info-value"><?= htmlspecialchars(formatRupiah($pengajuan['dp'] ?? 0)); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Pinjaman</span>
                        <span class="info-value"><?= htmlspecialchars(formatRupiah($pengajuan['pinjaman'] ?? (($pengajuan['harga_rumah'] ?? 0) - ($pengajuan['dp'] ?? 0)))); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Tenor</span>
                        <span class="info-value"><?= htmlspecialchars(($pengajuan['tenor'] ?? '-') . ' Tahun'); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Angsuran Bulanan</span>
                        <span class="info-value"><?= htmlspecialchars(formatRupiah($pengajuan['angsuran'] ?? 0)); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Status</span>
                        <span class="info-value">
                            <span class="status-badge <?= htmlspecialchars($statusClass); ?>"><?= ucfirst(htmlspecialchars($statusValue)); ?></span>
                        </span>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-file-pdf"></i>
                        <h3>Dokumen Pengajuan</h3>
                    </div>
                    <ul class="doc-list">
                        <?php foreach ($dokumenList as $doc): ?>
                            <li class="doc-item">
                                <div class="doc-icon"><i class="fas fa-file-alt"></i></div>
                                <div class="doc-info">
                                    <div class="doc-name"><?= htmlspecialchars($doc['nama_dokumen'] ?? $doc['nama_file'] ?? 'Dokumen'); ?></div>
                                    <div class="doc-size"><?= htmlspecialchars($doc['ukuran_file'] ?? ''); ?></div>
                                </div>
                                <?php if (!empty($doc['file_url']) && $doc['file_url'] !== '#'): ?>
                                    <a class="doc-action" href="<?= htmlspecialchars($doc['file_url']); ?>" target="_blank" rel="noopener">
                                        <i class="fas fa-download"></i>
                                    </a>
                                <?php else: ?>
                                    <div class="doc-action" title="Unduh tidak tersedia"><i class="fas fa-download"></i></div>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <div>
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-history"></i>
                        <h3>Timeline Pengajuan</h3>
                    </div>
                    <div class="timeline">
                        <?php foreach ($timelineList as $item): ?>
                            <?php
                                $timelineClass = 'timeline-item';
                                $status = strtolower($item['status'] ?? '');
                                if ($status === 'completed') {
                                    $timelineClass .= ' completed';
                                } elseif ($status === 'process' || $status === 'diproses') {
                                    $timelineClass .= ' process';
                                }
                                $dateText = $item['tanggal'] ? date('d M Y, H:i', strtotime($item['tanggal'])) : ($item['keterangan'] ?? 'Menunggu...');
                            ?>
                            <div class="<?= $timelineClass; ?>">
                                <div class="timeline-content">
                                    <div class="timeline-title"><?= htmlspecialchars($item['tahap'] ?? 'Tahap'); ?></div>
                                    <div class="timeline-date"><?= htmlspecialchars($dateText); ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-edit"></i>
                        <h3>Update Status</h3>
                    </div>
                    <form method="POST" action="detail_pengajuan.php?id=<?= $pengajuanId; ?>" id="statusForm">
                        <input type="hidden" name="pengajuan_id" value="<?= $pengajuanId; ?>">
                        <div class="form-group">
                            <label for="status"><i class="fas fa-tasks"></i> Status Pengajuan</label>
                            <select id="status" name="status" required>
                                <?php
                                  $statusOptions = ['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'];
                                  foreach ($statusOptions as $value => $label):
                                ?>
                                    <option value="<?= $value; ?>"<?= strtolower($statusValue) === $value ? ' selected' : ''; ?>>
                                        <?= $label; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="catatan"><i class="fas fa-comment"></i> Catatan Admin</label>
                            <textarea id="catatan" name="catatan" placeholder="Masukkan catatan atau keterangan..."><?= htmlspecialchars($pengajuan['catatan_admin'] ?? $pengajuan['catatan'] ?? ''); ?></textarea>
                        </div>
                        <div class="btn-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <button type="button" class="btn btn-success" onclick="approveApplication()">
                                <i class="fas fa-check"></i> Setujui
                            </button>
                            <button type="button" class="btn btn-danger" onclick="rejectApplication()">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <script>
        document.getElementById('statusForm').addEventListener('submit', function (e) {
            const status = document.getElementById('status').value;
            if (!status) {
                e.preventDefault();
                alert('Status wajib dipilih.');
            }
        });

        function approveApplication() {
            if (confirm('Apakah Anda yakin ingin menyetujui pengajuan KPR ini?')) {
                document.getElementById('status').value = 'disetujui';
                document.getElementById('statusForm').submit();
            }
        }

        function rejectApplication() {
            const note = prompt('Masukkan alasan penolakan:');
            if (note !== null) {
                document.getElementById('status').value = 'ditolak';
                document.getElementById('catatan').value = note;
                document.getElementById('statusForm').submit();
            }
        }

        document.querySelectorAll('.doc-action').forEach(btn => {
            btn.addEventListener('click', function (e) {
                if (this.tagName !== 'A') {
                    e.preventDefault();
                    alert('Link download belum tersedia.');
                }
            });
        });
    </script>

</body>
</html>


