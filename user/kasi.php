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
                            <label class="col-md-4 col-lg-3 col-form-label">ID User</label>
                            <input name="iduser" readonly type="text" class="form-control" value="<?php echo $_SESSION['id']; ?>">
                            <label class="col-md-4 col-lg-3 col-form-label">Username</label>
                            <input name="nama" type="text" readonly class="form-control" value="<?php echo $_SESSION['username']; ?>">
                            <label class="col-md-4 col-lg-3 col-form-label">Jenis Berkas</label>
                            <select name="jenis" class="form-control">
                                <option value="KTP Baru">KTP Baru</option>
                                <option value="KTP Hilang">KTP Hilang</option>
                                <option value="Perpanjang KTP">Perpanjang KTP</option>
                                <option value="Pecah KK">Pecah KK</option>
                                <option value="Tambah Anggota KK">Penambahan Anggota KK</option>
                                <option value="KK Hilang">KK Hilang</option>
                                <option value="Surat Pindah">Surat Pindah</option>
                                <option value="Kematian">Berkas Kematian</option>
                            </select>
                            <label class="col-md-4 col-lg-3 col-form-label">File</label>
                            <input name="berkas" type="file" required class="form-control" accept="Application/Pdf">
                            <br>
                            <center> <button type="submit" name="simpan" class="btn btn-primary">Apply</button></center>
                        </form>
                    </div>
                    <!-- footer modal -->
                    <div class="modal-footer">

                    </div>
                </div>
            </div>
        </div>
        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
            <div class="section-title">
                <h1>Persyaratan Kasi PEM & Trantibum</h1>
            </div>
            <div class="text-center">
                <button type="submit" data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-primary">Apply</button>
            </div>

            <br>
            <div class="section-title">
                <h3>KTP</h3>
            </div>
            <div class="col-md-12 card-group">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Syarat Pengurusan KTP Baru</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan Akte Kelahiran</p>
                        <p>2. Scan Kartu Keluarga (KK)</p>
                        <p>3. Scan Surat Pengantar RT Setempat</p>
                        <p>4. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Syarat Pengurusan KTP Hilang</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan Kartu Keluarga (KK)</p>
                        <p>2. Scan Surat Pengantar RT Setempat</p>
                        <p>3. Scan Surat Keterangan Hilang dari Kepolisian Setempat</p>
                        <p>4. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Syarat Pengurusan Perpanjang KTP</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan KTP / KK</p>
                        <p>2. Scan KTP yang Habis Masa Berlakunya</p>
                        <p>3. Scan Surat Pengantar RT Setempat</p>
                        <p>4. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
            </div>
            <br>
            <div class="section-title">
                <h3>Kartu Keluarga (KK)</h3>
            </div>
            <div class="col-md-12 card-group">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Syarat Pengurusan Pecah KK</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan Surat Nikah</p>
                        <p>2. Scan KTP (Suami Istri)</p>
                        <p>3. Scan Surat Pengantar RT Setempat</p>
                        <p>4. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Syarat Penambahan Anggota KK</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan Akte Kelahiran</p>
                        <p>2. Scan Kartu Keluarga (KK)</p>
                        <p>3. Scan Surat Pengantar dari RT Setempat</p>
                        <p>4. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Syarat Pengurusan KK Hilang</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan KTP</p>
                        <p>2. Scan Surat Pengantar dari RT Setempat</p>
                        <p>3. Scan Surat Keterangan Hilang dari Kepolisian Setempat</p>
                        <p>4. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
            </div>
            <br>
            <div class="col-md-12 card-group">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Syarat Pengurusan Surat Pindah</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan KK / KTP Asli</p>
                        <p>2. Scan Photo 3x4</p>
                        <p>3. Scan Surat Pengantar RT Setempat</p>
                        <p>4. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Syarat Pengurusan Kematian</h5>
                    </div>
                    <div class="card-body">
                        <p>1. Scan KK / KTP Almarhum</p>
                        <p>2. Scan KTP 2 Orang Saksi</p>
                        <p>3. Scan KTP Pelapor</p>
                        <p>4. Scan Surat Keterangan dari Rumah Sakit</p>
                        <p>5. Scan Surat Pengantar RT Setempat</p>
                        <p>6. Scan Surat Pengantar dari Lurah Setempat</p>
                    </div>
                </div>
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