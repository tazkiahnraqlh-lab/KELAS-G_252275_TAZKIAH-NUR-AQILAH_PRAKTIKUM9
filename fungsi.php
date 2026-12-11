
<?php

// Mengambil semua kategori
function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT id, nama FROM kategori ORDER BY nama"
    );

    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[$baris["id"]] = $baris["nama"];
    }

    return $daftar;
}

// Mengambil daftar buku
function ambilBuku(
    mysqli $koneksi,
    int $kategoriId = 0,
    string $kunci = ""
): array
{
    $pola = "%" . $kunci . "%";

    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun,
                   b.stok, k.nama AS kategori
            FROM buku b
            JOIN kategori k ON k.id = b.kategori_id
            WHERE (? = 0 OR b.kategori_id = ?)
              AND (b.judul LIKE ? OR b.penulis LIKE ?)
            ORDER BY b.judul";

    $stmt = mysqli_prepare($koneksi, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iiss",
        $kategoriId,
        $kategoriId,
        $pola,
        $pola
    );

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}


// Mengambil ringkasan buku
function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul,
                COALESCE(SUM(stok), 0) AS stok
         FROM buku"
    );

    return mysqli_fetch_assoc($hasil);
}


// Menampilkan label stok
function labelStok(int $stok): string
{
    if ($stok >= 5) {
        return "Tersedia";
    }

    if ($stok > 0) {
        return "Menipis";
    }

    return "Habis";
}


// ==================================
// TAMBAHAN MODUL PRAKTIKUM 8
// ==================================


// Membuat token CSRF
function tokenCsrf(): string
{
    if (empty($_SESSION["token"])) {
        $_SESSION["token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["token"];
}


// Memeriksa token CSRF
function tokenSah(): bool
{
    $kirim = $_POST["token"] ?? "";

    if (
        !isset($_SESSION["token"]) ||
        $kirim === ""
    ) {
        return false;
    }

    return hash_equals($_SESSION["token"], $kirim);
}


// Mengambil satu data buku berdasarkan ID
function ambilBukuSatu(
    mysqli $koneksi,
    int $id
): array|false
{
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT id, judul, penulis, kategori_id, tahun, stok
         FROM buku
         WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    return mysqli_fetch_assoc(
        mysqli_stmt_get_result($stmt)
    );
}

 
// ==================================
// TAMBAHAN MODUL PRAKTIKUM 9
// ==================================

// Mencatat aktivitas pengguna
function catatLog(
    mysqli $koneksi,
    string $aksi,
    string $keterangan
): void
{
    $id = (int) ($_SESSION["id"] ?? 0);

    $stmt = mysqli_prepare(
        $koneksi,
        "INSERT INTO log_aktivitas
         (pengguna_id, aksi, keterangan)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "iss",
        $id,
        $aksi,
        $keterangan
    );

    mysqli_stmt_execute($stmt);
}

// Mengambil daftar aktivitas
function ambilLog(
    mysqli $koneksi,
    int $batas = 20
): array
{
    $stmt = mysqli_prepare(
        $koneksi,
        "SELECT l.aksi, l.keterangan, l.waktu, p.nama
         FROM log_aktivitas l
         LEFT JOIN pengguna p ON p.id = l.pengguna_id
         ORDER BY l.id DESC
         LIMIT ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $batas);

    mysqli_stmt_execute($stmt);

    $hasil = mysqli_stmt_get_result($stmt);

    $daftar = [];

    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $baris;
    }

    return $daftar;
}

