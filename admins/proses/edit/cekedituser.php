<?php

include "../../../koneksi.php";

if (isset($_POST['simpan'])) {

    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $username = $_POST['username'];
    $pasw = $_POST['pasw'];

    $sqlm = mysqli_query($koneksi, "UPDATE pegawai set nama='$nama',username='$username',pasw='$pasw' WHERE idpegawai='$id'");

    if ($sqlm) { ?>
        <script language="JavaScript">
            alert('Data Berhasil Diubah, Silahkan Login Ulang');
            document.location = '../../../login/loginadmin.php';
        </script>
    <?php } else { ?>
        <script language="JavaScript">
            alert('Data Gagal Diubah');
            document.location = '../../setting.php';
        </script>
<?php }
}
?>