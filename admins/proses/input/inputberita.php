<?php
include("../../../koneksi.php");

if (isset($_POST['simpan'])) {
    $ekstensi_diperbolehkan    = array('png', 'jpg', 'JPEG');
    $nmfoto1 = $_FILES["foto1"]["name"];
    $x = explode('.', $nmfoto1);
    $ekstensi = strtolower(end($x));
    $ukuran = $_FILES['foto1']['size'];
    $lokfoto1 = $_FILES["foto1"]["tmp_name"];

    $judul = $_POST['judul'];
    $tgl = $_POST['tgl'];
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $jenis = $_POST['jenis'];

    if (in_array($ekstensi, $ekstensi_diperbolehkan) == true) {
        if ($ukuran < 1044070) {
            move_uploaded_file($lokfoto1, "../../../foto/berita/$nmfoto1");
            $sqlm = mysqli_query($koneksi, "INSERT into berita values ('','$tgl','$judul','$isi','$nmfoto1','$jenis')");
            if ($sqlm) { ?>
                <script language="JavaScript">
                    alert('Data Berhasil Di Tambah');
                    document.location = '../../inputberita.php';
                </script>
            <?php } else { ?><script language="JavaScript">
                    alert('Data Gagal Di Tambah');
                    document.location = '../../inputberita.php';
                </script> <?php }
                    } else { ?><script language="JavaScript">
                alert('Foto Terlalu Besar');
                document.location = '../../inputberita.php';
            </script> <?php }
                } else { ?><script language="JavaScript">
            alert('Format Foto Salah');
            document.location = '../../inputberita.php';
        </script> <?php }
            }
