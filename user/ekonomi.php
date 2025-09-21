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

    <!-- =======================================================
  * Template Name: OnePage - v4.7.0
  * Template URL: https://bootstrapmade.com/onepage-multipurpose-bootstrap-template/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body>

    <!-- ======= Header ======= -->
    <header id="header" class="fixed-top">
        <div class="container d-flex align-items-center justify-content-between">

            <h1 class="logo"><a href="index.php">Kantor Camat Koto Tangah</a></h1>
            <!-- Uncomment below if you prefer to use an image logo -->
            <!-- <a href="index.php" class="logo"><img src="assets/img/logo.png" alt="" class="img-fluid"></a>-->

            <nav id="navbar" class="navbar">
                <?php include("navadmin.php"); ?>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->

    <div id="myModal" class="modal fade" role="dialog">
        <div class="modal-dialog">
            <!-- konten modal-->
            <div class="modal-content">
                <!-- heading modal -->
                <div class="modal-header">
                    <h4 class="modal-title">Form Apply Berkas</h4>
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">&times;</button>
                </div>
                <!-- body modal -->
                <div class="modal-body">
                    <form method="POST" action="proses/simpanberkas.php" enctype="multipart/form-data">
                        <input name="tgl" hidden type="text" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        <label class="col-md-4 col-lg-3 col-form-label">ID</label>
                        <input name="iduser" readonly type="text" class="form-control" value="<?php echo $_SESSION['id']; ?>">
                        <label class="col-md-4 col-lg-3 col-form-label">Username</label>
                        <input name="nama" type="text" readonly class="form-control" value="<?php echo $_SESSION['username']; ?>">
                        <label class="col-md-4 col-lg-3 col-form-label">Jenis Berkas</label>
                        <select name="jenis" class="form-control">
                            <option value="Rekomendasi IMB">Rekomendasi IMB</option>
                            <option value="Pemasangan PDAM">Pemasangan PDAM</option>
                            <option value="Keterangan Usaha">Keterangan Usaha</option>
                        </select>
                        <label class="col-md-4 col-lg-3 col-form-label">File</label>
                        <input name="berkas" type="file" required accept="Application/Pdf" class="form-control">
                        <center> <button type="submit" name="simpan" class="btn btn-primary">Apply</button></center>
                    </form>
                </div>
                <!-- footer modal -->

            </div>
        </div>
    </div>

    <section id="hero" class="d-flex align-items-center">
        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
            <div class="section-title">
                <h1>Persyaratan Kasi Perizinan & Pendapatan</h1>
            </div>

            <div class="text-center">
                <button type="submit" data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-primary">Apply</button>
            </div>
            <br>

            <div class="col-md-12 card-group">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Rekomendasi IMB</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan PPAT / Sertifikat</p>
                        <p>2. Scan KK / KTP</p>
                        <p>3. Scan Surat Pengantar RT Setempat</p>
                        <p>4. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Pemasangan PDAM</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan KK / KTP</p>
                        <p>2. Scan Denah Lokasi</p>
                        <p>3. Scan Surat Tanah / Bangunan</p>
                        <p>4. Scan Surat Pengantar RT Setempat</p>
                        <p>5. Scan Surat Pengantar dari Lurah Setempat</p>
                        <p>6. Scan PBB Terakhir</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Keterangan Usaha</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan Foto 4x6</p>
                        <p>2. Scan Foto Usaha</p>
                        <p>3. Scan KK / KTP</p>
                        <p>4. Scan Surat Pengantar RT Setempat</p>
                        <p>5. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
            </div>
        </div><!-- End Bordered Tabs -->

    </section>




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

</body>

</html>