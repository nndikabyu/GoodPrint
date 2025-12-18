<?php 
session_start();

	$hostname = 'localhost';
	$username = 'root';
	$password = '';
	$dbname   = 'db_goodprint';

	$conn = mysqli_connect($hostname, $username, $password, $dbname) or die ('Gagal terhubung ke data base');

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
    <a href="index.php" class="navbar-logo">GoodPr<span>i</span>nt.</a>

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

<!--tentang kami-->
<section id="about" class="about">
    <h2>Tentang Kami</h2>

    <div class="row">
        <div class="about-img">
            <img src="tentang-kami.jpg" alt="Tentang Kami">
        </div>
        <div class="content">
            <p>PT. Mitra Abdi Setia “Good Print” didirikan di JL. Kebun Kosong Raya, G. Mantri III No. 159, Kemayoran, Senen Jakarta Pusat. Perusahaan ini merupakan industri jasa percetakan umum untuk kebutuhan promosi perusahaan dan perorangan. PT. Mitra Abdi Setia berkomitmen tinggi untuk membantu kebutuhan promosi marketing media promosi, berbagai macam kebutuhan seperti media cetak offset, digital, maupun souvenir. PT. Mitra Abdi Setia memasuki tahun ke-7 berupaya memenuhi standar operasional yang berdasarkan kepada komitmen, standarisasi tinggi pada kualitas, kejujuran serta profesionalisme kerja untuk memberikan pelayanan yang memuaskan. Kerja cerdas yang kami usung untuk kemajuan staff  PT. Mitra Abdi Setia untuk membangun pengetahuan, keterampilan, dan sikap positif untuk kepribadian di dalam lingkungan PT. Mitra Abdi Setia sendiri.</p>
        </div>
    </div>

    <div class="row">
        <div class="visi">
            <h3>Visi</h3>
           <p>Menjadi perusahaan percetakan terkemuka yang memberikan solusi kreatif dan Inovatif</p>
           <h3>Misi</h3>
           <p>Berkomitmen untuk menyediakan layanan percetakan berkualitas tinggi kepada pelanggan kami.</p>
           <p>Terus berinovasi dan mengembangkan layanan percetakan yang kreatif, menyesuaikan dengan kebutuhan dan tren terbaru.</p>
           <p>Membangun hubungan yang kuat dan saling menguntungkan dengan pelanggan, pemasok, dan mitra bisnis lainnya.</p>
        </div>
        <div class="vm-img">
            <img src="vm.jpg" alt="Visi & Misi">
        </div>
    </div>
    <h2>Alamat</h2>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1881.2630288796493!2d106.84644687221632!3d-6.166477284954595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5b0aef5bc4f%3A0xbb86e9db4e5b4dd1!2sMantri%20III%20No.159%2C%20RT.3%2FRW.10%2C%20Kemayoran%2C%20Kec.%20Kemayoran%2C%20Kota%20Jakarta%20Pusat%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2010620!5e0!3m2!1sid!2sid!4v1686065816291!5m2!1sid!2sid" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</section>
<!--tentang kami end-->

<!-- Footer -->
<footer>
  <div class="footer">
    <div class="footer-info">
      <p>Alamat         : Jl Kebun Kosong Raya, G.Mantri III No.159,</p>
      <p>                  Kemayoran, Senen, Jakarta Pusat</p>
      <p>Email          : masgoodprint@gmail.com</p>
      <p>No. Telepon    : (021) 2242 1886</p>
    </div>
    <div class="footer-copyright">
      <p>&copy; 2023 GoodPrint. Hak Cipta Dilindungi.</p>
    </div>
  </div>
</footer>
<!-- Footer end -->


    <!-- icons -->
    <script>
      feather.replace()
    </script>

    <!-- Javascript -->
    <script src="js/script.js"></script>
</body>
</html>