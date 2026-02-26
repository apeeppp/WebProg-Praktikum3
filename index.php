<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kantin Dewa Koding</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar { margin-bottom: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .table thead { background-color: #6610f2; color: white; }
        .btn-custom { transition: transform 0.2s; }
        .btn-custom:hover { transform: scale(1.05); }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand mb-0 h1">Manajemen Barang Kantin</span>
    </div>
</nav>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-dark">Daftar Stok Barang</h2>
        <a href="tambah.php" class="btn btn-success btn-custom shadow-sm">+ Tambah Barang Baru</a>
    </div>

    <div class="card p-4">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Jumlah</th>
                    <th>Harga Satuan</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM barang");
                while($d = mysqli_fetch_array($data)){
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td class="fw-bold"><?php echo $d['nama_barang']; ?></td>
                        <td class="text-center">
                            <span class="badge <?php echo $d['jumlah'] < 5 ? 'bg-danger' : 'bg-info'; ?>">
                                <?php echo $d['jumlah']; ?>
                            </span>
                        </td>
                        <td>Rp <?php echo number_format($d['harga'], 0, ',', '.'); ?></td>
                        <td class="text-center">
                            <a href="edit.php?id=<?php echo $d['id']; ?>" class="btn btn-warning btn-sm btn-custom">Edit</a>
                            <a href="hapus.php?id=<?php echo $d['id']; ?>" 
                               class="btn btn-danger btn-sm btn-custom" 
                               onclick="return confirm('Yakin mau hapus barang ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php 
                }
                ?>
            </tbody>
        </table>
    </div>
</div>