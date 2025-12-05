<?php

$db = mysqli_connect("localhost", "root", "", "rumah_impian");
$tampil = mysqli_query($db, "SELECT * FROM rumah");

?>


<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rumah Impian - KPR Properti Terpercaya</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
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

    html {
      scroll-behavior: smooth;
    }

    body {
      font-family: 'Inter', sans-serif;
      color: var(--dark);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* Navigation */
    nav {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 18px 40px;
      box-shadow: 0 2px 20px rgba(0,0,0,0.08);
      z-index: 1000;
      transition: all 0.3s ease;
    }

    nav.scrolled {
      padding: 12px 40px;
      box-shadow: 0 4px 30px rgba(0,0,0,0.12);
    }

    .nav-container {
      max-width: 1400px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .nav-logo {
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
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .nav-name {
      font-size: 1.5rem;
      font-weight: 700;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
      margin: 0;
    }

    .nav-menu {
      display: flex;
      align-items: center;
      gap: 30px;
    }

    .nav_menu_list {
      list-style: none;
      display: flex;
      gap: 8px;
      align-items: center;
    }

    .nav_list a {
      color: var(--dark);
      text-decoration: none;
      font-weight: 500;
      padding: 10px 18px;
      border-radius: 10px;
      transition: all 0.3s ease;
      font-size: 15px;
    }

    .nav_list a:hover,
    .nav_list a.active {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-container {
      display: flex;
      gap: 12px;
      align-items: center;
    }

    .btn-container a {
      padding: 10px 24px;
      border-radius: 10px;
      text-decoration: none;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s ease;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .btn-container a:first-child {
      background: white;
      color: var(--primary);
      border: 2px solid var(--primary);
    }

    .btn-container a:first-child:hover {
      background: var(--primary);
      color: white;
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-container a:last-child {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .btn-container a:last-child:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
    }

    #menu-toggle {
      display: none;
    }

    .nav-menu-btn {
      display: none;
      font-size: 28px;
      cursor: pointer;
      color: var(--dark);
    }

    /* Hero Section */
    .featured-box {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: space-between;
      max-width: 1400px;
      margin: 0 auto;
      padding: 120px 40px 80px;
      gap: 60px;
    }

    .featured-text {
      flex: 1;
      max-width: 600px;
    }

    .featured-name {
      margin-bottom: 30px;
    }

    .featured-name p {
      font-size: 4rem;
      font-weight: 800;
      line-height: 1.2;
      color: var(--dark);
      margin-bottom: 10px;
    }

    .highlight {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      -webkit-text-fill-color: transparent;
    }

    .featured-text-info {
      margin-bottom: 40px;
    }

    .featured-text-info p {
      font-size: 1.25rem;
      color: var(--gray);
      margin-bottom: 15px;
      line-height: 1.8;
    }

    .social_icons {
      display: flex;
      gap: 15px;
      margin-bottom: 40px;
    }

    .icon {
      width: 45px;
      height: 45px;
      border-radius: 12px;
      background: var(--light);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: var(--primary);
      transition: all 0.3s ease;
      cursor: pointer;
    }

    .icon:hover {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      transform: translateY(-3px);
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .cta-btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 16px 32px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      text-decoration: none;
      border-radius: 12px;
      font-weight: 600;
      font-size: 16px;
      transition: all 0.3s ease;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .cta-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 6px 25px rgba(99, 102, 241, 0.4);
    }

    .featured-image {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .featured-image img {
      max-width: 100%;
      height: auto;
      border-radius: 20px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.2);
      animation: float 6s ease-in-out infinite;
    }

    @keyframes float {
      0%, 100% { transform: translateY(0px); }
      50% { transform: translateY(-20px); }
    }

    /* Section Styles */
    section {
      padding: 100px 40px;
      max-width: 1400px;
      margin: 0 auto;
    }

    .section-header {
      text-align: center;
      margin-bottom: 60px;
    }

    .section-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--dark);
      margin-bottom: 15px;
    }

    .section-subtitle {
      font-size: 1.1rem;
      color: var(--gray);
      max-width: 600px;
      margin: 0 auto;
    }

    /* Layanan Section */
    .layanan-section {
      background: var(--light);
    }

    .layanan-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 30px;
    }

    .layanan-card {
      background: white;
      padding: 40px 30px;
      border-radius: 20px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .layanan-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
    }

    .layanan-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }

    .layanan-icon {
      width: 80px;
      height: 80px;
      margin: 0 auto 25px;
      border-radius: 20px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 36px;
      color: white;
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .layanan-content h3 {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 15px;
    }

    .layanan-content p {
      color: var(--gray);
      line-height: 1.8;
    }

    /* Promo Section */
    .promo-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 30px;
    }

    .promo-card {
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }

    .promo-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }

    .promo-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
    }

    .promo-content {
      padding: 30px;
    }

    .promo-content h3 {
      font-size: 1.5rem;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 12px;
    }

    .promo-content p {
      color: var(--gray);
      margin-bottom: 20px;
      line-height: 1.8;
    }

    .promo-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 12px 24px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      text-decoration: none;
      border-radius: 10px;
      font-weight: 600;
      font-size: 14px;
      transition: all 0.3s ease;
    }

    .promo-btn:hover {
      transform: translateX(5px);
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    /* Katalog Section */
    .katalog-container {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 30px;
    }

    .katalog-card {
      background: white;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      transition: all 0.3s ease;
    }

    .katalog-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 10px 40px rgba(0,0,0,0.15);
    }

    .katalog-card img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .katalog-card:hover img {
      transform: scale(1.05);
    }

    .katalog-content {
      padding: 25px;
    }

    .katalog-content h3 {
      font-size: 1.3rem;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 10px;
    }

    .katalog-content p {
      color: var(--gray);
      font-size: 14px;
      margin-bottom: 15px;
    }

    .harga {
      display: block;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary);
      margin-bottom: 20px;
    }

    .katalog-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      width: 100%;
      padding: 14px;
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      color: white;
      text-decoration: none;
      border-radius: 10px;
      font-weight: 600;
      text-align: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .katalog-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    /* FAQ Section */
    .faq-section {
      background: var(--light);
    }

    .faq-container {
      max-width: 900px;
      margin: 0 auto;
    }

    .faq-title {
      font-size: 2.5rem;
      font-weight: 700;
      color: var(--dark);
      text-align: center;
      margin-bottom: 15px;
    }

    .faq-subtitle {
      font-size: 1.1rem;
      color: var(--gray);
      text-align: center;
      margin-bottom: 50px;
    }

    .faq-list {
      display: flex;
      flex-direction: column;
      gap: 20px;
    }

    .faq-item {
      background: white;
      padding: 25px 30px;
      border-radius: 16px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .faq-item:hover {
      box-shadow: 0 6px 30px rgba(0,0,0,0.12);
    }

    .faq-item h3 {
      font-size: 1.2rem;
      font-weight: 600;
      color: var(--dark);
      margin-bottom: 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .faq-item h3::after {
      content: '+';
      font-size: 1.5rem;
      color: var(--primary);
      font-weight: 300;
      transition: transform 0.3s;
    }

    .faq-item.active h3::after {
      transform: rotate(45deg);
    }

    .faq-item p {
      color: var(--gray);
      line-height: 1.8;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease;
    }

    .faq-item.active p {
      max-height: 500px;
      margin-top: 15px;
    }

    /* Footer */
    footer {
      background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
      color: white;
      padding: 60px 40px 30px;
    }

    .footer-container {
      max-width: 1400px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 40px;
      margin-bottom: 40px;
    }

    .footer-content h3 {
      font-size: 1.3rem;
      font-weight: 600;
      margin-bottom: 20px;
      color: white;
    }

    .footer-content p {
      color: rgba(255,255,255,0.8);
      margin-bottom: 10px;
      line-height: 1.8;
    }

    .list {
      list-style: none;
    }

    .list li {
      margin-bottom: 12px;
    }

    .list li a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      transition: all 0.3s;
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .list li a:hover {
      color: white;
      transform: translateX(5px);
    }

    .social-icons {
      list-style: none;
      display: flex;
      gap: 15px;
    }

    .social-icons li a {
      width: 45px;
      height: 45px;
      border-radius: 12px;
      background: rgba(255,255,255,0.1);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 20px;
      transition: all 0.3s;
    }

    .social-icons li a:hover {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      transform: translateY(-3px);
      box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }

    .footer-bottom {
      text-align: center;
      padding-top: 30px;
      border-top: 1px solid rgba(255,255,255,0.1);
      color: rgba(255,255,255,0.6);
    }

    /* Responsive */
    @media (max-width: 968px) {
      .nav-menu-btn {
        display: block;
      }

      .nav-menu {
        position: fixed;
        top: 70px;
        left: -100%;
        width: 100%;
        background: white;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        transition: left 0.3s;
        padding: 20px;
      }

      #menu-toggle:checked ~ .nav-menu {
        left: 0;
      }

      .nav_menu_list {
        flex-direction: column;
        width: 100%;
      }

      .nav_list {
        width: 100%;
      }

      .nav_list a {
        display: block;
        width: 100%;
        padding: 15px;
      }

      .btn-container {
        flex-direction: column;
        width: 100%;
        margin-top: 20px;
      }

      .btn-container a {
        width: 100%;
        justify-content: center;
      }

      .featured-box {
        flex-direction: column;
        text-align: center;
        padding: 100px 20px 60px;
      }

      .featured-name p {
        font-size: 2.5rem;
      }

      .section-title {
        font-size: 2rem;
      }

      .layanan-container,
      .promo-container,
      .katalog-container {
        grid-template-columns: 1fr;
      }
    }

    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .layanan-card,
    .promo-card,
    .katalog-card,
    .faq-item {
      animation: fadeInUp 0.6s ease-out;
    }

    /* Scrollbar */
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      background: var(--light);
    }

    ::-webkit-scrollbar-thumb {
      background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
      border-radius: 5px;
    }
  </style>
</head>
<body>

  <!-- Navigation -->
  <nav id="header">
    <div class="nav-container">
      <div class="nav-logo">
        <div class="logo-icon">🏠</div>
        <p class="nav-name">Rumah Impian</p>
      </div>

      <input type="checkbox" id="menu-toggle" />
      <label for="menu-toggle" class="nav-menu-btn">
        <i class="fas fa-bars"></i>
      </label>

      <div class="nav-menu">
        <ul class="nav_menu_list">
          <li class="nav_list"><a href="#home" class="nav-link active">Home</a></li>
          <li class="nav_list"><a href="#layanan" class="nav-link">Layanan</a></li>
          <li class="nav_list"><a href="#promo" class="nav-link">Promo</a></li>
          <li class="nav_list"><a href="#katalog" class="nav-link">Katalog</a></li>
          <li class="nav_list"><a href="#faq" class="nav-link">FAQ</a></li>
        </ul>
      </div>

      <div class="btn-container">
        <a href="selec_role.html"><i class="fas fa-sign-in-alt"></i> Login</a>
        <a href="register.html"><i class="fas fa-user-plus"></i> Daftar</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <main class="wrapper">
    <section class="featured-box" id="home">
      <div class="featured-text">
        <div class="featured-name">
          <p>KPR <span class="highlight">Properti</span></p>
        </div>

        <div class="featured-text-info">
          <p>Makin mudah miliki hunian impian Anda dengan Angsuran Lebih Nyaman.</p>
          <p>Temukan Rumah Impianmu di sini</p>
        </div>

        <div class="social_icons">
          <div class="icon"><i class="fab fa-instagram"></i></div>
          <div class="icon"><i class="fab fa-linkedin"></i></div>
          <div class="icon"><i class="fab fa-facebook"></i></div>
          <div class="icon"><i class="fab fa-twitter"></i></div>
        </div>

        <a href="#katalog" class="cta-btn">
          <i class="fas fa-search"></i> Lihat Katalog
        </a>
      </div>

      <div class="featured-image">
        <img src="asett/fto1.png" alt="Rumah Impian">
      </div>
    </section>
  </main>

  <!-- Layanan Section -->
  <section class="layanan-section" id="layanan">
    <div class="section-header">
      <h2 class="section-title">Layanan Pembiayaan Kepemilikan Rumah Syari'ah</h2>
      <p class="section-subtitle">Keuntungan Menggunakan KPR Syari'ah</p>
    </div>

    <div class="layanan-container">
      <div class="layanan-card">
        <div class="layanan-icon">
          <i class="fas fa-ban"></i>
        </div>
        <div class="layanan-content">
          <h3>Tidak Ada Denda</h3>
          <p>Tidak ada denda keterlambatan pembayaran, memberikan kenyamanan lebih dalam mengelola keuangan Anda.</p>
        </div>
      </div>

      <div class="layanan-card">
        <div class="layanan-icon">
          <i class="fas fa-chart-line"></i>
        </div>
        <div class="layanan-content">
          <h3>Cicilan Tetap</h3>
          <p>Angsuran bulanan tetap selama masa pembiayaan, memudahkan perencanaan keuangan jangka panjang.</p>
        </div>
      </div>

      <div class="layanan-card">
        <div class="layanan-icon">
          <i class="fas fa-handshake"></i>
        </div>
        <div class="layanan-content">
          <h3>Transaksi Sesuai Syari'ah</h3>
          <p>Semua transaksi mengikuti prinsip syari'ah yang halal dan bebas dari riba, memberikan ketenangan hati.</p>
        </div>
      </div>
    </div>
 <!-- Promo Section -->
<section class="promo-section" id="promo">
  <div class="section-header">
    <h2 class="section-title">Promo Menarik Bulan Ini</h2>
    <p class="section-subtitle">Dapatkan berbagai promo menarik untuk memiliki rumah impian Anda.</p>
  </div>

  <div class="promo-container">
    
    <!-- Promo 1 -->
    <div class="promo-card">
      <img src="asett/promo1.png" alt="Promo DP 0% Rumah Subsidi">
      <div class="promo-content">
        <h3>DP 0% untuk Rumah Subsidi</h3>
        <p>Miliki rumah pertama tanpa uang muka, bunga ringan, dan proses cepat. Syarat dan ketentuan berlaku.</p>
        <a href="#" class="promo-btn">
          <i class="fas fa-arrow-right"></i> Lihat Detail
        </a>
      </div>
    </div>

    <!-- Promo 2 -->
    <div class="promo-card">
      <img src="asett/promo2.png" alt="Diskon Cicilan Hingga 30%">
      <div class="promo-content">
        <h3>Diskon Cicilan Hingga 30%</h3>
        <p>Potongan cicilan spesial untuk pembelian unit tertentu di bulan ini. Jangan lewatkan kesempatan ini!</p>
        <a href="#" class="promo-btn">
          <i class="fas fa-arrow-right"></i> Lihat Detail
        </a>
      </div>
    </div>

    <!-- Promo 3 -->
    <div class="promo-card">
      <img src="asett/promo3.png" alt="Gratis Biaya Notaris & BPHTB">
      <div class="promo-content">
        <h3>Gratis Biaya Notaris & BPHTB</h3>
        <p>Untuk setiap pembelian rumah baru selama periode promo berlangsung. Hemat jutaan rupiah!</p>
        <a href="#" class="promo-btn">
          <i class="fas fa-arrow-right"></i> Lihat Detail
        </a>
      </div>
    </div>

  </div>
</section>

  <!-- Bagian Katalog -->
<section class="katalog-section" id="katalog">
  <div class="section-header">
    <h2 class="section-title">Katalog Properti</h2>
    <p class="section-subtitle">Temukan rumah impian Anda dari berbagai pilihan menarik.</p>
  </div>

  <div class="katalog-container">
    <?php foreach($tampil as $tml): ?>
      <div class="katalog-card">
        <img src="asett/<?= $tml['gambar']; ?>" alt="<?= $tml['nama']; ?>">
        <div class="katalog-content">
          <h3><?= $tml['nama']; ?></h3>
          <p><i class="fas fa-bed"></i> <?= $tml['deskripsi']; ?></p>
          <span class="harga"><?= $tml['harga']; ?></span>
          <a href="#" class="katalog-btn">
            <i class="fas fa-eye"></i> Lihat Detail
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>


  <!-- FAQ Section -->
  <section class="faq-section" id="faq">
    <div class="faq-container">
      <h2 class="faq-title">Pertanyaan yang Sering Diajukan (FAQ)</h2>
      <p class="faq-subtitle">Temukan jawaban atas pertanyaan umum seputar layanan KPR di Rumah Impian.</p>

      <div class="faq-list">
        <div class="faq-item">
          <h3>Apa itu layanan KPR di Rumah Impian?</h3>
          <p>
            Layanan KPR Rumah Impian membantu Anda memiliki rumah idaman dengan cicilan ringan dan proses mudah melalui berbagai mitra bank terpercaya. Kami menyediakan berbagai pilihan pembiayaan yang sesuai dengan kebutuhan dan kemampuan finansial Anda.
          </p>
        </div>

        <div class="faq-item">
          <h3>Bagaimana cara mengajukan KPR?</h3>
          <p>
            Anda cukup memilih rumah dari katalog kami, lalu klik "Ajukan KPR". Isi formulir pengajuan online dan tim kami akan menghubungi Anda untuk proses selanjutnya. Pastikan semua dokumen yang diperlukan sudah lengkap untuk mempercepat proses persetujuan.
          </p>
        </div>

        <div class="faq-item">
          <h3>Berapa lama proses persetujuan KPR?</h3>
          <p>
            Waktu persetujuan bervariasi tergantung kelengkapan dokumen, biasanya antara <b>3–7 hari kerja</b>. Untuk mempercepat proses, pastikan semua dokumen yang diminta sudah lengkap dan valid.
          </p>
        </div>

        <div class="faq-item">
          <h3>Apakah bisa melakukan tracking pengajuan KPR?</h3>
          <p>
            Tentu saja! Anda dapat menggunakan fitur <b>Tracking KPR</b> di halaman kami untuk memantau status pengajuan secara online dan realtime. Notifikasi akan dikirim melalui email dan SMS setiap ada update status pengajuan Anda.
          </p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="footer-container">
      <div class="footer-content">
        <h3><i class="fas fa-envelope"></i> Contact Us</h3>
        <p><i class="fas fa-envelope"></i> Email: bebymaharani2@gmail.com</p>
        <p><i class="fas fa-phone"></i> Phone: 0822-9943-7092</p>
        <p><i class="fas fa-map-marker-alt"></i> Address: Mbay Nagekeo</p>
      </div>

      <div class="footer-content">
        <h3><i class="fas fa-link"></i> Quick Links</h3>
        <ul class="list">
          <li><a href="#home"><i class="fas fa-home"></i> Beranda</a></li>
          <li><a href="#layanan"><i class="fas fa-handshake"></i> Layanan</a></li>
          <li><a href="#promo"><i class="fas fa-tag"></i> Promo</a></li>
          <li><a href="#katalog"><i class="fas fa-building"></i> Katalog</a></li>
          <li><a href="#faq"><i class="fas fa-question-circle"></i> FAQ</a></li>
        </ul>
      </div>

      <div class="footer-content">
        <h3><i class="fas fa-share-alt"></i> Follow Us</h3>
        <ul class="social-icons">
          <li><a href="#"><i class="fab fa-facebook"></i></a></li>
          <li><a href="#"><i class="fab fa-twitter"></i></a></li>
          <li><a href="#"><i class="fab fa-instagram"></i></a></li>
          <li><a href="#"><i class="fab fa-linkedin"></i></a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; 2024 Rumah Impian. All rights reserved.</p>
    </div>
  </footer>

  <script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
      const nav = document.getElementById('header');
      if (window.scrollY > 50) {
        nav.classList.add('scrolled');
      } else {
        nav.classList.remove('scrolled');
      }
    });

    // Active nav link on scroll
    const sections = document.querySelectorAll('section[id]');
    const navLinks = document.querySelectorAll('.nav-link');

    window.addEventListener('scroll', () => {
      let current = '';
      sections.forEach(section => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (scrollY >= sectionTop - 200) {
          current = section.getAttribute('id');
        }
      });

      navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('href') === `#${current}`) {
          link.classList.add('active');
        }
      });
    });

    // FAQ Accordion
    const faqItems = document.querySelectorAll('.faq-item');
    faqItems.forEach(item => {
      item.addEventListener('click', () => {
        const isActive = item.classList.contains('active');
        faqItems.forEach(faq => faq.classList.remove('active'));
        if (!isActive) {
          item.classList.add('active');
        }
      });
    });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>

</body>
</html>
