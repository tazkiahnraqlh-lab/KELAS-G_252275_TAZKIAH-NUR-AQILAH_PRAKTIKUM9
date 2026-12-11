
<?php
require __DIR__ . "/auth.php";
butuhPeran("admin");
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

// Hapus hanya dilayani lewat POST.
// Permintaan GET dialihkan kembali.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// Memeriksa token CSRF
if (!tokenSah()) {
    header("Location: index.php?status=token");
    exit;
}

// Mengambil ID buku
$id = (int) ($_POST["id"] ?? 0);

if ($id <= 0) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

// Menghapus buku berdasarkan ID
$stmt = mysqli_prepare(
    $koneksi,
    "DELETE FROM buku WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

// Memeriksa jumlah baris yang terhapus
if (mysqli_stmt_affected_rows($stmt) === 0) {
    header("Location: index.php?status=tidak-ada");
    exit;
}

// Mencatat aktivitas penghapusan buku
catatLog($koneksi, "hapus", "Buku id " . $id);

// Kembali ke katalog
header("Location: index.php?status=hapus");
exit;
