<?php

function hitung_total_anggota($anggota_list)
{
    return count($anggota_list);
}

function hitung_anggota_aktif($anggota_list)
{
    $total_aktif = 0;

    foreach ($anggota_list as $anggota) {
        if (($anggota['status'] ?? '') === 'Aktif') {
            $total_aktif++;
        }
    }

    return $total_aktif;
}

function hitung_rata_rata_pinjaman($anggota_list)
{
    $total_anggota = hitung_total_anggota($anggota_list);
    if ($total_anggota === 0) {
        return 0;
    }

    $total_pinjaman = 0;
    foreach ($anggota_list as $anggota) {
        $total_pinjaman += (int) ($anggota['total_pinjaman'] ?? 0);
    }

    return $total_pinjaman / $total_anggota;
}

function cari_anggota_by_id($anggota_list, $id)
{
    foreach ($anggota_list as $anggota) {
        if (($anggota['id'] ?? '') === $id) {
            return $anggota;
        }
    }

    return null;
}

function cari_anggota_teraktif($anggota_list)
{
    if (empty($anggota_list)) {
        return null;
    }

    $teraktif = $anggota_list[0];
    foreach ($anggota_list as $anggota) {
        if ((int) ($anggota['total_pinjaman'] ?? 0) > (int) ($teraktif['total_pinjaman'] ?? 0)) {
            $teraktif = $anggota;
        }
    }

    return $teraktif;
}

function filter_by_status($anggota_list, $status)
{
    if ($status === 'Semua' || $status === '') {
        return $anggota_list;
    }

    return array_values(array_filter($anggota_list, static function ($anggota) use ($status) {
        return ($anggota['status'] ?? '') === $status;
    }));
}

function validasi_email($email)
{
    if ($email === null) {
        return false;
    }

    $email = trim((string) $email);
    if ($email === '') {
        return false;
    }

    return strpos($email, '@') !== false && strpos($email, '.') !== false;
}

function format_tanggal_indo($tanggal)
{
    $timestamp = strtotime((string) $tanggal);
    if ($timestamp === false) {
        return '-';
    }

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $hari = (int) date('d', $timestamp);
    $index_bulan = (int) date('n', $timestamp);
    $tahun = date('Y', $timestamp);

    return $hari . ' ' . $bulan[$index_bulan] . ' ' . $tahun;
}

function sort_anggota_by_nama($anggota_list)
{
    usort($anggota_list, static function ($a, $b) {
        return strcasecmp($a['nama'] ?? '', $b['nama'] ?? '');
    });

    return $anggota_list;
}

function search_anggota_by_nama($anggota_list, $keyword)
{
    $keyword = trim((string) $keyword);
    if ($keyword === '') {
        return $anggota_list;
    }

    $hasil = array_filter($anggota_list, static function ($anggota) use ($keyword) {
        return stripos($anggota['nama'] ?? '', $keyword) !== false;
    });

    return array_values($hasil);
}
