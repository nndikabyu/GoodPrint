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
        exit();
    }

    //mendapatkan id pembelian
    $idpem = $_GET["id"];
    $ambil = $conn->query("SELECT * FROM pembelian WHERE id_pembelian='$idpem'");
    $detpem = $ambil->fetch_assoc();

    //mendapatkan id pelanggan yg beli
    $idygbeli = $detpem["id_pelanggan"];
    //mendapatkan id pelanggan yg login
    $idlogin = $_SESSION["pelanggan"]["id_pelanggan"];

    if ($idlogin !== $idygbeli) 
    {
        echo "<script>alert('Data tidak ada');</script>";
        echo "<script>location='riwayat.php';</script>";
        exit();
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
<div class="container">
    <div class="pembayaran">

    <form action="" method=POST enctype="multipart/form-data">
            <h1>Konfirmasi Pembayaran</h1>
            <div class="row">
                <div class="col-md-7">
                 <p>
                Total tagihan Anda
                <strong>Rp. <?php echo number_format($detpem['total_pembelian']); ?></strong>
                 </p>
                </div>
            </div>
            <hr>
            <label for="">Nama Penyetor</label>
            <input type="text" name="nama">
            <label for="">Bank</label>
            <input type="text" name="bank">
            <label for="">Jumlah</label>
            <input type="number" name="jumlah">
            <label for="">Bukti Transfer</label>
            <input type="file" name="bukti">
            <button class="btn-byr" name="kirim">Kirim</button>
            </form>
            </div>
</div>

<?php
//jika tombol kirim
if (isset($_POST["kirim"])) 
{
    //uppload foto bukti
    $namabukti = $_FILES["bukti"]["name"];
    $lokasibukti = $_FILES["bukti"]["tmp_name"];
    $namafix = date("YmdHis").$namabukti;

    move_uploaded_file($lokasibukti, "./bukti-pembayaran/".$namafix);

    $nama = $_POST["nama"];
    $bank = $_POST["bank"];
    $jumlah = $_POST["jumlah"];

    $conn->query("INSERT INTO pembayaran(id_pembelian,nama,bank,jumlah,tanggal,bukti)
    VALUES ('$idpem', '$nama', '$bank', '$jumlah', null, '$namafix') ");

    //update status pembayaran
    $conn->query("UPDATE pembelian SET status_pembelian='Pembayaran selesai' WHERE id_pembelian='$idpem'");

echo "<script>alert('Pembayaran berhasil');</script>";
echo "<script>location='riwayat.php';</script>";
}
?>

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