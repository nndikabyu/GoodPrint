<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_goodprint");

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


    <h2>Detail Pembelian</h2>

<?php 
$ambil=$conn->query("SELECT * FROM pembelian JOIN pelanggan ON pembelian.id_pelanggan=pelanggan.id_pelanggan WHERE pembelian.id_pembelian='$_GET[id]'" );
$detail = $ambil->fetch_assoc();
?>

<?php
//mendapatkan id_pelanggan yang beli
$idpelangganbeli = $detail["id_pelanggan"];

//mendapatkan id pelanggan yang login
$idpelangganlogin = $_SESSION["pelanggan"]["id_pelanggan"];

if ($idpelangganbeli!==$idpelangganlogin)
{
    echo "<script>alert('Produk tidak ada');</script>";
    echo "<script>location='riwayat.php';</script>";
    exit();
}
?>

<div class="detail-pembeli">
<strong>Nama : <?php echo $detail['nama_pelanggan']; ?></strong><br>
<p>
   No.Pembelian : <?php echo $detail['id_pembelian']; ?> <br>
   No.Telp : <?php echo $detail['telp_pelanggan']; ?> <br>
   Email :  <?php echo $detail['email_pelanggan'];?> <br>
   Alamat :  <?php echo $detail['alamat_pelanggan'];?> <br>
   Kode Pos :  <?php echo $detail['kode_pos'];?>

</p>

<p>
Tanggal : <?php echo $detail['tanggal_pembelian']; ?> <br>
Total : <?php echo $detail['total_pembelian']; ?>
</p>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Produk</th>
            <th>Jumlah</th>
            <th>Harga</th> 
            <th>Subtotal</th>
            <th>Desain</th>
        </tr>
    </thead>
    <tbody>
        <?php $nomor=1; ?>
        <?php $ambil=$conn->query("SELECT * FROM pembelian_produk WHERE id_pembelian='$_GET[id]'");?>
        <?php while($pecah = $ambil->fetch_assoc()){?>
        <tr>
            <td><?php echo $nomor; ?></td>
            <td><?php echo $pecah['nama']; ?></td>
            <td><?php echo $pecah['jumlah']; ?></td>
            <td>Rp. <?php echo number_format($pecah['harga']); ?></td>
            <td>Rp. <?php echo number_format($pecah['subharga']); ?></td>
            <td>
            <img src="./desain/<?php echo $pecah['desain_pembelian']; ?>" width="50px">
            </td>
        </tr>
        <?php $nomor++; ?>
        <?php } ?>
    </tbody>
</table>

<div class="row">
    <div class="col-md-7">
            <p>
                Silahkan melakukan pembayaran Rp. <?php echo number_format($detail['total_pembelian']); ?> ke <br>
                <strong>BANK BCA 12345678 AN. GoodPrint</strong>
            </p>
    </div>
</div>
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