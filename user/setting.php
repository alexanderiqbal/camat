<?php

session_start();
if (!isset($_SESSION['username'])) {
    header("location:../login/login.php?pesan=GAGAL");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Kantor Camat Koto Tangah</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/logocamat.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/remixicon/remixicon.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/style.css" rel="stylesheet">
    <script src="assets/js/jquery/jquery-3.6.4.js"></script>


</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top">
        <div class="container d-flex align-items-center justify-content-between">

            <h1 class="logo"><a href="index.php">Kantor Camat Koto Tangah</a></h1>

            <nav id="navbar" class="navbar">
                <?php include("navadmin.php"); ?>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->
    <section id="hero" class="d-flex align-items-center">
        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">

            <div class="col-md-12 card-group">
                <?php
                include "../koneksi.php";
                $no = $_SESSION['id'];
                $jenis = "Kecamatan";
                $datakat = mysqli_query($koneksi, "SELECT * FROM user where id='$no' ");
                while ($dk = mysqli_fetch_assoc($datakat)) {

                ?>
                    <div class="card">
                        <div class="card-body">
                            <form method="POST" action="proses/settinguser.php" enctype="multipart/form-data">
                                <label class="col-md-4 col-lg-3 col-form-label">Username</label>
                                <input name="nama" type="text" readonly class="form-control" value="<?php echo $_SESSION['username']; ?>">
                                <input name="id1" type="text" hidden class="form-control" value="<?php echo $_SESSION['id']; ?>">

                                <label class="col-md-4 col-lg-3 col-form-label">Password Lama</label>
                                <input name="paswlama" type="password" readonly class="form-control" value="<?php echo $dk['pasw']; ?>">

                                <label class="col-md-4 col-lg-3 col-form-label">Email</label>
                                <input name="email1" type="email" class="form-control" value="<?php echo $dk['email']; ?>">

                                <label class="col-md-4 col-lg-3 col-form-label">No HP</label>
                                <input name="nowa" type="number" class="form-control" value="<?php echo $dk['nowa']; ?>">

                                <label class="col-md-4 col-lg-3 col-form-label">Password Baru</label>
                                <input name="paswbaru" type="password" class="form-control">

                                <label class="col-md-4 col-lg-3 col-form-label">Konfirmasi Password</label>
                                <input name="konfirmpasw" type="password" class="form-control">
                                <br>
                                <center> <button type="submit" name="simpan" class="btn btn-primary">Konfirmasi</button> </center>
                            </form>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <br>


        </div><!-- End Bordered Tabs -->


    </section>
    <!-- Modal -->





    <!-- Vendor JS Files -->
    <script src="assets/vendor/purecounter/purecounter.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="assets/vendor/php-email-form/validate.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.modal').modal('show');
        });
    </script>

</body>

</html>