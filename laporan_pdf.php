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
$dataMasuk = mysqli_query($conn,"
    SELECT stock.namabarang, masuk.qty, masuk.keterangan
    FROM masuk
    JOIN stock ON masuk.idbarang = stock.idbarang
");

// detail keluar
$dataKeluar = mysqli_query($conn,"
    SELECT stock.namabarang, keluar.qty, keluar.penerima
    FROM keluar
    JOIN stock ON keluar.idbarang = stock.idbarang
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Persediaan Barang</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h2,h3{
            text-align: center;
            margin: 5px 0;
        }
        .info{
            margin: 20px 0;
        }
        table{
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        table, th, td{
            border: 1px solid #000;
        }
        th, td{
            padding: 6px;
            text-align: center;
        }
        .summary{
            margin-bottom: 20px;
        }
        .summary td{
            text-align: left;
            border: none;
        }
        .ttd{
            width: 100%;
            margin-top: 40px;
            text-align: right;
        }
    </style>
</head>

<body onload="window.print()">

    <h2>LAPORAN PERSEDIAAN BARANG</h2>
    <h3>PT HONDA</h3>

    <div class="info">
        Tanggal Cetak : <?= date('d-m-Y'); ?>
    </div>

    <!-- RINGKASAN -->
    <table class="summary">
        <tr>
            <td>Total Barang Masuk</td>
            <td>: <?= $totalMasuk ?></td>
        </tr>
        <tr>
            <td>Total Barang Keluar</td>
            <td>: <?= $totalKeluar ?></td>
        </tr>
    </table>

    <!-- BARANG MASUK -->
    <h3>Data Barang Masuk</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>
        <?php $no=1; while($m = mysqli_fetch_array($dataMasuk)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $m['namabarang'] ?></td>
            <td><?= $m['qty'] ?></td>
            <td><?= $m['keterangan'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <!-- BARANG KELUAR -->
    <h3>Data Barang Keluar</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Penerima</th>
        </tr>
        <?php $no=1; while($k = mysqli_fetch_array($dataKeluar)) { ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $k['namabarang'] ?></td>
            <td><?= $k['qty'] ?></td>
            <td><?= $k['penerima'] ?></td>
        </tr>
        <?php } ?>
    </table>

    <!-- TANDA TANGAN -->
    <div class="ttd">
        <p>
            Mengetahui,<br><br><br>
            ____________________<br>
            Admin Gudang
        </p>
    </div>

</body>
</html>
