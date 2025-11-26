<?php 
date_default_timezone_set("Asia/Manggarai");
$judul_website = "Pariwisata Manggarai";
$kontak_wa     = "082313451169";
$kontak_email  = "liaalia86308@gmail.com";
$kontak_ig     = "@waerebo";

$pesan_status = "";
if (isset($_POST['kirim'])) {
    $nama  = htmlspecialchars($_POST['nama']);
    $email = htmlspecialchars($_POST['email']);
    $pesan = htmlspecialchars($_POST['pesan']);

    $file = fopen("pesan_pengunjung.txt", "a");
    fwrite($file, "Nama: $nama | Email: $email | Pesan: $pesan\n");
    fclose($file);

    $pesan_status = "Terima kasih, pesan Anda telah dikirim!";
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?php echo $judul_website; ?> - Wae Rebo</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<header class="hero">
    <nav class="nav glass">
      <div class="logo"><?php echo $judul_website; ?></div>
      <ul class="nav-links">
        <li><a href="#beranda">Beranda</a></li>
        <li><a href="#destinasi">Destinasi</a></li>
        <li><a href="#berita">Berita</a></li>
        <li><a href="#kontak">Kontak</a></li>
      </ul>
      <a class="menu-cta" href="#destinasi">Jelajahi</a>
    </nav>

    <div class="hero-content">
      <div class="hero-inner">
        <p class="kicker">Explore • Trek • Discover</p>
        <h1>WAE REBO<br><span>THE MOST BEAUTIFUL VILLAGE</span></h1>
        <p class="lead">Kampung adat di atas awan — warisan budaya dan panorama Flores yang memukau.</p>
        <div class="actions">
          <a href="#destinasi" class="btn primary">Rencanakan Perjalanan</a>
          <a href="#berita" class="btn ghost">Berita & Info</a>
        </div>
      </div>
    </div>
</header>

<main>
    <section id="beranda" class="section beranda">
      <div class="container" style="text-align: center;"> 
        <h2>Selamat Datang di Wae Rebo</h2>
        <p>Wae Rebo adalah kampung adat di Desa Satar Lenda, Manggarai — terkenal dengan rumah Mbaru Niang.</p>
      </div>
    </section>

    <section id="destinasi" class="section destinasi">
      <div class="container">
        <h2>Destinasi & Atraksi</h2>

        <h3>Mbaru Niang</h3>
        <p>Rumah tradisional berbentuk kerucut yang menjadi ikon Wae Rebo.</p>
        <div class="photo-gallery">
            <img src="download (18).jpg" alt="Wae Rebo Desa 1">
            <img src="rumah adat.jpg" alt="Wae Rebo Desa 1">
        </div>

        <h3>Wisata Alam</h3>
        <p>Air terjun yang memukau dan alam yang asri.</p>
        <div class="photo-gallery">
            <img src="air.jpg" alt="Air terjun Wae Rebo">
            <img src="hh.jpg" alt="Pemandangan alam Wae Rebo">
        </div>
      </div>
    </section>

    <section id="berita" class="section berita">
      <div class="container">
        <h2>Berita Terbaru</h2>

        <article class="news-item">
          <h3>Wae Rebo Dibuka Kembali Setelah Perbaikan</h3>
          <p>Pembukaan kembali Desa Wisata Wae Rebo ...</p>

          <h3>Pengembangan Desa Wisata Berdasarkan Kearifan Lokal</h3>
          <p>Pengembangan Desa Wisata Wae Rebo telah diakui secara global ...</p>

          <h3>Sejarah dan Legenda Wae Rebo</h3>
          <p>Sejarah Desa Wae Rebo berakar dari kisah legendaris ...</p>
        </article>
      </div>
    </section>

    <section id="kontak" class="section kontak">
      <div class="container">
        <h2>KONTAK</h2>

        <p><strong>WhatsApp:</strong> <?php echo $kontak_wa; ?></p>
        <p><strong>Email:</strong> <?php echo $kontak_email; ?></p>
        <p><strong>Instagram:</strong> <?php echo $kontak_ig; ?></p>

        <hr><br>

        <h3>Kirim Pesan</h3>

        <?php if ($pesan_status): ?>
            <p style="color: green; font-weight: bold;"><?php echo $pesan_status; ?></p>
        <?php endif; ?>

        <form action="" method="POST">
          <label>Nama:</label><br>
          <input type="text" name="nama" required><br><br>

          <label>Email:</label><br>
          <input type="email" name="email" required><br><br>

          <label>Pesan:</label><br>
          <textarea name="pesan" rows="5" required></textarea><br><br>

          <button type="submit" name="kirim" class="btn primary">Kirim</button>
        </form>
      </div>
    </section>
</main>

<footer>
    <div class="container footer-inner">
      <p>© <?php echo date("Y"); ?> <?php echo $judul_website; ?></p>
    </div>
</footer>

</body>
</html>
