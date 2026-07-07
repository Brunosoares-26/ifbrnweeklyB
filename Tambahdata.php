<?php
    require_once 'fungsi.php';
    
    if (isset($_POST["btn_simpan"])) {
        if(insert_mahasiswa($_POST, $_FILES["foto"]) > 0 ) {
            echo "<script>
                    alert('Berhasil! Data mahasiswa baru telah ditambahkan.');
                    window.location.href = 'Mahasiswa.php';
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal! Data mahasiswa tidak dapat ditambahkan.');
                    window.location.href = 'Mahasiswa.php';
                  </script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Mahasiswa Baru</title>
</head>
<body>
    <h2>Form Tambah Data Mahasiswa</h2>

    <form action="" method="post" enctype="multipart/form-data">
        <table cellpadding="6">
            <tr>
                <td><label for="input_nama">Nama Lengkap</label></td>
                <td>:</td>
                <td><input type="text" id="input_nama" name="nama" required autocomplete="off"></td>
            </tr>
            <tr>
                <td><label for="input_nim">NIM</label></td>
                <td>:</td>
                <td><input type="number" id="input_nim" name="nim" required></td>
            </tr>
            <tr>
                <td><label for="input_jurusan">Program Studi</label></td>
                <td>:</td>
                <td><input type="text" id="input_jurusan" name="jurusan" required></td>
            </tr>
            <tr>
                <td><label for="input_email">Alamat Email</label></td>
                <td>:</td>
                <td><input type="email" id="input_email" name="email"></td>
            </tr>
            <tr>
                <td><label for="input_nohp">Kontak / No. HP</label></td>
                <td>:</td>
                <td><input type="number" id="input_nohp" name="no_hp"></td>
            </tr>
            <tr>
                <td><label for="input_foto">Unggah Foto</label></td>
                <td>:</td>
                <td><input type="file" id="input_foto" name="foto" accept="Images/*"></td>
            </tr>
            <tr>
                <td colspan="3" style="padding-top: 15px;">
                    <button type="submit" name="btn_simpan">Simpan Data</button>
                    <a href="Mahasiswa.php"><button type="button">Kembali</button></a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>