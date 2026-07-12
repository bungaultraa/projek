<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Contoh Halaman Koleksi</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <header>
    <h1>BOOK HEAVEN</h1>
    <p>Book Heaven hadir buat nemenin perjalanan kamu lewat buku. Mau cari ilmu, hiburan, atau motivasi? Semuanya bisa kamu temukan di sini.</p>
  </header>

  <main>
    <section id="koleksi">
      <h2>Koleksi Buku</h2>
      <div class="grid-buku">

        <article class="kartu-buku">
        <img src="buku1.jfif" alt="Naruto">
        <h3>Naruto</h3>
        <p class="genre">Komik</p>
        <p>Penulis: Masashi Kishimoto</p>
        <p>Harga/hari: Rp 10.000</p>
</article>

       <article class="kartu-buku">
        <img src="novel.jpg" alt="Oh My Savior">
        <h3>Oh My Savior</h3>
        <p class="genre">Novel</p>
        <p>Penulis: Washashira</p>
        <p>Harga/hari: Rp 10.000</p>
</article>

        <article class="kartu-buku">
        <img src="nonbuk.jpg" alt=" Psychology of Money">
        <h3>Psychology of Money </h3>
        <p class="genre">Buku non-fiksi</p>
        <p>Penulis: Morgan Housel  </p>  
        <p>Harga/hari: Rp 15.000</p>
</article>
      </div>
    </section>

    <section id="form-pemesanan">
  <h2>📚 Form Pemesanan</h2>
 <form id="formPesan" action="proses.php" method="POST" novalidate onsubmit="return validasi()">
    <div class="form-group">          
    <label for="nama">Nama Penyewa</label>
    <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap">
    <span class="error" id="errorNama"></span>         
</div>

      <div class="form-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" placeholder="contoh@email.com">
        <span class="error" id="errorEmail"></span>         
</div>

    <div class="form-group">
      <label for="buku">Pilih Buku</label>
      <select id="buku" name="buku">
        <option value="komik">komik</option>
        <option value="novel">novel</option>
        <option value="buku non-fiksi">buku non-fiksi</option>
      </select>
    </div>

    <div class="form-group">
      <label for="hari">Jumlah Hari Sewa</label>
        <input type="number" id="hari" name="hari" min="1" placeholder="Minimal 1 hari">
        <span class="error" id="errorHari"></span>         
    </div>

    <button type="submit">Pesan Sekarang</button>
  </form>
</section>

  </main>

  <footer>
  <p> ☯ 2026 Book Heaven ☯ </p>
</footer>
  
   <script src="script.js"></script>
</body>
</html>