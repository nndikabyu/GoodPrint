<?php 
session_start();


	$hostname = 'localhost';
	$username = 'root';
	$password = '';
	$dbname   = 'db_goodprint';

	$conn = mysqli_connect($hostname, $username, $password, $dbname) or die ('Gagal terhubung ke data base');

    //jika blm login
    if (!isset($_SESSION["pelanggan"]) OR empty($_SESSION["pelanggan"]))
    {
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
        <a href="#" id="search-button"><i data-feather="search"></i></a>
        <a href="keranjang.php" id="shopping-cart"><i data-feather="shopping-cart"></i></a>
        <a href="#" id="hamburger-menu"><i data-feather="menu"></i></a>
    </div>
     <!-- form search -->
     <div class="search-form">
        <input type="search" id="search-box" placeholder="Cari Produk...">
        <label for="search-box"><i data-feather="search"></i></label>
    </div>
    <!-- form end -->

</nav>
<!-- navbar end -->

<!-- konten -->

<section class="riwayat">
    <div class="cont">
        <h1>Riwayat Belanja <?php echo $_SESSION["pelanggan"]["nama_pelanggan"]?></h1>

        <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Total</th>
                <th>Opsi</th>
            </tr>
        </thead>
        <tbody>
                <?php
                $nomor=1;
                //mendapatkan id pelanggan
                $id_pelanggan = $_SESSION["pelanggan"]['id_pelanggan'];

                $ambil = $conn->query("SELECT * FROM pembelian WHERE id_pelanggan='$id_pelanggan' ");
                while ($pecah = $ambil->fetch_assoc()) {
                 ?>
            <tr>
                <td><?php echo $nomor; ?></td>
                <td><?php echo $pecah['tanggal_pembelian']; ?></td>
                <td>
                    <strong><?php echo $pecah['status_pembelian']; ?></strong>
                    <br>
                    <?php if (!empty($pecah['resi_pengiriman'])): ?>
                        Resi : <?php echo $pecah['resi_pengiriman']; ?>
                        <?php endif ?>
                </td>
                <td>Rp. <?php echo number_format($pecah['total_pembelian']); ?></td>
                <td>
                    <a href="nota.php?id=<?php echo $pecah["id_pembelian"]?>">Nota</a>

                    <?php if ($pecah['status_pembelian']=="Menunggu pembayaran") :?>
                    <a href="pembayaran.php?id=<?php echo $pecah["id_pembelian"]?>"> || Bayar</a>
                    <?php else:?>
                        <a href="lihat-pembayaran.php?id=<?php echo $pecah["id_pembelian"]?>"> || Lihat pembayaran</a>
                    <?php endif ?>

                    <?php if ($pecah['status_pembelian']=="Dalam pengiriman") :?>
                    <a href="produk-diterima.php?id=<?php echo $pecah['id_pembelian'] ?>" onclick="return confirm('Yakin produk sudah diterima ?')">|| Produk Diterima</a>
                    <?php endif ?>
                </td>
            </tr>
            <?php $nomor++; ?>
            <?php } ?>
        </tbody>
    </div>
</section>
<!-- konten end-->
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