<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Aplikasi CRUD Modular</title>
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body>
<div class="container">
  <header>
    <h1>Aplikasi CRUD Modular</h1>
    <p>Praktikum 9 - PHP Modular</p>
  </header>
  <nav>
    <a class="<?= is_active('dashboard') ?>" href="<?= e(url('dashboard')) ?>">Dashboard</a>
    <a class="<?= is_active('user') ?>" href="<?= e(url('user/list')) ?>">Data Pengguna</a>
  </nav>
  <main>
    <?php tampilkan_flash(); ?>
