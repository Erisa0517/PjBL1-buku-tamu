<?php
require_once "koneksi.php";

// Halaman ini hanya menerima data dari form dengan metode POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Allow: POST");
    http_response_code(405);
    exit("Gunakan form Buku Tamu untuk mengirim data.");
}

// Membaca nilai sesuai atribut name pada tambahdata.php.
$nama = $_POST["nama"] ?? "";
$email = $_POST["email"] ?? "";
$pesan = $_POST["pesan"] ?? "";

// Pastikan semua data berbentuk teks, bukan array.
if (!is_string($nama) || !is_string($email) || !is_string($pesan)) {
    http_response_code(400);
    exit("Semua isian harus berupa teks.");
}

// Nama tetap disimpan sesuai input aslinya agar spasi tidak berubah.
// trim hanya dipakai untuk memeriksa apakah nama kosong.
$email = trim($email);
$pesan = trim($pesan);
$errors = [];

if (trim($nama) === "") {
    $errors[] = "Nama wajib diisi.";
}
if (mb_strlen($nama, "UTF-8") > 80) {
    $errors[] = "Nama maksimal 80 karakter.";
}
if ($email === "") {
    $errors[] = "Email wajib diisi.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid.";
}
if (mb_strlen($email, "UTF-8") > 120) {
    $errors[] = "Email maksimal 120 karakter.";
}
if ($pesan === "") {
    $errors[] = "Pesan wajib diisi.";
}
if (mb_strlen($pesan, "UTF-8") > 500) {
    $errors[] = "Pesan maksimal 500 karakter.";
}

// Jika ada kesalahan, tampilkan semuanya dengan foreach.
if (!empty($errors)) {
    http_response_code(422);
    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Periksa Kembali Form</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body><main>
        <h1>Data belum dapat diproses</h1>
        <p>Silakan perbaiki bagian berikut:</p>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></li>
            <?php endforeach; ?>
        </ul>
        <a class="back-link" href="tambahdata.php">Kembali ke form</a>
    </main></body>
    </html>
    <?php
    exit;
}

// Simpan data valid ke tabel tamu menggunakan prepared statement.
try {
    $stmt = $conn->prepare("INSERT INTO tamu (nama, email, pesan) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $email, $pesan);
    $stmt->execute();
    $idTamu = $stmt->insert_id;
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit("Data belum berhasil disimpan. Periksa tabel database dan coba kembali.");
}
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Berhasil Disimpan</title>
<link rel="stylesheet" href="style.css">
</head>
<body><main>
    <h1>Data berhasil disimpan!</h1>
    <p class="success">Pesan buku tamu sudah masuk ke database.</p>
    <p>Nomor data: <?= (int) $idTamu ?></p>
    <p>Nama: <span class="preserve-spaces"><?= htmlspecialchars($nama, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></span></p>
    <p>Email: <?= htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
    <h2>Pesan</h2>
    <p class="pesan"><?= htmlspecialchars($pesan, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8") ?></p>
    <a class="back-link" href="tambahdata.php">Kembali ke Buku Tamu</a>
</main></body>
</html>
