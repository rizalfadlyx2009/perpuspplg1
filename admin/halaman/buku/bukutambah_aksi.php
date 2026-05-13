<?php

$root = dirname(__DIR__, 3);
include $root . "/koneksi.php";

$judul     = $_POST['judul'];
$pengarang = $_POST['pengarang'];
$penerbit  = $_POST['penerbit'];

$query = mysqli_query($conn, "
    INSERT INTO tbl_buku
    (judul, pengarang, penerbit)
    VALUES
    ('$judul', '$pengarang', '$penerbit')
");

if ($query) {

    echo "
    <script>
        alert('Data berhasil ditambah');
        window.location='../../index.php?page=buku';
    </script>
    ";

} else {

    echo mysqli_error($conn);

}
?>