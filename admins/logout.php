<?php

session_start();
$_SESSION['username'] = '';
unset($_SESSION['username']);
session_unset();
session_destroy();

?>
<script language="JavaScript">
    alert('Berhasil Logout');
    document.location = '../login/loginadmin.php';
</script>
<?php