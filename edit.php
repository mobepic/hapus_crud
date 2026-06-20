<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM warga WHERE id='$id'");
$data = mysqli_fetch_array($query);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $status = $_POST['status'];

    $update = mysqli_query($koneksi, "UPDATE warga SET nama='$nama', alamat='$alamat', status='$status' WHERE id='$id'");
    if ($update) {
        header("Location: index.php");
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm">
            <div class="card-body">
                <h2 class="card-title mb-4">Edit Data</h2>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" class="form-control"
                            value="<?= htmlspecialchars($data['nama']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="3"
                            required><?= htmlspecialchars($data['alamat']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Status (Jenis Kelamin)</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="pria" value="Pria"
                                <?= ($data['status'] == 'Pria') ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="pria">Pria</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="status" id="wanita" value="Wanita"
                                <?= ($data['status'] == 'Wanita') ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="wanita">Wanita</label>
                        </div>
                    </div>
                    <button type="submit" name="update" class="btn btn-warning">Update</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>

</html>