<html>
<head>
    <title>Guest Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
</head>
<body>
    <form method="POST" action="proses.php">
        <div class="container">
            <h3 class="mt-3">Buku Tamu</h3>
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" id="nama">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email">
            </div>
            <div class="mb-3">
                <label class="form-label">Komentar</label>
                <textarea class="form-control" id="komentar" name="komentar"></textarea>
                <td>&nbsp;</td>
            </div>
            <button type="submit" class="btn btn-primary" value="reset" name="reset">Submit</button>
        </div>
    </form>
</body>
</html>
