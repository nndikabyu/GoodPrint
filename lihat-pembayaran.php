<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_goodprint");

$id_pembelian = $_GET["id"];

$ambil = $conn->query("SELECT * FROM pembayaran 
LEFT JOIN pembelian ON pembayaran.id_pembelian=pembelian.id_pembelian 
WHERE pembelian.id_pembelian='$id_pembelian'");
$detbay = $ambil->fetch_assoc();

//jika gaada data pembayaran
if (empty($detbay)) 
{
    echo "<script>alert('Belum ada pembayaran');</script>";
    echo "<script>location='riwayat.php';</script>";
}

//pembayaran harus sesuai dgn yg login
if ($_SESSION["pelanggan"]["id_pelanggan"]!==$detbay["id_pelanggan"]) 
{
    echo "<script>alert('Tidak ada pembelian');</script>";
    echo "<script>location='riwayat.php';</script>";
}

//jika blm login
if (!isset($_SESSION["pelanggan"])){
    echo "<script>alert('silahkan login');</script>";
    echo "<script>location='login.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoodPrint</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;500;700&display=swap" rel="stylesheet">

    <!-- icons -->
    <script src="https://unpkg.com/feather-icons"></script>

    <!-- css -->
    <link href="css/style2.css" rel="stylesheet" />
</head>
<body>


<!-- navbar start -->
<nav class="navbar">
    <a href="#" class="navbar-logo">GoodPr<span>i</span>nt.</a>

    <div class="navbar-nav">
        <a href="index.php">Home</a>
        <a href="produk.php">Produk</a>
        <a href="tentang-kami.php">Tentang Kami</a>
        <?php if (isset($_SESSION["pelanggan"])):?>
        <a href="riwayat.php">Riwayat Pembelian</a>
        <a href="logout.php">Logout</a>
        <?php else: ?>
        <a href="login.php">Login</a>
        <?php endif ?>
    </div>

    <div class="navbar-extra">
        <a href="#" id="search"><i data-feather="search"></i></a>
        <a href="keranjang.php" id="shopping-cart"><i data-feather="shopping-cart"></i></a>
        <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
    </div>

</nav>
<!-- navbar end -->

<!-- konten -->
<section class="konten">
<div class="container">
    <h2>Lihat Pembayaran</h2>
    <div class="lht-byr">
        <strong>
            <p>Nama : <?php echo $detbay["nama"] ?></p>
            <br>
            <p>Bank : <?php echo $detbay["bank"] ?></p>
            <br>
            <p>Tanggal : <?php echo $detbay["tanggal"] ?></p>
            <br>
            <p>Jumlah : <?php echo $detbay["jumlah"] ?></p>
            <br>
        </strong>
    </div>
        <img src="bukti-pembayaran/<?php echo $detbay["bukti"] ?>" alt="" width="30%">
</div>
</section>
<!-- Footer -->
<!-- Footer end -->

    <!-- icons -->
    <script>
      feather.replace()
    </script>

    <!-- Javascript -->
    <script src="js/script.js"></script>
</body>
</html>