<h1 class="mt-3">List Buku Tamu</h1>
       <a class="btn btn-primary" href="index.php?page=create" role="button"> Isi data kamu</a>
            <table class="table">
                <thead>
                    <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Email</th>
                    <th scope="col">Komentar</th>
                    <th scope="col">Date created</th>
                    <th scope="col">Aksi</th>
                    </tr>
                </thead>
            <tbody>

        <?php
require 'koneksi.php';
$tampil = $koneksi->query("SELECT * FROM tamu");

$i = 1;

while ($data = mysqli_fetch_array($tampil)) {
        ?>
            <tr>
                <td> <?=$i++?></td>
                <td><?=$data['nama']?></td>
                <td><?=$data['email']?></td>
                <td><?=$data['komentar']?></td>
                <td><?=$data['tanggal']?></td>
                <td>
                    <a href="index.php?id=<?=$data['id']?>&page=edit" class="btn btn-warning btn-sm">Edit</a>
                    <a href="delete.php?id=<?=$data['id']?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
            <?php }?>
            </tbody>
    </table>