<?php 
include 'koneksi.php';
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");
$d = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Barang - Kantin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow-sm border-0">
                <h3 class="mb-4 text-warning text-center">Update Data Barang</h3>
                <form method="post">
                    <input type="hidden" name="id" value="<?php echo $d['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" value="<?php echo $d['nama_barang']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Stok</label>
                        <input type="number" name="jumlah" class="form-control" value="<?php echo $d['jumlah']; ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga Satuan (Rp)</label>
                        <input type="number" name="harga" class="form-control" value="<?php echo $d['harga']; ?>" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="update" class="btn btn-primary shadow">Update Barang</button>
                        <a href="index.php" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];
    mysqli_query($conn, "UPDATE barang SET nama_barang='$nama', jumlah='$jumlah', harga='$harga' WHERE id='$id'");
    echo "<script>alert('Data berhasil diperbarui!'); window.location='index.php';</script>";
}
?>
</body>
</html>