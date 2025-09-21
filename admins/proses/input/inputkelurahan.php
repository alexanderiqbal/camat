<?php
include "../../../koneksi.php";

if (isset($_POST["simpan"])) {

    $nama = $_POST['nama'];
    $details = mysqli_real_escape_string($koneksi, $_POST['detail']);
    $luas =  mysqli_real_escape_string($koneksi, $_POST['luas']);
    $pr = $_POST['pr'];
    $lk = $_POST['lk'];

    $sqlm = mysqli_query($koneksi, "INSERT into kelurahan values ('','$nama','$luas','$details','$lk','$pr')");
    if ($sqlm) { ?><script language="JavaScript">
            alert('Data Berhasil Di Tambah');
            document.location = '../../datakelurahan.php';
        </script> <?php
                } else { ?>
        <script language="JavaScript">
            alert('Data Gagal Di Tambah ');
            document.location = '../../datakelurahan.php';
        </script> <?php
                }
            }
