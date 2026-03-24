<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perhitungan Diskon - Tugas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-4">Sistem Perhitungan Diskon Bertingkat</h1>
        
        <?php
        // TODO: Isi data pembeli dan buku di sini
        $nama_pembeli = "Budi Santoso";
        $judul_buku = "Laravel Advanced";
        $harga_satuan = 150000;
        $jumlah_beli = 4;
        $is_member = true; // true atau false
        
        // TODO: Hitung subtotal
        $subtotal = $harga_satuan * $jumlah_beli; // Lengkapi perhitungan
        
        // TODO: Tentukan persentase diskon berdasarkan jumlah
        // Gunakan if-else atau switch
        if ($jumlah_beli > 10) {
            $presentase_diskon = 20;
        } elseif ($jumlah_beli > 5) {
            $presentase_diskon = 15;
        } elseif ($jumlah_beli >= 3) {
            $presentase_diskon = 10;
        } else {
            $presentase_diskon = 0;
        }
        // TODO: Hitung diskon
        // Lengkapi perhitungan
        $diskon = ($subtotal * $presentase_diskon) / 100;

        // TODO: Total setelah diskon pertama
        $total_setelah_diskon1 = $subtotal - $diskon; // Lengkapi
        
        // TODO: Hitung diskon member jika member
        $presentase_diskon_member = 0;
        $diskon_member = 0;
        if ($is_member) {
            $presentase_diskon_member = 5;
            $diskon_member = ($total_setelah_diskon1 * $presentase_diskon_member) / 100;
        }
        
        // TODO: Total setelah semua diskon
        $total_setelah_diskon = $total_setelah_diskon1 - $diskon_member; // Lengkapi
        
        // TODO: Hitung PPN
        $ppn = $total_setelah_diskon * 0.11; // Lengkapi
        
        // TODO: Total akhir
        $total_akhir = $total_setelah_diskon + $ppn; // Lengkapi
        
        // TODO: Total penghematan
        $total_hemat = $subtotal - $total_akhir; // Lengkapi
        ?>
        
        <!-- TODO: Tampilkan hasil perhitungan dengan Bootstrap -->
        <!-- Gunakan card, table, dan badge -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Detail Pembelian</h5>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th width="200">Nama Pembeli</th>
                        <td>
                            : <?php echo $nama_pembeli; ?>
                            <?php if ($is_member): ?>
                                <span class="badge bg-success ms-2">Member</span>
                            <?php else: ?>
                                <span class="badge bg-secondary ms-2">Non Member</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <tr>
                        <th>Judul Buku</th>
                        <td>: <?php echo $judul_buku; ?></td>
                    </tr>
                    <tr>
                        <th>Harga Satuan</th>
                        <td>: Rp <?php echo number_format($harga_satuan, 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th>Jumlah Beli</th>
                        <td>: <?php echo $jumlah_beli; ?> buku</td>
                    </tr>
                    <tr class="table-secondary">
                        <th>Subtotal</th>
                        <td>: Rp <?php echo number_format($subtotal, 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th>Diskon Jumlah</th>
                        <td>
                            : <span class="badge bg-info text-dark"><?php echo $presentase_diskon; ?>%</span>
                            (Rp <?php echo number_format($diskon, 0, ',', '.'); ?>)
                        </td>
                    </tr>
                    <?php if ($is_member): ?>       
                    <tr class="table-secondary">
                        <th>Diskon Member</th>
                        <td>
                            : <span class="badge bg-warning text-dark"><?php echo $presentase_diskon_member; ?>%</span>
                            (Rp <?php echo number_format($diskon_member, 0, ',', '.'); ?>)
                        </td>
                    </tr>
                    <?php endif; ?>
                    <tr class="table-secondary">
                        <th>Total Setelah Diskon</th>
                        <td>: Rp <?php echo number_format($total_setelah_diskon, 0, ',', '.'); ?></td>
                    </tr>
                    <tr>
                        <th>PPN (11%)</th>
                        <td>
                            : <span class="badge bg-primary">11%</span>
                            Rp <?php echo number_format($ppn, 0, ',', '.'); ?>
                        </td>
                    </tr>
                    <tr class="table-success">
                        <th>Total Akhir</th>
                        <td>: Rp <?php echo number_format($total_akhir, 0, ',', '.'); ?></td>
                    </tr>
                    <tr class="table-info">
                        <th>Total Penghematan</th>
                        <td>: Rp <?php echo number_format($total_hemat, 0, ',', '.'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="card mt-4">
            <div class="card-header bg-secondary text-white">
                <h5 class="mb-0">Catatan</h5>
            </div>
            <div class="card-body">
                <p class="mb-0">
                    Sistem diskon ini memberikan potongan harga berdasarkan jumlah pembelian dan status keanggotaan. Semakin banyak buku yang dibeli, semakin besar diskon yang didapatkan. Selain itu, member juga mendapatkan diskon tambahan sebagai bentuk apresiasi.
                </p>
            </div>
        </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>