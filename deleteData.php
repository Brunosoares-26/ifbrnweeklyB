<?php
    require_once "fungsi.php";

    $id_hapus = $_GET["id"];

    if (delete_mahasiswa($id_hapus) > 0) {
        echo "<script>
                alert('Data mahasiswa telah dihapus dari sistem.');
                window.location.href = 'Mahasiswa.php';
             </script>";
    } else {
        echo "<script>
                alert('Error: Data gagal dihapus.');
                window.location.href = 'Mahasiswa.php';
             </script>";
    }
?>