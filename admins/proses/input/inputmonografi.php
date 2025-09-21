<?php
include "../../../koneksi.php";

if (isset($_POST["simpan"])) {

    $ket = $_POST['ket'];
    $details = mysqli_real_escape_string($koneksi, $_POST['detail']);
    $jenis = $_POST['jenis'];

    $sqlm = mysqli_query($koneksi, "INSERT into monografi values ('','$ket','$details','$jenis')");
    if ($sqlm) { ?><script language="JavaScript">
            alert('Data Berhasil Di Tambah');
            document.location = '../../index.php';
        </script> <?php
                } else { ?>
        <script language="JavaScript">
            alert('Data Gagal Di Tambah ');
            document.location = '../../index.php';
        </script> <?php
                }
            }
