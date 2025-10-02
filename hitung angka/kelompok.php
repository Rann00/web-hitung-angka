<?php
session_start();

// Cek apakah ada form yang sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ambil tebakan dari form
    $tebakan = intval($_POST['tebakan']);
    
    // Ambil angka rahasia dan jumlah tebakan dari session
    $angka_rahasia = $_SESSION['angka_rahasia'];
    $jumlah_tebakan = $_SESSION['jumlah_tebakan'] ?? 0;
    
    // Tambahkan jumlah tebakan
    $jumlah_tebakan++;
    $_SESSION['jumlah_tebakan'] = $jumlah_tebakan;
    
    // Cek tebakan
    if ($tebakan < $angka_rahasia) {
        $pesan = "Tebakan Anda terlalu rendah. Coba lagi.";
    } elseif ($tebakan > $angka_rahasia) {
        $pesan = "Tebakan Anda terlalu tinggi. Coba lagi.";
    } else {
        $pesan = "Selamat! Anda berhasil menebak angka yang benar yaitu $angka_rahasia dalam $jumlah_tebakan tebakan.";
        // Reset game
        unset($_SESSION['angka_rahasia']);
        unset($_SESSION['jumlah_tebakan']);
    }
} else {
    // Mulai game baru
    $_SESSION['angka_rahasia'] = rand(1, 100);
    $_SESSION['jumlah_tebakan'] = 0;
    $pesan = "Saya sudah memilih angka antara 1 dan 100. Cobalah tebak angka tersebut.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tebak Angka</title>
    <link rel="stylesheet" href="styles.css"> <!-- Tautkan file CSS di sini -->
</head>
<body>
    <div class="container"> <!-- Tambahkan kontainer untuk styling -->
        <h1>Permainan Tebak Angka</h1>
        <p><?php echo $pesan; ?></p>
        <form method="post">
            <label for="tebakan">Masukkan tebakan Anda:</label>
            <input type="number" id="tebakan" name="tebakan" required>
            <button type="submit">Kirim Tebakan</button>
        </form>
    </div>
</body>
</html>
