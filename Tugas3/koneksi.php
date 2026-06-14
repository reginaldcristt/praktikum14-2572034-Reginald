<?php
// 2572034 - Reginald Cristoval Surya Pratama

try {
    $conn = new PDO("sqlite:" . __DIR__ . "/database_buku.db");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $sql_tabel = "CREATE TABLE IF NOT EXISTS buku_tamu (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nama TEXT NOT NULL,
        asal TEXT NOT NULL,
        komentar TEXT NOT NULL,
        waktu DATETIME DEFAULT CURRENT_TIMESTAMP
    )";
    $conn->exec($sql_tabel);
    
    $check = $conn->query("SELECT COUNT(*) FROM buku_tamu");
    if ($check->fetchColumn() == 0) {
        $sql_isi = "INSERT INTO buku_tamu (nama, asal, komentar) VALUES
        ('Rina Kusuma', 'Bandung', 'Tempatnya nyaman dan bersih, pasti akan kembali lagi!'),
        ('Hendra Saputra', 'Jakarta', 'Pelayanannya ramah, sangat direkomendasikan.'),
        ('Dewi Lestari', 'Surabaya', 'Pengalaman yang menyenangkan, terima kasih!')";
        $conn->exec($sql_isi);
    }

} catch(PDOException $e) {
    die("Koneksi database gagal total: " . $e->getMessage());
}
?>