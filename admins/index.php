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
              </span> Selamat Datang di Halaman Dashboard Kantor Camat Koto Tangah
            </h1>
          </div>
          <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
            <div class="row justify-content-center">
              <div class="col-xl-12 col-lg-9 text-center">
                <h1>Peta Wilayah Koto Tangah</h1>
                <img src="../assets/img/peta.jpg" alt="" class="img-fluid">

              </div>
            </div>

            <section id="counts" class="counts section-bg">


              <div class="row justify-content-end">

                <div class="col-lg-3 col-md-5 col-6 d-md-flex align-items-md-stretch">
                  <?php
                  include "../koneksi.php";
                  $datakat = mysqli_query($koneksi, "SELECT * FROM kelurahan");
                  $dk = mysqli_num_rows($datakat);


                  ?>
                  <div class="count-box">
                    <span data-purecounter-start="0" data-purecounter-end="<?php echo $dk; ?>" data-purecounter-duration="2" class="purecounter"></span>
                    <p>Jumlah Kelurahan</p>
                  </div>

                </div>

                <div class="col-lg-3 col-md-5 col-6 d-md-flex align-items-md-stretch">
                  <?php
                  include "../koneksi.php";
                  $datakat1 = mysqli_query($koneksi, "SELECT SUM(wanita+pria) as totalpenduduk FROM kelurahan");
                  $row = mysqli_fetch_assoc($datakat1);
                  $sum = $row['totalpenduduk'];

                  ?>
                  <div class="count-box">
                    <span data-purecounter-start="0" data-purecounter-end="<?php echo $sum; ?>" data-purecounter-duration="2" class="purecounter"></span>
                    <p>Jumlah Penduduk</p>
                  </div>
                </div>

                <div class="col-lg-3 col-md-5 col-6 d-md-flex align-items-md-stretch">

                  <?php
                  include "../koneksi.php";
                  $datakat2 = mysqli_query($koneksi, "SELECT SUM(detail) as totalsekolah FROM monografi Where jenis='Pendidikan'");
                  $dk1 = mysqli_fetch_assoc($datakat2);
                  $sekolah = $dk1['totalsekolah'];
                  ?>
                  <div class="count-box">
                    <span data-purecounter-start="0" data-purecounter-end="<?php echo $sekolah; ?>" data-purecounter-duration="2" class="purecounter"></span>
                    <p>Sarana Pendidikan</p>
                  </div>
                </div>

                <div class="col-lg-3 col-md-5 col-6 d-md-flex align-items-md-stretch">
                  <?php
                  include "../koneksi.php";
                  $datakat3 = mysqli_query($koneksi, "SELECT * FROM monografi Where jenis='Kesehatan'");
                  $dk2 = mysqli_num_rows($datakat3);

                  ?>
                  <div class="count-box">
                    <span data-purecounter-start="0" data-purecounter-end="<?php echo $dk2; ?>" data-purecounter-duration="2" class="purecounter"></span>
                    <p>Sarana Kesehatan</p>
                  </div>
                </div>

              </div>
            </section>

            <section id="team" class="team section-bg">
              <div class="container" data-aos="fade-up">
                <div class="section-title">
                  <h3><span>Data Monografi Kecamatan Koto Tangah</span></h3>

                </div>
                <div class="row">

                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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


                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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

                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
                    <div class="member">
                      <p>Penggunaan Lahan Kecamatan Koto Tangah</p>

                      <table class="table table-bordered" style=" border:1px solid black;">
                        <thead style="background-color: turquoise;">
                          <tr>
                            <th scope="col">No</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col">Luas (Ha)</th>
                          </tr>
                        </thead>

                        <tbody>
                          <?php
                          include "../koneksi.php";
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

                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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

                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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

                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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

                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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





                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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



                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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

                  <div class="col-lg-12 col-md-6 d-flex align-items-stretch">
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
                          include "../koneksi.php";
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
  <script src="assets/js/purecounter.js"></script>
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
  <!-- End custom js for this page -->
</body>

</html>