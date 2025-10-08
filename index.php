<?php
// ==============================
// Data produk unggulan
// ==============================
// Array berisi data produk yang akan ditampilkan pada bagian "Produk Unggulan"
$produkUnggulan = [
  [
    "img"   => "assets/images/cake1.jpg",      // Gambar produk
    "alt"   => "Kue Coklat",                   // Alt text gambar
    "nama"  => "Kue Coklat Lapis",             // Nama produk
    "harga" => "Rp 120.000"                    // Harga produk
  ],
  [
    "img"   => "assets/images/cake2.jpg",
    "alt"   => "Kue Keju",
    "nama"  => "Cheesecake Classic",
    "harga" => "Rp 140.000"
  ],
  [
    "img"   => "assets/images/cake3.jpg",
    "alt"   => "Kue Buah",
    "nama"  => "Fruit Tart",
    "harga" => "Rp 95.000"
  ]
];

// ==============================
// Data produk spesial hari ini (untuk slide di hero)
// ==============================
$produkSpesial = [
  [
    "img"   => "assets/images/cake4.jpg",
    "alt"   => "Kue Coklat",
    "nama"  => "Kue Coklat Lapis",
    "harga" => "Rp 120.000"
  ],
  [
    "img"   => "assets/images/cake8.jpg",
    "alt"   => "Kue Keju",
    "nama"  => "Cheesecake Classic",
    "harga" => "Rp 140.000"
  ],
  [
    "img"   => "assets/images/cake6.jpg",
    "alt"   => "Kue Buah",
    "nama"  => "Fruit Tart",
    "harga" => "Rp 95.000"
  ],
  [
    "img"   => "assets/images/cake7.jpg",
    "alt"   => "Strawberry Royale",
    "nama"  => "Strawberry Royale",
    "harga" => "Rp 150.000"
  ]
];

// ==============================
// Data untuk About Us (Tentang Kami)
// ==============================
$aboutUs = [
  "title" => "Tentang Vel's Cake & Cookies",
  "desc" => "Vel's Cake & Cookies adalah toko kue rumahan yang berlokasi di Gading Serpong, Tangerang. Kami berdedikasi untuk menghadirkan kue-kue premium, custom cake, dan pastry yang dibuat dengan bahan-bahan berkualitas tanpa pengawet. Setiap kue dibuat secara handmade dan fresh setiap hari untuk memastikan rasa dan kualitas terbaik bagi pelanggan kami. Kami melayani pesanan untuk ulang tahun, pernikahan, acara kantor, hampers, dan berbagai kebutuhan spesial Anda. Kepuasan pelanggan adalah prioritas utama kami.",
  "visi" => "Menjadi toko kue rumahan terpercaya di Tangerang dan sekitarnya, dengan produk berkualitas dan pelayanan ramah.",
  "misi" => [
    "Menggunakan bahan-bahan premium dan tanpa pengawet.",
    "Melayani custom cake sesuai permintaan pelanggan.",
    "Memberikan pengalaman pemesanan yang mudah dan menyenangkan.",
    "Mengutamakan kepuasan dan kepercayaan pelanggan."
  ]
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Toko Kue - Vel's Cake & Cookies</title>
  <meta name="description" content="Profil toko kue Vel's Cake & Cookies - custom cakes, pastries, dan kue ulang tahun" />
  <style>
    :root{
      --bg:#fff7f2;
      --card:#ffffff;
      --accent:#ff6b81;
      --accent-2:#ffb86b;
      --muted:#6b6b77;
      --glass: rgba(255,255,255,0.6);
      --shadow: 0 8px 30px rgba(15,15,20,0.08);
      --radius:20px;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{
      margin:0;
      background: linear-gradient(180deg,#fff 0%,var(--bg) 100%);
      color:#222;
      -webkit-font-smoothing:antialiased;
      -moz-osx-font-smoothing:grayscale;
      line-height:1.4;
    }
    a{color:inherit;text-decoration:none}
    img{max-width:100%;display:block}
    .container{width:min(1100px,94%);margin:0 auto}

    header{
      position:sticky;top:14px;z-index:60;backdrop-filter: blur(6px);
      display:flex;align-items:center;justify-content:space-between;padding:12px 0
    }
    .brand{display:flex;gap:12px;align-items:center}
    .logo{width:58px;height:58px;border-radius:14px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:22px;box-shadow:var(--shadow)}
    nav{display:flex;gap:18px;align-items:center}
    .nav-btn{padding:8px 14px;border-radius:12px;font-weight:600;background:transparent;border:none;cursor:pointer}
    .nav-btn.primary{background:var(--accent);color:#fff}

    .hero{display:grid;grid-template-columns:1fr 420px;gap:32px;align-items:center;padding:44px 0}
    .hero-left{padding-right:8px}
    .kicker{display:inline-block;padding:6px 12px;background:linear-gradient(90deg,rgba(255,107,129,0.12),rgba(255,184,107,0.12));border-radius:999px;color:var(--accent);font-weight:700;margin-bottom:14px}
    h1{font-size:38px;margin:0 0 12px}
    p.lead{color:var(--muted);margin:0 0 18px}
    .cta-row{display:flex;gap:12px}
    .cta{padding:12px 18px;border-radius:12px;cursor:pointer;border:none;font-weight:700}
    .cta.primary{background:var(--accent);color:#fff}
    .cta.ghost{background:transparent;border:1px solid rgba(20,20,30,0.06)}

    /* ---------- Kartu kue di hero ---------- */
    .hero-card{background:linear-gradient(180deg,#fff, var(--glass));padding:18px;border-radius:20px;box-shadow:var(--shadow);position:relative;overflow:visible}
    .cake-stage{display:flex;align-items:center;justify-content:center;height:340px;position:relative;}
    .cake-slide{
      position:absolute;
      top:0;left:0;right:0;bottom:0;
      display:flex;align-items:center;justify-content:center;
      width:100%;height:100%;
      opacity:0;
      transition:opacity .6s cubic-bezier(.4,0,.2,1);
      z-index:1;
      pointer-events:none;
    }
    .cake-slide.active{
      opacity:1;
      z-index:2;
      pointer-events:auto;
    }
    .cake-img{
      width:220px;height:220px;border-radius:50%;object-fit:cover;box-shadow:0 20px 30px rgba(255,107,129,0.12),inset 0 -8px 20px rgba(0,0,0,0.04);
      background:linear-gradient(180deg,#fff4f6,#ffdbe2);
      border:6px solid #fff;
      animation: float 6s ease-in-out infinite;
      position:relative;
    }
    .cake-slide .sprinkles{
      position:absolute;inset:8% 8% 8% 8%;pointer-events:none;z-index:3;
    }
    .sprinkles i{position:absolute;width:10px;height:6px;border-radius:6px;background:#fff;opacity:0.95;transform:rotate(-30deg)}
    .s1{top:22%;left:18%;background:#ffd86b}
    .s2{top:14%;left:62%;background:#ff6b81}
    .s3{top:54%;left:42%;background:#ff9aa4}
    .s4{top:46%;left:74%;background:#ffd86b}
    .s5{top:74%;left:30%;background:#ff6b81}
    @keyframes float{0%{transform:translateY(0) rotate(-1deg)}50%{transform:translateY(-10px) rotate(1deg)}100%{transform:translateY(0) rotate(-1deg)}}
    .cake-nav{
      position:absolute;top:50%;left:0;right:0;display:flex;justify-content:space-between;z-index:10;pointer-events:none;
    }
    .cake-nav-btn{
      background:rgba(255,255,255,0.8);border:none;border-radius:50%;width:36px;height:36px;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:var(--shadow);font-size:20px;color:var(--accent);pointer-events:auto;transition:background .2s;
    }
    .cake-nav-btn:hover{background:var(--accent);color:#fff}
    .cake-dots{
      display:flex;gap:8px;justify-content:center;margin-top:10px;
    }
    .cake-dot{
      width:10px;height:10px;border-radius:999px;background:#ddd;cursor:pointer;transition:background .2s;
    }
    .cake-dot.active{background:var(--accent)}
    /* ---------- Kartu Produk ---------- */
    .section{padding:48px 0}
    .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
    .product{background:var(--card);padding:14px;border-radius:16px;box-shadow:var(--shadow);transition:transform .36s ease,box-shadow .36s ease}
    .product:hover{transform:translateY(-8px);box-shadow:0 24px 40px rgba(15,15,20,0.12)}
    .product img{height:180px;object-fit:cover;border-radius:12px}
    .product h4{
      margin:10px 0 6px;
      font-family: Inter, ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      font-size: 22px;
      font-weight: 700;
      letter-spacing: 0;
      color: #222;
    }
    .price{font-weight:700;color:var(--accent)}

    .reveal{opacity:0;transform:translateY(12px);transition:opacity .6s ease,transform .6s ease}
    .reveal.show{opacity:1;transform:translateY(0)}

    /* About Us Style */
    .about-wrap{background:linear-gradient(180deg,#fff, #fffaf6);padding:32px 22px;border-radius:16px;box-shadow:var(--shadow);margin-bottom:32px;}
    .about-title{font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;font-size:28px;font-weight:700;letter-spacing:0;color:#222;margin-bottom:12px;}
    .about-desc{color:var(--muted);font-size:16px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;margin-bottom:18px;}
    .about-sub{font-weight:700;font-size:18px;margin-top:18px;margin-bottom:6px;}
    .about-list{margin:0 0 0 18px;padding:0;color:var(--muted);font-size:15px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;}
    .about-list li{margin-bottom:4px;}
    /* End About Us Style */

    .testi-wrap{display:none;} /* Sembunyikan testimoni */

    .dots{display:none;} /* Sembunyikan dots testimoni */

    /* Hapus form style, tambahkan style map responsif */
    .map-responsive{
      overflow:hidden;
      /* Default kecil */
      padding-bottom:30%;
      position:relative;
      height:0;
      border-radius:14px;
      box-shadow:var(--shadow);
      margin-top:8px;
      transition:padding-bottom 0.3s cubic-bezier(.4,0,.2,1);
      cursor:pointer;
    }
    .map-responsive.map-hovered {
      /* Besar saat hover */
      padding-bottom:56.25%;
      z-index:2;
    }
    .map-responsive iframe{
      left:0;
      top:0;
      height:100%;
      width:100%;
      position:absolute;
      border:0;
      border-radius:14px;
      transition:box-shadow 0.3s;
    }
    .map-responsive.map-hovered iframe {
      box-shadow:0 8px 40px 0 rgba(255,107,129,0.18), var(--shadow);
    }

    footer{padding:28px 0;color:var(--muted);font-size:14px;text-align:center}

    @media (max-width:980px){
      .hero{grid-template-columns:1fr;gap:20px}
      .grid{grid-template-columns:repeat(2,1fr)}
    }
    @media (max-width:560px){
      .grid{grid-template-columns:1fr}
      h1{font-size:28px}
      .logo{width:48px;height:48px;font-size:18px}
      .map-responsive{padding-bottom:40%;}
      .map-responsive.map-hovered{padding-bottom:70%;}
      .product h4{font-size:18px;}
      .about-wrap{padding:18px 8px;}
      .about-title{font-size:22px;}
    }
  </style>
</head>
<body>
  <div class="container">
  <header>
  <div class="brand">
    <!-- Logo Toko -->
    <div class="logo">
      <img src="assets/images/vel.jpg" 
           alt="Vel's Cake & Cookies Logo" 
           style="width:100%;height:100%;object-fit:cover;border-radius:14px"/>
    </div>
    <!-- Nama dan deskripsi toko -->
    <div>
      <div style="font-weight:800;font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:22px;letter-spacing:0;color:#222;">Vel's Cake & Cookies</div>
      <div style="font-size:12px;color:var(--muted);font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;">Toko kue custom & pastry</div>
    </div>
  </div>
  <!-- Navigasi utama -->
  <nav>
    <button class="nav-btn" style="font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:16px;">Beranda</button>
    <a class="nav-btn" href="produk.php" style="font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:16px;">Produk</a>
    <a class="nav-btn" href="#about" style="font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:16px;">Tentang</a>
    <a class="nav-btn primary" href="https://wa.me/6285156582055" target="_blank" rel="noopener" style="font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:16px;">Pesan Sekarang</a>
  </nav>
</header>

    <!-- =========================
         HERO SECTION
         ========================= -->
    <section class="hero">
      <div class="hero-left">
        <div class="kicker">Fresh & Handmade</div>
        <h1>Rasakan manisnya momen spesial bersama Vel's Cake & Cookies</h1>
        <p class="lead">Kue custom untuk ulang tahun, pernikahan, dan acara spesial. Dibuat dari bahan premium, tanpa pengawet.</p>
        <div class="cta-row">
          <a class="cta primary" href="https://wa.me/6285156582055" target="_blank" rel="noopener">Pesan Sekarang</a>
          <a class="cta ghost" href="#produk">Lihat Katalog</a>
        </div>

        <!-- Info jam operasional & lokasi -->
        <div style="margin-top:18px;display:flex;gap:12px;align-items:center">
          <div style="background:var(--card);padding:12px;border-radius:12px;box-shadow:var(--shadow);display:flex;gap:10px;align-items:center">
            <strong style="font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:16px;">Jam Operasional</strong>
            <div style="color:var(--muted);font-size:13px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;">Senin - Sabtu, 08:00 - 21:00</div>
          </div>
          <div style="background:linear-gradient(90deg,rgba(255,107,129,0.06),rgba(255,184,107,0.06));padding:12px;border-radius:12px;display:flex;gap:10px;align-items:center">
            <strong style="font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:16px;">Lokasi</strong>
            <div style="color:var(--muted);font-size:13px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;">Jalan Villa Tomang Baru Blok E3 No. 9, RT.4/RW.13, Gelam Jaya, Pasar kemis, Tangerang</div>
          </div>
        </div>
      </div>

      <!-- Kartu kue spesial hari ini dengan animasi slide -->
      <div class="hero-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px">
          <div style="font-weight:700;font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:16px;">Special Today</div>
          <div style="font-size:13px;color:var(--muted);font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;">Diskon 10% untuk pre-order</div>
        </div>
        <div class="cake-stage" id="cakeStage">
          <?php foreach($produkSpesial as $i => $spesial): ?>
          <div class="cake-slide<?= $i === 0 ? ' active' : '' ?>" data-idx="<?= $i ?>">
            <img class="cake-img" src="<?= htmlspecialchars($spesial['img']) ?>" alt="<?= htmlspecialchars($spesial['alt']) ?>" draggable="false"/>
            <div class="sprinkles">
              <i class="s1"></i>
              <i class="s2"></i>
              <i class="s3"></i>
              <i class="s4"></i>
              <i class="s5"></i>
            </div>
          </div>
          <?php endforeach; ?>
          <div class="cake-nav">
            <button class="cake-nav-btn" id="cakePrev" aria-label="Sebelumnya">&#8592;</button>
            <button class="cake-nav-btn" id="cakeNext" aria-label="Selanjutnya">&#8594;</button>
          </div>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
          <div style="font-weight:700;font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:18px;" id="cakeNama"><?= htmlspecialchars($produkSpesial[0]['nama']) ?></div>
          <div style="font-weight:800;color:var(--accent);font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:18px;" id="cakeHarga"><?= htmlspecialchars($produkSpesial[0]['harga']) ?></div>
        </div>
        <div class="cake-dots" id="cakeDots"></div>
      </div>
    </section>

    <!-- =========================
         PRODUK UNGGULAN
         ========================= -->
    <section class="section" id="produk">
      <div style="display:flex;justify-content:space-between;align-items:end;margin-bottom:18px">
        <h2 style="margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:28px;font-weight:700;letter-spacing:0;color:#222;">Produk Unggulan</h2>
        <a href="produk.php" style="font-weight:700;color:var(--accent);font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:16px;">Lihat Semua</a>
      </div>

      <div class="grid" id="produkGrid">
        <!-- Loop untuk menampilkan setiap produk unggulan -->
        <?php foreach($produkUnggulan as $produk): ?>
        <article class="product reveal">
          <img src="<?= htmlspecialchars($produk['img']) ?>" alt="<?= htmlspecialchars($produk['alt']) ?>"/>
          <h4><?= htmlspecialchars($produk['nama']) ?></h4>
          <div style="display:flex;justify-content:space-between;align-items:center">
            <div class="price"><?= htmlspecialchars($produk['harga']) ?></div>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- =========================
         ABOUT US (TENTANG KAMI)
         ========================= -->
    <section class="section" id="about">
      <div class="about-wrap">
        <div class="about-title"><?= htmlspecialchars($aboutUs['title']) ?></div>
        <div class="about-desc"><?= htmlspecialchars($aboutUs['desc']) ?></div>
        <div class="about-sub">Visi</div>
        <div class="about-desc"><?= htmlspecialchars($aboutUs['visi']) ?></div>
        <div class="about-sub">Misi</div>
        <ul class="about-list">
          <?php foreach($aboutUs['misi'] as $misi): ?>
            <li><?= htmlspecialchars($misi) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>

    <!-- =========================
         LOKASI TOKO (MAP)
         ========================= -->
    <section class="section" id="kontak">
      <h2 style="font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:28px;font-weight:700;letter-spacing:0;color:#222;">Lokasi Toko</h2>
      <div style="display:grid;grid-template-columns:1fr 360px;gap:18px;align-items:start">
        <div>
          <p style="color:var(--muted);font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;">Kunjungi toko kami di Gading Serpong, Tangerang. Klik pada peta untuk navigasi lebih lanjut.</p>
          <div class="map-responsive" id="mapResponsive">
            <iframe 
              src="https://www.google.com/maps?q=Jl.+Villa+Tomang+Baru+Blok+E3+No.+9,+RT.4/RW.13,+Gelam+Jaya,+Pasar+kemis,+Tangerang&output=embed"
              allowfullscreen
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
          </div>
        </div>
        <aside style="background:var(--card);padding:16px;border-radius:14px;box-shadow:var(--shadow)">
          <h4 style="font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;font-size:18px;font-weight:700;letter-spacing:0;color:#222;">Info Toko</h4>
          <div style="color:var(--muted);font-size:14px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial;">
            Jl. Contoh No.12, Gading Serpong<br/>
            Telp: 0812-3456-7890<br/>
            Instagram: @velscakeandcookies
          </div>
        </aside>
      </div>
    </section>

    <!-- =========================
         FOOTER
         ========================= -->
    <footer>
      &copy; <span id="year"></span> Vel's Cake & Cookies • Dibuat dengan ❤️
    </footer>

  </div>

  <script>
    // ===========================
    // Animasi reveal saat scroll
    // ===========================
    const observer = new IntersectionObserver((entries)=>{
      entries.forEach(e=>{
        if(e.isIntersecting){
          e.target.classList.add('show')
        }
      })
    },{threshold:0.12});
    document.querySelectorAll('.reveal').forEach(el=>observer.observe(el));

    // ===========================
    // Tahun dinamis di footer
    // ===========================
    document.getElementById('year').textContent = new Date().getFullYear();

    // ===========================
    // Map Responsive Hover Effect
    // ===========================
    (function() {
      const map = document.getElementById('mapResponsive');
      if (!map) return;
      // Untuk desktop: hover, untuk mobile: tap
      let isTouch = false;
      map.addEventListener('mouseenter', function() {
        if (!isTouch) map.classList.add('map-hovered');
      });
      map.addEventListener('mouseleave', function() {
        if (!isTouch) map.classList.remove('map-hovered');
      });
      // Untuk mobile: tap sekali untuk perbesar, tap di luar untuk kecilkan
      map.addEventListener('touchstart', function(e) {
        isTouch = true;
        map.classList.add('map-hovered');
      });
      // Jika user tap di luar map, kecilkan kembali
      document.addEventListener('touchstart', function(e) {
        if (!map.contains(e.target)) {
          map.classList.remove('map-hovered');
        }
      });
    })();
  </script>
</body>
</html>
