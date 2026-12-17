<?php
require_once "config/koneksi.php";
$data = mysqli_query($conn, "SELECT * FROM paket ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>GoTrip — Biro Tour Indonesia</title>

<style>
:root{
  --accent:#0ea5a3;
  --text:#0f172a;
  --muted:#64748b;
  --bg:#f8fafc;
  --card:#ffffff;
}
*{box-sizing:border-box}
body{
  margin:0;
  font-family:Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial;
  background:var(--bg);
  color:var(--text);
}
a{text-decoration:none;color:inherit}

.container{
  max-width:1320px; /* diperlebar */
  margin:auto;
  padding:18px;
}

header{
  position:sticky;
  top:0;
  z-index:50;
  backdrop-filter:blur(8px);
  background:linear-gradient(90deg,rgba(14,165,163,.08),rgba(99,102,241,.05));
}
.header-inner{
  display:flex;
  align-items:center;
  gap:14px;
}
.logo{
  width:46px;height:46px;
  background:#fff;
  border-radius:12px;
  display:grid;
  place-items:center;
  box-shadow:0 6px 18px rgba(2,6,23,.1);
}
.brand small{color:var(--muted);font-size:12px}
.nav{
  margin-left:auto;
  display:flex;
  gap:18px;
}
.nav a:hover{color:var(--accent)}
.btn{
  background:var(--accent);
  color:#fff;
  padding:8px 14px;
  border-radius:999px;
  font-size:14px;
}

.hero{
  display:flex;
  gap:30px;
  padding:40px 0;
  align-items:center;
}
.hero-left{flex:1}
.badge{
  display:inline-block;
  background:rgba(14,165,163,.15);
  color:var(--accent);
  padding:6px 12px;
  border-radius:999px;
  font-size:13px;
  font-weight:600;
  margin-bottom:12px;
}
.hero h1{
  font-size:32px;
  line-height:1.2;
  margin:0 0 12px;
}
.hero p{color:var(--muted);max-width:480px}
.search{margin-top:20px;display:flex;gap:10px}
.search input,.search select{
  padding:12px;
  border-radius:12px;
  border:1px solid #e5e7eb;
  flex:1;
}
.hero-right{
  flex:1;
  display:grid;
  grid-template-columns:repeat(2,1fr);
  gap:14px;
}
.hero-right img{
  width:100%;
  height:160px;
  object-fit:cover;
  border-radius:16px;
  box-shadow:0 14px 40px rgba(2,6,23,.15);
}

/* ===== TENTANG ===== */
.about{margin-top:10px}
.about h2{font-size:26px;margin-bottom:10px}
.about p{color:var(--muted);max-width:820px;line-height:1.7}
.about-grid{
  margin-top:24px;
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:24px;
}
.about-box{
  background:var(--card);
  padding:26px;
  border-radius:20px;
  box-shadow:0 14px 40px rgba(2,6,23,.08);
}
.about-box h3{margin-top:0;margin-bottom:14px}
.about-box ul,.about-box ol{padding-left:18px;margin:0}
.about-box li{margin-bottom:8px}

.section-title{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin:40px 0 18px;
}

.grid{
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:24px;
}

.card{
  background:#fff;
  border-radius:20px;
  overflow:hidden;
  box-shadow:0 14px 40px rgba(2,6,23,.1);
  display:flex;
  flex-direction:column;
}
.card img{width:100%;height:240px;object-fit:cover}
.card-body{padding:20px;display:flex;flex-direction:column;gap:12px}
.card h3{margin:0;font-size:20px;font-weight:700;line-height:1.35}
.meta{display:flex;justify-content:space-between;font-size:14px;color:var(--muted)}
.price{font-weight:700;color:var(--accent)}
.features{display:flex;gap:8px;flex-wrap:wrap}
.features span{
  background:#f1f5f9;
  padding:6px 12px;
  border-radius:999px;
  font-size:12px;
  font-weight:600;
}
.desc{font-size:14px;color:#475569;line-height:1.6}
.action{text-align:center;margin-top:6px}
.action a{
  background:#e0f2fe;
  color:#0284c7;
  padding:10px 26px;
  border-radius:999px;
  font-weight:600;
  display:inline-block;
}
.action a:hover{background:#bae6fd}

footer{
  margin-top:60px;
  padding:26px 0;
  color:var(--muted);
  text-align:center;
}

/* ===== BOTTOM INFO BAR (NON-STICKY) ===== */
.bottom-bar{
  margin-top:30px;
  background:#ffffff;
  border-top:1px solid #e5e7eb;
}
.bottom-inner{
  max-width:1320px; /* samakan dengan container */
  margin:auto;
  padding:22px 18px;
  display:flex;
  align-items:center;
  gap:24px;
}
.bottom-logo{
  width:42px;height:42px;
  border-radius:12px;
  background:#f1f5f9;
  display:grid;
  place-items:center;
}
.bottom-text{flex:1}
.bottom-text strong{display:block}
.bottom-text small{color:var(--muted)}
.bottom-desc{flex:2;color:var(--muted);font-size:14px}
.bottom-btn{
  background:var(--accent);
  color:#fff;
  padding:10px 20px;
  border-radius:999px;
  font-weight:600;
}
.bottom-btn:hover{opacity:.9}

@media(max-width:700px){
  .bottom-inner{flex-direction:column;align-items:flex-start}
  .bottom-desc{flex:unset}
}





</style>
</head>
<body>

<header>
  <div class="container header-inner">
    <div class="logo">✈️</div>
    <div class="brand">
      <strong>GoTrip</strong><br>
      <small>Biro Tour — Eksplor Indonesia</small>
    </div>
    <nav class="nav">
      <a href="#paket">Paket</a>
      <a href="#tentang">Tentang</a>
      <a href="#kontak">Kontak</a>
      <a href="#" class="btn">Hubungi</a>
    </nav>
  </div>
</header>

<section class="container hero">
  <div class="hero-left">
    <span class="badge">Terpercaya • 1000+ Traveller</span>
    <h1>Jelajahi Nusantara dengan Paket Tour Terbaik</h1>
    <p>Paket wisata terbaik ke seluruh Indonesia — nyaman, aman, dan berkesan.</p>
    <div class="search">
      <input type="text" placeholder="Cari destinasi…">
      <select><option>Semua Wilayah</option></select>
    </div>
  </div>
  <div class="hero-right">
    <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
    <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee">
    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5">
    <img src="https://images.unsplash.com/photo-1502877338535-766e1452684a">
  </div>
</section>

<section id="tentang" class="container about">
  <h2>Tentang GoTrip</h2>
  <p>
    GoTrip adalah biro perjalanan yang fokus mempromosikan destinasi lokal Indonesia.
    Kami menghadirkan pengalaman wisata aman, nyaman, dan berkesan dengan
    memberdayakan pemandu lokal.
  </p>
  <div class="about-grid">
    <div class="about-box">
      <h3>Layanan</h3>
      <ul>
        <li>Paket tour & custom trip</li>
        <li>Pemandu lokal berlisensi</li>
        <li>Transportasi & akomodasi</li>
        <li>Event & corporate trip</li>
      </ul>
    </div>
    <div class="about-box">
      <h3>Kenapa Memilih Kami</h3>
      <ol>
        <li>Harga transparan</li>
        <li>Dukungan 24/7</li>
        <li>Pemandu profesional</li>
        <li>Pariwisata berkelanjutan</li>
      </ol>
    </div>
  </div>
</section>

<section id="paket" class="container">
  <div class="section-title"><h2>Paket Populer</h2></div>
  <div class="grid">
    <?php while($p = mysqli_fetch_assoc($data)): ?>
    <article class="card">
      <img src="admin/gambar/<?= $p['gambar']; ?>" alt="<?= $p['nama']; ?>">
      <div class="card-body">
        <h3><?= $p['nama']; ?></h3>
        <div class="meta">
          <span><?= $p['wilayah']; ?></span>
          <span class="price">Rp <?= number_format($p['harga'],0,',','.'); ?></span>
        </div>
        <div class="features">
          <span>Hotel</span><span>Sarapan</span><span>Guide</span>
        </div>
        <p class="desc"><?= mb_strimwidth($p['deskripsi'],0,140,'...'); ?></p>
        <div class="action"><a href="detail.php?id=<?= $p['id']; ?>">Lihat</a></div>
      </div>
    </article>
    <?php endwhile; ?>
  </div>
</section>

<footer>© <?= date('Y'); ?> GoTrip — Biro Tour Indonesia</footer>
</body>
</html>
