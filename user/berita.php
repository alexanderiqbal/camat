<?php
include("../koneksi.php");
//Jumlah Perhalaman
$limit = 5;
if (isset($_GET['p'])) {
    $noPage = $_GET['p'];
} else $noPage = 1;

$offset = ($noPage - 1) * $limit;

//Mengambil data berita
$sqlIndex = "SELECT * FROM berita ORDER BY tgl DESC LIMIT " . $koneksi->real_escape_string($offset) . "," . $limit;

//data untuk dihitung
$sql_rec = "SELECT idberita FROM berita";

$total_rec = $koneksi->query($sql_rec);

//Menghitung data yang diambil
$total_rec_num = $total_rec->num_rows;

$qryIndex = $koneksi->query($sqlIndex);

//Total semua data
$total_page = ceil($total_rec_num / $limit);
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
    <section id="hero" class="d-flex align-items-center">
        <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
            <div class="panel-body main">
                <div class="col-md-8">
                    <?php while ($index = $qryIndex->fetch_array()) { ?>
                        <div class="post">
                            <div class="row post-title">
                                <div class="col-sm-12">
                                    <a href="<?php echo "detail.php?id=" . $index['idberita'] . "&amp;judul=" . strtolower(str_replace(" ", "-", $index['judul'])); ?>">
                                        <h2><?php echo strtoupper($index['judul']); ?></h2>
                                    </a>
                                </div>
                            </div>
                            <div class="row post-meta">

                                <div class="col-sm-3">
                                    <i class="glyphicon glyphicon-calendar"></i>&nbsp;&nbsp;
                                    <?php echo $index['tgl']; ?>
                                </div>

                                <div class="col-sm-3">
                                    <i class="glyphicon glyphicon-folder-open"></i>&nbsp;&nbsp;
                                    <a><?php echo $index['jenis']; ?></a>
                                </div>
                            </div>
                            <div class="row post-content">
                                <div class="col-sm-12 excerpt">
                                    <img src="<?php echo "../foto/berita/" . $index['foto']; ?>" class="wow fadeIn">
                                    <?php echo substr($index['isi'], 0, 200); ?>...
                                    <a href="<?php echo "detail.php?id=" . $index['idberita'] . "&amp;judul=" .
                                                    strtolower(str_replace(' ', '-', $index['judul'])); ?>">
                                        Selengkapnya <i class="glyphicon glyphicon-chevron-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>

                <div class="col-md-12">
                    <ul class="pagination">
                        <?php if ($total_rec_num > $limit) { ?>
                            <?php if ($noPage > 1) { ?>

                                <li>
                                    <a href="<?php echo "index.php?p=" . ($noPage - 1); ?>">
                                        <i class="glyphicon glyphicon-chevron-left"></i>
                                    </a>
                                </li>

                            <?php } ?>

                            <?php for ($page = 1; $page <= $total_page; $page++) { ?>
                                <?php if ((($page >= $noPage - 3) && ($page <= $noPage + 3)) || ($page == 1) || ($page == $total_page)) { ?>
                                    <?php
                                    $showPage = $page;
                                    if ($page == $total_page && $noPage <= $total_page - 5) echo "<li class='active'><a>...</a></li>";
                                    if ($page == $noPage) echo "<li class='active'><a href='#'>" . $page . "</a></li> ";
                                    else echo " <li><a href='" . $_SERVER['PHP_SELF'] . "?p=" . $page . "'>" . $page . "</a></li> ";
                                    if ($page == 1 && $noPage >= 6) echo "<li class='active'><a>...</a></li>";
                                    ?>
                                <?php } ?>
                            <?php } ?>

                            <?php if ($noPage < $total_page) { ?>
                                <li>
                                    <a href="<?php echo "index.php?p=" . ($noPage + 1); ?>">
                                        <i class="glyphicon glyphicon-chevron-right"></i>
                                    </a>
                                </li>
                            <?php } ?>
                        <?php } ?>
                    </ul>
                </div>
            </div>
        </div>

    </section>
    <?php include("../footer.php"); ?>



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