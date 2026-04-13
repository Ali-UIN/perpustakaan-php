<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Anggota Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
    <?php
    require_once 'functions_anggota.php';

    $anggota_list = [
        [
            'id' => 'AGT-001',
            'nama' => 'Budi Santoso',
            'email' => 'budi@email.com',
            'telepon' => '081234567890',
            'alamat' => 'Jakarta',
            'tanggal_daftar' => '2024-01-15',
            'status' => 'Aktif',
            'total_pinjaman' => 5,
        ],
        [
            'id' => 'AGT-002',
            'nama' => 'Siti Aminah',
            'email' => 'siti@email.com',
            'telepon' => '082145678901',
            'alamat' => 'Bandung',
            'tanggal_daftar' => '2024-02-10',
            'status' => 'Aktif',
            'total_pinjaman' => 8,
        ],
        [
            'id' => 'AGT-003',
            'nama' => 'Andi Pratama',
            'email' => 'andi@email.com',
            'telepon' => '083256789012',
            'alamat' => 'Surabaya',
            'tanggal_daftar' => '2024-03-03',
            'status' => 'Non-Aktif',
            'total_pinjaman' => 2,
        ],
        [
            'id' => 'AGT-004',
            'nama' => 'Dewi Lestari',
            'email' => 'dewi@email.com',
            'telepon' => '084367890123',
            'alamat' => 'Yogyakarta',
            'tanggal_daftar' => '2024-04-12',
            'status' => 'Aktif',
            'total_pinjaman' => 6,
        ],
        [
            'id' => 'AGT-005',
            'nama' => 'Rizky Maulana',
            'email' => 'rizky@email.com',
            'telepon' => '085478901234',
            'alamat' => 'Medan',
            'tanggal_daftar' => '2024-05-20',
            'status' => 'Non-Aktif',
            'total_pinjaman' => 4,
        ],
    ];

    $query_nama = $_GET['q'] ?? '';
    $status_filter = $_GET['status'] ?? 'Semua';

    $anggota_sorted = sort_anggota_by_nama($anggota_list);
    $anggota_filtered = filter_by_status($anggota_sorted, $status_filter);
    $anggota_tampil = search_anggota_by_nama($anggota_filtered, $query_nama);

    $total_anggota = hitung_total_anggota($anggota_list);
    $total_aktif = hitung_anggota_aktif($anggota_list);
    $total_nonaktif = $total_anggota - $total_aktif;
    $persen_aktif = $total_anggota > 0 ? ($total_aktif / $total_anggota) * 100 : 0;
    $persen_nonaktif = $total_anggota > 0 ? ($total_nonaktif / $total_anggota) * 100 : 0;
    $rata_pinjaman = hitung_rata_rata_pinjaman($anggota_list);
    $anggota_teraktif = cari_anggota_teraktif($anggota_list);

    $list_aktif = filter_by_status($anggota_list, 'Aktif');
    $list_nonaktif = filter_by_status($anggota_list, 'Non-Aktif');
    ?>

    <div class="container mt-5 mb-5">
        <h1 class="mb-4"><i class="bi bi-people"></i> Sistem Anggota Perpustakaan</h1>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-5">
                        <label for="q" class="form-label">Cari Nama Anggota</label>
                        <input type="text" name="q" id="q" class="form-control" value="<?php echo htmlspecialchars($query_nama); ?>" placeholder="Contoh: budi">
                    </div>
                    <div class="col-md-4">
                        <label for="status" class="form-label">Filter Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="Semua" <?php echo $status_filter === 'Semua' ? 'selected' : ''; ?>>Semua</option>
                            <option value="Aktif" <?php echo $status_filter === 'Aktif' ? 'selected' : ''; ?>>Aktif</option>
                            <option value="Non-Aktif" <?php echo $status_filter === 'Non-Aktif' ? 'selected' : ''; ?>>Non-Aktif</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel"></i> Terapkan</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="row mb-4 g-3">
            <div class="col-md-3">
                <div class="card text-bg-primary h-100">
                    <div class="card-body">
                        <h6 class="card-title">Total Anggota</h6>
                        <h3 class="mb-0"><?php echo $total_anggota; ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-success h-100">
                    <div class="card-body">
                        <h6 class="card-title">Anggota Aktif</h6>
                        <h3 class="mb-0"><?php echo $total_aktif; ?> (<?php echo number_format($persen_aktif, 2); ?>%)</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-secondary h-100">
                    <div class="card-body">
                        <h6 class="card-title">Anggota Non-Aktif</h6>
                        <h3 class="mb-0"><?php echo $total_nonaktif; ?> (<?php echo number_format($persen_nonaktif, 2); ?>%)</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-bg-warning h-100">
                    <div class="card-body">
                        <h6 class="card-title">Rata-rata Pinjaman</h6>
                        <h3 class="mb-0"><?php echo number_format($rata_pinjaman, 2); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Daftar Anggota</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>Alamat</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th>Total Pinjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($anggota_tampil) === 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center">Data anggota tidak ditemukan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($anggota_tampil as $anggota): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($anggota['id']); ?></td>
                                        <td><?php echo htmlspecialchars($anggota['nama']); ?></td>
                                        <td>
                                            <?php
                                            $email = $anggota['email'];
                                            if (validasi_email($email)) {
                                                echo htmlspecialchars($email);
                                            } else {
                                                echo '<span class="text-danger">Email tidak valid</span>';
                                            }
                                            ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($anggota['telepon']); ?></td>
                                        <td><?php echo htmlspecialchars($anggota['alamat']); ?></td>
                                        <td><?php echo htmlspecialchars(format_tanggal_indo($anggota['tanggal_daftar'])); ?></td>
                                        <td>
                                            <span class="badge <?php echo $anggota['status'] === 'Aktif' ? 'text-bg-success' : 'text-bg-secondary'; ?>">
                                                <?php echo htmlspecialchars($anggota['status']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo (int) $anggota['total_pinjaman']; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Anggota Teraktif</h5>
            </div>
            <div class="card-body">
                <?php if ($anggota_teraktif !== null): ?>
                    <p class="mb-1"><strong><?php echo htmlspecialchars($anggota_teraktif['nama']); ?></strong> (<?php echo htmlspecialchars($anggota_teraktif['id']); ?>)</p>
                    <p class="mb-0">Total pinjaman: <?php echo (int) $anggota_teraktif['total_pinjaman']; ?> buku</p>
                <?php else: ?>
                    <p class="mb-0">Belum ada data anggota.</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-info text-dark">
                        <h5 class="mb-0">Daftar Anggota Aktif</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php foreach ($list_aktif as $anggota): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><?php echo htmlspecialchars($anggota['nama']); ?></span>
                                    <span class="badge text-bg-success"><?php echo htmlspecialchars($anggota['id']); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Daftar Anggota Non-Aktif</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group">
                            <?php foreach ($list_nonaktif as $anggota): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><?php echo htmlspecialchars($anggota['nama']); ?></span>
                                    <span class="badge text-bg-secondary"><?php echo htmlspecialchars($anggota['id']); ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
