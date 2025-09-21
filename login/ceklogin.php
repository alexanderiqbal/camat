<?php
session_start();
include '../koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$login = mysqli_query($koneksi, "SELECT * from user where username = '$username' and pasw = '$password'");

$cek = mysqli_num_rows($login);

// cek apakah username dan password di temukan pada database
if ($cek > 0) {

    $data = mysqli_fetch_assoc($login);

    // cek jika user login sebagai admin
    if ($data['username'] == $username) {
        $_SESSION['username'] = $username;
        $_SESSION['id'] = $data['id'];
        $_SESSION['email'] = $data['email'];

?>
        <script language="JavaScript">
            alert('Selamat Datang Di Website Kantor Camat Koto Tangah');
            document.location = '../user/index.php';
        </script>
    <?php
    } else { ?>
        <script language="JavaScript">
            alert('Username / Password Salah');
            document.location = 'login.php';
        </script>
    <?php  }
} else { ?>
    <script language="JavaScript">
        alert('Username / Password Belum Terdaftar');
        document.location = 'login.php';
    </script>
<?php } ?>