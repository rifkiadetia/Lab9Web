<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/** Escape output ke HTML */
function e(?string $nilai): string {
    return htmlspecialchars((string)$nilai, ENT_QUOTES, 'UTF-8');
}

/** Base URL folder project (tetap benar walau URL di-rewrite) */
function base_url(string $path = ''): string {
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    return $base . '/' . ltrim($path, '/');
}

/** Membuat link routing: url('user/edit', ['id' => 3]) */
function url(string $page = 'dashboard', array $params = []): string {
    $params = ['page' => $page] + $params;
    return base_url('index.php') . '?' . http_build_query($params);
}

function redirect(string $page, array $params = []): void {
    header('Location: ' . url($page, $params));
    exit;
}

/** Menu aktif */
function is_active(string $prefix): string {
    $page = $_GET['page'] ?? 'dashboard';
    if (!is_string($page)) return '';
    return ($page === $prefix || strpos($page, $prefix . '/') === 0) ? 'active' : '';
}

function formatRupiah(float $angka): string {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function hitungDiskon(float $harga, float $persen = 10): float {
    return $harga * ($persen / 100);
}

function validasiEmail(string $email): bool {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function ringkasTeks(string $teks, int $batas = 50): string {
    if (mb_strlen($teks) <= $batas) return $teks;
    return rtrim(mb_substr($teks, 0, $batas)) . '...';
}

/** Flash message sukses/gagal */
function set_flash(string $tipe, string $pesan): void {
    $_SESSION['flash'] = ['tipe' => $tipe, 'pesan' => $pesan];
}

function tampilkan_flash(): void {
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert ' . e($f['tipe']) . '">' . e($f['pesan']) . '</div>';
    }
}

/** Proteksi CSRF */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool {
    $t = $_POST['csrf'] ?? '';
    return is_string($t) && hash_equals($_SESSION['csrf'] ?? '', $t);
}
