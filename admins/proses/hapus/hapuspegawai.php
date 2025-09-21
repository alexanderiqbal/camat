<?php

include "../../../koneksi.php";

$id = $_GET['id'];

$query_run = mysqli_query($koneksi, "DELETE from pegawai where id='$id'");

if ($query_run) { ?>
    <script language="JavaScript">
        alert('Pegawai Berhasil Di Hapus ');
        document.location = '../../pegawai.php';
    </script> <?php
            } else { ?>
    <script language="JavaScript">
        alert('Pegawai Gagal Di Hapus ');
        document.location = '../../pegawai.php';
    </script> <?php
            }
