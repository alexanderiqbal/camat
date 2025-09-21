<?php

include "../../../koneksi.php";

if (isset($_POST['simpan'])) {

    $id = $_POST['id1'];
    $ket = $_POST['ket'];
    $detail =mysqli_real_escape_string($koneksi,$_POST['detail']) ;

    $sqlm = mysqli_query($koneksi, "UPDATE monografi set ket='$ket',detail='$detail' WHERE id_monografi='$id'");

    if ($sqlm) { ?>
        <script language="JavaScript">
            alert('Data Berhasil Diubah');
            document.location = '../../index.php';
        </script>
    <?php } else { ?>
        <script language="JavaScript">
            alert('Data Gagal Diubah');
            document.location = '../../index.php';
        </script>
<?php }
}
?>