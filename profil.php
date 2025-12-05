<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil Admin - Rumah Impian</title>
  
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
      background: linear-gradient(135deg, #f9fafd 0%, #f6f4f8 100%);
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
       PROFILE CONTAINER
       ============================================ */
    .profile-wrapper {
      display: grid;
      grid-template-columns: 350px 1fr;
      gap: 30px;
    }

    /* Profile Card */
    .profile-card {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      text-align: center;
      height: fit-content;
    }

    .profile-avatar {
      position: relative;
      margin: 0 auto 20px;
      width: 150px;
      height: 150px;
    }

    .profile-avatar img {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
      border: 4px solid var(--primary);
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .avatar-edit {
      position: absolute;
      bottom: 0;
      right: 0;
      width: 45px;
      height: 45px;
      background: var(--primary);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      cursor: pointer;
      border: 3px solid white;
      transition: all 0.3s;
    }

    .avatar-edit:hover {
      background: var(--primary-dark);
      transform: scale(1.1);
    }

    .profile-name {
      font-size: 22px;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 5px;
    }

    .profile-role {
      color: var(--gray);
      font-size: 14px;
      margin-bottom: 20px;
    }

    .profile-stats {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-top: 25px;
      padding-top: 25px;
      border-top: 1px solid var(--border);
    }

    .stat-item {
      text-align: center;
    }

    .stat-value {
      font-size: 24px;
      font-weight: 700;
      color: var(--primary);
      display: block;
    }

    .stat-label {
      font-size: 12px;
      color: var(--gray);
      margin-top: 5px;
    }

    /* Profile Form */
    .profile-form-card {
      background: rgba(255,255,255,0.95);
      backdrop-filter: blur(10px);
      padding: 35px;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .form-section {
      margin-bottom: 35px;
    }

    .form-section:last-child {
      margin-bottom: 0;
    }

    .section-title {
      font-size: 18px;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 20px;
      display: flex;
      align-items: center;
      gap: 10px;
      padding-bottom: 15px;
      border-bottom: 2px solid var(--border);
    }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group.full-width {
      grid-column: 1 / -1;
    }

    .form-group label {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
      font-weight: 600;
      color: var(--dark);
      font-size: 14px;
    }

    .form-group label i {
      color: var(--primary);
      font-size: 14px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
      width: 100%;
      padding: 12px 16px;
      border: 2px solid var(--border);
      border-radius: 12px;
      font-size: 15px;
      transition: all 0.3s;
      background: white;
      color: var(--dark);
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
    }

    .form-group textarea {
      resize: vertical;
      min-height: 100px;
    }

    .btn {
      padding: 12px 24px;
      border: none;
      border-radius: 12px;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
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

    .btn-danger {
      background: var(--danger);
      color: white;
    }

    .btn-danger:hover {
      background: #dc2626;
    }

    .form-actions {
      display: flex;
      gap: 12px;
      margin-top: 25px;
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

      .profile-wrapper {
        grid-template-columns: 1fr;
      }

      .form-grid {
        grid-template-columns: 1fr;
      }
    }

    /* ============================================
       UTILITIES
       ============================================ */
    .hidden {
      display: none;
    }

    input[type="file"] {
      display: none;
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
      <h1><i class="fas fa-user-circle"></i> Profil Admin</h1>
      <p>Kelola informasi profil dan pengaturan akun Anda</p>
    </div>

    <!-- Profile Wrapper -->
    <div class="profile-wrapper">
      <!-- Profile Card -->
      <div class="profile-card">
        <div class="profile-avatar">
          <img src="asett/fto.png" alt="Foto Admin" id="avatarImage">
          <label for="avatarUpload" class="avatar-edit">
            <i class="fas fa-camera"></i>
          </label>
          <input type="file" id="avatarUpload" accept="image/*">
        </div>
        <div class="profile-name">Bebbi Aulia Maharani</div>
        <div class="profile-role">
          <i class="fas fa-shield-alt"></i> Administrator
        </div>
        <div class="profile-stats">
          <div class="stat-item">
            <span class="stat-value">156</span>
            <span class="stat-label">Pengajuan</span>
          </div>
          <div class="stat-item">
            <span class="stat-value">89</span>
            <span class="stat-label">Disetujui</span>
          </div>
        </div>
      </div>

      <!-- Profile Form -->
      <div class="profile-form-card">
        <form id="profileForm">
          <!-- Informasi Pribadi -->
          <div class="form-section">
            <div class="section-title">
              <i class="fas fa-user"></i>
              Informasi Pribadi
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label for="nama"><i class="fas fa-user"></i> Nama Lengkap</label>
                <input type="text" id="nama" name="nama" value="Bebbi Aulia Maharani" required>
              </div>
              <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Email</label>
                <input type="email" id="email" name="email" value="admin@rumahimpian.com" required>
              </div>
              <div class="form-group">
                <label for="telepon"><i class="fas fa-phone"></i> No. Telepon</label>
                <input type="tel" id="telepon" name="telepon" value="0822-9943-7092" required>
              </div>
              <div class="form-group">
                <label for="jabatan"><i class="fas fa-briefcase"></i> Jabatan</label>
                <input type="text" id="jabatan" name="jabatan" value="Administrator" readonly>
              </div>
              <div class="form-group full-width">
                <label for="alamat"><i class="fas fa-map-marker-alt"></i> Alamat</label>
                <textarea id="alamat" name="alamat" required>Mbay Nagekeo</textarea>
              </div>
            </div>
          </div>

          <!-- Ubah Password -->
          <div class="form-section">
            <div class="section-title">
              <i class="fas fa-lock"></i>
              Keamanan Akun
            </div>
            <div class="form-grid">
              <div class="form-group">
                <label for="passwordLama"><i class="fas fa-key"></i> Password Lama</label>
                <input type="password" id="passwordLama" name="passwordLama" placeholder="Masukkan password lama">
              </div>
              <div class="form-group">
                <label for="passwordBaru"><i class="fas fa-lock"></i> Password Baru</label>
                <input type="password" id="passwordBaru" name="passwordBaru" placeholder="Masukkan password baru">
              </div>
              <div class="form-group full-width">
                <label for="konfirmasiPassword"><i class="fas fa-lock"></i> Konfirmasi Password</label>
                <input type="password" id="konfirmasiPassword" name="konfirmasiPassword" placeholder="Konfirmasi password baru">
              </div>
            </div>
          </div>

          <!-- Tentang -->
          <div class="form-section">
            <div class="section-title">
              <i class="fas fa-info-circle"></i>
              Tentang Saya
            </div>
            <div class="form-group">
              <label for="tentang"><i class="fas fa-file-alt"></i> Deskripsi</label>
              <textarea id="tentang" name="tentang" rows="4">Halo! Saya adalah admin Rumah Impian. Tugas saya meliputi memverifikasi pengajuan KPR pengguna, mengelola data rumah, serta memastikan seluruh proses berjalan lancar.</textarea>
            </div>
          </div>

          <!-- Form Actions -->
          <div class="form-actions">
            <button type="submit" class="btn btn-primary">
              <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <button type="button" class="btn btn-secondary" onclick="resetForm()">
              <i class="fas fa-redo"></i> Reset
            </button>
          </div>
        </form>
      </div>
    </div>
  </main>

  <script>
    // Avatar Upload
    document.getElementById('avatarUpload').addEventListener('change', function(e) {
      const file = e.target.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
          document.getElementById('avatarImage').src = e.target.result;
        };
        reader.readAsDataURL(file);
      }
    });

    // Form Submit
    document.getElementById('profileForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      // Password validation
      const passwordBaru = document.getElementById('passwordBaru').value;
      const konfirmasiPassword = document.getElementById('konfirmasiPassword').value;
      
      if (passwordBaru && passwordBaru !== konfirmasiPassword) {
        alert('Password baru dan konfirmasi password tidak cocok!');
        return;
      }

      if (passwordBaru && passwordBaru.length < 6) {
        alert('Password minimal 6 karakter!');
        return;
      }

      // Simulate save
      alert('Profil berhasil diperbarui!');
    });

    // Reset Form
    function resetForm() {
      if (confirm('Apakah Anda yakin ingin mereset form?')) {
        document.getElementById('profileForm').reset();
        document.getElementById('avatarImage').src = 'asett/fto.png';
      }
    }
  </script>

</body>
</html>
