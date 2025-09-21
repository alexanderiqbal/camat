<?php
include("../../koneksi.php");

if (isset($_POST['simpan'])) {

    $nmfoto1 = $_FILES["berkas"]["name"];
    $x = explode('.', $nmfoto1);
    $ekstensi = strtolower(end($x));
    $ukuran = $_FILES['berkas']['size'];
    $lokfoto1 = $_FILES["berkas"]["tmp_name"];

    $iduser = $_POST['iduser'];
    $tgl = $_POST['tgl'];
    $jenis = $_POST['jenis'];
    $status = "Proses";
    $ket = "Proses";

    move_uploaded_file($lokfoto1, "../../berkas/$nmfoto1");
    $sqlm = mysqli_query($koneksi, "INSERT into berkas values ('','$iduser','$tgl','$jenis','$nmfoto1','$status','$ket')");
    if ($sqlm) { ?>
        <script>
            alert('Berkas Berhasil Di Apply, Silahkan Tunggu Beberapa Hari Untuk Proses Verifikasi');
            document.location = '../history.php';
        </script> ?>
    <?php } else { ?>
        <script>
            alert('Berkas Gagal Di Apply, Coba Upload Ulang');
            document.location = '../history.php';
        </script> ?>
<?php }
}
