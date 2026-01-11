<?php 
include 'koneksi.php'; 
session_start();

// 1. LOGIKA HAPUS HARUS DI PALING ATAS
if (isset($_SESSION['admin_logged_in']) && isset($_GET['hapus_komen'])) {
    $id_komen = $_GET['hapus_komen'];
    $id_game = $_GET['id'];
    
    // Pastikan query ini benar sesuai nama tabel dan kolom kamu
    mysqli_query($conn, "DELETE FROM comments WHERE id = '$id_komen'");
    
    // Redirect supaya halaman segar kembali dan data hilang dari layar
    header("Location: detail.php?id=$id_game");
    exit();
}

// 2. BARU KEMUDIAN AMBIL DATA GAME
$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM games WHERE id = '$id'");
$game = mysqli_fetch_assoc($query);

// Jika ID tidak ditemukan
if (!$game) {
    echo "Game tidak ditemukan!";
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $game['judul']; ?> | GameVault</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Poppins:wght@600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --accent-color: #38bdf8;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            margin: 0; padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: 50px auto;
            display: flex;
            gap: 40px;
            background: var(--card-bg);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }

        .detail-cover {
            flex: 0 0 350px;
        }

        .detail-cover img {
            width: 100%;
            border-radius: 16px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.3);
        }

        .info h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.5rem;
            margin: 0 0 10px 0;
            color: var(--accent-color);
        }

        .meta {
            margin-bottom: 20px;
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .description {
            line-height: 1.8;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .btn-main-download {
            display: inline-block;
            background: linear-gradient(135deg, #38bdf8 0%, #2563eb 100%);
            color: white;
            padding: 15px 40px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: bold;
            font-size: 1.2rem;
            transition: transform 0.2s;
        }

        .btn-main-download:hover {
            transform: scale(1.05);
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            color: var(--text-secondary);
            text-decoration: none;
        }
        /* Tambahkan di dalam <style> detail.php */
.spec-box {
    background: rgba(255, 255, 255, 0.05);
    border-left: 4px solid var(--accent-color);
    padding: 20px;
    border-radius: 8px;
    margin-top: 20px;
}
.spec-box h3 {
    margin-top: 0;
    color: var(--accent-color);
    font-size: 1.1rem;
}
.stats-box { 
    display: flex; 
    gap: 20px; 
    margin: 15px 0; 
    font-weight: bold; 
}
.star-rating { 
    color: #facc15; 
    font-size: 1.2rem; 
}
.comment-section { 
    margin-top: 50px; 
    border-top: 1px solid #334155; 
    padding-top: 20px; 
}
.comment-card { 
    background: #0f172a; 
    padding: 15px; 
    border-radius: 8px; 
    margin-bottom: 10px; 
}
.comment-form input, .comment-form textarea { 
    width: 100%;
    padding: 10px; 
    margin-bottom: 10px; 
    border-radius: 5px; 
    background: #0f172a; 
    color: white; 
    border: 1px solid #334155; 
}
    </style>
</head>
<body>

<div class="container">
    <div class="detail-cover">
        <img src="uploads/<?php echo $game['cover']; ?>" style="width:100%; border-radius:15px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
    </div>
    
    <div class="info" style="flex:1;">
        <a href="index.php" style="color:#94a3b8; text-decoration:none;">← Kembali ke Katalog</a>
        <h1 style="color:#38bdf8; font-size: 2.5rem; margin: 10px 0;"><?php echo $game['judul']; ?></h1>
        <p style="color:#94a3b8; font-size:0.8rem;">Diposting pada: <?php echo date('d M Y', strtotime($game['tanggal_upload'])); ?></p>
        
        <div class="description-section" style="margin: 20px 0;">
            <h3 style="margin-bottom:5px;">Genre Game:</h3>
            <p style="line-height:1.6; color:#cbd5e1;"><?php echo nl2br($game['deskripsi']); ?></p>
        </div>

        <div class="spec-box" style="background:#0f172a; padding:15px; border-radius:10px; border-left:4px solid #38bdf8;">
            <h3 style="color:#38bdf8; margin-top:0;">Minimum System Requirements:</h3>
            <p style="font-family: 'Courier New', monospace; font-size:0.9rem; margin:0;"><?php echo nl2br($game['spesifikasi']); ?></p>
        </div>
<div class="stats-box">
    <div class="star-rating">⭐ <?php echo $game['rating']; ?> / 5.0</div>
    <div style="color: #94a3b8;">📥 <?php echo $game['total_download']; ?> Unduhan</div>
</div>

<a href="download.php?id=<?php echo $game['id']; ?>&url=<?php echo urlencode($game['link_download']); ?>" 
   class="btn-main-download" target="_blank">DOWNLOAD SEKARANG</a>
    </div>  
    <div class="comment-section">
    <h3>Komentar Pengguna</h3>
    
    <form action="" method="POST" class="comment-form">
        <input type="text" name="nama" placeholder="Nama kamu" required>
        <textarea name="isi_komentar" placeholder="Tulis komentar..." required></textarea>
        <button type="submit" name="kirim_komentar" class="btn-detail">Kirim Komentar</button>
    </form>

    <div style="margin-top: 30px;">
        <?php
        // Logika Simpan Komentar
        if(isset($_POST['kirim_komentar'])){
            $nama = $_POST['nama'];
            $isi = $_POST['isi_komentar'];
            mysqli_query($conn, "INSERT INTO comments (game_id, nama, isi_komentar) VALUES ('$id', '$nama', '$isi')");
            echo "<script>window.location.href='detail.php?id=$id'</script>";
        }
        // Tampilkan Komentar
$comments = mysqli_query($conn, "SELECT * FROM comments WHERE game_id = '$id' ORDER BY id DESC");
while($c = mysqli_fetch_assoc($comments)){
    echo "<div class='comment-card' style='position:relative;'>
            <strong>".$c['nama']."</strong> <small style='color:#94a3b8'> - ".$c['tanggal']."</small>
            <p>".$c['isi_komentar']."</p>";

            // CEK APAKAH ADMIN SEDANG LOGIN
            if (isset($_SESSION['admin_logged_in'])) {
                echo "<a href='detail.php?id=$id&hapus_komen=".$c['id']."' 
                         style='color:#f87171; text-decoration:none; font-size:0.8rem; position:absolute; top:15px; right:15px;' 
                         onclick='return confirm(\"Hapus komentar ini?\")'>[Hapus]</a>";
            }

    echo "</div>";
}
        ?>
    </div>
</div>

</body>
</html>