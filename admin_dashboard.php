<?php
session_start();

// Cek apakah admin sudah login
if (!isset($_SESSION['admin_id'])) {
    header('Location: login_admin.php');
    exit;
}

// Koneksi database untuk admin dashboard
$db_host = 'localhost';          // biasanya: localhost
$db_user = 'root';               // default Laragon/XAMPP: root
$db_pass = '';                   // default Laragon/XAMPP: kosong
$db_name = 'rumah_impian';       // GANTI jika nama database Anda berbeda

$koneksi = new mysqli($db_host, $db_user, $db_pass, $db_name);

if ($koneksi->connect_error) {
    die('Koneksi ke database gagal: ' . $koneksi->connect_error);
}

$koneksi->set_charset('utf8mb4');

// Helper format rupiah
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// ================== STATISTIK UNTUK KARTU ATAS ==================

// Total user
$total_user = 0;
if ($result = $koneksi->query("SELECT COUNT(*) AS jml FROM users")) {
    $row = $result->fetch_assoc();
    $total_user = (int)$row['jml'];
    $result->free();
}

// Total pengajuan per status
$pengajuan_aktif = 0;
$pengajuan_disetujui = 0;
$pengajuan_ditolak = 0;
if ($result = $koneksi->query("SELECT status, COUNT(*) AS jml FROM pengajuan_kpr GROUP BY status")) {
    while ($row = $result->fetch_assoc()) {
        $status = strtolower($row['status']);
        if ($status === 'proses') {
            $pengajuan_aktif = (int)$row['jml'];
        } elseif ($status === 'disetujui') {
            $pengajuan_disetujui = (int)$row['jml'];
        } elseif ($status === 'ditolak') {
            $pengajuan_ditolak = (int)$row['jml'];
        }
    }
    $result->free();
}

// ================== DATA TABEL PENGAJUAN ==================

$data_pengajuan = [];
$sql = "SELECT p.id,
               p.kode_pengajuan,
               p.tanggal,
               p.jumlah_pinjam,
               p.status,
               p.keterangan,
               u.nama AS user_nama,
               u.email AS user_email
        FROM pengajuan_kpr AS p
        LEFT JOIN users AS u ON p.user_id = u.id
        ORDER BY p.id DESC";

if ($result = $koneksi->query($sql)) {
    while ($row = $result->fetch_assoc()) {
        $data_pengajuan[] = $row;
    }
    $result->free();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Rumah Impian</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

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

    body {
      background: linear-gradient(135deg, #f7f7f9 0%, #f6f4f9 100%);
      background-attachment: fixed;
      color: #1e293b;
      min-height: 100vh;
    }

    /* ------------ Layout utama ------------ */
    .admin-dashboard {
      display: flex;
      min-height: 100vh;
    }

    /* ------------ Sidebar ------------ */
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
      overflow-y: auto;
    }

    .sidebar::-webkit-scrollbar {
      width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
      background: rgba(255,255,255,0.1);
    }

    .sidebar::-webkit-scrollbar-thumb {
      background: rgba(255,255,255,0.3);
      border-radius: 3px;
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
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
    }

    .logo-text {
      font-size: 20px;
      font-weight: 700;
      background: linear-gradient(135deg, #fff 0%, #e0e7ff 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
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
      font-weight: 500;
      transition: all 0.3s ease;
      position: relative;
    }

    .sidebar nav ul li a i {
      width: 20px;
      font-size: 18px;
    }

    .sidebar nav ul li a:hover {
      background: rgba(255,255,255,0.1);
      color: #fff;
      transform: translateX(5px);
    }

    .sidebar nav ul li a.active {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: #fff;
      font-weight: 600;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .sidebar nav ul li a.logout {
      background: rgba(239, 68, 68, 0.2);
      margin-top: 20px;
      border: 1px solid rgba(239, 68, 68, 0.3);
    }

    .sidebar nav ul li a.logout:hover {
      background: var(--danger);
      transform: translateX(0);
    }

    /* ------------ Main Content ------------ */
    .main-content {
      margin-left: 280px;
      padding: 0;
      width: calc(100% - 280px);
      min-height: 100vh;
    }

    /* Top Header */
    .top-header {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      padding: 20px 40px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.05);
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 100;
    }

    .header-left h1 {
      font-size: 28px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 4px;
    }

    .header-left p {
      font-size: 14px;
      color: var(--gray);
    }

    .header-right {
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .search-box {
      position: relative;
    }

    .search-box input {
      padding: 10px 15px 10px 40px;
      border: 2px solid var(--border);
      border-radius: 10px;
      font-size: 14px;
      width: 300px;
      transition: all 0.3s;
    }

    .search-box input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
    }

    .search-box i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray);
    }

    .notifications {
      position: relative;
      cursor: pointer;
    }

    .notifications i {
      font-size: 20px;
      color: var(--gray);
      transition: color 0.3s;
    }

    .notifications:hover i {
      color: var(--primary);
    }

    .notifications .badge {
      position: absolute;
      top: -5px;
      right: -5px;
      background: var(--danger);
      color: white;
      border-radius: 50%;
      width: 18px;
      height: 18px;
      font-size: 11px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 600;
    }

    .user-profile {
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
      padding: 8px 12px;
      border-radius: 10px;
      transition: background 0.3s;
    }

    .user-profile:hover {
      background: var(--light);
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: 600;
      font-size: 16px;
    }

    .user-info {
      display: flex;
      flex-direction: column;
    }

    .user-name {
      font-weight: 600;
      font-size: 14px;
      color: var(--dark);
    }

    .user-role {
      font-size: 12px;
      color: var(--gray);
    }

    /* Content Area */
    .content-area {
      padding: 30px 40px;
    }

    /* ------------ Cards ------------ */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-bottom: 30px;
    }

    .card {
      background: white;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }

    .card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
    }

    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }

    .card-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 15px;
    }

    .card-icon {
      width: 50px;
      height: 50px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      color: white;
    }

    .card-icon.blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
    .card-icon.green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .card-icon.purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }
    .card-icon.orange { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .card-icon.red { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }

    .card-trend {
      font-size: 12px;
      padding: 4px 8px;
      border-radius: 6px;
      font-weight: 600;
    }

    .card-trend.up {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
    }

    .card-trend.down {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }

    .card h3 {
      color: var(--gray);
      font-size: 14px;
      font-weight: 500;
      margin-bottom: 8px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .card-value {
      font-size: 32px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 8px;
    }

    .card-footer {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 13px;
      color: var(--gray);
      margin-top: 12px;
    }

    /* ------------ Charts Section ------------ */
    .charts-section {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 25px;
      margin-bottom: 30px;
    }

    .chart-card {
      background: white;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .chart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .chart-header h2 {
      font-size: 18px;
      font-weight: 600;
      color: var(--dark);
    }

    .chart-actions {
      display: flex;
      gap: 10px;
    }

    .chart-btn {
      padding: 6px 12px;
      border: 1px solid var(--border);
      background: white;
      border-radius: 8px;
      font-size: 12px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .chart-btn.active {
      background: var(--primary);
      color: white;
      border-color: var(--primary);
    }

    .chart-container {
      position: relative;
      height: 300px;
    }

    /* ------------ Table Section ------------ */
    .table-section {
      background: white;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      margin-bottom: 30px;
    }

    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .table-header h2 {
      font-size: 18px;
      font-weight: 600;
      color: var(--dark);
    }

    .table-actions {
      display: flex;
      gap: 10px;
    }

    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-primary {
      background: var(--primary);
      color: white;
    }

    .btn-primary:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    .btn-secondary {
      background: var(--light);
      color: var(--dark);
      border: 1px solid var(--border);
    }

    .btn-secondary:hover {
      background: var(--border);
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    thead {
      background: var(--light);
    }

    th {
      padding: 15px;
      text-align: left;
      font-size: 13px;
      font-weight: 600;
      color: var(--gray);
      text-transform: uppercase;
      letter-spacing: 0.5px;
      border-bottom: 2px solid var(--border);
    }

    td {
      padding: 18px 15px;
      border-bottom: 1px solid var(--border);
      font-size: 14px;
      color: var(--dark);
    }

    tbody tr {
      transition: all 0.2s;
    }

    tbody tr:hover {
      background: var(--light);
    }

    .status-badge {
      display: inline-block;
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
    }

    .status-badge.proses {
      background: rgba(59, 130, 246, 0.1);
      color: var(--info);
    }

    .status-badge.disetujui {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
    }

    .status-badge.ditolak {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }

    .action-buttons {
      display: flex;
      gap: 8px;
    }

    button.approve,
    button.reject,
    button.view {
      padding: 8px 16px;
      border: none;
      border-radius: 8px;
      color: #fff;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    button.approve {
      background: var(--success);
    }
    button.approve:hover {
      background: #059669;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    button.reject {
      background: var(--danger);
    }
    button.reject:hover {
      background: #dc2626;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    button.view {
      background: var(--info);
    }
    button.view:hover {
      background: #2563eb;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    }

    /* ------------ Recent Activity ------------ */
    .activity-section {
      background: white;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .activity-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .activity-header h2 {
      font-size: 18px;
      font-weight: 600;
      color: var(--dark);
    }

    .activity-list {
      list-style: none;
    }

    .activity-item {
      display: flex;
      gap: 15px;
      padding: 15px 0;
      border-bottom: 1px solid var(--border);
    }

    .activity-item:last-child {
      border-bottom: none;
    }

    .activity-icon {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }

    .activity-icon.blue { background: rgba(59, 130, 246, 0.1); color: var(--info); }
    .activity-icon.green { background: rgba(16, 185, 129, 0.1); color: var(--success); }
    .activity-icon.orange { background: rgba(245, 158, 11, 0.1); color: var(--warning); }

    .activity-content {
      flex: 1;
    }

    .activity-title {
      font-weight: 600;
      font-size: 14px;
      color: var(--dark);
      margin-bottom: 4px;
    }

    .activity-time {
      font-size: 12px;
      color: var(--gray);
    }

    /* ------------ Responsive ------------ */
    @media (max-width: 1200px) {
      .charts-section {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 900px) {
      .cards {
        grid-template-columns: repeat(2, 1fr);
      }

      .search-box input {
        width: 200px;
      }
    }

    @media (max-width: 768px) {
      .sidebar {
        transform: translateX(-100%);
        transition: transform 0.3s;
      }

      .sidebar.active {
        transform: translateX(0);
      }

      .main-content {
        margin-left: 0;
        width: 100%;
      }

      .top-header {
        padding: 15px 20px;
      }

      .header-left h1 {
        font-size: 20px;
      }

      .search-box {
        display: none;
      }

      .content-area {
        padding: 20px;
      }

      .cards {
        grid-template-columns: 1fr;
      }

      .mobile-menu-btn {
        display: block;
        background: none;
        border: none;
        font-size: 24px;
        color: var(--dark);
        cursor: pointer;
      }
    }

    .mobile-menu-btn {
      display: none;
    }

    /* Animations */
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .card, .chart-card, .table-section, .activity-section {
      animation: fadeIn 0.5s ease-out;
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 8px;
      height: 8px;
    }

    ::-webkit-scrollbar-track {
      background: var(--light);
    }

    ::-webkit-scrollbar-thumb {
      background: var(--gray);
      border-radius: 4px;
    }

    ::-webkit-scrollbar-thumb:hover {
      background: var(--dark);
    }
  </style>
</head>

<body>

<div class="admin-dashboard">

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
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

  <!-- Main Content -->
  <main class="main-content">
    
    <!-- Top Header -->
    <div class="top-header">
      <div class="header-left">
        <button class="mobile-menu-btn" onclick="toggleSidebar()"><i class="fas fa-bars"></i></button>
        <h1>Selamat Datang, Admin!</h1>
        <p id="currentDateTime"></p>
      </div>
      <div class="header-right">
        <div class="search-box">
          <i class="fas fa-search"></i>
          <input type="text" placeholder="Cari pengajuan, user, atau data...">
        </div>
        <div class="notifications">
          <i class="fas fa-bell"></i>
          <span class="badge">5</span>
        </div>
        <div class="user-profile">
          <div class="user-avatar">A</div>
          <div class="user-info">
            <div class="user-name">Admin</div>
            <div class="user-role">Administrator</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Content Area -->
    <div class="content-area">

      <!-- Stat Cards (masih statis, bisa dihubungkan ke DB nanti jika ada tabelnya) -->
      <section class="cards">
        <div class="card">
          <div class="card-header">
            <div class="card-icon blue">
              <i class="fas fa-users"></i>
            </div>
            <span class="card-trend up"><i class="fas fa-arrow-up"></i></span>
          </div>
          <h3>Total User</h3>
          <div class="card-value"><?= htmlspecialchars($total_user); ?></div>
          <div class="card-footer">
            <i class="fas fa-user-plus"></i>
            <span>Jumlah user terdaftar di sistem</span>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-icon orange">
              <i class="fas fa-clock"></i>
            </div>
            <span class="card-trend up"><i class="fas fa-arrow-up"></i></span>
          </div>
          <h3>Pengajuan Aktif</h3>
          <div class="card-value"><?= htmlspecialchars($pengajuan_aktif); ?></div>
          <div class="card-footer">
            <i class="fas fa-sync-alt"></i>
            <span>Total pengajuan berstatus Proses</span>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-icon green">
              <i class="fas fa-check-circle"></i>
            </div>
            <span class="card-trend up"><i class="fas fa-arrow-up"></i></span>
          </div>
          <h3>KPR Disetujui</h3>
          <div class="card-value"><?= htmlspecialchars($pengajuan_disetujui); ?></div>
          <div class="card-footer">
            <i class="fas fa-chart-line"></i>
            <span>Pengajuan dengan status Disetujui</span>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <div class="card-icon red">
              <i class="fas fa-times-circle"></i>
            </div>
            <span class="card-trend down"><i class="fas fa-arrow-down"></i></span>
          </div>
          <h3>KPR Ditolak</h3>
          <div class="card-value"><?= htmlspecialchars($pengajuan_ditolak); ?></div>
          <div class="card-footer">
            <i class="fas fa-exclamation-triangle"></i>
            <span>Pengajuan dengan status Ditolak</span>
          </div>
        </div>
      </section>

      <!-- Charts Section (masih statis) -->
      <section class="charts-section">
        <div class="chart-card">
          <div class="chart-header">
            <h2>Statistik Pengajuan KPR</h2>
            <div class="chart-actions">
              <button class="chart-btn active">Bulanan</button>
              <button class="chart-btn">Tahunan</button>
            </div>
          </div>
          <div class="chart-container">
            <canvas id="kprChart"></canvas>
          </div>
        </div>

        <div class="chart-card">
          <div class="chart-header">
            <h2>Status Pengajuan</h2>
          </div>
          <div class="chart-container">
            <canvas id="statusChart"></canvas>
          </div>
        </div>
      </section>

      <!-- Table Section: data dari tabel pengajuan_kpr -->
      <section class="table-section">
        <div class="table-header">
          <h2>Daftar Pengajuan KPR Terbaru</h2>
          <div class="table-actions">
            <button class="btn btn-secondary"><i class="fas fa-filter"></i> Filter</button>
            <button class="btn btn-primary"><i class="fas fa-download"></i> Export</button>
          </div>
        </div>
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nama User</th>
              <th>Email</th>
              <th>Tanggal</th>
              <th>Jumlah Pinjaman</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($data_pengajuan) > 0): ?>
              <?php foreach ($data_pengajuan as $row): ?>
                <?php
                  $status_text = $row['status'];
                  $status_class = 'proses';
                  if (strcasecmp($status_text, 'Disetujui') === 0) {
                    $status_class = 'disetujui';
                  } elseif (strcasecmp($status_text, 'Ditolak') === 0) {
                    $status_class = 'ditolak';
                  }

                  $tanggal_format = date('d M Y', strtotime($row['tanggal']));
                ?>
                <tr>
                  <td><?= htmlspecialchars($row['kode_pengajuan']); ?></td>
                  <td>Beby Aulia</td> <!-- dami atau data sementara -->
                  <td>bebymaharani@gmail.com</td> <!-- dami atau data sementara -->
                  <td><?= htmlspecialchars($tanggal_format); ?></td>
                  <td><?= htmlspecialchars(format_rupiah($row['jumlah_pinjam'])); ?></td>
                  <td><span class="status-badge <?= $status_class; ?>"><?= htmlspecialchars($status_text); ?></span></td>
                  <td>
                    <div class="action-buttons">
                      <button class="view"><i class="fas fa-eye"></i> View</button>
                      <?php if ($status_class === 'proses'): ?>
                        <button class="approve"><i class="fas fa-check"></i> Approve</button>
                        <button class="reject"><i class="fas fa-times"></i> Reject</button>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="7" style="text-align:center; color: var(--gray); padding: 20px;">
                  Belum ada data pengajuan.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </section>

      <!-- Recent Activity (tetap statis untuk sekarang) -->
      <section class="activity-section">
        <div class="activity-header">
          <h2>Aktivitas Terbaru</h2>
          <button class="btn btn-secondary">Lihat Semua</button>
        </div>
        <ul class="activity-list">
          <li class="activity-item">
            <div class="activity-icon green">
              <i class="fas fa-check"></i>
            </div>
            <div class="activity-content">
              <div class="activity-title">Pengajuan KPR #002 disetujui</div>
              <div class="activity-time">2 jam yang lalu</div>
            </div>
          </li>
          <li class="activity-item">
            <div class="activity-icon blue">
              <i class="fas fa-user-plus"></i>
            </div>
            <div class="activity-content">
              <div class="activity-title">User baru terdaftar: Rina Kartika</div>
              <div class="activity-time">5 jam yang lalu</div>
            </div>
          </li>
          <li class="activity-item">
            <div class="activity-icon orange">
              <i class="fas fa-file-alt"></i>
            </div>
            <div class="activity-content">
              <div class="activity-title">Pengajuan KPR #001 sedang direview</div>
              <div class="activity-time">1 hari yang lalu</div>
            </div>
          </li>
          <li class="activity-item">
            <div class="activity-icon green">
              <i class="fas fa-check"></i>
            </div>
            <div class="activity-content">
              <div class="activity-title">Pengajuan KPR #005 disetujui</div>
              <div class="activity-time">2 hari yang lalu</div>
            </div>
          </li>
        </ul>
      </section>

    </div>

  </main>

</div>

<script>
  // Update Date & Time
  function updateDateTime() {
    const now = new Date();
    const options = { 
      weekday: 'long', 
      year: 'numeric', 
      month: 'long', 
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    };
    const dateTime = now.toLocaleDateString('id-ID', options);
    document.getElementById('currentDateTime').textContent = dateTime;
  }
  updateDateTime();
  setInterval(updateDateTime, 60000);

  // Toggle Sidebar (Mobile)
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
  }

  // Chart.js - KPR Statistics Chart
  const ctx1 = document.getElementById('kprChart').getContext('2d');
  new Chart(ctx1, {
    type: 'line',
    data: {
      labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
      datasets: [{
        label: 'Pengajuan',
        data: [45, 52, 48, 61, 55, 67, 72, 68, 75, 80, 85, 90],
        borderColor: '#6366f1',
        backgroundColor: 'rgba(99, 102, 241, 0.1)',
        tension: 0.4,
        fill: true,
        pointRadius: 5,
        pointHoverRadius: 7
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          display: false
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: {
            color: 'rgba(0,0,0,0.05)'
          }
        },
        x: {
          grid: {
            display: false
          }
        }
      }
    }
  });

  // Chart.js - Status Pie Chart
  const ctx2 = document.getElementById('statusChart').getContext('2d');
  new Chart(ctx2, {
    type: 'doughnut',
    data: {
      labels: ['Disetujui', 'Proses', 'Ditolak'],
      datasets: [{
        data: [856, 120, 58],
        backgroundColor: [
          '#10b981',
          '#3b82f6',
          '#ef4444'
        ],
        borderWidth: 0
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom',
          labels: {
            padding: 15,
            font: {
              size: 12
            }
          }
        }
      }
    }
  });

  // Chart period toggle
  document.querySelectorAll('.chart-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.chart-btn').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
    });
  });

  // Search functionality
  document.querySelector('.search-box input').addEventListener('input', function(e) {
    const searchTerm = e.target.value.toLowerCase();
    const tableRows = document.querySelectorAll('tbody tr');
    
    tableRows.forEach(row => {
      const text = row.textContent.toLowerCase();
      row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
  });

  // Button actions
  document.querySelectorAll('.approve').forEach(btn => {
    btn.addEventListener('click', function() {
      if (confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')) {
        alert('Pengajuan berhasil disetujui!');
      }
    });
  });

  document.querySelectorAll('.reject').forEach(btn => {
    btn.addEventListener('click', function() {
      if (confirm('Apakah Anda yakin ingin menolak pengajuan ini?')) {
        alert('Pengajuan ditolak.');
      }
    });
  });
</script>

</body>
</html>


