<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#fff8ef">
  <meta name="description" content="Es krim buatan kecil dengan rasa besar. Temukan scoop favoritmu di Scoop & Smile.">
  <title>Scoop & Smile — Es Krim Buatan Kecil, Rasa Besar</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/assets/styles.css">
</head>
<body>
  <div class="announcement"><span>✳</span> Sedikit manis, banyak bahagia <span>✳</span> Dibuat segar setiap hari</div>
  <header class="site-header">
    <a class="brand" href="#home" aria-label="Scoop & Smile beranda"><span class="brand-mark">s<span>✳</span></span><span class="brand-name">scoop <i>&</i> smile<small>ICE CREAM PARLOUR</small></span></a>
    <nav aria-label="Navigasi utama"><a href="#menu">Menu</a><a href="#story">Cerita kami</a><a href="#visit">Kunjungi kami</a></nav>
    <a class="header-order" href="#menu">Lihat menu <span>↗</span></a>
  </header>

  <main id="home">
    <section class="hero">
      <div class="hero-copy">
        <span class="eyebrow"><span class="sparkle">✳</span> SCOOPS OF JOY SINCE 2021</span>
        <h1>Hari biasa,<br>rasa <em>luar biasa.</em></h1>
        <p>Es krim kecil dengan hati yang besar. Dibuat segar, diracik dari bahan pilihan, dan selalu disajikan dengan senyum.</p>
        <div class="hero-actions"><a class="button button-primary" href="#menu">Temukan rasa favorit <span>↘</span></a><a class="text-link" href="#story">Kenalan dengan kami <span>→</span></a></div>
        <div class="hero-note"><span class="note-icon">♡</span><span><b>Dibuat dengan cinta</b><small>Small batch · bahan pilihan · mood booster</small></span></div>
      </div>
      <div class="hero-art" aria-label="Es krim warna-warni dengan taburan sprinkle">
        <div class="sunburst"></div><div class="hero-sticker">HAPPY<br><b>SCOOPS!</b><span>✳</span></div>
        <div class="ice-cream-photo"><img src="https://images.unsplash.com/photo-1563805042-7684c019e1cb?auto=format&fit=crop&w=1100&q=85" alt="Aneka es krim warna-warni dalam cone" fetchpriority="high"></div>
        <div class="roundel"><span>MADE FRESH</span><b>✳</b><span>EVERY DAY</span></div>
        <span class="doodle doodle-heart">♡</span><span class="doodle doodle-star">✳</span>
      </div>
      <div class="hero-bottom"><span>HANDMADE WITH A LITTLE EXTRA LOVE</span><span>SCROLL TO GET THE SCOOP ↓</span></div>
    </section>

    <section class="ticker" aria-label="Keunggulan"><div>REAL INGREDIENTS <b>✳</b> GOOD MOOD GUARANTEED <b>✳</b> MADE FRESH DAILY <b>✳</b> REAL INGREDIENTS <b>✳</b> GOOD MOOD GUARANTEED <b>✳</b></div></section>

    <section class="menu section-wrap" id="menu">
      <div class="section-heading"><div><span class="eyebrow">A LITTLE SCOOP OF HAPPINESS</span><h2>Menu yang bikin<br><em>hari makin cerah.</em></h2></div><p>Pilih rasa klasik kesukaanmu atau coba racikan spesial kami. Semua dibuat segar, setiap hari.</p></div>
      <div class="category-tabs" role="tablist" aria-label="Kategori menu">
        <button class="tab active" data-filter="Semua" role="tab" aria-selected="true">Semua rasa <span>06</span></button>
        <button class="tab" data-filter="Klasik" role="tab" aria-selected="false">Favorit klasik <span>03</span></button>
        <button class="tab" data-filter="Spesial" role="tab" aria-selected="false">Rasa spesial <span>03</span></button>
      </div>
      <div class="product-grid" id="product-grid" aria-live="polite">
        <article class="product-card" data-category="Klasik"><div class="product-image pink-bg"><img src="https://images.unsplash.com/photo-1560008581-09826d1de69e?auto=format&fit=crop&w=800&q=82" alt="Es krim stroberi dengan topping" loading="lazy"><span class="product-tag">BEST SELLER</span><span class="product-number">01</span></div><div class="product-info"><div><span class="product-category">FAVORIT KLASIK</span><h3>Strawberry Fields</h3><p>Stroberi segar · susu creamy</p></div><b class="price">Rp 25k</b></div></article>
        <article class="product-card" data-category="Klasik"><div class="product-image blue-bg"><img src="https://images.unsplash.com/photo-1570197788417-0e82375c9371?auto=format&fit=crop&w=800&q=82" alt="Es krim cokelat kaya" loading="lazy"><span class="product-number">02</span></div><div class="product-info"><div><span class="product-category">FAVORIT KLASIK</span><h3>Choco Cloud</h3><p>Cokelat Belgia · dark fudge</p></div><b class="price">Rp 27k</b></div></article>
        <article class="product-card" data-category="Spesial"><div class="product-image orange-bg"><img src="https://images.unsplash.com/photo-1501446529957-6226bd447c46?auto=format&fit=crop&w=800&q=82" alt="Gelato rasa mangga cerah" loading="lazy"><span class="product-tag tag-orange">SEASONAL</span><span class="product-number">03</span></div><div class="product-info"><div><span class="product-category">RASA SPESIAL</span><h3>Mango Tango</h3><p>Mangga harum manis · lime</p></div><b class="price">Rp 28k</b></div></article>
        <article class="product-card" data-category="Klasik"><div class="product-image cream-bg"><img src="https://images.unsplash.com/photo-1497034825429-c343d7c6a68f?auto=format&fit=crop&w=800&q=82" alt="Gelato vanilla dalam cone" loading="lazy"><span class="product-number">04</span></div><div class="product-info"><div><span class="product-category">FAVORIT KLASIK</span><h3>Vanilla Sunday</h3><p>Vanila Madagaskar · wafer</p></div><b class="price">Rp 24k</b></div></article>
        <article class="product-card" data-category="Spesial"><div class="product-image blue-bg"><img src="https://images.unsplash.com/photo-1516559828984-fb3b99548b21?auto=format&fit=crop&w=800&q=82" alt="Es krim matcha green tea" loading="lazy"><span class="product-number">05</span></div><div class="product-info"><div><span class="product-category">RASA SPESIAL</span><h3>Matcha Mellow</h3><p>Matcha Uji · white chocolate</p></div><b class="price">Rp 29k</b></div></article>
        <article class="product-card" data-category="Spesial"><div class="product-image pink-bg"><img src="https://images.unsplash.com/photo-1488900128323-21503983a07e?auto=format&fit=crop&w=800&q=82" alt="Es krim warna-warni dengan topping" loading="lazy"><span class="product-tag">HOUSE SPECIAL</span><span class="product-number">06</span></div><div class="product-info"><div><span class="product-category">RASA SPESIAL</span><h3>Birthday Confetti</h3><p>Birthday cake · rainbow sprinkles</p></div><b class="price">Rp 29k</b></div></article>
      </div>
      <div class="menu-foot"><span>Semua harga per scoop · cone + Rp 3k</span><a class="text-link" href="#visit">Mau lebih dari satu scoop? <span>→</span></a></div>
    </section>

    <section class="story section-wrap" id="story">
      <div class="story-image"><img src="https://images.unsplash.com/photo-1567206563064-6f60f40a2b57?auto=format&fit=crop&w=1100&q=85" alt="Sajian es krim buatan rumahan" loading="lazy"><span class="story-stamp">SMALL<br>BATCH<br><b>♡</b></span></div>
      <div class="story-copy"><span class="eyebrow">A SMALL SHOP WITH A BIG SCOOP</span><h2>Mulai dari satu<br><em>mimpi manis.</em></h2><p>Scoop & Smile lahir dari dapur kecil dan resep turun-temurun. Kami percaya, hal sederhana seperti es krim yang enak bisa mengubah suasana hati.</p><p>Karena itu kami membuat setiap scoop dalam batch kecil, memakai bahan sungguhan, lalu menyajikannya dengan hangat — persis seperti di rumah.</p><a href="#visit" class="button button-secondary">Cerita selengkapnya <span>↗</span></a><div class="signature">Made for your happy days <span>♡</span></div></div>
    </section>

    <section class="visit" id="visit"><div class="visit-sun"></div><div class="visit-content"><span class="eyebrow">YOUR NEW HAPPY PLACE</span><h2>Manisnya paling pas<br><em>dinikmati bareng.</em></h2><p>Mampir untuk scoop favoritmu, atau pesan dulu biar kami siapkan!</p><a class="button button-dark" href="https://wa.me/6281234567890?text=Halo%20Scoop%20%26%20Smile%2C%20aku%20mau%20pesan%20es%20krim!" target="_blank" rel="noreferrer">Pesan via WhatsApp <span>↗</span></a><div class="visit-details"><div><span>DATANG KE TOKO</span><b>Jl. Ceria No. 12, Jakarta</b></div><div><span>JAM BUKA</span><b>Setiap hari · 10.00–21.00</b></div><div><span>HUBUNGI KAMI</span><b>+62 812-3456-7890</b></div></div></div></section>
  </main>
  <footer class="footer"><a class="brand footer-brand" href="#home"><span class="brand-mark">s<span>✳</span></span><span class="brand-name">scoop <i>&</i> smile<small>ICE CREAM PARLOUR</small></span></a><span>Made with ♡ and a little extra sprinkle.</span><span>© 2025 Scoop & Smile</span></footer>
  <script src="/assets/app.js" defer></script>
</body>
</html>
