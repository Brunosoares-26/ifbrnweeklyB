<?php

    $db_connect = mysqli_connect("localhost", "root", "", "ifbrnweeklyB");

    function get_data_mahasiswa($query_sql)
    {
        global $db_connect;
        $eksekusi = mysqli_query($db_connect, $query_sql);

        $hasil_array = [];
        while($baris = mysqli_fetch_assoc($eksekusi)) {
            $hasil_array[] = $baris;
        }
        return $hasil_array;
    }

    function insert_mahasiswa($post_data, $file_data) {
        global $db_connect;
        $nm = htmlspecialchars($post_data["nama"]);
        $no_induk = htmlspecialchars($post_data["nim"]);
        $prodi = htmlspecialchars($post_data["jurusan"]);
        $surel = htmlspecialchars($post_data["email"]);
        $hp = htmlspecialchars($post_data["no_hp"]);

        $nama_file = $file_data["name"];
        $tmp_file = $file_data["tmp_name"];
        $waktu = date('Ymd_His');

        $foto_unik = $waktu . "_" . $nama_file;
        $lokasi_simpan = "Images/" . $foto_unik;

        if (move_uploaded_file($tmp_file, $lokasi_simpan)) {
            $sql_insert = "INSERT INTO mahasiswa (nama, nim, jurusan, email, no_hp, foto) 
                           VALUES ('$nm', '$no_induk', '$prodi', '$surel', '$hp', '$foto_unik')";
            mysqli_query($db_connect, $sql_insert);
            return mysqli_affected_rows($db_connect);
        }
        return 0;
    }

    function delete_mahasiswa($id_mhs) {
        global $db_connect;
        $sql_hapus = "DELETE FROM mahasiswa WHERE id = $id_mhs";
        mysqli_query($db_connect, $sql_hapus);
        return mysqli_affected_rows($db_connect);
    }
    
    function update_mahasiswa($post_data, $id_mhs) {
        global $db_connect;
        $nm = htmlspecialchars($post_data["nama"]);
        $no_induk = htmlspecialchars($post_data["nim"]);
        $prodi = htmlspecialchars($post_data["jurusan"]);
        $surel = htmlspecialchars($post_data["email"]);
        $hp = htmlspecialchars($post_data["no_hp"]);
        $foto_mhs = $post_data["foto"];

        $sql_update = "UPDATE mahasiswa SET
                       nama = '$nm', 
                       nim = '$no_induk',
                       jurusan = '$prodi', 
                       email = '$surel',
                       no_hp = '$hp', 
                       foto = '$foto_mhs'
                       WHERE id = $id_mhs";

        mysqli_query($db_connect, $sql_update);
        return mysqli_affected_rows($db_connect);
    }
?>