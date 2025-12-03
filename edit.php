<?php
include "koneksi.php";
$edit = mysqli_query($koneksi, "SELECT * FROM tamu WHERE id=$_GET[id]");
$data = mysqli_fetch_array($edit);
?>

<h2 class="mb-4">Edit Data Buku Tamu</h2>

    <div class="card shadow">
        <div class="card-body">

            <form method="post" action="">
                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-control" name="nama"
                        value="<?php echo $data['nama']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" name="email"
                        value="<?php echo $data['email']; ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Komentar</label>
                    <textarea class="form-control" name="komentar" rows="4" required><?php echo $data['komentar']; ?></textarea>
                </div>

                <button type="submit" name="Submit" class="btn btn-success">Update</button>
                <button type="reset" class="btn btn-primary">Reset</button>
                <a href="index.php" class="btn btn-danger">Kembali</a>
            </form>

        </div>
    </div>

<?php
if (isset($_POST['Submit'])) {
    $update = mysqli_query($koneksi,
        "UPDATE tamu SET
            nama='$_POST[nama]',
            email='$_POST[email]',
            komentar='$_POST[komentar]'
         WHERE id=$_GET[id]"
    );

    if ($update) {
        header("Location: index.php");
    } else {
        echo "Maaf, data gagal diubah";
    }
}
?>

