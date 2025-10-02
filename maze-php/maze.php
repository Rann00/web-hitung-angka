<?php
session_start(); // Mulai session

// Ukuran labirin
$size = 16;

// Posisi awal dan akhir pemain
$start = [1, 1];
$end = [$size - 2, $size - 2];

// Inisialisasi posisi pemain
if (isset($_POST['player_pos'])) {
    $player_pos = json_decode($_POST['player_pos'], true);
} else {
    $player_pos = $start;
}

// Membuat labirin hanya jika belum ada di session
if (!isset($_SESSION['maze'])) {
    $maze = [];
    for ($i = 0; $i < $size; $i++) {
        for ($j = 0; $j < $size; $j++) {
            if ($i == 0 || $i == $size - 1 || $j == 0 || $j == $size - 1) {
                $maze[$i][$j] = 'wall'; // Dinding luar
            } elseif ($i == $start[0] && $j == $start[1]) {
                $maze[$i][$j] = 'S'; // Start
            } elseif ($i == $end[0] && $j == $end[1]) {
                $maze[$i][$j] = 'E'; // End
            } else {
                $maze[$i][$j] = (rand(0, 3) == 0) ? 'wall' : ' '; // Dinding acak
            }
        }
    }
    $_SESSION['maze'] = $maze; // Simpan labirin di session
} else {
    $maze = $_SESSION['maze']; // Ambil labirin dari session
}

// Proses pergerakan pemain
if (isset($_POST['move'])) {
    $move = $_POST['move'];
    $x = $player_pos[0];
    $y = $player_pos[1];
    
    if ($move == 'up' && $maze[$x - 1][$y] != 'wall') {
        $player_pos[0] -= 1;
    } elseif ($move == 'down' && $maze[$x + 1][$y] != 'wall') {
        $player_pos[0] += 1;
    } elseif ($move == 'left' && $maze[$x][$y - 1] != 'wall') {
        $player_pos[1] -= 1;
    } elseif ($move == 'right' && $maze[$x][$y + 1] != 'wall') {
        $player_pos[1] += 1;
    }
}

// Cek apakah pemain mencapai akhir
$game_won = ($player_pos[0] == $end[0] && $player_pos[1] == $end[1]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Labirin 16x16</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Labirin 16x16</h1>

    <?php if ($game_won): ?>
        <h2>Selamat! Anda telah menyelesaikan labirin.</h2>
    <?php endif; ?>

    <form method="POST">
        <input type="hidden" name="player_pos" value='<?php echo json_encode($player_pos); ?>'>
        <table>
            <?php for ($i = 0; $i < $size; $i++): ?>
                <tr>
                    <?php for ($j = 0; $j < $size; $j++): ?>
                        <td class="<?php echo $maze[$i][$j]; ?>">
                            <?php if ($i == $player_pos[0] && $j == $player_pos[1]): ?>
                                <div class="player"></div>
                            <?php endif; ?>
                        </td>
                    <?php endfor; ?>
                </tr>
            <?php endfor; ?>
        </table>

        <?php if (!$game_won): ?>
            <div class="controls">
                <button type="submit" name="move" value="up">Up</button>
                <button type="submit" name="move" value="down">Down</button>
                <button type="submit" name="move" value="left">Left</button>
                <button type="submit" name="move" value="right">Right</button>
            </div>
        <?php endif; ?>
    </form>
</body>
</html>
