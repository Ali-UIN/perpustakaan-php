<?php
$anggota_list = [
	[
		"id" => "AGT-001",
		"nama" => "Budi Santoso",
		"email" => "budi@email.com",
		"telepon" => "081234567890",
		"alamat" => "Jakarta",
		"tanggal_daftar" => "2024-01-15",
		"status" => "Aktif",
		"total_pinjaman" => 5,
	],
	[
		"id" => "AGT-002",
		"nama" => "Siti Aminah",
		"email" => "siti@email.com",
		"telepon" => "082145678901",
		"alamat" => "Bandung",
		"tanggal_daftar" => "2024-02-10",
		"status" => "Aktif",
		"total_pinjaman" => 8,
	],
	[
		"id" => "AGT-003",
		"nama" => "Andi Pratama",
		"email" => "andi@email.com",
		"telepon" => "083256789012",
		"alamat" => "Surabaya",
		"tanggal_daftar" => "2024-03-03",
		"status" => "Non-Aktif",
		"total_pinjaman" => 2,
	],
	[
		"id" => "AGT-004",
		"nama" => "Dewi Lestari",
		"email" => "dewi@email.com",
		"telepon" => "084367890123",
		"alamat" => "Yogyakarta",
		"tanggal_daftar" => "2024-04-12",
		"status" => "Aktif",
		"total_pinjaman" => 6,
	],
	[
		"id" => "AGT-005",
		"nama" => "Rizky Maulana",
		"email" => "rizky@email.com",
		"telepon" => "085478901234",
		"alamat" => "Medan",
		"tanggal_daftar" => "2024-05-20",
		"status" => "Non-Aktif",
		"total_pinjaman" => 4,
	],
];

$total_anggota = count($anggota_list);

$anggota_aktif = array_filter($anggota_list, static function ($anggota) {
	return $anggota["status"] === "Aktif";
});

$anggota_nonaktif = array_filter($anggota_list, static function ($anggota) {
	return $anggota["status"] === "Non-Aktif";
});

$jumlah_aktif = count($anggota_aktif);
$jumlah_nonaktif = count($anggota_nonaktif);

$persentase_aktif = $total_anggota > 0 ? ($jumlah_aktif / $total_anggota) * 100 : 0;
$persentase_nonaktif = $total_anggota > 0 ? ($jumlah_nonaktif / $total_anggota) * 100 : 0;

$total_semua_pinjaman = array_sum(array_column($anggota_list, "total_pinjaman"));
$rata_rata_pinjaman = $total_anggota > 0 ? $total_semua_pinjaman / $total_anggota : 0;

$anggota_teraktif = $anggota_list;
usort($anggota_teraktif, static function ($a, $b) {
	return $b["total_pinjaman"] <=> $a["total_pinjaman"];
});
$anggota_teraktif = $anggota_teraktif[0] ?? null;

$status_filter = $_GET["status"] ?? "Semua";

if ($status_filter === "Aktif" || $status_filter === "Non-Aktif") {
	$anggota_terfilter = array_filter($anggota_list, static function ($anggota) use ($status_filter) {
		return $anggota["status"] === $status_filter;
	});
} else {
	$anggota_terfilter = $anggota_list;
	$status_filter = "Semua";
}
?>

<!doctype html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Data Anggota Perpustakaan</title>
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container py-4">
	<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
		<h1 class="h3 mb-0">Data Anggota Perpustakaan</h1>
		<form method="GET" class="d-flex align-items-center gap-2">
			<label for="status" class="form-label mb-0">Filter Status:</label>
			<select name="status" id="status" class="form-select">
				<option value="Semua" <?php echo $status_filter === "Semua" ? "selected" : ""; ?>>Semua</option>
				<option value="Aktif" <?php echo $status_filter === "Aktif" ? "selected" : ""; ?>>Aktif</option>
				<option value="Non-Aktif" <?php echo $status_filter === "Non-Aktif" ? "selected" : ""; ?>>Non-Aktif</option>
			</select>
			<button type="submit" class="btn btn-primary">Terapkan</button>
		</form>
	</div>

	<div class="row g-3 mb-4">
		<div class="col-12 col-md-6 col-xl-4">
			<div class="card h-100 shadow-sm border-0">
				<div class="card-body">
					<h2 class="h6 text-muted">Total Anggota</h2>
					<p class="display-6 fw-bold mb-0"><?php echo $total_anggota; ?></p>
				</div>
			</div>
		</div>
		<div class="col-12 col-md-6 col-xl-4">
			<div class="card h-100 shadow-sm border-0">
				<div class="card-body">
					<h2 class="h6 text-muted">Anggota Aktif</h2>
					<p class="display-6 fw-bold mb-1"><?php echo number_format($persentase_aktif, 2); ?>%</p>
					<small class="text-muted"><?php echo $jumlah_aktif; ?> dari <?php echo $total_anggota; ?> anggota</small>
				</div>
			</div>
		</div>
		<div class="col-12 col-md-6 col-xl-4">
			<div class="card h-100 shadow-sm border-0">
				<div class="card-body">
					<h2 class="h6 text-muted">Anggota Non-Aktif</h2>
					<p class="display-6 fw-bold mb-1"><?php echo number_format($persentase_nonaktif, 2); ?>%</p>
					<small class="text-muted"><?php echo $jumlah_nonaktif; ?> dari <?php echo $total_anggota; ?> anggota</small>
				</div>
			</div>
		</div>
		<div class="col-12 col-md-6 col-xl-4">
			<div class="card h-100 shadow-sm border-0">
				<div class="card-body">
					<h2 class="h6 text-muted">Rata-rata Pinjaman</h2>
					<p class="display-6 fw-bold mb-0"><?php echo number_format($rata_rata_pinjaman, 2); ?></p>
				</div>
			</div>
		</div>
		<div class="col-12 col-md-6 col-xl-8">
			<div class="card h-100 shadow-sm border-0">
				<div class="card-body">
					<h2 class="h6 text-muted">Anggota Teraktif</h2>
					<?php if ($anggota_teraktif !== null): ?>
						<p class="h5 mb-1"><?php echo htmlspecialchars($anggota_teraktif["nama"]); ?></p>
						<small class="text-muted">
							ID: <?php echo htmlspecialchars($anggota_teraktif["id"]); ?>,
							Total Pinjaman: <?php echo (int) $anggota_teraktif["total_pinjaman"]; ?>
						</small>
					<?php else: ?>
						<p class="mb-0">Belum ada data anggota.</p>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>

	<div class="card shadow-sm border-0">
		<div class="card-header bg-white">
			<h2 class="h5 mb-0">Daftar Anggota (Filter: <?php echo htmlspecialchars($status_filter); ?>)</h2>
		</div>
		<div class="table-responsive">
			<table class="table table-striped table-hover mb-0 align-middle">
				<thead class="table-dark">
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
				<?php if (count($anggota_terfilter) > 0): ?>
					<?php foreach ($anggota_terfilter as $anggota): ?>
						<tr>
							<td><?php echo htmlspecialchars($anggota["id"]); ?></td>
							<td><?php echo htmlspecialchars($anggota["nama"]); ?></td>
							<td><?php echo htmlspecialchars($anggota["email"]); ?></td>
							<td><?php echo htmlspecialchars($anggota["telepon"]); ?></td>
							<td><?php echo htmlspecialchars($anggota["alamat"]); ?></td>
							<td><?php echo htmlspecialchars($anggota["tanggal_daftar"]); ?></td>
							<td>
								<span class="badge <?php echo $anggota["status"] === "Aktif" ? "text-bg-success" : "text-bg-secondary"; ?>">
									<?php echo htmlspecialchars($anggota["status"]); ?>
								</span>
							</td>
							<td><?php echo (int) $anggota["total_pinjaman"]; ?></td>
						</tr>
					<?php endforeach; ?>
				<?php else: ?>
					<tr>
						<td colspan="8" class="text-center py-4">Tidak ada anggota untuk status yang dipilih.</td>
					</tr>
				<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
</main>
</body>
</html>
