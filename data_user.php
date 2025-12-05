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

function formatTanggal(?string $datetime): string {
  if (!$datetime || $datetime === '0000-00-00') {
    return '-';
  }
  $timestamp = strtotime($datetime);
  if (!$timestamp) {
    return $datetime;
  }
  $bulan = [
    1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
    'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'
  ];
  $monthIdx = (int)date('n', $timestamp);
  return date('d', $timestamp) . ' ' . $bulan[$monthIdx] . ' ' . date('Y', $timestamp);
}

function roleBadgeClass(string $role): string {
  $role = strtolower($role);
  if ($role === 'admin') {
    return 'admin';
  }
  if ($role === 'superadmin') {
    return 'admin';
  }
  return 'user';
}

function statusLabelClass(string $status): string {
  $status = strtolower($status);
  switch ($status) {
    case 'aktif':
    case 'active':
      return 'user';
    case 'nonaktif':
    case 'suspended':
      return 'danger';
    default:
      return 'user';
  }
}

$searchTerm = trim($_GET['q'] ?? '');
$users = [];
$stats = [
  'total' => 0,
  'active' => 0,
  'admin' => 0,
  'new_this_month' => 0,
];

if (tableExists($db, 'users')) {
  $countQuery = "
    SELECT
      COUNT(*) AS total,
      SUM(CASE WHEN status IN ('aktif', 'active') THEN 1 ELSE 0 END) AS active,
      SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) AS admin,
      SUM(CASE WHEN YEAR(created_at) = YEAR(CURDATE()) AND MONTH(created_at) = MONTH(CURDATE()) THEN 1 ELSE 0 END) AS new_this_month
    FROM users";
  $countResult = mysqli_query($db, $countQuery);
  if ($countResult) {
    $statsRow = mysqli_fetch_assoc($countResult);
    if ($statsRow) {
      $stats = array_merge($stats, array_map('intval', $statsRow));
    }
    mysqli_free_result($countResult);
  }

  $baseQuery = "SELECT id, nama, email, telepon, role, status, created_at FROM users";
  $conditions = [];
  $params = [];
  $types = '';

  if ($searchTerm !== '') {
    $conditions[] = "(nama LIKE ? OR email LIKE ? OR telepon LIKE ?)";
    $like = '%' . $searchTerm . '%';
    $params[] = &$like;
    $params[] = &$like;
    $params[] = &$like;
    $types .= 'sss';
  }

  if ($conditions) {
    $baseQuery .= ' WHERE ' . implode(' AND ', $conditions);
  }

  $baseQuery .= ' ORDER BY created_at DESC LIMIT 100';

  if ($params) {
    $stmt = mysqli_prepare($db, $baseQuery);
    if ($stmt) {
      mysqli_stmt_bind_param($stmt, $types, ...$params);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);
      if ($result) {
        $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
        mysqli_free_result($result);
      }
      mysqli_stmt_close($stmt);
    }
  } else {
    $result = mysqli_query($db, $baseQuery);
    if ($result) {
      $users = mysqli_fetch_all($result, MYSQLI_ASSOC);
      mysqli_free_result($result);
    }
  }
}

if (!$users) {
  $stats = $stats ?: [
    'total' => 5,
    'active' => 5,
    'admin' => 1,
    'new_this_month' => 2,
  ];
  $users = [
    ['id' => 1, 'nama' => 'Budi Santoso', 'email' => 'budi@mail.com', 'telepon' => '08123456789', 'role' => 'Admin', 'status' => 'aktif', 'created_at' => '2024-01-15'],
    ['id' => 2, 'nama' => 'Siti Aminah', 'email' => 'siti@mail.com', 'telepon' => '08198765432', 'role' => 'User', 'status' => 'aktif', 'created_at' => '2024-01-20'],
    ['id' => 3, 'nama' => 'Andi Wijaya', 'email' => 'andi@mail.com', 'telepon' => '08155667788', 'role' => 'User', 'status' => 'aktif', 'created_at' => '2024-01-22'],
    ['id' => 4, 'nama' => 'Rina Kartika', 'email' => 'rina@mail.com', 'telepon' => '08122334455', 'role' => 'User', 'status' => 'aktif', 'created_at' => '2024-01-25'],
    ['id' => 5, 'nama' => 'Dedi Pratama', 'email' => 'dedi@mail.com', 'telepon' => '08133445566', 'role' => 'User', 'status' => 'aktif', 'created_at' => '2024-01-28'],
  ];
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data User - Rumah Impian</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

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
      background: linear-gradient(135deg, #fbfcfd 0%, #f9f8f9 100%);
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
    .stat-icon.purple { background: linear-gradient(135deg, var(--secondary) 0%, #7c3aed 100%); }
    .stat-icon.orange { background: linear-gradient(135deg, var(--warning) 0%, #d97706 100%); }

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
      flex-wrap: wrap;
    }

    .search-box {
      position: relative;
      min-width: 250px;
    }

    .search-box i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--gray);
    }

    .search-box input {
      width: 100%;
      padding: 12px 15px 12px 45px;
      border: 2px solid var(--border);
      border-radius: 12px;
      font-size: 14px;
      transition: all 0.3s;
    }

    .search-box input:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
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

    .role-badge {
      display: inline-block;
      padding: 5px 12px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
    }

    .role-badge.admin {
      background: rgba(239, 68, 68, 0.1);
      color: var(--danger);
    }

    .role-badge.user {
      background: rgba(59, 130, 246, 0.1);
      color: var(--info);
    }

    .action-buttons {
      display: flex;
      gap: 8px;
    }

    .action-btn {
      padding: 8px 14px;
      border-radius: 8px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .action-btn.view {
      background: var(--info);
      color: white;
    }

    .action-btn.view:hover {
      background: #2563eb;
      transform: translateY(-2px);
    }

    .action-btn.edit {
      background: var(--success);
      color: white;
    }

    .action-btn.edit:hover {
      background: #059669;
      transform: translateY(-2px);
    }

    .action-btn.delete {
      background: var(--danger);
      color: white;
    }

    .action-btn.delete:hover {
      background: #dc2626;
      transform: translateY(-2px);
    }

    /* ============================================
       PAGINATION
       ============================================ */
    .pagination {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 8px;
      margin-top: 25px;
    }

    .pagination-btn {
      padding: 8px 14px;
      border: 2px solid var(--border);
      background: white;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s;
      font-size: 14px;
      color: var(--dark);
    }

    .pagination-btn:hover {
      border-color: var(--primary);
      color: var(--primary);
    }

    .pagination-btn.active {
      background: var(--primary);
      color: white;
      border-color: var(--primary);
    }

    /* ============================================
       RESPONSIVE
       ============================================ */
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

      .table-header {
        flex-direction: column;
        align-items: stretch;
      }

      .table-actions {
        width: 100%;
      }

      .search-box {
        width: 100%;
      }

      table {
        font-size: 12px;
      }

      th, td {
        padding: 12px 8px;
      }

      .action-buttons {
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
      <h1><i class="fas fa-users"></i> Data User</h1>
      <p>Kelola data pengguna yang terdaftar di sistem</p>
    </div>

    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-header">
          <div class="stat-icon blue"><i class="fas fa-users"></i></div>
          <div>
            <div class="stat-label">Total User</div>
            <div class="stat-value"><?= number_format($stats['total']); ?></div>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-header">
          <div class="stat-icon green"><i class="fas fa-user-check"></i></div>
          <div>
            <div class="stat-label">User Aktif</div>
            <div class="stat-value"><?= number_format($stats['active']); ?></div>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-header">
          <div class="stat-icon purple"><i class="fas fa-user-shield"></i></div>
          <div>
            <div class="stat-label">Admin</div>
            <div class="stat-value"><?= number_format($stats['admin']); ?></div>
          </div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-header">
          <div class="stat-icon orange"><i class="fas fa-user-plus"></i></div>
          <div>
            <div class="stat-label">User Baru (Bulan ini)</div>
            <div class="stat-value"><?= number_format($stats['new_this_month']); ?></div>
          </div>
        </div>
      </div>
    </div>

    <div class="table-section">
      <div class="table-header">
        <h2>Daftar User</h2>
        <div class="table-actions">
          <form class="search-box" method="GET" action="data_user.php">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" name="q" value="<?= htmlspecialchars($searchTerm); ?>" placeholder="Cari user...">
          </form>
          <button class="btn btn-secondary" onclick="exportData()">
            <i class="fas fa-download"></i> Export
          </button>
          <button class="btn btn-primary" onclick="addUser()">
            <i class="fas fa-plus"></i> Tambah User
          </button>
        </div>
      </div>

      <table id="userTable">
        <thead>
          <tr>
            <th>ID User</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Role</th>
            <th>Status</th>
            <th>Tanggal Daftar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($users): ?>
            <?php foreach ($users as $user): ?>
              <?php
                $role = $user['role'] ?? 'User';
                $status = $user['status'] ?? 'aktif';
                $roleClass = roleBadgeClass($role);
                $statusClass = statusLabelClass($status);
              ?>
              <tr>
                <td><?= str_pad((string)$user['id'], 3, '0', STR_PAD_LEFT); ?></td>
                <td><?= htmlspecialchars($user['nama'] ?? 'Pengguna'); ?></td>
                <td><?= htmlspecialchars($user['email'] ?? '-'); ?></td>
                <td><?= htmlspecialchars($user['telepon'] ?? '-'); ?></td>
                <td><span class="role-badge <?= $roleClass; ?>"><?= htmlspecialchars(ucfirst($role)); ?></span></td>
                <td><span class="role-badge <?= $statusClass; ?>"><?= htmlspecialchars(ucfirst($status)); ?></span></td>
                <td><?= htmlspecialchars(formatTanggal($user['created_at'] ?? '')); ?></td>
                <td>
                  <div class="action-buttons">
                    <a href="detail_pengajuan.php?id=<?= $user['id']; ?>" class="action-btn view"><i class="fas fa-eye"></i> Lihat</a>
                    <a href="#" class="action-btn edit"><i class="fas fa-edit"></i> Edit</a>
                    <a href="#" class="action-btn delete" onclick="deleteUser(<?= $user['id']; ?>)"><i class="fas fa-trash"></i>Hapus</a>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="8" style="text-align:center; padding:30px;">Belum ada data user.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <div class="pagination">
        <button class="pagination-btn" disabled><i class="fas fa-chevron-left"></i></button>
        <button class="pagination-btn active">1</button>
        <button class="pagination-btn">2</button>
        <button class="pagination-btn">3</button>
        <button class="pagination-btn"><i class="fas fa-chevron-right"></i></button>
      </div>
    </div>
  </main>

  <script>
    document.getElementById('searchInput').addEventListener('input', function(e) {
      const searchTerm = e.target.value.toLowerCase();
      const tableRows = document.querySelectorAll('#userTable tbody tr');
      tableRows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
      });
    });

    function deleteUser(userId) {
      if (confirm('Apakah Anda yakin ingin menghapus user ini?')) {
        alert('Integrasi hapus belum tersedia dalam demo ini.');
      }
    }

    function addUser() {
      alert('Integrasi tambah user belum tersedia dalam demo ini.');
    }

    function exportData() {
      alert('Integrasi export belum tersedia dalam demo ini.');
    }
  </script>

</body>
</html>

