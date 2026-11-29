<?php
$id = filter_var($_GET['id'] ?? $_POST['id'] ?? null, FILTER_VALIDATE_INT);
$user = false;
if ($id) {
    $stmt = $pdo->prepare('SELECT id, nama, email FROM users WHERE id = ?');
    $stmt->execute([$id]);
    $user = $stmt->fetch();
}

if (!$user) {
    set_flash('gagal', 'Data pengguna tidak ditemukan.');
    redirect('user/list');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) $errors[] = 'Token keamanan tidak valid.';
    $user['nama']  = trim((string)($_POST['nama'] ?? ''));
    $user['email'] = trim((string)($_POST['email'] ?? ''));

    if ($user['nama'] === '') $errors[] = 'Nama wajib diisi.';
    if (!validasiEmail($user['email'])) $errors[] = 'Format email tidak valid.';

    if (!$errors) {
        $up = $pdo->prepare('UPDATE users SET nama = ?, email = ? WHERE id = ?');
        $up->execute([$user['nama'], $user['email'], $id]);
        set_flash('sukses', 'Data pengguna berhasil diubah.');
        redirect('user/list');
    }
}
?>
<section>
  <h2>Ubah Pengguna</h2>
  <?php foreach ($errors as $err): ?><div class="alert gagal"><?= e($err) ?></div><?php endforeach; ?>
  <form method="post" action="<?= e(url('user/edit', ['id' => $id])) ?>">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= (int)$id ?>">
    <label>Nama</label>
    <input type="text" name="nama" value="<?= e($user['nama']) ?>" required>
    <label>Email</label>
    <input type="email" name="email" value="<?= e($user['email']) ?>" required>
    <button type="submit">Perbarui</button>
    <a href="<?= e(url('user/list')) ?>">Batal</a>
  </form>
</section>
