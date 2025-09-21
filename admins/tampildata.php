<?php
include("../koneksi.php");
$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM berkas WHERE idberkas='$id'");
while ($ep = mysqli_fetch_array($data)) {

    $berkas = $ep['file'];
    $filename = "../berkas/$berkas";

    header("Content-type: application/pdf");

    header("Content-Length: " . filesize($filename));

    readfile($filename);
}
