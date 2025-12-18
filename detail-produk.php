<?php
session_start();
?>
<?php 
	include 'db.php';
    ?>
<?php
//mendapatkan id produk dari url
    $id_produk = $_GET["id"];

    //query ambil data
    $ambil = $conn->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
    $detail = $ambil->fetch_assoc();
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

<!-- detail -->
<section id="konten" class="konten">
        <div class="row">
            <div class="detail-img">
                <img src="foto_produk/<?php echo $detail['foto_produk']; ?>" alt="" width="100%">
            </div>
            <div class="col-md-6">
                <h2><?php echo $detail['nama_produk']; ?></h2>
                <h4>Rp. <?php echo number_format($detail['harga_produk']); ?></h4><br>
                <p>Deskripsi : <br>
                    <?php echo $detail['deskripsi_produk'];?></p><br>

                <form method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <div class="input-group">
                            <label>Qty</label>
                            <input type="number" min="1" class="form-control" name="jumlah">
                        </div>
                    </div>
                    <div>
                   <button class="btn" name="beli">Beli Sekarang</button>
                   </div>
                </form>

                <?php
                //jika di klik tombol beli
                if (isset ($_POST["beli"])) {

                //mendapatkan jumlah
                $jumlah = $_POST["jumlah"];

                   //masukkan dikeranjang belanja
                   $_SESSION["keranjang"][$id_produk] = $jumlah;                                                                                      

                   echo "<script>alert('Produk telah masuk ke keranjang belanja');</script>";
                   echo "<script>location='keranjang.php';</script>";
                }
                ?>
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