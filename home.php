<?php
// Data produk topi
$produk = [
    [
        "nama" => "TOPI PANTAI",
        "harga" => 25000,
        "gambar" => "topi1.jpg"
    ],
    [
        "nama" => "TOPI BUCKET ANAK",
        "harga" => 460500,
        "gambar" => "topi2.jpg"
    ],
    [
        "nama" => "HAT CAT",
        "harga" => 56000,
        "gambar" => "topi3.jpg"
    ],
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Topi Store - Toko Topi</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: #333;
        }

        /* Navbar */
        nav {
            background-color: #111;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 8%;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            color: white;
            font-size: 25px;
            font-weight: bold;
        }

        .logo span {
            color: #f5b400;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 30px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 16px;
            transition: 0.3s;
        }

        nav ul li a:hover {
            color: #f5b400;
        }

        /* Hero */
        .hero {
            min-height: 500px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 50px 8%;
            background: linear-gradient(135deg, #111, #333);
            color: white;
        }

        .hero-text {
            width: 50%;
        }

        .hero-text h1 {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .hero-text h1 span {
            color: #f5b400;
        }

        .hero-text p {
            font-size: 18px;
            line-height: 1.7;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            background-color: #f5b400;
            color: #111;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: white;
        }

        .hero-image {
            width: 40%;
            text-align: center;
        }

        .hero-image img {
            width: 350px;
            max-width: 100%;
            border-radius: 20px;
        }

        /* Produk */
        .produk {
            padding: 60px 8%;
        }

        .judul {
            text-align: center;
            margin-bottom: 40px;
        }

        .judul h2 {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .judul p {
            color: #777;
        }

        .produk-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 25px;
        }

        .card {
            background-color: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .card-body {
            padding: 20px;
        }

        .card-body h3 {
            margin-bottom: 10px;
            font-size: 20px;
        }

        .harga {
            color: #e09f00;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .btn-beli {
            display: block;
            text-align: center;
            background-color: #111;
            color: white;
            text-decoration: none;
            padding: 10px;
            border-radius: 6px;
        }

        .btn-beli:hover {
            background-color: #f5b400;
            color: #111;
        }

        /* Tentang */
        .tentang {
            background-color: #111;
            color: white;
            padding: 60px 8%;
            text-align: center;
        }

        .tentang h2 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .tentang p {
            max-width: 700px;
            margin: auto;
            line-height: 1.8;
            color: #ddd;
        }

        /* Footer */
        footer {
            background-color: #000;
            color: white;
            text-align: center;
            padding: 20px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            nav {
                padding: 0 5%;
            }

            nav ul {
                gap: 12px;
            }

            .hero {
                flex-direction: column;
                text-align: center;
            }

            .hero-text {
                width: 100%;
            }

            .hero-text h1 {
                font-size: 38px;
            }

            .hero-image {
                width: 100%;
                margin-top: 30px;
            }

            .produk-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav>
    <div class="logo">
        TOPI<span>STORE</span>
    </div>

    <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="#produk">Produk</a></li>
        <li><a href="#tentang">Tentang</a></li>
        <li><a href="kontak.php">Kontak</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero">

    <div class="hero-text">
        <h1>
            Temukan <span>Topi Favoritmu</span>
        </h1>

        <p>
            Selamat datang di TopiStore! Kami menyediakan berbagai
            macam topi berkualitas dengan desain keren dan harga
            terjangkau.
        </p>

        <a href="#produk" class="btn">
            Lihat Produk
        </a>
    </div>

    <div class="hero-image">
        <img src="img/banner-topi.jpg" alt="Koleksi Topi">
    </div>

</section>

<!-- PRODUK -->
<section class="produk" id="produk">

    <div class="judul">
        <h2>Produk Terbaru</h2>
        <p>Pilih topi favoritmu sekarang</p>
    </div>

    <div class="produk-container">

        <?php foreach ($produk as $item) : ?>

            <div class="card">

                <img
                    src="<?= $item['gambar']; ?>"
                    alt="<?= $item['nama']; ?>"
                >

                <div class="card-body">

                    <h3>
                        <?= $item['nama']; ?>
                    </h3>

                    <div class="harga">
                        Rp <?= number_format($item['harga'], 0, ',', '.'); ?>
                    </div>

                    <a href="beli.php?nama=<?= urlencode($item['nama']); ?>&harga=<?= $item['harga']; ?>"
                       class="btn-beli">
                        Beli Sekarang
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</section>

<!-- TENTANG -->
<section class="tentang" id="tentang">

    <h2>Tentang TopiStore</h2>

    <p>
        TopiStore adalah toko yang menyediakan berbagai macam topi
        berkualitas untuk pria dan wanita. Mulai dari topi baseball,
        bucket hat, snapback, hingga topi casual dengan desain kekinian.
        Kami memberikan produk berkualitas dengan harga yang terjangkau.
    </p>

</section>

<!-- FOOTER -->
<footer>
    <p>
        &copy; 2026 TopiStore. Semua Hak Dilindungi.
    </p>
</footer>

</body>
</html>