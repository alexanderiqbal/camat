<?php

include "../../../koneksi.php";

if (isset($_POST['simpan'])) {

    $ekstensi_diperbolehkan    = array('png', 'jpg', 'JPEG');
    $nmfoto1 = $_FILES["foto1"]["name"];
    $x = explode('.', $nmfoto1);
    $ekstensi = strtolower(end($x));
    $ukuran = $_FILES['foto1']['size'];
    $lokfoto1 = $_FILES["foto1"]["tmp_name"];

    $id = $_POST['id1'];
    $tgl = date('Y-m-d');
    $judul = $_POST['jdl'];
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);
    $jenis = $_POST['jenis'];

    if (in_array($ekstensi, $ekstensi_diperbolehkan) == true) {
        if ($ukuran < 1044070) {
            move_uploaded_file($lokfoto1, "../../../foto/berita/$nmfoto1");
            $sqlm = mysqli_query($koneksi, "UPDATE berita set tgl='$tgl',judul='$judul', isi='$isi',foto='$nmfoto1', jenis='$jenis' WHERE idberita='$id'");

            if ($sqlm) { ?>
                <script language="JavaScript">
                    alert('Data Berhasil Di Edit');
                    document.location = '../../listberita.php';
                </script>
            <?php } else { ?><script language="JavaScript">
                    alert('Data Gagal Di Edit');
                    document.location = '../../listberita.php';
                </script> <?php }
                    } else { ?><script language="JavaScript">
                alert('Foto Terlalu Besar');
                document.location = '../../listberita.php';
            </script> <?php }
                } else { ?><script language="JavaScript">
            alert('Format Foto Salah');
            document.location = '../../listberita.php';
        </script> <?php }
            }
