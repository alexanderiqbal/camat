<?php

include "../../../koneksi.php";

$id = $_GET['id'];

$query_run = mysqli_query($koneksi, "DELETE from kelurahan where idkelurahan='$id'");

if ($query_run) { ?>
    <script language="JavaScript">
        alert('Data Berhasil Di Hapus ');
        document.location = '../../datakelurahan.php';
    </script> <?php
            } else { ?>
    <script language="JavaScript">
        alert('Data Gagal Di Hapus ');
        document.location = '../../datakelurahan.php';
    </script> <?php
            }
