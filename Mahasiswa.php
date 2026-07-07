<?php
    require_once "fungsi.php";

    $sql_tampil = "SELECT * FROM mahasiswa";
    $daftar_mhs = get_data_mahasiswa($sql_tampil);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Data Mahasiswa</title>
    
</head>
<body>
    <h1>SISTEM INFORMATIKA 2026</h1>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <td><a href="index.php">Beranda</a></td>
            <td><a href="profile.php">Profil</a></td>
            <td><a href="contact.php">Kontak</a></td>
            <td><a href="Mahasiswa.php">Daftar Mahasiswa</a></td>
        </tr>
    </table>
    
    <br><hr><br>
    
    <h2>Daftar Data Mahasiswa</h2>
    <a href="Tambahdata.php">
        <button style="margin-bottom: 10px;">+ Tambah Mahasiswa Baru</button>
    </a>
    
    <table border="1" cellpadding="8" cellspacing="0">
        <tr style="background-color: #f2f2f2;">
            <th>No.</th>
            <th>Nama Lengkap</th>
            <th>NIM</th>
            <th>Program Studi</th>
            <th>Alamat Email</th>
            <th>Kontak (HP)</th>
            <th>Pas Foto</th>
            <th>Opsi</th>
        </tr>
        
        <?php
            $nomor = 1; 
            foreach($daftar_mhs as $baris) : 
        ?>
        <tr>
            <td align="center"><?= $nomor; ?></td>
            <td><?= $baris["nama"]; ?></td>
            <td><?= $baris["nim"]; ?></td>
            <td><?= $baris["jurusan"]; ?></td>
            <td><?= $baris["email"]; ?></td>
            <td><?= $baris["no_hp"]; ?></td>
            <td align="center">
                <img src="Images/<?= $baris["foto"]; ?>" alt="Foto <?= $baris["nama"]; ?>" width="65">
            </td>
            <td align="center" >
                <a href="ubahData.php?id=<?= $baris['id']; ?>"><button>Ubah</button></a> | 
                <a href="deleteData.php?id=<?= $baris['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><button>Hapus</button></a>
            </td>
        </tr>
        <?php
            $nomor++;
            endforeach;
        ?>
    </table>
</body>
</html>