<?php require_once __DIR__ . '/helpers.php'; require_once __DIR__ . '/header.php'; ?>
<section class="content">
  <h2>Latihan Function (halaman 2)</h2>
  <p>Total belanja: <?php echo formatRupiah(hitungTotal(15000, 4)); ?></p>
  <p>Status nilai 90: <?php echo tentukanStatusNilai(90); ?></p>
</section>
<?php require_once __DIR__ . '/footer.php'; ?>
