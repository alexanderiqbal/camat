<?php

include "../../../koneksi.php";

if (isset($_POST['simpan'])) {

    $id = $_POST['id1'];
    $jenis = $_POST['jenis'];

    if ($jenis == "Terverifikasi") {
        $ket = "Sukses";
    } else if ($jenis == "Gagal") {
        $ket = $_POST['ket'];
    }

    $sqlm = mysqli_query($koneksi, "UPDATE berkas set status='$jenis',ket='$ket' WHERE idberkas='$id'");

    if ($sqlm) { ?>
        <script language="JavaScript">
            alert('Status Berkas Berhasil Diubah');
            document.location = '../../datatransaksi.php';
        </script>
    <?php } else { ?>
        <script language="JavaScript">
            alert('Status Berkas Gagal Diubah');
            document.location = '../../datatransaksi.php';
        </script>
<?php }
}
?>