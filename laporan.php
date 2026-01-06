<?php
require 'function.php';
require 'cek.php';

// total masuk
$qMasuk = mysqli_query($conn,"SELECT SUM(qty) AS total FROM masuk");
$dMasuk = mysqli_fetch_assoc($qMasuk);

// total keluar
$qKeluar = mysqli_query($conn,"SELECT SUM(qty) AS total FROM keluar");
$dKeluar = mysqli_fetch_assoc($qKeluar);

$totalMasuk  = $dMasuk['total'] ?? 0;
$totalKeluar = $dKeluar['total'] ?? 0;

// detail masuk
$dataMasukDetail = mysqli_query($conn,"
    SELECT stock.namabarang, masuk.qty, masuk.keterangan
    FROM masuk
    JOIN stock ON masuk.idbarang = stock.idbarang
");

// detail keluar
$dataKeluarDetail = mysqli_query($conn,"
    SELECT stock.namabarang, keluar.qty, keluar.penerima
    FROM keluar
    JOIN stock ON keluar.idbarang = stock.idbarang
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Barang</title>
    <link href="css/styles.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="sb-nav-fixed">

<!-- TOP NAV -->
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="index.php">Honda</a>
</nav>

<div id="layoutSidenav">

    <!-- SIDEBAR -->
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <a class="nav-link" href="index.php">Stock Barang</a>
                    <a class="nav-link" href="masuk.php">Barang Masuk</a>
                    <a class="nav-link" href="keluar.php">Barang Keluar</a>
                    <a class="nav-link active" href="laporan.php">Laporan</a>
                    <a class="nav-link" href="logout.php">Logout</a>
                </div>
            </div>
        </nav>
    </div>

    <!-- CONTENT -->
    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4 mt-4">

                <h2 class="mb-4">📊 Laporan Persediaan Barang</h2>

                <!-- SUMMARY -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card shadow-sm border-start border-primary border-4">
                            <div class="card-body">
                                <h6 class="text-muted">Total Barang Masuk</h6>
                                <h2 class="text-primary"><?= $totalMasuk ?></h2>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card shadow-sm border-start border-danger border-4">
                            <div class="card-body">
                                <h6 class="text-muted">Total Barang Keluar</h6>
                                <h2 class="text-danger"><?= $totalKeluar ?></h2>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- GRAFIK -->
                <div class="card shadow mb-4">
                    <div class="card-header fw-bold">
                        Grafik Barang Masuk & Keluar
                    </div>
                    <div class="card-body">
                        <canvas id="grafikBarang" height="90"></canvas>
                    </div>
                </div>

                <!-- TABEL MASUK -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        Detail Barang Masuk
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Qty</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no=1; while($m=mysqli_fetch_array($dataMasukDetail)){ ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $m['namabarang'] ?></td>
                                    <td><?= $m['qty'] ?></td>
                                    <td><?= $m['keterangan'] ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- TABEL KELUAR -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-danger text-white">
                        Detail Barang Keluar
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Barang</th>
                                    <th>Qty</th>
                                    <th>Penerima</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no=1; while($k=mysqli_fetch_array($dataKeluarDetail)){ ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $k['namabarang'] ?></td>
                                    <td><?= $k['qty'] ?></td>
                                    <td><?= $k['penerima'] ?></td>
                                </tr>
                            <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <a href="laporan_pdf.php" class="btn btn-danger mb-5">
                    Cetak PDF
                </a>

            </div>
        </main>
    </div>
</div>

<script>
new Chart(document.getElementById('grafikBarang'), {
    type: 'bar',
    data: {
        labels: ['Barang Masuk', 'Barang Keluar'],
        datasets: [{
            data: [<?= $totalMasuk ?>, <?= $totalKeluar ?>],
            backgroundColor: ['#0d6efd', '#dc3545'],
            borderRadius: 6
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

</body>
</html>
