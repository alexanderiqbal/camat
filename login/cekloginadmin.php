<?php
session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];
$jab = $_POST['jabatan'];

$login = mysqli_query($koneksi, "SELECT * from pegawai where username = '$username' and pasw = '$password'");

$cek = mysqli_num_rows($login);

// cek apakah username dan password di temukan pada database
if ($cek > 0) {

    $data = mysqli_fetch_assoc($login);

    // cek jika user login sebagai admin
    if ($data['jabatan'] == $jab) {
        $_SESSION['username'] = $username;
        $_SESSION['id'] = $data['idpegawai'];
?>
        <script language="JavaScript">
            alert('Login Sukses, Selamat Datang <?php echo $data['nama']; ?>');
            document.location = '../admins/index.php';
        </script>
    <?php
    } else { ?>
        <script language="JavaScript">
            alert('Username / Password Salah');
            document.location = 'loginadmin.php';
        </script>
    <?php  }
} else { ?>
    <script language="JavaScript">
        alert('Username / Password Belum Terdaftar');
        document.location = 'loginadmin.php';
    </script>
<?php } ?>