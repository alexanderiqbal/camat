<?php

session_start();
if (!isset($_SESSION['username'])) {
    header("location:../index.php?pesan=GAGAL");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kantor Camat Koto Tangah</title>
    <link rel="stylesheet" href="assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="assets/vendors/css/vendor.bundle.base.css">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="shortcut icon" href="assets/images/logocamat.png" />
    <link href="assets/css/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
</head>

<body>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
            <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
                <a class="navbar-brand" href="index.php"><img src="assets/images/logocamat.png" alt="logo" /></a>
                <a class="navbar-brand brand-logo-mini" href="index.php"></a>
            </div>
            <div class="navbar-menu-wrapper d-flex align-items-stretch">
                <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
                    <span class="mdi mdi-menu"></span>
                </button>

                <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
                    <span class="mdi mdi-menu"></span>
                </button>
            </div>
        </nav>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_sidebar.html -->

            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">
                    <?php include("navadmin.php"); ?>
                </ul>
            </nav>

            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h3 class="page-title"> Edit Data Monografi </h3>
                    </div>

                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <?php
                                include "../koneksi.php";
                                $id = $_GET['id'];

                                $data = mysqli_query($koneksi, "SELECT * FROM berita WHERE idberita='$id'");
                                while ($ep = mysqli_fetch_array($data)) {

                                ?>
                                    <form class="forms-sample" method="POST" action="proses/edit/cekeditberita.php" enctype="multipart/form-data">

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">ID Berita</label>
                                            <input type="text" name="id1" readonly class="form-control" value="<?php echo $ep['idberita']; ?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Tanggal</label>
                                            <input type="text" name="tgl" readonly class="form-control" value="<?php echo $ep['tgl']; ?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Judul</label>
                                            <input type="text" name="jdl" class="form-control" value="<?php echo $ep['judul']; ?>">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Isi</label>
                                            <textarea type="text" id="isi" name="isi" class="form-control" rows="10"><?php echo $ep['isi']; ?></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Foto</label>
                                            <input type="file" name="foto1" class="form-control">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Jenis</label>
                                            <select name="jenis" class="form-control">
                                                <option value="Berita">Berita</option>
                                                <option value="Informasi">Informasi</option>
                                            </select>
                                        </div>
                                        <button type="submit" id="simpan" name="simpan" class="btn btn-gradient-primary me-2">Edit</button>
                                    </form>
                                <?php } ?>
                            </div>
                        </div>
                    </div>

                </div>
                <footer class=" footer">
                    <?php include("footer.php"); ?>
                </footer>
            </div>
        </div>

        <script src="../../assets/vendors/js/vendor.bundle.base.js"> </script> <!-- endinject -->
        <!-- Plugin js for this page -->
        <script src="assets/vendors/chart.js/Chart.min.js"></script>
        <script src="assets/js/jquery.cookie.js" type="text/javascript"></script>
        <!-- End plugin js for this page -->
        <!-- inject:js -->
        <script src="assets/js/off-canvas.js"></script>
        <script src="assets/js/hoverable-collapse.js"></script>
        <script src="assets/js/misc.js"></script>
        <!-- endinject -->
        <!-- Custom js for this page -->
        <script src="assets/js/dashboard.js"></script>
        <script src="assets/js/todolist.js"></script>
        <!-- End custom js for this page -->
</body>

</html>