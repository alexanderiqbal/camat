<?php
include "../koneksi.php";
if (isset($_POST['simpan'])) {
    $email = $_POST['email'];
    $user = $_POST['username'];
    $pas = $_POST['password'];
    $nowa = $_POST['nowa'];

    $sqlm = mysqli_query($koneksi, "INSERT into user values('','$email','$user','$pas','$nowa')");

    if ($sqlm) { ?>
        <script language="JavaScript">
            alert('Berhasil Terdaftar');
            document.location = 'login.php';
        </script>
    <?php
    } else { ?>
        <script language="JavaScript">
            alert('Gagal Tersimpan');
            document.location = 'daftar.php';
        </script>
<?php
    }
}
