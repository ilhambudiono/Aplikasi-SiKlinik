<?php
// ---------- Flash, redirect, CSRF ----------
function flash(string $type, string $msg): void { $_SESSION['flash'] = [$type, $msg]; }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function csrf_field(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return '<input type="hidden" name="_csrf" value="' . $_SESSION['csrf'] . '">';
}
function csrf_check(): void {
    $sesi = $_SESSION['csrf'] ?? ''; $kirim = $_POST['_csrf'] ?? '';
    // Token kosong tidak boleh dianggap valid (hash_equals('', '') bernilai true).
    if ($sesi === '' || !is_string($kirim) || !hash_equals($sesi, $kirim)) { http_response_code(419); exit('Token tidak valid.'); }
}

// ---------- Paginasi ----------
function pagination(int $total, int $page, array $params = []): string {
    $pages = (int)ceil($total / PER_PAGE);
    if ($pages <= 1) return '';
    $h = '<nav><ul class="pagination pagination-sm mb-0">';
    for ($i = 1; $i <= $pages; $i++) {
        $url = '?' . http_build_query(array_merge($params, ['page' => $i]));
        $h .= '<li class="page-item' . ($i === $page ? ' active' : '') . '"><a class="page-link" href="' . e($url) . '">' . $i . '</a></li>';
    }
    return $h . '</ul></nav>';
}

// ---------- ID otomatis (P001, D001, K001) ----------
function next_id(string $table, string $col, string $prefix): string {
    $r = one("SELECT MAX($col) AS m FROM $table");
    $n = ($r && $r['m']) ? (int)substr($r['m'], strlen($prefix)) + 1 : 1;
    return $prefix . str_pad((string)$n, 3, '0', STR_PAD_LEFT);
}

// ---------- Tombol hapus dengan modal konfirmasi ----------
function delete_form(string $action, string $msg): string {
    return '<form method="post" action="' . e($action) . '" class="d-inline js-confirm" data-msg="' . e($msg) . '">'
         . csrf_field() . '<button class="btn btn-sm btn-outline-danger">Hapus</button></form>';
}
