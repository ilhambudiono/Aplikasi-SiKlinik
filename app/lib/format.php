<?php
// Format Indonesia: tanggal 13/11/2026, uang Rp7.650.000.
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function rupiah($n): string { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function tgl(?string $d): string { return $d ? date('d/m/Y', strtotime($d)) : '-'; }
function bulan_id(string $ym): string {
    $n = ['', 'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    [$y, $m] = explode('-', $ym);
    return $n[(int)$m] . ' ' . $y;
}
function bulan_pendek(string $ym): string {
    $n = ['', 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    return $n[(int)explode('-', $ym)[1]];
}
// Ringkas untuk kartu dasbor, mis. 1250000 -> "Rp1,25 jt" (di bawah 1 juta tetap ditulis lengkap).
function rupiah_jt($n): string {
    $n = (float)$n;
    if ($n < 1000000) return rupiah($n);
    return 'Rp' . rtrim(rtrim(number_format($n / 1000000, 2, ',', '.'), '0'), ',') . ' jt';
}
