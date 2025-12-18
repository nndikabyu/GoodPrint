<?php
session_start();

include 'db.php';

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
    <div class="container">
        <div class="login">
            <form action="" method=POST>
            <h1>Login</h1>
            <hr>
            <label for="">Email</label>
            <input type="text" name="email" placeholder="Email">
            <label for="">Password</label>
            <input type="pass" name="pass" placeholder="Password">
            <button type="submit" name="submit">Login</button>
            <p>Belum punya akun?
                <a href="registrasi.php">Buat Akun</a>
            </p>
            </form>
        </div>
    </div>

    <?php
    //jika tombol login dilik
    if (isset($_POST['submit']))
    {

        $email = $_POST["email"];
        $pass = $_POST["pass"];
        //lakukan pengecekan akun
        $ambil = $conn->query("SELECT * FROM pelanggan WHERE email_pelanggan='$email' AND password_pelanggan='$pass'");

        //menghitung akun yang terambil
        $akuncocok = $ambil->num_rows;

        //jika cocok, berhasil login
        if ($akuncocok==1){
            //anda berhasil login
            // mendapatkan akun dalam bentuk array
            $akun = $ambil->fetch_assoc();
            //simpan di session pelanggan
            $_SESSION["pelanggan"] = $akun;
            echo "<script>alert('Behasil Login')</script>";

            //jika sudah belanja

            if (isset($_SESSION["keranjang"]) OR !empty($_SESSION["keranjang"]))
             {
                echo "<script>location='checkout.php';</script>";
            }
            else {
                echo "<script>location='riwayat.php';</script>";
            }
           
        }
        else{
            //anda gagal login
            echo "<script>alert('Email atau Password salah')</script>";
            echo "<script>location='login.php';</script>";
        }
    }
    ?>
</body>
</html>