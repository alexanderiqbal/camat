<?php

include "../../../koneksi.php";

if (isset($_POST['simpan'])) {

    $id = $_POST['id1'];
    $nama = $_POST['nama'];
    $luas = $_POST['luas'];
    $detail = mysqli_real_escape_string($koneksi, $_POST['detail']);
    $lk = $_POST['lk'];
    $pr = $_POST['pr'];

    $sqlm = mysqli_query($koneksi, "UPDATE kelurahan set nama='$nama',luas='$luas', daerah='$detail', pria='$lk', wanita='$pr' WHERE idkelurahan='$id'");

    if ($sqlm) { ?>
        <script language="JavaScript">
            alert('Data Berhasil Diubah');
            document.location = '../../datakelurahan.php';
        </script>
    <?php } else { ?>
        <script language="JavaScript">
            alert('Data Gagal Diubah');
            document.location = '../../datakelurahan.php';
        </script>
<?php }
}
?>