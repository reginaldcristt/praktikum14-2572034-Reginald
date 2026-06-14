<?php 
include 'koneksi.php'; 

$pesanError = "";
$pesanSukses = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $asal = isset($_POST['asal']) ? trim($_POST['asal']) : '';
    $komentar = isset($_POST['komentar']) ? trim($_POST['komentar']) : '';

    if (empty($nama) || empty($asal) || empty($komentar)) {
        $pesanError = "Seluruh kolom data wajib diisi, tidak boleh kosong!"; 
    } else {
        try {
            $sql = "INSERT INTO buku_tamu (nama, asal, komentar) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([$nama, $asal, $komentar]);
            
            $pesanSukses = "Komentar kunjungan Anda berhasil diabadikan!";
            
            $nama = $asal = $komentar = "";
        } catch (PDOException $e) {
            $pesanError = "Sistem gagal menyimpan data: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - 2572034</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="app-header">
        <div class="header-content">
            <h1>Buku Tamu Digital</h1>
            <p>Ruang apresiasi, pesan, kesan, dan kenangan para pengunjung</p>
        </div>
    </header>

    <main class="app-container">
        
        <?php if (!empty($pesanError)): ?>
            <div class="notification alert-danger">
                <strong>Gagal:</strong> <?php echo $pesanError; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($pesanSukses)): ?>
            <div class="notification alert-success">
                <strong>Berhasil:</strong> <?php echo $pesanSukses; ?>
            </div>
        <?php endif; ?>

        <div class="workspace-grid">
            
            <section class="panel-card">
                <div class="panel-header">
                    <h2>Isi Buku Tamu</h2>
                </div>
                <form method="POST" action="">
                    <div class="input-wrapper">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Ketik nama lengkap Anda" value="<?php echo isset($nama) ? htmlspecialchars($nama) : ''; ?>">
                    </div>
                    
                    <div class="input-wrapper">
                        <label for="asal">Asal Kota</label>
                        <input type="text" id="asal" name="asal" placeholder="Contoh: Bandung" value="<?php echo isset($asal) ? htmlspecialchars($asal) : ''; ?>">
                    </div>
                    
                    <div class="input-wrapper">
                        <label for="komentar">Komentar</label>
                        <textarea id="komentar" name="komentar" rows="6" placeholder="Tuliskan pesan atau ulasan Anda disini..."><?php echo isset($komentar) ? htmlspecialchars($komentar) : ''; ?></textarea>
                    </div>
                    
                    <button type="submit" class="action-button">Kirim Pesan</button>
                </form>
            </section>

            <section class="panel-card">
                <?php
                $queryDisplay = "SELECT * FROM buku_tamu ORDER BY waktu DESC";
                $stmtDisplay = $conn->query($queryDisplay);
                
                $allRows = $stmtDisplay->fetchAll(PDO::FETCH_ASSOC);
                $totalRows = count($allRows); 
                ?>
                
                <div class="feed-header">
                    <h2>Daftar Komentar</h2>
                    <span class="counter-badge">Total Data: <?php echo $totalRows; ?></span>
                </div>

                <div class="feed-container">
                    <?php if ($totalRows > 0): ?>
                        <?php 
                        foreach ($allRows as $row): 
                        ?>
                            <div class="feed-item">
                                <div class="item-meta">
                                    <span class="meta-author"><?php echo htmlspecialchars($row['nama']); ?></span> 
                                    <span class="meta-label">dari</span> 
                                    <span class="meta-location"><?php echo htmlspecialchars($row['asal']); ?></span>
                                    <span class="meta-time"><?php echo htmlspecialchars($row['waktu']); ?></span>
                                </div>
                                <p class="item-message">"<?php echo htmlspecialchars($row['komentar']); ?>"</p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="empty-feed">Belum ada komentar</div>
                    <?php endif; ?>
                </div>
            </section>

        </div>
    </main>

</body>
</html>