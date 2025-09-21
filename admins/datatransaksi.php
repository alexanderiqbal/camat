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
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- End layout styles -->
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
            <?php
            // include("../../koneksi.php");
            // $login = mysqli_query($koneksi, "SELECT * from pegawai where username='$_SESSION[username]'");

            // while ($dk = mysqli_fetch_array($login)) {
            ?>

            <nav class="sidebar sidebar-offcanvas" id="sidebar">
                <ul class="nav">
                    <?php include("navadmin.php"); ?>
                </ul>
            </nav>



            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <div class="page-header">
                        <h1 class="page-title">
                            </span> Halaman Verifikasi Berkas Masyarakat Koto Tangah
                        </h1>
                    </div>
                    <div class="row">
                        <div class="row">
                            <div class="col-md-12 grid-margin">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title">Data Pesanan</h4>
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Tanggal</th>
                                                        <th>Nama</th>
                                                        <th>Jenis</th>
                                                        <th>Berkas</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <?php
                                                include("../koneksi.php");
                                                $no = 1;
                                                $login = mysqli_query($koneksi, "SELECT * FROM berkas INNER JOIN user ON berkas.iduser = user.id");

                                                while ($dk = mysqli_fetch_array($login)) {
                                                ?>
                                                    <tbody>
                                                        <tr>
                                                            <td><?php echo $no++; ?></td>
                                                            <td><?php echo $dk['tgl']; ?> </td>
                                                            <td><?php echo $dk['username']; ?> </td>
                                                            <td><?php echo $dk['jenis']; ?></td>
                                                            <td><a href="tampildata.php?id=<?php echo $dk['idberkas']; ?>">Berkas</a></td>
                                                            <td>
                                                                <?php
                                                                if ($dk['status'] == "Proses") { ?>
                                                                    <a data-bs-toggle="modal" data-bs-target="#myModal<?php echo $dk['idberkas']; ?>" type="button" class="btn btn-info"><?php echo $dk['status']; ?></a>
                                                                <?php } else if ($dk['status'] == "Gagal") { ?>
                                                                    <a data-bs-toggle="modal" data-bs-target="#myModal<?php echo $dk['idberkas']; ?>" type="button" class="btn btn-warning"><?php echo $dk['status']; ?></a>
                                                                <?php } else if ($dk['status'] == "Terverifikasi") { ?>
                                                                    <a><?php echo $dk['status']; ?></a>
                                                                <?php } ?>
                                                            </td>
                                                        </tr>

                                                        <div id="myModal<?php echo $dk['idberkas']; ?>" class="modal fade" role="dialog">
                                                            <div class="modal-dialog">
                                                                <!-- konten modal-->
                                                                <div class="modal-content">
                                                                    <!-- heading modal -->
                                                                    <div class="modal-header">
                                                                        <h4 class="modal-title">Berkas <?php echo $dk['jenis'] ?></h4>
                                                                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">&times;</button>
                                                                    </div>
                                                                    <!-- body modal -->
                                                                    <div class="modal-body">
                                                                        <form method="POST" action="proses/edit/cekeditberkas.php" enctype="multipart/form-data">
                                                                            <label class="col-md-4 col-lg-3 col-form-label">Status Berkas</label>
                                                                            <select name="jenis" id="jenis" class="form-control">
                                                                                <option value="Terverifikasi">Berhasil</option>
                                                                                <option value="Gagal">Gagal</option>

                                                                            </select>

                                                                            <label id="textarea" class="col-md-4 col-lg-3 col-form-label">Keterangan</label>
                                                                            <input class="form-control" hidden name="id1" value="<?php echo $dk['idberkas'] ?>">
                                                                            <textarea class="form-control" rows="10" id="textarea1" name="ket"><?php echo $dk['ket'] ?></textarea>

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

                                                    </tbody>
                                                <?php
                                                }
                                                ?>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>



                </div>
                <!-- content-wrapper ends -->
                <!-- partial:partials/_footer.html -->
                <footer class="footer">
                    <?php include("footer.php"); ?>
                </footer>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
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
    <script>
        document.getElementById('textarea').readOnly = true;
        document.getElementById('textarea1').readOnly = true;

        $("#jenis").change(function() {
            var val = $("#jenis").val();
            if (val == "Gagal") {
                document.getElementById('textarea').readOnly = false;
                document.getElementById('textarea1').readOnly = false;
            } else {
                document.getElementById('textarea').readOnly = true;
                document.getElementById('textarea1').readOnly = true;
            }
        });
    </script>
    <!-- End custom js for this page -->
</body>

</html>