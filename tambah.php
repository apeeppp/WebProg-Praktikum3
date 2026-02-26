<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Barang - Kantin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .card { border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4">
                <h3 class="mb-4 text-primary text-center">Tambah Barang Baru</h3>
                <form method="post">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" placeholder="Contoh: Kopi Hitam" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Jumlah Stok</label>
                        <input type="number" name="jumlah" class="form-control" placeholder="0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga Satuan (Rp)</label>
                        <input type="number" name="harga" class="form-control" placeholder="5000" required>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" name="submit" class="btn btn-success shadow">Simpan Data</button>
                        <a href="index.php" class="btn btn-light border">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
if(isset($_POST['submit'])){
    $nama = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $harga = $_POST['harga'];
    mysqli_query($conn, "INSERT INTO barang (nama_barang, jumlah, harga) VALUES('$nama','$jumlah','$harga')");
    echo "<script>alert('Data berhasil ditambahkan!'); window.location='index.php';</script>";
}
?>
</body>
</html>