<?php
include "../koneksi.php";
// $query = "SELECT * FROM tbl_peminjaman";
$query = "SELECT * FROM tbl_peminjaman
        LEFT JOIN tbl_petugas ON tbl_petugas.idpetugas = tbl_peminjaman.idpetugas
        LEFT JOIN tbl_siswa ON tbl_siswa.idsiswa = tbl_peminjaman.idsiswa
        LEFT JOIN tbl_buku ON tbl_buku.idbuku = tbl_peminjaman.idbuku"; 


$data = mysqli_query($conn, $query);

?>

<h3>Daftar Peminjaman </h3>
<h4><a href="index.php?page=pinjamtambah"> Tambah Peminjaman</a></h4>

<table border="1" cellspacing="0" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Siswa</th>
        <th>Petugas</th>
        <th>Buku</th>
        <th>Aksi</th>
    </tr>
<?php
$nomor = 1;
while ($row = mysqli_fetch_assoc($data)) {
    echo "<tr>";
    echo "<td> $nomor </td>";
    echo "<td>" . $row['namasiswa'] . "</td>";
    echo "<td>" . $row['namepetugas'] . " </td>";
    echo "<td>" . $row['judul'] . " </td>";
    echo"<td>";
    echo "<a href='../admin/index.php?page=pinjamubah&idpinjam=".$row['idpinjaman']."'> Edit </a> |";
    echo "<a href='halaman/pinjam/pinjamhapus.php?idpinjam=".$row['idpinjaman']."'> Hapus </a> |";
    echo "</td>";
    echo "</tr>";
    $nomor++;

}
?>
</table>