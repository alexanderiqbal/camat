<?php
include "../../../koneksi.php";

if (isset($_POST["simpan"])) {

    $nama = $_POST['nama'];
    $jabatan = $_POST['jabatan'];
    $username = $_POST['username'];
    $pasw = $_POST['pasw'];

    $sqlm = mysqli_query($koneksi, "INSERT into pegawai values ('','$nama','$jabatan','$username','$pasw')");
    if ($sqlm) { ?><script language="JavaScript">
            alert('Pegawai Berhasil Di Tambah');
            document.location = '../../pegawai.php';
        </script> <?php
                } else { ?>
        <script language="JavaScript">
            alert('Pegawai Gagal Di Tambah ');
            document.location = '../../pegawai.php';
        </script> <?php
                }
            }
