<?php
// Latihan 2 - penerima POST
function e($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>Data Diterima</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body><main class="container">
<h2>Data yang Diterima</h2>
<section class="kartu">
<?php if ($_SERVER['REQUEST_METHOD'] !== 'POST'): ?>
  <p>Belum ada data. <a href="form_input.php">Isi form</a></p>
<?php else: ?>
  <table>
  <?php foreach ($_POST as $key => $val): ?>
    <tr><th><?= e($key) ?></th><td><?php
      if ($key === 'pass') echo '(tidak ditampilkan)';
      else echo e(is_array($val) ? implode(', ', array_filter($val, 'is_string')) : $val);
    ?></td></tr>
  <?php endforeach; ?>
  </table>
<?php endif; ?>
</section>
</main></body>
</html>
