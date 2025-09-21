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

            <h1 class="logo"><a href="index.php">CAMAT KOTO TANGAH</a></h1>
            <!-- Uncomment below if you prefer to use an image logo -->
            <a href="index.php" class="logo"><img src="assets/img/logocamat.png" alt="" class="img-fluid"></a>

            <nav id="navbar" class="navbar">
                <?php include("navadmin.php"); ?>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav><!-- .navbar -->

        </div>
    </header><!-- End Header -->

    <!-- ======= Team Section ======= -->
    <section id="hero" class="d-flex align-items-center">
        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-9 text-center">
                    <h1>Peta Wilayah Koto Tangah</h1>
                    <img src="assets/img/peta.jpg" alt="" class="img-fluid">

                </div>
            </div>

            <section id="team" class="team section-bg">
                <div class="container" data-aos="fade-up">
                    <div class="section-title">
                        <h3><span>Data Monografi Kecamatan Koto Tangah</span></h3>

                    </div>
                    <div class="row">

                        <div class="col-lg-12 text-center col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Statistik Kecamatan Koto Tangah</p>
                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Detail</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Kecamatan";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>


                        <div class="col-lg-12 text-center col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Data Kelurahan Kecamatan Koto Tangah</p>
                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama Kelurahan</th>
                                            <th scope="col">Luas Wilayah (Km2)</th>
                                            <th scope="col">Laki-laki</th>
                                            <th scope="col">Perempuan</th>
                                            <th scope="col">Alamat</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM kelurahan");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['nama']; ?></td>
                                                <td><?php echo $dk['luas']; ?></td>
                                                <td><?php echo $dk['pria']; ?></td>
                                                <td><?php echo $dk['wanita']; ?></td>
                                                <td><?php echo $dk['daerah']; ?> </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Penggunaan Lahan Kecamatan Koto Tangah</p>

                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Luas</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Lahan";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Prasarana Ibadah Kecamatan Koto Tangah</p>


                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Jumlah</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Ibadah";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Prasarana Pendidikan Kecamatan Koto Tangah</p>


                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Jumlah</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Pendidikan";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Potensi Wilayah Kecamatan Koto Tangah</p>


                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama</th>
                                            <th scope="col">Lokasi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Wilayah";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-xl-6 col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Sarana Kesehatan Kecamatan Koto Tangah</p>


                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Lokasi / Jumlah</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Kesehatan";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>





                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Sarana Pariwisata Kecamatan Koto Tangah</p>


                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Nama Pariwisata</th>
                                            <th scope="col">Lokasi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Pariwisata";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>



                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Sarana Pasar Kecamatan Koto Tangah</p>


                                <table class="table table-bordered" style=" border:1px solid black;">
                                    <thead style="background-color: turquoise;">
                                        <tr>
                                            <th scope="col">No</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Lokasi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Pasar";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-6 d-flex align-items-stretch">
                            <div class="member">
                                <p>Sungai Besar Kecamatan Koto Tangah</p>

                                <table class="table table-bordered" style=" border:1px solid black; ">
                                    <thead style=" background-color: turquoise;">
                                        <tr>
                                            <th scope=" col">No</th>
                                            <th scope="col">Keterangan</th>
                                            <th scope="col">Lokasi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <?php
                                        include "koneksi.php";
                                        $no = 1;
                                        $jenis = "Sungai";
                                        $datakat = mysqli_query($koneksi, "SELECT * FROM monografi where jenis='$jenis' ");
                                        while ($dk = mysqli_fetch_assoc($datakat)) {

                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['ket']; ?></td>
                                                <td><?php echo $dk['detail']; ?></td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
            </section>
        </div>
    </section>

    <!-- ======= Footer ======= -->
    <?php include("footer.php"); ?>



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