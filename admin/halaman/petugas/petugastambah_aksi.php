<?php

include "../../../koneksi.php";

// CEK TOMBOL
if (isset($_POST['tomboltambah'])) {

    // AMBIL DATA FORM
    $namepetugas   = $_POST['namepetugas '];
    $username = $_POST['username'];
    $hp       = $_POST['hp'];
    $password = $_POST['password'];

    // ENKRIP PASSWORD
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // QUERY TAMBAH DATA
    $query = mysqli_query($conn, "
        INSERT INTO tbl_petugas
        (
            name,
            username,
            hp,
            password_hash
        )
        VALUES
        (
            '$namepetugas',
            '$username',
            '$hp',
            '$password
        )
    ");

    // CEK HASIL
    if ($query) {

        echo "
        <script>
            alert('Data petugas berhasil ditambahkan');
            window.location='../../index.php?page=petugas';
        </script>
        ";

    } else {

        echo "
        <script>
            alert('Data gagal ditambahkan');
            window.history.back();
        </script>
        ";

        echo mysqli_error($conn);
    }

} else {

    echo "Akses ditolak!";

}

?>