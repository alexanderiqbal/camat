<!-- partial:partials/_sidebar.html -->
<?php
include("../koneksi.php");
$id = $_SESSION['id'];
$login = mysqli_query($koneksi, "SELECT * from pegawai where idpegawai='$id' ");

while ($dk = mysqli_fetch_array($login)) {
?>

    <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
            <li class="nav-item nav-profile">
                <a href="index.php" class="nav-link">

                    <div class="nav-profile-text d-flex flex-column">
                        <span class="font-weight-bold mb-2"><?php echo $dk['nama'];  ?></span>
                    </div>
                </a>
            </li>
        <?php } ?>
        <li class="nav-item">
            <a class="nav-link" href="index.php">
                <span class="menu-title"> Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="datatransaksi.php" aria-expanded="false" aria-controls="ui-basic">
                <span class="menu-title">Data Pesanan</span>
                <i class="menu-icon mdi mdi-format-list-bulleted"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                <span class="menu-title">Monografi</span>
                <i class="menu-arrow"></i>
                <i class="menu-icon mdi mdi-table-large"></i>
            </a>
            <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="datakecamatan.php">Data Kecamatan</a></li>
                    <li class="nav-item"> <a class="nav-link" href="datakelurahan.php">Data Kelurahan</a></li>
                    <li class="nav-item"> <a class="nav-link" href="datalahan.php">Data Penggunaan Lahan</a></li>
                    <li class="nav-item"> <a class="nav-link" href="datawilayah.php">Data Potensi Wilayah</a></li>
                    <li class="nav-item"> <a class="nav-link" href="dataibadah.php">Data Prasarana Ibadah</a></li>
                    <li class="nav-item"> <a class="nav-link" href="datapendidikan.php">Data Prasarana Pendidikan</a></li>
                    <li class="nav-item"> <a class="nav-link" href="datapariwisata.php">Data Sarana Pariwisata</a></li>
                    <li class="nav-item"> <a class="nav-link" href="datakesehatan.php">Data Sarana Kesehatan</a></li>
                    <li class="nav-item"> <a class="nav-link" href="datapasar.php">Data Pasar</a></li>
                    <li class="nav-item"> <a class="nav-link" href="datasungai.php">Data Sungai</a></li>
                </ul>
            </div>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#dt" aria-expanded="false" aria-controls="ui-basic">
                <span class="menu-title ">Berita & Informasi</span>
                <i class="menu-arrow"></i>
                <i class="menu-icon bi bi-box-arrow-in-down"></i>
            </a>
            <div class="collapse" id="dt">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link" href="inputberita.php">Input Berita</a></li>
                    <li class="nav-item"> <a class="nav-link" href="listberita.php">List Berita</a></li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="setting.php">
                <span class="menu-title">Setting</span>
                <i class=" menu-icon bi bi-gear-fill"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="logout.php">
                <span class="menu-title">Logout</span>
                <i class="menu-icon bi bi-box-arrow-right"></i>
            </a>
        </li>
        </ul>
    </nav>