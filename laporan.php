<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Laporan - Rumah Impian</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    /* ============================================
       CSS VARIABLES
       ============================================ */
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

    /* ============================================
       RESET & BASE
       ============================================ */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #fbfbfb 0%, #fafafb 100%);
      background-attachment: fixed;
      color: var(--dark);
      min-height: 100vh;
    }

    /* ============================================
       SIDEBAR
       ============================================ */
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

    /* ============================================
       MAIN CONTENT
       ============================================ */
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
    }

    .page-header h1 {
      font-size: 28px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 8px;
    }

    .page-header p {
      color: var(--gray);
      font-size: 14px;
    }

    /* ============================================
       FILTER SECTION
       ============================================ */
    .filter-section {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      padding: 25px 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      margin-bottom: 30px;
    }

    .filter-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 15px;
      align-items: end;
    }

    .filter-group {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .filter-group label {
      font-size: 13px;
      font-weight: 600;
      color: var(--dark);
    }

    .filter-group input,
    .filter-group select {
      padding: 10px 14px;
      border: 2px solid var(--border);
      border-radius: 12px;
      font-size: 14px;
      transition: all 0.3s;
    }

    .filter-group input:focus,
    .filter-group select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    /* ============================================
       STATS CARDS
       ============================================ */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      padding: 25px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .stat-header {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 15px;
    }

    .stat-icon {
      width: 45px;
      height: 45px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: white;
    }

    .stat-icon.blue { background: linear-gradient(135deg, var(--info) 0%, #2563eb 100%); }
    .stat-icon.green { background: linear-gradient(135deg, var(--success) 0%, #059669 100%); }
    .stat-icon.orange { background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%); }
    .stat-icon.red { background: linear-gradient(135deg, var(--danger) 0%, #dc2626 100%); }

    .stat-label {
      font-size: 13px;
      color: var(--gray);
      font-weight: 500;
    }

    .stat-value {
      font-size: 28px;
      font-weight: 700;
      color: var(--dark);
    }

    /* ============================================
       CHARTS SECTION
       ============================================ */
    .charts-grid {
      display: grid;
      grid-template-columns: 2fr 1fr;
      gap: 30px;
      margin-bottom: 30px;
    }

    .chart-card {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .chart-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
    }

    .chart-header h3 {
      font-size: 18px;
      font-weight: 600;
      color: var(--dark);
    }

    .chart-container {
      position: relative;
      height: 300px;
    }

    /* ============================================
       TABLE SECTION
       ============================================ */
    .table-section {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 25px;
      flex-wrap: wrap;
      gap: 15px;
    }

    .table-header h2 {
      font-size: 20px;
      font-weight: 600;
      color: var(--dark);
    }

    .table-actions {
      display: flex;
      gap: 12px;
    }

    /* ============================================
       BUTTONS
       ============================================ */
    .btn {
      padding: 10px 20px;
      border: none;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      text-decoration: none;
    }

    .btn-primary {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }

    .btn-success {
      background: var(--success);
      color: white;
    }

    .btn-success:hover {
      background: #059669;
      transform: translateY(-2px);
    }

    .btn-secondary {
      background: var(--light);
      color: var(--dark);
      border: 2px solid var(--border);
    }

    .btn-secondary:hover {
      background: var(--border);
    }

    /* ============================================
       TABLE
       ============================================ */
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

    .status-badge.menunggu {
      background: rgba(245, 158, 11, 0.1);
      color: var(--warning);
    }

    .status-badge.diproses {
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

    .action-btn {
      padding: 6px 12px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 500;
      text-decoration: none;
      color: white;
      background: var(--primary);
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .action-btn:hover {
      background: var(--primary-dark);
      transform: translateY(-2px);
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
    @media (max-width: 1200px) {
      .charts-grid {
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

      .filter-grid {
        grid-template-columns: 1fr;
      }

      .table-header {
        flex-direction: column;
        align-items: stretch;
      }

      table {
        font-size: 12px;
      }

      th, td {
        padding: 12px 8px;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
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

  <!-- Main Content -->
  <main class="main-content">
    <!-- Page Header -->
    <div class="page-header">
      <h1><i class="fas fa-chart-bar"></i> Laporan Pengajuan KPR</h1>
      <p>Analisis dan statistik pengajuan KPR secara keseluruhan</p>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
      <div class="filter-grid">
        <div class="filter-group">
          <label><i class="fas fa-calendar"></i> Dari Tanggal</label>
          <input type="date" id="dateFrom" value="2024-01-01">
        </div>
        <div class="filter-group">
          <label><i class="fas fa-calendar"></i> Sampai Tanggal</label>
          <input type="date" id="dateTo" value="2024-12-31">
        </div>
        <div class="filter-group">
          <label><i class="fas fa-filter"></i> Status</label>
          <select id="statusFilter">
            <option value="">Semua Status</option>
            <option value="menunggu">Menunggu</option>
            <option value="diproses">Diproses</option>
            <option value="disetujui">Disetujui</option>
            <option value="ditolak">Ditolak</option>
          </select>
        </div>
        <div class="filter-group">
          <label><i class="fas fa-tag"></i> Produk</label>
          <select id="productFilter">
            <option value="">Semua Produk</option>
            <option value="subsidi">KPR Subsidi</option>
            <option value="non-subsidi">KPR Non-Subsidi</option>
          </select>
        </div>
        <div class="filter-group">
          <button class="btn btn-primary" onclick="applyFilter()" style="height: 42px;">
            <i class="fas fa-search"></i> Filter
          </button>
        </div>
      </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-header">
          <div class="stat-icon blue">
            <i class="fas fa-file-alt"></i>
          </div>
          <div>
            <div class="stat-label">Total Pengajuan</div>
            <div class="stat-value">1,234</div>
          </div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-header">
          <div class="stat-icon green">
            <i class="fas fa-check-circle"></i>
          </div>
          <div>
            <div class="stat-label">Disetujui</div>
            <div class="stat-value">856</div>
          </div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-header">
          <div class="stat-icon orange">
            <i class="fas fa-clock"></i>
          </div>
          <div>
            <div class="stat-label">Dalam Proses</div>
            <div class="stat-value">120</div>
          </div>
        </div>
      </div>

      <div class="stat-card">
        <div class="stat-header">
          <div class="stat-icon red">
            <i class="fas fa-times-circle"></i>
          </div>
          <div>
            <div class="stat-label">Ditolak</div>
            <div class="stat-value">58</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Charts Section -->
    <div class="charts-grid">
      <div class="chart-card">
        <div class="chart-header">
          <h3>Trend Pengajuan KPR</h3>
        </div>
        <div class="chart-container">
          <canvas id="trendChart"></canvas>
        </div>
      </div>

      <div class="chart-card">
        <div class="chart-header">
          <h3>Distribusi Status</h3>
        </div>
        <div class="chart-container">
          <canvas id="statusChart"></canvas>
        </div>
      </div>
    </div>

    <!-- Table Section -->
    <div class="table-section">
      <div class="table-header">
        <h2>Detail Laporan Pengajuan</h2>
        <div class="table-actions">
          <button class="btn btn-success" onclick="exportExcel()">
            <i class="fas fa-file-excel"></i> Export Excel
          </button>
          <button class="btn btn-secondary" onclick="exportPDF()">
            <i class="fas fa-file-pdf"></i> Export PDF
          </button>
        </div>
      </div>

      <table id="reportTable">
        <thead>
          <tr>
            <th>ID Pengajuan</th>
            <th>Nama Nasabah</th>
            <th>Tanggal</th>
            <th>Produk</th>
            <th>Jumlah Pinjaman</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>#001</td>
            <td>Budi Santoso</td>
            <td>15 Jan 2024</td>
            <td>KPR Subsidi</td>
            <td>Rp 140.000.000</td>
            <td><span class="status-badge diproses">Diproses</span></td>
            <td><a href="detail_pengajuan.html" class="action-btn"><i class="fas fa-eye"></i> Lihat</a></td>
          </tr>
          <tr>
            <td>#002</td>
            <td>Siti Aminah</td>
            <td>20 Okt 2024</td>
            <td>KPR Non-Subsidi</td>
            <td>Rp 500.000.000</td>
            <td><span class="status-badge disetujui">Disetujui</span></td>
            <td><a href="detail_pengajuan.html" class="action-btn"><i class="fas fa-eye"></i> Lihat</a></td>
          </tr>
          <tr>
            <td>#003</td>
            <td>Andi Wijaya</td>
            <td>12 Sep 2024</td>
            <td>KPR Subsidi</td>
            <td>Rp 120.000.000</td>
            <td><span class="status-badge ditolak">Ditolak</span></td>
            <td><a href="detail_pengajuan.html" class="action-btn"><i class="fas fa-eye"></i> Lihat</a></td>
          </tr>
          <tr>
            <td>#004</td>
            <td>Rina Kartika</td>
            <td>05 Des 2024</td>
            <td>KPR Subsidi</td>
            <td>Rp 180.000.000</td>
            <td><span class="status-badge menunggu">Menunggu</span></td>
            <td><a href="detail_pengajuan.html" class="action-btn"><i class="fas fa-eye"></i> Lihat</a></td>
          </tr>
          <tr>
            <td>#005</td>
            <td>Dedi Pratama</td>
            <td>28 Nov 2024</td>
            <td>KPR Non-Subsidi</td>
            <td>Rp 600.000.000</td>
            <td><span class="status-badge disetujui">Disetujui</span></td>
            <td><a href="detail_pengajuan.html" class="action-btn"><i class="fas fa-eye"></i> Lihat</a></td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

  <script>
    /**
     * ============================================
     * LAPORAN PAGE - JAVASCRIPT
     * ============================================
     */

    // Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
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

    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
      type: 'doughnut',
      data: {
        labels: ['Disetujui', 'Diproses', 'Menunggu', 'Ditolak'],
        datasets: [{
          data: [856, 120, 200, 58],
          backgroundColor: [
            '#10b981',
            '#3b82f6',
            '#f59e0b',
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

    // Apply Filter
    function applyFilter() {
      const dateFrom = document.getElementById('dateFrom').value;
      const dateTo = document.getElementById('dateTo').value;
      const status = document.getElementById('statusFilter').value;
      const product = document.getElementById('productFilter').value;
      
      alert('Filter diterapkan!');
      // In production, this would filter the table data
    }

    // Export Excel
    function exportExcel() {
      alert('Mengunduh laporan dalam format Excel...');
      // In production, this would generate and download Excel file
    }

    // Export PDF
    function exportPDF() {
      alert('Mengunduh laporan dalam format PDF...');
      // In production, this would generate and download PDF file
    }
  </script>

</body>
</html>
