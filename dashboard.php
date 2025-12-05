<?php
// Koneksi database langsung di file ini
$db_host = 'localhost';          // biasanya: localhost
$db_user = 'root';               // default Laragon/XAMPP/Laragon: root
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

// Ambil data pengajuan dari tabel pengajuan_kpr
$data_pengajuan = [];
$sql = "SELECT id, kode_pengajuan, tanggal, jumlah_pinjam, status, keterangan 
        FROM pengajuan_kpr 
        ORDER BY id DESC";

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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard User - Rumah Impian</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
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
      background: linear-gradient(135deg, #f4f4f6 0%, #f8f7f9 100%);
      background-attachment: fixed;
      color: #1e293b;
      min-height: 100vh;
    }

    /* Navbar */
    nav {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 18px 40px;
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      box-shadow: 0 2px 20px rgba(0,0,0,0.08);
      display: flex;
      justify-content: space-between;
      align-items: center;
      z-index: 1000;
    }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .nav-logo .logo-icon {
      width: 40px;
      height: 40px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .nav-logo p {
      font-size: 1.4rem;
      font-weight: 700;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      margin: 0;
    }

    .nav_menu_list {
      list-style: none;
      display: flex;
      gap: 8px;
      align-items: center;
    }

    .nav_menu_list li a {
      color: var(--dark);
      text-decoration: none;
      font-weight: 500;
      padding: 10px 18px;
      border-radius: 10px;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
    }

    .nav_menu_list li a:hover {
      background: var(--light);
      color: var(--primary);
    }

    .nav_menu_list li a.active {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .logout-btn {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
      border: 1px solid rgba(239, 68, 68, 0.2);
    }

    .logout-btn:hover {
      background: var(--danger);
      color: white;
    }

    /* Main dashboard */
    .dashboard {
      max-width: 1400px;
      margin: 0 auto;
      padding: 100px 40px 40px 40px;
    }

    /* Welcome Section */
    .welcome-section {
      background: white;
      padding: 30px 40px;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      margin-bottom: 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .welcome-content h1 {
      font-size: 2.2rem;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 8px;
    }

    .welcome-content p {
      color: var(--gray);
      font-size: 1rem;
      margin: 0;
    }

    .quick-action-btn {
      padding: 12px 28px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      border: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 15px;
      cursor: pointer;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 10px;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .quick-action-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }

    /* Cards */
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 25px;
      margin-bottom: 30px;
    }

    .card {
      background: white;
      padding: 28px;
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
      width: 55px;
      height: 55px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 26px;
      color: white;
    }

    .card-icon.blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
    .card-icon.orange { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); }
    .card-icon.green { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
    .card-icon.red { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }

    .card h3 {
      color: var(--gray);
      font-size: 13px;
      font-weight: 600;
      margin-bottom: 10px;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .card-value {
      font-size: 36px;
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

    /* Progress Section */
    .progress-section {
      background: white;
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      margin-bottom: 30px;
    }

    .progress-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
    }

    .progress-header h2 {
      font-size: 20px;
      font-weight: 600;
      color: var(--dark);
    }

    .progress-item {
      margin-bottom: 25px;
      padding-bottom: 25px;
      border-bottom: 1px solid var(--border);
    }

    .progress-item:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }

    .progress-info {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 10px;
    }

    .progress-title {
      font-weight: 600;
      color: var(--dark);
      font-size: 15px;
    }

    .progress-status {
      font-size: 13px;
      padding: 5px 12px;
      border-radius: 20px;
      font-weight: 600;
    }

    .progress-status.proses {
      background: rgba(59, 130, 246, 0.1);
      color: var(--info);
    }

    .progress-status.disetujui {
      background: rgba(16, 185, 129, 0.1);
      color: var(--success);
    }

    .progress-bar-container {
      width: 100%;
      height: 8px;
      background: var(--light);
      border-radius: 10px;
      overflow: hidden;
      margin-top: 10px;
    }

    .progress-bar {
      height: 100%;
      background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
      border-radius: 10px;
      transition: width 0.5s ease;
    }

    /* Charts Section */
    .charts-section {
      display: grid;
      grid-template-columns: 1fr 1fr;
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
      margin-bottom: 20px;
    }

    .chart-header h2 {
      font-size: 18px;
      font-weight: 600;
      color: var(--dark);
    }

    .chart-container {
      position: relative;
      height: 250px;
    }

    /* Table Section */
    .table-section {
      background: white;
      padding: 30px;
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
      font-size: 20px;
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

    .view-btn {
      background: var(--primary);
      border: none;
      color: #fff;
      padding: 8px 18px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 500;
      font-size: 13px;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .view-btn:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }

    /* Info Cards */
    .info-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
      margin-bottom: 30px;
    }

    .info-card {
      background: white;
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .info-card-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 15px;
    }

    .info-card-icon {
      width: 45px;
      height: 45px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: white;
    }

    .info-card-icon.blue { background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); }
    .info-card-icon.purple { background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); }

    .info-card h3 {
      font-size: 16px;
      font-weight: 600;
      color: var(--dark);
    }

    .info-card p {
      color: var(--gray);
      font-size: 14px;
      line-height: 1.6;
      margin: 0;
    }

    /* Responsive */
    @media (max-width: 1200px) {
      .charts-section {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 900px) {
      .cards {
        grid-template-columns: repeat(2, 1fr);
      }

      .welcome-section {
        flex-direction: column;
        gap: 20px;
        text-align: center;
      }

      .info-cards {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 768px) {
      nav {
        padding: 15px 20px;
        flex-wrap: wrap;
      }

      .nav_menu_list {
        width: 100%;
        margin-top: 10px;
        justify-content: space-between;
      }

      .nav_menu_list li a {
        padding: 8px 12px;
        font-size: 13px;
      }

      .dashboard {
        padding: 90px 20px 20px 20px;
      }

      .welcome-content h1 {
        font-size: 1.6rem;
      }

      .cards {
        grid-template-columns: 1fr;
      }

      .charts-section {
        grid-template-columns: 1fr;
      }

      table {
        font-size: 12px;
      }

      th, td {
        padding: 12px 8px;
      }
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

    .card, .chart-card, .table-section, .progress-section, .info-card {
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

  <!-- Navbar -->
  <nav>
    <div class="nav-logo">
      <div class="logo-icon">🏠</div>
      <p>Rumah Impian</p>
    </div>
    <ul class="nav_menu_list">
      <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Beranda</a></li>
      <li><a href="pengajuan_kpr.html"><i class="fas fa-file-alt"></i> Pengajuan KPR</a></li>
      <li><a href="index.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </nav>

  <!-- Dashboard -->
  <main class="dashboard">
    
    <!-- Welcome Section -->
    <section class="welcome-section">
      <div class="welcome-content">
        <h1>Selamat Datang!</h1>
        <p>Kelola pengajuan KPR Anda dan pantau status pengajuan dari dashboard ini.</p>
      </div>
      <a href="pengajuan_kpr.html">
        <button class="quick-action-btn">
          <i class="fas fa-plus-circle"></i>
          Buat Pengajuan Baru
        </button>
      </a>
    </section>

    <!-- Stat Cards -->
    <div class="cards">
      <div class="card">
        <div class="card-header">
          <div class="card-icon orange">
            <i class="fas fa-clock"></i>
          </div>
        </div>
        <h3>Pengajuan Aktif</h3>
        <div class="card-value">1</div>
        <div class="card-footer">
          <i class="fas fa-sync-alt"></i>
          <span>Dalam proses review</span>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-icon green">
            <i class="fas fa-check-circle"></i>
          </div>
        </div>
        <h3>KPR Disetujui</h3>
        <div class="card-value">2</div>
        <div class="card-footer">
          <i class="fas fa-chart-line"></i>
          <span>Total pengajuan berhasil</span>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-icon red">
            <i class="fas fa-times-circle"></i>
          </div>
        </div>
        <h3>KPR Ditolak</h3>
        <div class="card-value">0</div>
        <div class="card-footer">
          <i class="fas fa-exclamation-triangle"></i>
          <span>Pengajuan ditolak</span>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div class="card-icon blue">
            <i class="fas fa-percentage"></i>
          </div>
        </div>
        <h3>Tingkat Keberhasilan</h3>
        <div class="card-value">67%</div>
        <div class="card-footer">
          <i class="fas fa-trophy"></i>
          <span>2 dari 3 pengajuan</span>
        </div>
      </div>
    </div>

    <!-- Progress Section -->
    <section class="progress-section">
      <div class="progress-header">
        <h2><i class="fas fa-tasks"></i> Progress Pengajuan Aktif</h2>
      </div>
      
      <div class="progress-item">
        <div class="progress-info">
          <span class="progress-title">Pengajuan KPR #001</span>
          <span class="progress-status proses">Dalam Proses</span>
        </div>
        <div class="progress-bar-container">
          <div class="progress-bar" style="width: 60%"></div>
        </div>
        <p style="margin-top: 8px; font-size: 12px; color: var(--gray);">Status: Menunggu verifikasi dokumen</p>
      </div>

      <div class="progress-item">
        <div class="progress-info">
          <span class="progress-title">Pengajuan KPR #004</span>
          <span class="progress-status proses">Dalam Proses</span>
        </div>
        <div class="progress-bar-container">
          <div class="progress-bar" style="width: 30%"></div>
        </div>
        <p style="margin-top: 8px; font-size: 12px; color: var(--gray);">Status: Submit dokumen awal</p>
      </div>
    </section>

    <!-- Charts Section -->
    <section class="charts-section">
      <div class="chart-card">
        <div class="chart-header">
          <h2>Riwayat Pengajuan</h2>
        </div>
        <div class="chart-container">
          <canvas id="historyChart"></canvas>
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

    <!-- Info Cards -->
    <section class="info-cards">
      <div class="info-card">
        <div class="info-card-header">
          <div class="info-card-icon blue">
            <i class="fas fa-info-circle"></i>
          </div>
          <h3>Tips Pengajuan KPR</h3>
        </div>
        <p>Pastikan semua dokumen lengkap dan valid. Dokumen yang tidak lengkap dapat memperlambat proses verifikasi pengajuan Anda.</p>
      </div>

      <div class="info-card">
        <div class="info-card-header">
          <div class="info-card-icon purple">
            <i class="fas fa-bell"></i>
          </div>
          <h3>Notifikasi</h3>
        </div>
        <p>Anda akan menerima notifikasi melalui email dan SMS setiap ada update status pengajuan KPR Anda.</p>
      </div>
    </section>

    <!-- Table Section -->
    <section class="table-section">
      <div class="table-header">
        <h2><i class="fas fa-list"></i> Daftar Pengajuan Anda</h2>
        <div class="table-actions">
          <button class="btn btn-secondary"><i class="fas fa-filter"></i> Filter</button>
          <button class="btn btn-secondary"><i class="fas fa-download"></i> Export</button>
        </div>
      </div>
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Tanggal</th>
            <th>Jumlah Pinjaman</th>
            <th>Status</th>
            <th>Detail</th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($data_pengajuan) > 0): ?>
            <?php foreach ($data_pengajuan as $row): ?>
              <?php
                // mapping status ke class badge
                $status_text = $row['status'];
                $status_class = 'proses';
                if (strcasecmp($status_text, 'Disetujui') === 0) {
                  $status_class = 'disetujui';
                } elseif (strcasecmp($status_text, 'Ditolak') === 0) {
                  $status_class = 'ditolak';
                } else {
                  $status_class = 'proses';
                }

                $tanggal_format = date('d M Y', strtotime($row['tanggal']));
              ?>
              <tr>
                <td>#<?= htmlspecialchars($row['kode_pengajuan']); ?></td>
                <td><?= htmlspecialchars($tanggal_format); ?></td>
                <td><?= htmlspecialchars(format_rupiah($row['jumlah_pinjam'])); ?></td>
                <td><span class="status-badge <?= $status_class; ?>"><?= htmlspecialchars($status_text); ?></span></td>
                <td><button class="view-btn"><i class="fas fa-eye"></i> Lihat</button></td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="5" style="text-align:center; color: var(--gray); padding: 20px;">
                Belum ada data pengajuan.
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </section>

  </main>

  <script>
    // History Chart
    const ctx1 = document.getElementById('historyChart').getContext('2d');
    new Chart(ctx1, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        datasets: [{
          label: 'Pengajuan Saya',
          data: [0, 0, 0, 0, 0, 0, 0, 0, 1, 1, 1, 1],
          borderColor: '#6366f1',
          backgroundColor: 'rgba(99, 102, 241, 0.1)',
          tension: 0.4,
          fill: true,
          pointRadius: 5,
          pointHoverRadius: 7,
          pointBackgroundColor: '#6366f1',
          pointBorderColor: '#fff',
          pointBorderWidth: 2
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
            },
            ticks: {
              stepSize: 1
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

    // Status Chart
    const ctx2 = document.getElementById('statusChart').getContext('2d');
    new Chart(ctx2, {
      type: 'doughnut',
      data: {
        labels: ['Disetujui', 'Proses', 'Ditolak'],
        datasets: [{
          data: [2, 2, 0],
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

    // View button actions
    document.querySelectorAll('.view-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const row = this.closest('tr');
        const id = row.querySelector('td:first-child').textContent;
        alert(`Melihat detail pengajuan ${id}`);
        // Bisa diarahkan ke halaman detail
        // window.location.href = `detail_pengajuan.html?id=${id}`;
      });
    });

    // Filter button
    document.querySelector('.table-actions .btn-secondary').addEventListener('click', function() {
      alert('Fitur filter akan segera tersedia');
    });

    // Export button
    document.querySelectorAll('.table-actions .btn-secondary')[1].addEventListener('click', function() {
      alert('Mengunduh data pengajuan...');
    });
  </script>

</body>
</html>


