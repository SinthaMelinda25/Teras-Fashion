<?php

include 'koneksi.php';

$data = mysqli_query($conn, "SELECT * FROM produk");


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi - Teras Fashion</title>

    <link rel="stylesheet" href="css/style.css">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    >
</head>

<body>

<header>

    <div class="logo">

        <i class="fa-solid fa-shirt"></i>

        <div>
            <h2>Teras Fashion</h2>
            <p>Toko Pakaian Rumahan</p>
        </div>

    </div>

    <nav>
        <a href="koleksi.php">Koleksi</a>
        <a href="carabeli.php">Cara Beli</a>
        <a href="kontak.php">Kontak</a>
    </nav>

</header>

<section class="hero">

    <div class="hero-text">

        <span class="label">
            Selamat Datang
        </span>

        <h1>
            Temukan Pakaian <br>
            Nyaman Untuk <br>
            Sehari-hari
        </h1>

        <p>
            Teras Fashion menyediakan berbagai pakaian sederhana
            dengan harga terjangkau untuk kebutuhan sehari-hari keluarga.
        </p>

    </div>

    <div class="hero-image">
        <img src="img/teras.jpeg" alt="Hero">
    </div>

</section>

<section class="koleksi">

    <div class="koleksi-container">

        <?php
        while($row = mysqli_fetch_assoc($data)){
        ?>

       <div class="card">

      <img
        src="upload/<?= $row['gambar']; ?>"
        alt="<?= $row['nama_produk']; ?>"
      >

      <h3>
        <?= $row['nama_produk']; ?>
      </h3>

      <p class="deskripsi">
        <?= $row['deskripsi']; ?>
      </p>

      <p class="harga">
        Rp<?= number_format($row['harga']); ?>
      </p>

</div>

        <?php } ?>

    </div>

</section>

<footer>
    <p>
        © 2026 Teras Fashion | Project Mandiri By Sinta Melinda
    </p>
</footer>

</body>
</html>