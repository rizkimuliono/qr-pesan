<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kopi Senja - Cafe & Roastery</title>

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    /* ============================================
       KUSTOMISASI TEMA BOOTSTRAP - KUNING TUA
       ============================================ */
    :root {
      --cafe-primary: #B8860B;        /* kuning tua (dark goldenrod) */
      --cafe-primary-rgb: 184, 134, 11;
      --cafe-primary-dark: #8B6508;   /* hover / aktif */
      --cafe-primary-light: #F5E6C4;  /* latar lembut */
      --cafe-cream: #FFF9EC;
      --cafe-brown: #3E2A14;          /* teks gelap */

      /* Override variabel Bootstrap */
      --bs-primary: var(--cafe-primary);
      --bs-primary-rgb: var(--cafe-primary-rgb);
      --bs-link-color: var(--cafe-primary);
      --bs-link-color-rgb: var(--cafe-primary-rgb);
      --bs-link-hover-color: var(--cafe-primary-dark);
      --bs-body-font-family: 'Poppins', sans-serif;
      --bs-body-color: var(--cafe-brown);
      --bs-body-bg: var(--cafe-cream);
      --bs-border-radius: .75rem;
    }

    /* Tombol primary */
    .btn-primary {
      --bs-btn-bg: var(--cafe-primary);
      --bs-btn-border-color: var(--cafe-primary);
      --bs-btn-hover-bg: var(--cafe-primary-dark);
      --bs-btn-hover-border-color: var(--cafe-primary-dark);
      --bs-btn-active-bg: var(--cafe-primary-dark);
      --bs-btn-active-border-color: var(--cafe-primary-dark);
      --bs-btn-focus-shadow-rgb: var(--cafe-primary-rgb);
    }
    .btn-outline-primary {
      --bs-btn-color: var(--cafe-primary);
      --bs-btn-border-color: var(--cafe-primary);
      --bs-btn-hover-bg: var(--cafe-primary);
      --bs-btn-hover-border-color: var(--cafe-primary);
      --bs-btn-active-bg: var(--cafe-primary-dark);
    }
    .btn-light { --bs-btn-color: var(--cafe-primary-dark); }

    .bg-cafe-light { background-color: var(--cafe-primary-light); }
    .bg-cafe-dark  { background-color: var(--cafe-brown); }
    .text-cafe     { color: var(--cafe-primary) !important; }

    h1, h2, h3, .navbar-brand { font-family: 'Playfair Display', serif; }

    /* ===== Navbar ===== */
    .navbar { background-color: var(--cafe-primary); }
    .navbar .nav-link { color: rgba(255,255,255,.85); font-weight: 500; }
    .navbar .nav-link:hover,
    .navbar .nav-link.active { color: #fff; }

    /* ===== Hero ===== */
    .hero {
      background:
        linear-gradient(rgba(62,42,20,.65), rgba(62,42,20,.65)),
        url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1600') center/cover no-repeat;
      min-height: 85vh;
      color: #fff;
    }
    .hero h1 { font-size: clamp(2rem, 6vw, 3.8rem); }
    .hero .badge { background-color: var(--cafe-primary); }

    /* ===== Kategori ===== */
    .category-pill {
      background: #fff;
      border: 2px solid var(--cafe-primary-light);
      transition: .2s;
      cursor: pointer;
    }
    .category-pill:hover, .category-pill.active {
      background: var(--cafe-primary);
      border-color: var(--cafe-primary);
      color: #fff;
    }
    .category-pill i { font-size: 1.6rem; }

    /* ===== Kartu Menu ===== */
    .menu-card { border: none; transition: transform .2s, box-shadow .2s; }
    .menu-card:hover { transform: translateY(-5px); box-shadow: 0 .75rem 1.5rem rgba(var(--cafe-primary-rgb), .25); }
    .menu-card img { height: 180px; object-fit: cover; }
    .price { color: var(--cafe-primary-dark); font-weight: 600; }

    /* ===== Promo ===== */
    .promo {
      background: linear-gradient(135deg, var(--cafe-primary), var(--cafe-primary-dark));
      color: #fff;
    }

    .feature-icon {
      width: 64px; height: 64px;
      background: var(--cafe-primary-light);
      color: var(--cafe-primary-dark);
      font-size: 1.8rem;
    }

    footer a { color: var(--cafe-primary-light); text-decoration: none; }
    footer a:hover { color: #fff; }

    /* ===== Bottom nav khusus mobile ===== */
    .bottom-nav {
      background: #fff;
      box-shadow: 0 -2px 10px rgba(0,0,0,.08);
    }
    .bottom-nav a { color: #9a8a73; font-size: .72rem; text-decoration: none; }
    .bottom-nav a i { font-size: 1.3rem; display: block; }
    .bottom-nav a.active { color: var(--cafe-primary); }

    @media (max-width: 767.98px) {
      body { padding-bottom: 70px; }   /* ruang untuk bottom nav */
      .hero { min-height: 70vh; }
      .menu-card img { height: 140px; }
    }
  </style>
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-md navbar-dark sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#"><i class="bi bi-cup-hot-fill me-1"></i> Kopi Senja</a>
      <div class="d-flex align-items-center gap-2 order-md-last">
        <a href="#" class="btn btn-light btn-sm position-relative rounded-circle">
          <i class="bi bi-bag"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">2</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
          <span class="navbar-toggler-icon"></span>
        </button>
      </div>
      <div class="collapse navbar-collapse" id="navMenu">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#menu">Menu</a></li>
          <li class="nav-item"><a class="nav-link" href="#promo">Promo</a></li>
          <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
          <li class="nav-item"><a class="nav-link" href="admin">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ===== HERO ===== -->
  <section class="hero d-flex align-items-center">
    <div class="container text-center text-md-start">
      <div class="row">
        <div class="col-lg-7">
          <span class="badge rounded-pill px-3 py-2 mb-3">☕ Buka setiap hari 08.00 – 22.00</span>
          <h1 class="fw-bold mb-3">Secangkir Hangat untuk Setiap Cerita</h1>
          <p class="lead mb-4 opacity-75">Kopi pilihan dari petani lokal, diseduh dengan sepenuh hati. Nikmati di tempat atau pesan antar ke rumah.</p>
          <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center justify-content-md-start">
            <a href="#menu" class="btn btn-primary btn-lg px-4"><i class="bi bi-cart3 me-1"></i> Pesan Sekarang</a>
            <a href="#menu" class="btn btn-outline-light btn-lg px-4">Lihat Menu</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== PENCARIAN & KATEGORI ===== -->
  <section class="py-5">
    <div class="container">
      <div class="input-group input-group-lg shadow-sm mb-4 mx-auto" style="max-width: 600px; margin-top: -5.5rem;">
        <span class="input-group-text bg-white border-0"><i class="bi bi-search text-cafe"></i></span>
        <input type="text" class="form-control border-0" placeholder="Cari kopi, teh, atau camilan...">
      </div>

      <div class="row g-3 text-center">
        <div class="col-3"><div class="category-pill active rounded-4 p-3"><i class="bi bi-cup-hot"></i><div class="small mt-1">Kopi</div></div></div>
        <div class="col-3"><div class="category-pill rounded-4 p-3"><i class="bi bi-cup-straw"></i><div class="small mt-1">Non-Kopi</div></div></div>
        <div class="col-3"><div class="category-pill rounded-4 p-3"><i class="bi bi-cake2"></i><div class="small mt-1">Kue</div></div></div>
        <div class="col-3"><div class="category-pill rounded-4 p-3"><i class="bi bi-egg-fried"></i><div class="small mt-1">Makanan</div></div></div>
      </div>
    </div>
  </section>

  <!-- ===== MENU FAVORIT ===== -->
  <section id="menu" class="pb-5">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
          <p class="text-cafe fw-semibold mb-1 small text-uppercase">Menu Favorit</p>
          <h2 class="fw-bold mb-0">Paling Banyak Dipesan</h2>
        </div>
        <a href="#" class="fw-semibold text-decoration-none d-none d-sm-inline">Lihat semua <i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="row g-3 g-md-4">
        <!-- Item 1 -->
        <div class="col-6 col-md-4 col-lg-3">
          <div class="card menu-card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1572442388796-11668a67e53d?w=600" class="card-img-top" alt="Cappuccino">
            <div class="card-body d-flex flex-column">
              <span class="badge bg-cafe-light text-cafe mb-2 align-self-start">Best Seller</span>
              <h6 class="card-title fw-semibold mb-1">Cappuccino</h6>
              <p class="small text-muted mb-2 d-none d-md-block">Espresso, susu steamed, dan foam lembut.</p>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <span class="price">Rp28.000</span>
                <button class="btn btn-primary btn-sm rounded-circle"><i class="bi bi-plus-lg"></i></button>
              </div>
            </div>
          </div>
        </div>
        <!-- Item 2 -->
        <div class="col-6 col-md-4 col-lg-3">
          <div class="card menu-card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1461023058943-07fcbe16d735?w=600" class="card-img-top" alt="Es Kopi Susu">
            <div class="card-body d-flex flex-column">
              <span class="badge bg-cafe-light text-cafe mb-2 align-self-start">Signature</span>
              <h6 class="card-title fw-semibold mb-1">Es Kopi Susu Senja</h6>
              <p class="small text-muted mb-2 d-none d-md-block">Kopi susu gula aren khas rumah kami.</p>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <span class="price">Rp24.000</span>
                <button class="btn btn-primary btn-sm rounded-circle"><i class="bi bi-plus-lg"></i></button>
              </div>
            </div>
          </div>
        </div>
        <!-- Item 3 -->
        <div class="col-6 col-md-4 col-lg-3">
          <div class="card menu-card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1515823064-d6e0c04616a7?w=600" class="card-img-top" alt="Matcha Latte">
            <div class="card-body d-flex flex-column">
              <span class="badge bg-cafe-light text-cafe mb-2 align-self-start">Non-Kopi</span>
              <h6 class="card-title fw-semibold mb-1">Matcha Latte</h6>
              <p class="small text-muted mb-2 d-none d-md-block">Matcha Jepang premium dengan susu segar.</p>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <span class="price">Rp30.000</span>
                <button class="btn btn-primary btn-sm rounded-circle"><i class="bi bi-plus-lg"></i></button>
              </div>
            </div>
          </div>
        </div>
        <!-- Item 4 -->
        <div class="col-6 col-md-4 col-lg-3">
          <div class="card menu-card h-100 shadow-sm">
            <img src="https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=600" class="card-img-top" alt="Croissant">
            <div class="card-body d-flex flex-column">
              <span class="badge bg-cafe-light text-cafe mb-2 align-self-start">Pastry</span>
              <h6 class="card-title fw-semibold mb-1">Butter Croissant</h6>
              <p class="small text-muted mb-2 d-none d-md-block">Renyah di luar, lembut di dalam.</p>
              <div class="d-flex justify-content-between align-items-center mt-auto">
                <span class="price">Rp22.000</span>
                <button class="btn btn-primary btn-sm rounded-circle"><i class="bi bi-plus-lg"></i></button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== PROMO ===== -->
  <section id="promo" class="pb-5">
    <div class="container">
      <div class="promo rounded-4 p-4 p-md-5 shadow">
        <div class="row align-items-center g-4">
          <div class="col-md-8 text-center text-md-start">
            <span class="badge bg-light text-dark mb-2">Promo Minggu Ini</span>
            <h2 class="fw-bold">Beli 2 Gratis 1 Kopi Susu!</h2>
            <p class="mb-0 opacity-75">Berlaku setiap Senin–Kamis pukul 14.00–17.00. Tunjukkan halaman ini ke kasir.</p>
          </div>
          <div class="col-md-4 text-center text-md-end">
            <a href="#" class="btn btn-light btn-lg fw-semibold px-4">Klaim Promo</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== KEUNGGULAN ===== -->
  <section id="tentang" class="py-5 bg-cafe-light">
    <div class="container">
      <div class="text-center mb-5">
        <p class="text-cafe fw-semibold mb-1 small text-uppercase">Kenapa Kami</p>
        <h2 class="fw-bold">Lebih dari Sekadar Kopi</h2>
      </div>
      <div class="row g-4 text-center">
        <div class="col-md-4">
          <div class="feature-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-3"><i class="bi bi-flower1"></i></div>
          <h5 class="fw-semibold">Biji Kopi Lokal</h5>
          <p class="text-muted small mb-0">Dipilih langsung dari petani Gayo, Mandailing, dan Sidikalang.</p>
        </div>
        <div class="col-md-4">
          <div class="feature-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-3"><i class="bi bi-wifi"></i></div>
          <h5 class="fw-semibold">Nyaman untuk Kerja</h5>
          <p class="text-muted small mb-0">WiFi cepat, colokan di setiap meja, dan suasana tenang.</p>
        </div>
        <div class="col-md-4">
          <div class="feature-icon rounded-circle d-inline-flex align-items-center justify-content-center mb-3"><i class="bi bi-scooter"></i></div>
          <h5 class="fw-semibold">Pesan Antar</h5>
          <p class="text-muted small mb-0">Gratis ongkir untuk radius 3 km dengan minimal pembelian.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== TESTIMONI ===== -->
  <section class="py-5">
    <div class="container">
      <h2 class="fw-bold text-center mb-4">Kata Pelanggan</h2>
      <div class="row g-3">
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100 p-3">
            <div class="text-cafe mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="small mb-3">"Kopi susunya pas, tidak terlalu manis. Tempatnya cozy buat nugas."</p>
            <div class="fw-semibold small">— Pelanggan A</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100 p-3">
            <div class="text-cafe mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i></div>
            <p class="small mb-3">"Croissant-nya juara! Pelayanan juga ramah dan cepat."</p>
            <div class="fw-semibold small">— Pelanggan B</div>
          </div>
        </div>
        <div class="col-md-4">
          <div class="card border-0 shadow-sm h-100 p-3">
            <div class="text-cafe mb-2"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="small mb-3">"Langganan pesan antar tiap pagi, selalu datang masih hangat."</p>
            <div class="fw-semibold small">— Pelanggan C</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer id="kontak" class="bg-cafe-dark text-white pt-5 pb-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-5">
          <h4 class="fw-bold"><i class="bi bi-cup-hot-fill text-cafe"></i> Kopi Senja</h4>
          <p class="small opacity-75">Tempat singgah untuk kopi enak, obrolan hangat, dan ide-ide baru.</p>
        </div>
        <div class="col-6 col-md-3">
          <h6 class="fw-semibold text-cafe">Jam Buka</h6>
          <p class="small opacity-75 mb-0">Senin – Jumat: 08.00 – 22.00<br>Sabtu – Minggu: 09.00 – 23.00</p>
        </div>
        <div class="col-6 col-md-4">
          <h6 class="fw-semibold text-cafe">Kontak</h6>
          <p class="small opacity-75 mb-2"><i class="bi bi-geo-alt me-1"></i> Jl. Contoh No. 10, Medan<br><i class="bi bi-whatsapp me-1"></i> 0812-0000-0000</p>
          <div class="d-flex gap-3 fs-5">
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-tiktok"></i></a>
            <a href="#"><i class="bi bi-facebook"></i></a>
          </div>
        </div>
      </div>
      <hr class="border-secondary my-4">
      <p class="text-center small opacity-50 mb-0">© 2026 Kopi Senja. All rights reserved.</p>
    </div>
  </footer>

  <!-- ===== BOTTOM NAV (hanya tampil di mobile) ===== -->
  <nav class="bottom-nav fixed-bottom d-flex d-md-none justify-content-around py-2">
    <a href="#" class="active text-center"><i class="bi bi-house-door-fill"></i>Beranda</a>
    <a href="#menu" class="text-center"><i class="bi bi-grid"></i>Menu</a>
    <a href="#promo" class="text-center"><i class="bi bi-ticket-perforated"></i>Promo</a>
    <a href="#" class="text-center"><i class="bi bi-receipt"></i>Pesanan</a>
    <a href="#" class="text-center"><i class="bi bi-person"></i>Akun</a>
  </nav>

  <!-- Bootstrap 5 JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Toggle kategori aktif
    document.querySelectorAll('.category-pill').forEach(pill => {
      pill.addEventListener('click', () => {
        document.querySelectorAll('.category-pill').forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
      });
    });
  </script>
</body>
</html>
