<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f4f4f4;
        }
        .card{
            background-color: white;
            padding: 25px;
            border-radius: 8px;
            margin: 15px 0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        h1{color: #2c3e50; border-bottom: 3px solid #27ae60; padding-bottom: 10px;}
        .info  { background: #e8f5e9; border-left: 4px solid #27ae60; padding: 12px; margin: 10px 0; }
        .server { background: #fff3cd; border-left: 4px solid #ffc107; padding: 12px; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Sistem Manajemen Perpustakaan</h1>

        <div class="info">
            <h3>Selamat Datang</h3>
            <p><strong>Dibuat oleh: </strong> <?php echo "Muhammad Irfan Ali"; ?></p>
            <p><strong>Tanggal: </strong> <?php echo date("d F Y"); ?></p>
            <p><strong>Waktu server:</strong> <?php echo date("H:i:s"); ?></p>
        </div>

        <div class="server">
            <h3>Informasi Server</h3>
            <p><strong>PHP Version:</strong> <?php echo phpversion(); ?></p>
            <p><strong>Server Software: </strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
            <p><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT']; ?></p>
        </div>
        
        <?php
        // Data statis - Belum dari database
        $nama_perpus = "Perpustakaan Universitas XYZ";
        $alamat_perpus = "Jl. Perpustakaan No. 123, Kota XYZ";
        $telepon_perpus = "021-12345678";
        $jam_buka = "08.00 - 17.00 WIB";
        $jam_tutup = "17.00 WIB";
        $total_buku = 1250;
        $total_anggota = 450;
        $buku_dipinjam = 178;
        $buku_tersedia = $total_buku - $buku_dipinjam;
        $persen_pinjam = round(($buku_dipinjam / $total_buku)*100,1);
        $persen_tersedia = round(($buku_tersedia / $total_buku)*100,1);
        ?>
       

        <div class="info">
            <h3>Informasi Perpustakaan</h3>
            <p><strong>Alamat perpustakaan: </strong><?php echo $alamat_perpus; ?></p>
            <p><strong>Telepon: </strong><?php echo $telepon_perpus; ?></p>
            <p><strong>Jam Buka: </strong><?php echo $jam_buka; ?></p>
            <p><strong>Jam Tutup: </strong><?php echo $jam_tutup; ?></p>
            <p><strong>Hari libur: </strong><?php echo "Sabtu - Minggu";?></p>
        </div>

        <div class="info">
            <h3>Statistik <?php echo $nama_perpus; ?></h3>
            <p><strong>Total Buku: </strong> <?php echo $total_buku; ?></p>
            <p><strong>Total Anggota: </strong><?php echo $total_anggota;?></p>
            <p><strong>Sedang Dipinjam: </strong><?php echo $buku_dipinjam;?> buku (<?php echo $persen_pinjam;?>%)</p>
            <p><strong>Tersedia: </strong><?php echo number_format($buku_tersedia)?> buku (<?php echo $persen_tersedia;?>%)</p>
        </div>
    </div>
</body>
</html>

