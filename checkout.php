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
<section class="keranjang">
    <div class="cont">
        <h1>Checkout</h1>
        <hr>
        <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Sub harga</th>
            </tr>
        </thead>
        <tbody>
        <?php $nomor=1; ?>
        <?php $totalbelanja = 0;?>
            <?php foreach ($_SESSION["keranjang"] as $id_produk => $jumlah): ?>
                <?php
                $ambil = $conn->query("SELECT * FROM produk WHERE id_produk='$id_produk'" );
                $pecah = $ambil->fetch_assoc();
                $subharga = $pecah["harga_produk"]* $jumlah;
                 ?>
            <tr>
                <td><?php echo $nomor; ?></td>
                <td><?php echo $pecah['nama_produk']; ?></td>
                <td>Rp. <?php echo number_format($pecah['harga_produk']); ?></td>
                <td><?php echo $jumlah; ?></td>
                <td>Rp. <?php echo number_format($subharga); ?></td>
            </tr>
            <?php $nomor++; ?>
            <?php $totalbelanja+=$subharga; ?>
            <?php endforeach ?>
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4">Total Belanja</th>
                <th>Rp. <?php echo number_format($totalbelanja) ?></th>
            </tr>
        </tfoot>
        </table>
        <div class="container">
        <div class="checkout">
            <form action="" method=POST enctype="multipart/form-data">
            <h1>Formulir Pembelian</h1>
            <hr>
            <label for="">Nama</label>
            <input type="text" name="nama" readonly value="<?php echo $_SESSION['pelanggan']['nama_pelanggan']?>">
            <label for="">No.telp</label>
            <input type="text" name="telp" readonly value="<?php echo $_SESSION['pelanggan']['telp_pelanggan']?>">
            <label for="">Email</label>
            <input type="text" name="email" readonly value="<?php echo $_SESSION['pelanggan']['email_pelanggan']?>">
            <label for="">Alamat</label>
            <input type="text" name="alamat" readonly value="<?php echo $_SESSION['pelanggan']['alamat_pelanggan']?>">
            <label for="">Kode Pos</label>
            <input type="text" name="kodepos" readonly value="<?php echo $_SESSION['pelanggan']['kode_pos']?>">
            <label for="">Upload Desain</label>
            <input type="file" name="foto">
            <button class="btn-co2" name="beli">Checkout</button>
            </form>
            
        <?php
        if (isset($_POST["beli"]))
        {
            $id_pelanggan = $_SESSION["pelanggan"]["id_pelanggan"];

            $total_pembelian = $totalbelanja;


            //menyimpan data ke tb pembelian
            $conn->query("INSERT INTO  pembelian (id_pelanggan, total_pembelian, tanggal_pembelian) 
            VALUES ('$id_pelanggan', '$total_pembelian', null)"
            );

            //mendapatkan id_pembelian terbaru
            $id_pembelian_terbaru = $conn->insert_id;

            foreach ($_SESSION["keranjang"] as $id_produk => $jumlah) 
            {
                //mendapatkan data produk berdasarkan id_produk
                $ambil = $conn->query("SELECT * FROM produk WHERE id_produk='$id_produk'");
                $perproduk = $ambil->fetch_assoc();

                $nama = $perproduk['nama_produk'];
                $harga = $perproduk['harga_produk'];

                $name = $_FILES['foto']['name'];
                $lokasi = $_FILES['foto']['tmp_name'];
    
                move_uploaded_file($lokasi, "./desain/".$name);

                $subharga = $perproduk['harga_produk']*$jumlah;
                
                $conn->query("INSERT INTO pembelian_produk (id_pembelian, id_produk, desain_pembelian, jumlah, nama, harga, subharga, tanggal_pembelian)
                VALUES ('$id_pembelian_terbaru', '$id_produk', '$name', '$jumlah', '$nama', '$harga', '$subharga', null )");
            }

            //mengkosongkan keranjang belanja

            unset($_SESSION["keranjang"]);

            //halaman pindah ke halaman nota
            echo "<script>alert('Pembelian Sukses');</script>";
            echo "<script>location='nota.php?id=$id_pembelian_terbaru';</script>";

        }
        ?>
        </div>
        </div>
    </div>
</section>
<!-- konten end -->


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