<?php
include "../koneksi.php";

$data = mysqli_query($conn, "SELECT * FROM tbl_buku");
?>

<h3>Data Buku</h3>

<a href="index.php?page=bukutambah">Tambah Buku</a>

<table border="1">
<tr>
    <th>No</th>
    <th>ID</th>
    <th>Judul</th>
    <th>Pengarang</th>
    <th>Aksi</th>
</tr>

<?php $no=1; while($row=mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $row['idbuku']; ?></td>
    <td><?= $row['judul']; ?></td>
    <td><?= $row['pengarang']; ?></td>
    <td>
        <a href="index.php?page=bukuhapus&id=<?= $row['idbuku']; ?>">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>