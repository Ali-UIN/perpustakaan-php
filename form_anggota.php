<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi Anggota</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body>
    <?php
    function sanitize_input($data) {
        $data = trim((string) $data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
        return $data;
    }

    function esc($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    function calculate_age($birth_date) {
        $date = DateTime::createFromFormat('Y-m-d', $birth_date);

        if (!$date || $date->format('Y-m-d') !== $birth_date) {
            return null;
        }

        $today = new DateTime('today');
        if ($date > $today) {
            return null;
        }

        return $date->diff($today)->y;
    }

    $errors = [];
    $success = '';

    $nama = '';
    $email = '';
    $telepon = '';
    $alamat = '';
    $jenis_kelamin = '';
    $tanggal_lahir = '';
    $pekerjaan = '';

    $valid_jenis_kelamin = ['Laki-laki', 'Perempuan'];
    $valid_pekerjaan = ['Pelajar', 'Mahasiswa', 'Pegawai', 'Lainnya'];
    $umur = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nama = sanitize_input($_POST['nama'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $telepon = sanitize_input($_POST['telepon'] ?? '');
        $alamat = sanitize_input($_POST['alamat'] ?? '');
        $jenis_kelamin = sanitize_input($_POST['jenis_kelamin'] ?? '');
        $tanggal_lahir = sanitize_input($_POST['tanggal_lahir'] ?? '');
        $pekerjaan = sanitize_input($_POST['pekerjaan'] ?? '');

        if ($nama === '') {
            $errors['nama'] = 'Nama lengkap wajib diisi';
        } elseif (strlen($nama) < 3) {
            $errors['nama'] = 'Nama lengkap minimal 3 karakter';
        }

        if ($email === '') {
            $errors['email'] = 'Email wajib diisi';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid';
        }

        if ($telepon === '') {
            $errors['telepon'] = 'Nomor telepon wajib diisi';
        } elseif (!preg_match('/^08\d{8,11}$/', $telepon)) {
            $errors['telepon'] = 'Format telepon harus 08xxxxxxxxxx (10-13 digit)';
        }

        if ($alamat === '') {
            $errors['alamat'] = 'Alamat wajib diisi';
        } elseif (strlen($alamat) < 10) {
            $errors['alamat'] = 'Alamat minimal 10 karakter';
        }

        if ($jenis_kelamin === '') {
            $errors['jenis_kelamin'] = 'Jenis kelamin wajib dipilih';
        } elseif (!in_array($jenis_kelamin, $valid_jenis_kelamin, true)) {
            $errors['jenis_kelamin'] = 'Jenis kelamin tidak valid';
        }

        if ($tanggal_lahir === '') {
            $errors['tanggal_lahir'] = 'Tanggal lahir wajib diisi';
        } else {
            $umur = calculate_age($tanggal_lahir);

            if ($umur === null) {
                $errors['tanggal_lahir'] = 'Tanggal lahir tidak valid';
            } elseif ($umur < 10) {
                $errors['tanggal_lahir'] = 'Umur minimal 10 tahun';
            }
        }

        if ($pekerjaan === '') {
            $errors['pekerjaan'] = 'Pekerjaan wajib dipilih';
        } elseif (!in_array($pekerjaan, $valid_pekerjaan, true)) {
            $errors['pekerjaan'] = 'Pilihan pekerjaan tidak valid';
        }

        if (count($errors) === 0) {
            $success = 'Registrasi anggota berhasil diproses.';
        }
    }

    $max_tanggal_lahir = date('Y-m-d', strtotime('-10 years'));
    ?>

    <div class="container mt-5 mb-5">
        <div class="row justify-content-center">
            <div class="col-md-9 col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-person-vcard"></i> Form Registrasi Anggota Perpustakaan</h4>
                    </div>
                    <div class="card-body">
                        <?php if (count($errors) > 0): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong><i class="bi bi-exclamation-triangle-fill"></i> Terdapat kesalahan pada form.</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <?php if ($success !== ''): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong><i class="bi bi-check-circle-fill"></i> Berhasil!</strong> <?php echo esc($success); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                        <?php endif; ?>

                        <form method="POST" action="" novalidate>
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input
                                    type="text"
                                    class="form-control <?php echo isset($errors['nama']) ? 'is-invalid' : ''; ?>"
                                    id="nama"
                                    name="nama"
                                    value="<?php echo esc($nama); ?>"
                                    placeholder="Masukkan nama lengkap"
                                    required
                                >
                                <?php if (isset($errors['nama'])): ?>
                                <div class="invalid-feedback"><?php echo esc($errors['nama']); ?></div>
                                <?php endif; ?>
                                <small class="text-muted">Minimal 3 karakter</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input
                                        type="email"
                                        class="form-control <?php echo isset($errors['email']) ? 'is-invalid' : ''; ?>"
                                        id="email"
                                        name="email"
                                        value="<?php echo esc($email); ?>"
                                        placeholder="nama@email.com"
                                        required
                                    >
                                    <?php if (isset($errors['email'])): ?>
                                    <div class="invalid-feedback"><?php echo esc($errors['email']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="telepon" class="form-label">Telepon <span class="text-danger">*</span></label>
                                    <input
                                        type="text"
                                        class="form-control <?php echo isset($errors['telepon']) ? 'is-invalid' : ''; ?>"
                                        id="telepon"
                                        name="telepon"
                                        value="<?php echo esc($telepon); ?>"
                                        placeholder="08xxxxxxxxxx"
                                        pattern="08[0-9]{8,11}"
                                        required
                                    >
                                    <?php if (isset($errors['telepon'])): ?>
                                    <div class="invalid-feedback"><?php echo esc($errors['telepon']); ?></div>
                                    <?php endif; ?>
                                    <small class="text-muted">Format: 08xxxxxxxxxx (10-13 digit)</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat <span class="text-danger">*</span></label>
                                <textarea
                                    class="form-control <?php echo isset($errors['alamat']) ? 'is-invalid' : ''; ?>"
                                    id="alamat"
                                    name="alamat"
                                    rows="3"
                                    placeholder="Masukkan alamat lengkap"
                                    required
                                ><?php echo esc($alamat); ?></textarea>
                                <?php if (isset($errors['alamat'])): ?>
                                <div class="invalid-feedback"><?php echo esc($errors['alamat']); ?></div>
                                <?php endif; ?>
                                <small class="text-muted">Minimal 10 karakter</small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label d-block">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input <?php echo isset($errors['jenis_kelamin']) ? 'is-invalid' : ''; ?>"
                                            type="radio"
                                            name="jenis_kelamin"
                                            id="jk_laki"
                                            value="Laki-laki"
                                            <?php echo ($jenis_kelamin === 'Laki-laki') ? 'checked' : ''; ?>
                                            required
                                        >
                                        <label class="form-check-label" for="jk_laki">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input <?php echo isset($errors['jenis_kelamin']) ? 'is-invalid' : ''; ?>"
                                            type="radio"
                                            name="jenis_kelamin"
                                            id="jk_perempuan"
                                            value="Perempuan"
                                            <?php echo ($jenis_kelamin === 'Perempuan') ? 'checked' : ''; ?>
                                            required
                                        >
                                        <label class="form-check-label" for="jk_perempuan">Perempuan</label>
                                    </div>
                                    <?php if (isset($errors['jenis_kelamin'])): ?>
                                    <div class="invalid-feedback d-block"><?php echo esc($errors['jenis_kelamin']); ?></div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_lahir" class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                    <input
                                        type="date"
                                        class="form-control <?php echo isset($errors['tanggal_lahir']) ? 'is-invalid' : ''; ?>"
                                        id="tanggal_lahir"
                                        name="tanggal_lahir"
                                        value="<?php echo esc($tanggal_lahir); ?>"
                                        max="<?php echo esc($max_tanggal_lahir); ?>"
                                        required
                                    >
                                    <?php if (isset($errors['tanggal_lahir'])): ?>
                                    <div class="invalid-feedback"><?php echo esc($errors['tanggal_lahir']); ?></div>
                                    <?php endif; ?>
                                    <small class="text-muted">Umur minimal 10 tahun</small>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="pekerjaan" class="form-label">Pekerjaan <span class="text-danger">*</span></label>
                                <select
                                    class="form-select <?php echo isset($errors['pekerjaan']) ? 'is-invalid' : ''; ?>"
                                    id="pekerjaan"
                                    name="pekerjaan"
                                    required
                                >
                                    <option value="">-- Pilih Pekerjaan --</option>
                                    <option value="Pelajar" <?php echo ($pekerjaan === 'Pelajar') ? 'selected' : ''; ?>>Pelajar</option>
                                    <option value="Mahasiswa" <?php echo ($pekerjaan === 'Mahasiswa') ? 'selected' : ''; ?>>Mahasiswa</option>
                                    <option value="Pegawai" <?php echo ($pekerjaan === 'Pegawai') ? 'selected' : ''; ?>>Pegawai</option>
                                    <option value="Lainnya" <?php echo ($pekerjaan === 'Lainnya') ? 'selected' : ''; ?>>Lainnya</option>
                                </select>
                                <?php if (isset($errors['pekerjaan'])): ?>
                                <div class="invalid-feedback"><?php echo esc($errors['pekerjaan']); ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-person-check"></i> Daftarkan Anggota
                                </button>
                                <button type="reset" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-counterclockwise"></i> Reset Form
                                </button>
                            </div>
                        </form>

                        <?php if ($success !== ''): ?>
                        <div class="card border-success mt-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="bi bi-card-checklist"></i> Data Anggota Tersimpan</h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <strong>Nama Lengkap</strong>
                                        <div><?php echo esc($nama); ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Email</strong>
                                        <div><?php echo esc($email); ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Telepon</strong>
                                        <div><?php echo esc($telepon); ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Jenis Kelamin</strong>
                                        <div><?php echo esc($jenis_kelamin); ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Tanggal Lahir</strong>
                                        <div><?php echo esc(date('d-m-Y', strtotime($tanggal_lahir))); ?><?php echo ($umur !== null) ? ' (' . (int) $umur . ' tahun)' : ''; ?></div>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>Pekerjaan</strong>
                                        <div><?php echo esc($pekerjaan); ?></div>
                                    </div>
                                    <div class="col-12">
                                        <strong>Alamat</strong>
                                        <div><?php echo nl2br(esc($alamat)); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>