<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Buku Tamu Kampus</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<main>
    <h1>Buku Tamu Kampus</h1>
    <p>Silakan isi form berikut untuk menyampaikan pesan.</p>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "berhasil"): ?>
        <p class="success" role="status">Data berhasil disimpan ke database.</p>
    <?php endif; ?>

    <form action="proses.php" method="post">
        <label for="nama">Nama</label>
        <input id="nama" name="nama" type="text" maxlength="80" required>

        <label for="email">Email</label>
        <input id="email" name="email" type="email" maxlength="120" required>

        <label for="pesan">Pesan</label>
        <textarea id="pesan" name="pesan" rows="5" maxlength="500" required></textarea>

        <button type="submit" name="submit">Kirim</button>
    </form>
</main>
</body>
</html>
