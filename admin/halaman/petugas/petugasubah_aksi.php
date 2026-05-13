<?php
include "../../../koneksi.php";
if (isset($_POST['tombolubah'])) {
    $idpetugas = $_POST['idpetugas'];
    $namepetugas = $_POST['namepetugas'];
    $username = $_POST['username'];
    $hp = $_POST['hp'];
    $password = $_POST['password'];
    $cpassword = $_POST['cpassword'];

    // Jika password diisi, cek konfirmasi dan update password
    if (!empty($password)) {
        if ($password != $cpassword) {
            echo "<script>alert('Password tidak sesuai !'); window.location.href='../../index.php?page=petugasubah&idpetugas=$idpetugas';</script>";
            exit;
        }
        $sql = "UPDATE tbl_petugas SET namepetugas = '$namepetugas', username = '$username', hp = '$hp', password = '$password' WHERE idpetugas = '$idpetugas'";
    } else {
        $sql = "UPDATE tbl_petugas SET namepetugas = '$namepetugas', username = '$username', hp = '$hp' WHERE idpetugas = '$idpetugas'";
    }

    $query = mysqli_query($conn, $sql);

    if ($query) {
        echo "<script>alert('Data berhasil diubah!'); window.location.href='../../index.php?page=petugas';</script>";
    } else {
        echo "<script>alert('Data gagal diubah!'); window.location.href='../../index.php?page=petugas';</script>";
    }
}

?>