<?php
session_start();

// Koneksi ke database
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'rumah_impian'; // sesuaikan dengan nama database Anda

$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die('Koneksi database gagal: ' . $conn->connect_error);
}

$error = '';

// Proses login ketika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        // Contoh: tabel admin_users dengan kolom id, username, password, nama
        $stmt = $conn->prepare('SELECT id, username, password, nama FROM admin_users WHERE username = ? LIMIT 1');
        if ($stmt) {
            $stmt->bind_param('s', $username);
            $stmt->execute();
            $result = $stmt->get_result();
            $admin = $result->fetch_assoc();
            $stmt->close();

            if ($admin && $password === $admin['password']) {
                // Login berhasil
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_nama'] = $admin['nama'];

                header('Location: admin_dashboard.php');
                exit;
            } else {
                $error = 'Username atau password salah.';
            }
        } else {
            $error = 'Terjadi kesalahan pada server.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Admin - Rumah Impian</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="login_admin.css">
</head>
<body>
  
  <a href="selec_role.html" class="back-link">
    <i class="fas fa-arrow-left"></i>
    Kembali
  </a>

  <div class="login-wrapper">
    <!-- Branding Section -->
    <div class="login-branding">
      <div class="brand-logo">🛡️</div>
      <h1 class="brand-title">Admin Portal</h1>
      <p class="brand-subtitle">
        Akses dashboard admin untuk mengelola pengajuan KPR, data user, dan laporan sistem
      </p>
      <ul class="brand-features">
        <li>
          <i class="fas fa-check"></i>
          <span>Kelola pengajuan KPR</span>
        </li>
        <li>
          <i class="fas fa-check"></i>
          <span>Manajemen data user</span>
        </li>
        <li>
          <i class="fas fa-check"></i>
          <span>Laporan & statistik</span>
        </li>
      </ul>
    </div>

    <!-- Login Form -->
    <div class="login-container">
      <div class="login-header">
        <h2>Login Admin</h2>
        <p class="subtitle">Masukkan kredensial admin untuk mengakses dashboard</p>
        <?php if ($error !== ''): ?>
          <p style="color:#ef4444; margin-top:10px; font-size:14px;"><?= htmlspecialchars($error); ?></p>
        <?php endif; ?>
      </div>

      <form id="adminLoginForm" action="" method="POST">
        <div class="form-group">
          <label for="username">
            <i class="fas fa-user-shield"></i>
            Username
          </label>
          <div class="input-wrapper">
            <i class="fas fa-user"></i>
            <input 
              type="text" 
              id="username" 
              name="username" 
              placeholder="Masukkan username admin" 
              required
              autocomplete="username"
            >
          </div>
        </div>

        <div class="form-group">
          <label for="password">
            <i class="fas fa-lock"></i>
            Password
          </label>
          <div class="input-wrapper">
            <i class="fas fa-lock"></i>
            <input 
              type="password" 
              id="password" 
              name="password" 
              placeholder="Masukkan password admin" 
              required
              autocomplete="current-password"
            >
            <button 
              type="button" 
              class="password-toggle" 
              id="togglePassword"
              aria-label="Toggle password visibility"
            >
              <i class="fas fa-eye"></i>
            </button>
          </div>
        </div>

        <div class="form-options">
          <div class="remember-me">
            <input type="checkbox" id="remember" name="remember">
            <label for="remember">Ingat saya</label>
          </div>
          <a href="#" class="forgot-password">Lupa password?</a>
        </div>

        <button type="submit" class="login-btn">
          <i class="fas fa-sign-in-alt"></i>
          Masuk sebagai Admin
        </button>
      </form>
    </div>
  </div>

  <script>
    // Script sama seperti di login_admin.html, hanya mengarahkan ke admin_dashboard.php

    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const loginForm = document.getElementById('adminLoginForm');
    const usernameInput = document.getElementById('username');

    togglePassword.addEventListener('click', function() {
      const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
      passwordInput.setAttribute('type', type);
      
      const icon = this.querySelector('i');
      icon.classList.toggle('fa-eye');
      icon.classList.toggle('fa-eye-slash');
    });

    document.querySelector('.forgot-password').addEventListener('click', function(e) {
      e.preventDefault();
      const username = prompt('Masukkan username admin untuk reset password:');
      if (username) {
        alert('Link reset password telah dikirim ke email terdaftar');
      }
    });

    if (window.location.search.includes('demo=true')) {
      usernameInput.value = 'admin';
      passwordInput.value = 'admin123';
    }
  </script>

</body>
</html>


