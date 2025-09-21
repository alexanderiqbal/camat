<?php

include "../../koneksi.php";

if (isset($_POST['simpan'])) {

    $id = $_POST['id1'];
    $username = $_POST['nama'];
    $email = $_POST['email1'];
    $pasw = $_POST['paswlama'];
    $nowa = $_POST['nowa'];
    $paswbaru = $_POST['paswbaru'];
    $konpaswbaru = $_POST['konfirmpasw'];

    if (($paswbaru or $konpaswbaru) == NULL) {
        $sqlm = mysqli_query($koneksi, "UPDATE user set email='$email', nowa='$nowa' WHERE id='$id'");
        if ($sqlm) { ?>
            <script language="JavaScript">
                alert('Data Berhasil Diubah');
                document.location = '../setting.php';
            </script>
        <?php } else { ?>
            <script language="JavaScript">
                alert('Data Gagal Diubah');
                document.location = '../setting.php';
            </script>
        <?php }
    } else if ($paswbaru == $konpaswbaru) {
        $sqlm = mysqli_query($koneksi, "UPDATE user set email='$email', pasw='$paswbaru', nowa='$nowa' WHERE id='$id'");
        if ($sqlm) { ?>
            <script language="JavaScript">
                alert('Data Berhasil Diubah');
                document.location = '../setting.php';
            </script>
        <?php } else { ?>
            <script language="JavaScript">
                alert('Data Gagal Diubah');
                document.location = '../setting.php';
            </script>
        <?php }
    } else if ($paswbaru != $konpaswbaru) { ?>
        <script language="JavaScript">
            alert('Konfirmasi Pasword Salah');
            document.location = '../setting.php';
        </script>
<?php
    }
}

?>