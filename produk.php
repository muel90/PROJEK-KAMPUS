<?php
// ==============================
// Data Semua Produk
// ==============================
// Array ini berisi semua produk yang ingin Anda tampilkan.
// Anda bisa menambahkan produk sebanyak yang Anda mau di sini.
$semuaProduk = [
  // Produk dari halaman utama
  [
    "img"   => "assets/images/cake1.jpg",
    "alt"   => "Banana Cake",
    "nama"  => "Banana Cake",
    "harga" => "Rp 120.000"
  ],
  [
    "img"   => "assets/images/cake2.jpg",
    "alt"   => "Kastengel",
    "nama"  => "Kastengel",
    "harga" => "Rp 140.000"
  ],
  [
    "img"   => "assets/images/cake3.jpg",
    "alt"   => "Semprit Susu",
    "nama"  => "Semprit Susu",
    "harga" => "Rp 95.000"
  ],
  [
    "img"   => "assets/images/cake7.jpg",
    "alt"   => "Putri Salju",
    "nama"  => "Putri Salju",
    "harga" => "Rp 150.000"
  ],
  [
    "img"   => "assets/images/cake5.jpg", //
    "alt"   => "Lidah Kucing",
    "nama"  => "Lidah Kucing",
    "harga" => "Rp 135.000"
  ],
  [
    "img"   => "assets/images/cake6.jpg", 
    "alt"   => "Brownies Kukus",
    "nama"  => "Brownies Kukus",
    "harga" => "Rp 145.000"
  ],
  [
    "img"   => "assets/images/cake8.jpg", 
    "alt"   => "Bolu jadoel",
    "nama"  => "Bolu jadoel",
    "harga" => "Rp 160.000"
  ],
  [
    "img"   => "assets/images/cake9.jpg",
    "alt"   => "Fudgy Brownies",
    "nama"  => "Fudgy Brownies",
    "harga" => "Rp 75.000 / toples"
  ],

  [
    "img"   => "assets/images/cake10.jpg", 
    "alt"   => "Matcha Roll Cake",
    "nama"  => "Matcha Roll Cake",
    "harga" => "Rp 110.000"
  ]
  
];
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Semua Produk - Vel's Cake & Cookies</title>
  <meta name="description" content="Katalog lengkap produk dari Vel's Cake & Cookies." />
  <link rel="stylesheet" href="style.css"> <style>
    /* Jika Anda tidak memisahkan CSS, salin semua style dari web.php ke sini */
    :root{--bg:#fff7f2;--card:#ffffff;--accent:#ff6b81;--accent-2:#ffb86b;--muted:#6b6b77;--glass:rgba(255,255,255,0.6);--shadow:0 8px 30px rgba(15,15,20,0.08);--radius:20px;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial;}
    *{box-sizing:border-box}html,body{height:100%}body{margin:0;background:var(--bg);color:#222;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale;line-height:1.4;}
    a{color:inherit;text-decoration:none}img{max-width:100%;display:block}.container{width:min(1100px,94%);margin:0 auto}header{position:sticky;top:14px;z-index:60;backdrop-filter:blur(6px);display:flex;align-items:center;justify-content:space-between;padding:12px 0}.brand{display:flex;gap:12px;align-items:center}.logo{width:58px;height:58px;border-radius:14px;background:linear-gradient(135deg,var(--accent),var(--accent-2));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:22px;box-shadow:var(--shadow)}nav{display:flex;gap:18px;align-items:center}.nav-btn{padding:8px 14px;border-radius:12px;font-weight:600;background:transparent;border:none;cursor:pointer}.nav-btn.primary{background:var(--accent);color:#fff}.section{padding:48px 0}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.product{background:var(--card);padding:14px;border-radius:16px;box-shadow:var(--shadow);transition:transform .36s ease,box-shadow .36s ease}.product:hover{transform:translateY(-8px);box-shadow:0 24px 40px rgba(15,15,20,0.12)}.product img{height:180px;object-fit:cover;border-radius:12px}.product h4{margin:10px 0 6px}.price{font-weight:700;color:var(--accent)}footer{padding:28px 0;color:var(--muted);font-size:14px;text-align:center}@media (max-width:980px){.grid{grid-template-columns:repeat(2,1fr)}}@media (max-width:560px){.grid{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <div class="container">
    <header>
      <div class="brand">
        <div class="logo">
          <img src="assets/images/vel.jpg" alt="Vel's Cake & Cookies Logo" style="width:100%;height:100%;object-fit:cover;border-radius:14px"/>
        </div>
        <div>
          <div style="font-weight:800">Vel's Cake & Cookies</div>
          <div style="font-size:12px;color:var(--muted)">Toko kue custom & pastry</div>
        </div>
      </div>
      <nav>
        <a class="nav-btn" href="index.php">Beranda</a>
        <a class="nav-btn" href="produk.php">Produk</a> 
        <a href="index.php#about" class="nav-btn">Tentang</a> 
        <a class="nav-btn primary" href="https://wa.me/6285156582055" target="_blank" rel="noopener">Pesan Sekarang</a>
      </nav>
    </header>

    <section class="section" id="semua-produk">
      <div style="text-align:center; margin-bottom: 24px;">
        <h1 style="margin:0;">Semua Produk Kami</h1>
        <p style="color:var(--muted); max-width: 500px; margin: 8px auto 0;">Temukan kue favoritmu untuk setiap momen spesial.</p>
      </div>

      <div class="grid">
        <?php foreach($semuaProduk as $produk): ?>
        <article class="product">
          <img src="<?= htmlspecialchars($produk['img']) ?>" alt="<?= htmlspecialchars($produk['alt']) ?>"/>
          <h4><?= htmlspecialchars($produk['nama']) ?></h4>
          <div style="display:flex;justify-content:space-between;align-items:center">
            <div class="price"><?= htmlspecialchars($produk['harga']) ?></div>
            <a 
              class="nav-btn" 
              href="https://wa.me/6285156582055?text=Halo%20Vel's%20Cake%20%26%20Cookies%2C%20saya%20ingin%20pesan%20<?= rawurlencode($produk['nama']) ?>%20(%20<?= rawurlencode($produk['harga']) ?>%20)"
              target="_blank" 
              rel="noopener"
            >Pesan</a>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </section>

    <footer>
      © <span id="year"></span> Vel's Cake & Cookies • Dibuat dengan ❤️
    </footer>

  </div>

  <script>
    // Script sederhana untuk tahun di footer
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>