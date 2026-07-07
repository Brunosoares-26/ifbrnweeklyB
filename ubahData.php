<?php
    require_once "fungsi.php";

    $id_target = $_GET["id"];
    $sql_cari = "SELECT * FROM mahasiswa WHERE id = $id_target";
    $data_mhs = get_data_mahasiswa($sql_cari)[0];

    if (isset($_POST["btn_update"])){
        if(update_mahasiswa($_POST, $id_target) > 0){
            echo "<script>
                    alert('Sip! Pembaruan data sukses dilakukan.');
                    document.location.href = 'Mahasiswa.php';
                 </script>";
        } else {
            echo "<script>
                    alert('Waduh, pembaruan data gagal.');
                    document.location.href = 'Mahasiswa.php';
                 </script>";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Ubah Data Identitas Mahasiswa</h2>
    <form action="" method="post" enctype="multipart/form-data">
        <table cellpadding="6">
            <tr>
                <td><label for="edit_nama">Nama Lengkap</label></td>
                <td>:</td>
                <td><input type="text" id="edit_nama" name="nama" value="<?= $data_mhs['nama'] ?? ''; ?>" required/></td>
            </tr>
            <tr>
                <td><label for="edit_nim">NIM</label></td>
                <td>:</td>
                <td><input type="number" id="edit_nim" name="nim" value="<?= $data_mhs['nim'] ?? ''; ?>" required/></td>
            </tr>
            <tr>
                <td><label for="edit_jurusan">Program Studi</label></td>
                <td>:</td>
                <td><input type="text" id="edit_jurusan" name="jurusan" value="<?= $data_mhs['jurusan'] ?? ''; ?>" required/></td>
            </tr>
            <tr>
                <td><label for="edit_email">Alamat Email</label></td>
                <td>:</td>
                <td><input type="email" id="edit_email" name="email" value="<?= $data_mhs['email'] ?? ''; ?>"/></td>
            </tr>
            <tr>
                <td><label for="edit_nohp">Kontak / No. HP</label></td>
                <td>:</td>
                <td><input type="number" id="edit_nohp" name="no_hp" value="<?= $data_mhs['no_hp'] ?? ''; ?>"/></td> 
            </tr>
            <tr>
                <td><label for="edit_foto">File Foto</label></td>
                <td>:</td>
                <td><input type="file" id="edit_foto" name="foto"/></td> 
            </tr>
            <tr>
                <td colspan="3" style="padding-top: 15px;">
                    <button type="submit" name="btn_update">Perbarui Data</button>
                    <a href="Mahasiswa.php"><button type="button">Batal</button></a>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>