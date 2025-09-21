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
                        <h3 class="page-title"> Data Kecamatan </h3>
                    </div>

                    <div id="myModal" class="modal fade" role="dialog">
                        <div class="modal-dialog">
                            <!-- konten modal-->
                            <div class="modal-content">
                                <!-- heading modal -->
                                <div class="modal-header">
                                    <h4 class="modal-title">Form Input Data</h4>
                                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">&times;</button>
                                </div>
                                <!-- body modal -->
                                <div class="modal-body">
                                    <form class="forms-sample" method="POST" action="proses/input/inputkelurahan.php" enctype="multipart/form-data">
                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Nama Kelurahan</label>
                                            <input type="text" name="nama" class="form-control" placeholder="Nama Kelurahan">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Luas Daerah (Km2)</label>
                                            <input type="number" name="luas" class="form-control" placeholder="Luas Daerah">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Alamat Kelurahan</label>
                                            <textarea type="text" id="alm" name="detail" class="form-control" rows="10" placeholder="Alamat Kelurahan"></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Jumlah Laki-Laki</label>
                                            <input type="number" name="lk" class="form-control" rows="10" placeholder="Laki-Laki">
                                        </div>

                                        <div class="form-group">
                                            <label for="exampleInputEmail1">Jumlah Perempuan</label>
                                            <input type="number" name="pr" class="form-control" rows="10" placeholder="Perempuan">
                                        </div>

                                        <button type="submit" id="simpan" name="simpan" class="btn btn-gradient-primary me-2">Simpan</button>
                                    </form>
                                </div>
                                <!-- footer modal -->

                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 grid-margin stretch-card">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-group">
                                    <button type="submit" data-bs-toggle="modal" data-bs-target="#myModal" class="btn btn-primary">Tambah Data</button>
                                </div>

                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Kelurahan</th>
                                            <th>Luas Daerah</th>
                                            <th>Laki-Laki</th>
                                            <th>Perempuan</th>
                                            <th>Alamat</th>
                                            <th>Opsi</th>
                                        </tr>
                                    </thead>
                                    <?php
                                    include "../koneksi.php";

                                    $datakat = mysqli_query($koneksi, "select * from kelurahan");
                                    $no = 1;
                                    while ($dk = mysqli_fetch_array($datakat)) {

                                    ?>
                                        <tbody>
                                            <tr>
                                                <th scope="row"><?php echo $no++; ?></th>
                                                <td><?php echo $dk['nama']; ?></td>
                                                <td><?php echo $dk['luas']; ?></td>
                                                <td><?php echo $dk['pria']; ?></td>
                                                <td><?php echo $dk['wanita']; ?></td>
                                                <td><?php echo $dk['daerah']; ?></td>
                                                <td>
                                                    <a href="editkelurahan.php?id=<?php echo $dk['idkelurahan']; ?>" class="btn bg-gradient-primary"">Edit</a>
                                                    <a href=" proses/hapus/hapuskelurahan.php?id=<?php echo $dk['idkelurahan']; ?>" class="btn bg-gradient-danger"">Hapus </a> 
                                                </td> 
                                            </tr> 
                                            <?php } ?> 
                                        </tbody>   
                                    </table> 
                                </div> 
                            </div> 
                        </div>
                            </div>
                            <footer class=" footer">
                                                        <?php include("footer.php"); ?>
                                                        </footer>
                            </div>
                        </div>

                        <script src=" assets/vendors/js/vendor.bundle.base.js"> </script> <!-- endinject -->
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