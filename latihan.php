<?php
$jumlah = 1;
$status = "aktif";
?>
<!doctype html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Latihan PHP</title><link rel="stylesheet" href="style.css"></head>
<body><main>
<h1>Latihan PHP</h1>
<p>Jumlah pesan: <?= $jumlah ?></p>
<?php if ($status === "aktif"): ?>
<p>Form siap.</p>
<?php else: ?>
<p>Form ditutup.</p>
<?php endif; ?>
</main></body></html>
