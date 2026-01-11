<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameCounter | Download Game PC</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        /* RESET PENTING: Agar padding tidak menambah lebar elemen */
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Inter', sans-serif;
            background-color: #0f172a; /* Warna latar belakang gelap */
            color: white;
            overflow-x: hidden; /* Mencegah scroll menyamping */
        }

        /* --- HEADER --- */
        header {
            background: linear-gradient(135deg, #0ea5e9, #2563eb);
            padding: 60px 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-weight: 900;
            text-transform: uppercase;
            /* FITUR PENTING: Ukuran teks otomatis menyesuaikan layar agar tidak terpotong */
            font-size: clamp(2rem, 8vw, 4rem); 
            letter-spacing: 1px;
        }

        header p {
            margin-top: 10px;
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* --- CONTAINER UTAMA --- */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
        }

        /* --- FORM PENCARIAN --- */
        .search-container {
            text-align: center;
            margin-bottom: 40px;
        }

        .search-box {
            display: inline-flex;
            background: #1e293b;
            border: 2px solid #334155;
            border-radius: 50px;
            overflow: hidden;
            padding: 5px;
            width: 100%;
            max-width: 500px;
            transition: 0.3s;
        }

        .search-box:focus-within {
            border-color: #38bdf8;
            box-shadow: 0 0 15px rgba(56, 189, 248, 0.3);
        }

        .search-box input {
            border: none;
            background: transparent;
            color: white;
            padding: 15px 20px;
            flex-grow: 1; /* Input mengisi ruang kosong */
            font-size: 1rem;
            outline: none;
        }

        .btn-search {
            background: #38bdf8;
            color: #0f172a;
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-search:hover { background: #0284c7; }

        /* --- GRID GAME (KUNCI KERAPIAN) --- */
        .grid-game {
            display: grid;
            /* Membuat kolom otomatis. Minimal lebar 240px. */
            /* Ini yang bikin RDR2 tidak bisa jadi raksasa lagi */
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 25px;
        }

        /* --- KARTU GAME --- */
        .card {
            background-color: #1e293b;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid #334155;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            border-color: #38bdf8;
        }

        /* PENTING: Pengaturan Gambar Cover */
        .card-image {
            width: 100%;
            height: 320px; /* Tinggi dipaksa seragam untuk semua game */
            position: relative;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover; /* Gambar dipotong otomatis agar pas di kotak, TIDAK GEPENG */
        }

        .card-info {
            padding: 20px;
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-info h3 {
            margin: 0 0 15px;
            font-size: 1.3rem;
            flex-grow: 1;
        }

        .btn-detail {
            display: block;
            background: linear-gradient(to right, #38bdf8, #2563eb);
            color: white;
            padding: 12px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }
        
        /* Pesan jika game tidak ditemukan */
        .not-found { grid-column: 1 / -1; text-align: center; padding: 50px; font-size: 1.2rem; color: #94a3b8; }
    </style>
</head>
<body>

<header>
    <h1>GAMECOUNTER</h1>
    <p>Pusat koleksi game PC terbaru dan terlengkap 2026</p>
</header>

<div class="container">
    
    <div class="search-container">
        <form action="index.php" method="GET" class="search-box">
            <input type="text" name="cari" placeholder="Cari game favoritmu..." value="<?php echo isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : ''; ?>">
            <button type="submit" class="btn-search">CARI</button>
        </form>
    </div>

    <div class="grid-game">
        <?php
        // Logika Pencarian
        if (isset($_GET['cari']) && $_GET['cari'] != '') {
            $keyword = mysqli_real_escape_string($conn, $_GET['cari']);
            $sql = "SELECT * FROM games WHERE judul LIKE '%$keyword%' ORDER BY id DESC";
            echo "<p style='grid-column: 1/-1; margin-bottom: -10px;'>Menampilkan hasil untuk: <strong>" . htmlspecialchars($keyword) . "</strong> (<a href='index.php' style='color:#38bdf8;'>Reset</a>)</p>";
        } else {
            $sql = "SELECT * FROM games ORDER BY id DESC";
        }

        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                ?>
                <div class="card">
                    <div class="card-image">
                        <img src="uploads/<?php echo $row['cover']; ?>" alt="Cover <?php echo $row['judul']; ?>">
                    </div>
                    <div class="card-info">
                        <h3><?php echo $row['judul']; ?></h3>
                        <a href="detail.php?id=<?php echo $row['id']; ?>" class="btn-detail">LIHAT DETAIL</a>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<div class='not-found'>Hmm, game yang kamu cari belum ada di koleksi kami.</div>";
        }
        ?>
    </div>
</div>

<footer style="text-align: center; padding: 30px; margin-top: 50px; border-top: 1px solid #1e293b; color: #94a3b8;">
    © 2026 GameCounter. TERJAMIN AMAN & TERPERCAYA.
</footer>

</body>
</html>