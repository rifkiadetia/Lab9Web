<?php
// Hapus data hanya lewat POST + token CSRF (bukan lewat URL GET)
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
    set_flash('gagal', 'Permintaan hapus tidak valid.');
    redirect('user/list');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id) {
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
    set_flash('sukses', 'Pengguna berhasil dihapus.');
} else {
    set_flash('gagal', 'ID tidak valid.');
}
redirect('user/list');
